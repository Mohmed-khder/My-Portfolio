// ================= 3D text tunnel (GSAP + ScrollTrigger) =================
// Ceiling & floor are two CSS planes rotated 90deg inside a perspective stage.
// Scrolling moves the word rows toward the viewer (fly-through effect) while
// a sequence of headlines (.tunnel-slide) flies in from the sides, then past the camera.
//
// Performance: the rows LOOP (every 3rd row is orange, so the pattern repeats every
// 3 rows). Shifting by 3 rows looks identical, so we wrap the offset and only need
// enough rows to fill the tunnel once. That keeps the moving layers small — important
// on phones, which draw them at 2–3x pixel density.
(function () {
  const isMobile = () => window.innerWidth <= 768;
  // % of screen height scrolled per headline. Phones use less: swipes are short,
  // so 110% per headline felt slow there.
  const scrollPerSlide = () => (isMobile() ? 60 : 110);
  const PRE_ROWS = 2;      // rows the tunnel drifts before it gets pinned
  const ROWS_PER_SLIDE = 4; // rows travelled per headline (looping, so it costs nothing)
  const PATTERN = 3;       // colour pattern repeats every 3 rows (see .tunnel-row:nth-child(3n))

  function buildRows() {
    document.querySelectorAll(".tunnel-rows").forEach((wrap) => {
      if (wrap.childElementCount) return;
      const word = wrap.dataset.word || "";
      // fewer repeats per row on phones = narrower layer
      const text = isMobile() ? `${word} ${word}` : `${word} ${word} ${word}`;
      const addRow = () => {
        const row = document.createElement("div");
        row.className = "tunnel-row";
        row.textContent = text;
        wrap.appendChild(row);
        return row;
      };
      // measure one row, then build just enough to fill the depth + one pattern for the loop
      const rowH = addRow().offsetHeight || 200;
      const planeDepth = wrap.parentElement.offsetHeight || 2600;
      const total = Math.ceil(planeDepth / rowH) + PATTERN + 1;
      for (let i = 1; i < total; i++) addRow();
    });
  }

  // ---------- Mobile: self-playing loop (no scroll needed) ----------
  function initAutoplay(section, ceilingRows, floorRows, slides) {
    const rowH = ceilingRows.firstElementChild.offsetHeight;
    const period = rowH * PATTERN;

    // Rows fly toward the viewer forever (one pattern length per loop = seamless)
    const setCeiling = gsap.quickSetter(ceilingRows, "y", "px");
    const setFloor = gsap.quickSetter(floorRows, "y", "px");
    const flight = { dist: 0 };
    const fly = gsap.to(flight, {
      dist: period,
      duration: 2.2,
      ease: "none",
      repeat: -1,
      paused: true,
      onUpdate: () => { setCeiling(-flight.dist); setFloor(flight.dist); },
    });

    // Headlines: in from the sides → hold → fly past the camera → next one (loops)
    const tl = gsap.timeline({ repeat: -1, paused: true });
    const IN = 0.6, HOLD = 1.6, OUT = 0.5;
    slides.forEach((slide, i) => {
      const t = i * (IN + HOLD + OUT);
      const left = slide.querySelector(".tunnel-left");
      const right = slide.querySelector(".tunnel-right");
      const sub = slide.querySelector(".tunnel-sub");
      tl.set(slide, { scale: 1, opacity: 1 }, t)
        .fromTo(left, { xPercent: -160, opacity: 0 }, { xPercent: 0, opacity: 1, duration: IN, ease: "power3.out" }, t)
        .fromTo(right, { xPercent: 160, opacity: 0 }, { xPercent: 0, opacity: 1, duration: IN, ease: "power3.out" }, t)
        .fromTo(sub, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4, ease: "power1.out" }, t + IN * 0.6)
        .to(slide, { scale: 2.2, opacity: 0, duration: OUT, ease: "power2.in" }, t + IN + HOLD);
    });
    // everything starts hidden
    slides.forEach((s) => {
      gsap.set([s.querySelector(".tunnel-left"), s.querySelector(".tunnel-right"), s.querySelector(".tunnel-sub")], { opacity: 0 });
    });

    // Only animate while the section is on screen (saves battery & keeps scrolling smooth)
    ScrollTrigger.create({
      trigger: section,
      start: "top 85%",
      end: "bottom 15%",
      onToggle: (self) => {
        if (self.isActive) { fly.play(); tl.play(); }
        else { fly.pause(); tl.pause(); }
      },
    });
  }

  let initialized = false;

  window.initTunnel = function () {
    if (initialized) {
      if (window.ScrollTrigger) ScrollTrigger.refresh();
      return;
    }
    const section = document.getElementById("tunnel");
    if (!section) return;
    buildRows();

    // No GSAP (CDN blocked) or user prefers less motion → show only the first headline, static
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (!window.gsap || !window.ScrollTrigger || reduced) {
      section.classList.add("tunnel-static");
      return;
    }
    initialized = true;
    gsap.registerPlugin(ScrollTrigger);
    ScrollTrigger.config({ ignoreMobileResize: true }); // no re-measure when mobile address bar hides

    const ceilingRows = section.querySelector(".tunnel-ceiling .tunnel-rows");
    const floorRows = section.querySelector(".tunnel-floor .tunnel-rows");
    const slides = gsap.utils.toArray(section.querySelectorAll(".tunnel-slide"));
    const fog = section.querySelector(".tunnel-fog");
    const n = slides.length;

    // Phones: no pinning / no scroll-jacking — the tunnel plays by itself (lighter experience)
    if (isMobile()) {
      initAutoplay(section, ceilingRows, floorRows, slides);
      return;
    }

    let rowH = ceilingRows.firstElementChild.offsetHeight;
    const pre = () => rowH * PRE_ROWS;
    const travel = () => rowH * ROWS_PER_SLIDE * n;

    // One "distance travelled" value drives both planes; it's wrapped to the pattern
    // length so the rows loop forever. Ceiling moves up (-y), floor down (+y) = toward us.
    const setCeiling = gsap.quickSetter(ceilingRows, "y", "px");
    const setFloor = gsap.quickSetter(floorRows, "y", "px");
    const flight = { dist: 0 };
    const applyFlight = () => {
      const d = flight.dist % (rowH * PATTERN);
      setCeiling(-d);
      setFloor(d);
    };
    applyFlight();

    // Drift before the section is pinned, so it already feels alive
    gsap.fromTo(flight, { dist: 0 }, {
      dist: () => pre(),
      ease: "none",
      onUpdate: applyFlight,
      scrollTrigger: {
        trigger: section, start: "top bottom", end: "top top", scrub: true, invalidateOnRefresh: true,
        onRefresh: () => { rowH = ceilingRows.firstElementChild.offsetHeight; },
      },
    });

    // All slides start hidden
    slides.forEach((s) => {
      gsap.set(s.querySelector(".tunnel-left"), { xPercent: -160, opacity: 0 });
      gsap.set(s.querySelector(".tunnel-right"), { xPercent: 160, opacity: 0 });
      gsap.set(s.querySelector(".tunnel-sub"), { opacity: 0, y: 30 });
    });

    const tl = gsap.timeline({
      defaults: { ease: "none" },
      scrollTrigger: {
        trigger: section,
        start: "top top",
        end: () => "+=" + (window.innerHeight * scrollPerSlide() * n) / 100,
        scrub: isMobile() ? true : 0.4, // phones: follow the finger directly (smoothing felt laggy)
        pin: true,
        anticipatePin: 1,
        invalidateOnRefresh: true,
      },
    });

    // Fly-through for the whole pinned duration (1 time unit per slide)
    tl.fromTo(flight, { dist: () => pre() }, {
      dist: () => pre() + travel(), duration: n, immediateRender: false, onUpdate: applyFlight,
    }, 0)
      .fromTo(fog, { opacity: 0.6 }, { opacity: 1, duration: 0.5 }, 0);

    slides.forEach((slide, i) => {
      const t = i; // each slide gets 1 time unit: in (0.3) → hold (0.4) → out (0.3)
      const left = slide.querySelector(".tunnel-left");
      const right = slide.querySelector(".tunnel-right");
      const sub = slide.querySelector(".tunnel-sub");
      const title = slide.querySelector(".tunnel-title");

      tl.to(left, { xPercent: 0, opacity: 1, duration: 0.3, ease: "power2.out" }, t)
        .to(right, { xPercent: 0, opacity: 1, duration: 0.3, ease: "power2.out" }, t)
        .to(sub, { opacity: 1, y: 0, duration: 0.2, ease: "power1.out" }, t + 0.2)
        .fromTo(title, { scale: 1 }, { scale: 1.08, duration: 0.4, immediateRender: false }, t + 0.3);

      // every slide except the last flies past the camera
      if (i < n - 1) {
        tl.to(slide, { scale: 2.4, opacity: 0, duration: 0.3, ease: "power2.in" }, t + 0.7);
      }
    });

    // Projects/testimonials load later and change page height
    window.addEventListener("load", () => ScrollTrigger.refresh());
    // (main.js also calls initTunnel again after projects render → refresh)
  };
})();
