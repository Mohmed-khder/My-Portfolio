// ================= 3D text tunnel (GSAP + ScrollTrigger) =================
// Ceiling & floor are two CSS planes rotated 90deg inside a perspective stage.
// Scrolling moves the word rows toward the viewer (fly-through effect) while
// a sequence of headlines (.tunnel-slide) flies in from the sides, then past the camera.
(function () {
  const SCROLL_PER_SLIDE = 110; // % of screen height of scrolling per headline → more slides = longer scroll
  const PRE_ROWS = 2;           // rows the tunnel drifts before it gets pinned
  // Rows travelled per headline. Phones use fewer so the moving text layer stays small:
  // mobile GPUs (esp. Facebook/Instagram in-app browsers) can't draw layers taller than ~4096px
  // and just cut them off — that's what broke the tunnel on phones.
  const rowsPerSlide = () => (window.innerWidth <= 768 ? 2 : 4);

  function buildRows(slideCount) {
    document.querySelectorAll(".tunnel-rows").forEach((wrap) => {
      if (wrap.childElementCount) return;
      const word = wrap.dataset.word || "";
      const addRow = () => {
        const row = document.createElement("div");
        row.className = "tunnel-row";
        row.textContent = `${word} ${word} ${word}`;
        wrap.appendChild(row);
        return row;
      };
      // measure one row, then create only as many rows as the animation really needs
      const rowH = addRow().offsetHeight || 200;
      const planeDepth = wrap.parentElement.offsetHeight || 2600;
      const total = Math.ceil(planeDepth / rowH) + PRE_ROWS + rowsPerSlide() * slideCount + 4;
      for (let i = 1; i < total; i++) addRow();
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
    buildRows(section.querySelectorAll(".tunnel-slide").length);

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

    const rowH = () => ceilingRows.firstElementChild.offsetHeight;
    // rows per slide is fixed at load time (it decided how many rows were built)
    const perSlide = rowsPerSlide();
    const pre = () => rowH() * PRE_ROWS;              // drift before pinning
    const travel = () => rowH() * (perSlide * n);     // drift while pinned (scales with number of slides)

    // Rows drift before the section is pinned, so it already feels alive.
    // Ceiling moves up (-y), floor moves down (+y) = both come toward the viewer.
    const preTrigger = { trigger: section, start: "top bottom", end: "top top", scrub: true, invalidateOnRefresh: true };
    gsap.fromTo(ceilingRows, { y: 0 }, { y: () => -pre(), ease: "none", scrollTrigger: preTrigger });
    gsap.fromTo(floorRows, { y: 0 }, { y: () => pre(), ease: "none", scrollTrigger: { ...preTrigger } });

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
        end: () => "+=" + (window.innerHeight * SCROLL_PER_SLIDE * n) / 100,
        scrub: 0.4, // small smoothing; bigger = more "lag" behind the scroll
        pin: true,
        anticipatePin: 1,
        invalidateOnRefresh: true,
      },
    });

    // Fly-through for the whole pinned duration (1 time unit per slide)
    tl.fromTo(ceilingRows, { y: () => -pre() }, { y: () => -pre() - travel(), duration: n, immediateRender: false }, 0)
      .fromTo(floorRows, { y: () => pre() }, { y: () => pre() + travel(), duration: n, immediateRender: false }, 0)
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
