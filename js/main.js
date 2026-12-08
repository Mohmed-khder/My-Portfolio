// filter projects - now initialized after fetch
let mixer;

function initMixitUp() {
  mixer = mixitup(".mix-container");

  document.querySelectorAll(".filter-btn").forEach((button) => {
    button.addEventListener("click", function () {
      const activeButton = document.querySelector(".filter-btn.active");
      if (activeButton) activeButton.classList.remove("active");
      this.classList.add("active");
    });
  });
}

//change active buttons
document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".filter-btn");

  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      buttons.forEach((btn) => {
        btn.classList.remove("bg-gray-950", "text-white", "border-gray-950", "active");
        btn.classList.add(
          "bg-white",
          "text-gray-700",
          "border",
          "border-gray-200"
        );
      });

      this.classList.remove("bg-white", "text-gray-700", "border-gray-200");
      this.classList.add("bg-gray-950", "text-white", "border-gray-950", "active");
    });
  });
});

// up and down button
// Back-to-top button: appears after scrolling, ring shows how far down the page you are
(function () {
  const btn = document.getElementById("scrollTopBtn");
  if (!btn) return;
  const ring = btn.querySelector(".scroll-top__progress");
  const CIRCUMFERENCE = 150.8; // 2 * PI * 24 (matches the CSS)
  let ticking = false;

  function update() {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const progress = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
    ring.style.strokeDashoffset = CIRCUMFERENCE * (1 - progress);
    btn.classList.toggle("is-visible", window.scrollY > 400);
    ticking = false;
  }

  window.addEventListener("scroll", () => {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update); // at most once per frame
    }
  }, { passive: true });
  window.addEventListener("resize", update);

  btn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  update();
})();

// Smooth scrolling for in-page links (#home, #projects, ...).
// Done in JS because CSS "scroll-behavior: smooth" breaks GSAP ScrollTrigger pinning.
document.addEventListener("click", (e) => {
  const link = e.target.closest('a[href^="#"]');
  if (!link) return;
  const id = link.getAttribute("href");
  if (id.length < 2) return;
  const target = document.querySelector(id);
  if (!target) return;
  e.preventDefault();
  window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY, behavior: "smooth" });
  history.replaceState(null, "", id);
});

// notification message
setTimeout(function () {
  var notification = document.getElementById("Notification");
  if(notification) notification.classList.add("show");
}, 1000);

function closeNotification() {
  var notification = document.getElementById("Notification");
  if(notification) notification.classList.remove("show");
}

// ================= EmailJS (contact form) =================
// Fill these from https://dashboard.emailjs.com :
//   publicKey  → Account → General → Public Key
//   serviceId  → Email Services (e.g. your Gmail service)
//   templateId → Email Templates
// The public key is meant to be public — it's safe to keep it in this file.
const EMAILJS_CONFIG = {
  publicKey: "YOUR_PUBLIC_KEY",
  serviceId: "YOUR_SERVICE_ID",
  templateId: "YOUR_TEMPLATE_ID",
};
const MESSAGE_MAX = 1000;

document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactForm");
  if(!form) return;
  const nameInput = document.getElementById("name");
  const emailInput = document.getElementById("email");
  const messageInput = document.getElementById("message");
  const submitButton = document.getElementById("submitButton");
  const formStatus = document.getElementById("formStatus");
  const messageCount = document.getElementById("messageCount");

  messageInput.addEventListener("input", function () {
    const count = this.value.length;
    messageCount.textContent = count;
    if (count > MESSAGE_MAX) {
      this.value = this.value.substring(0, MESSAGE_MAX);
      messageCount.textContent = MESSAGE_MAX;
    }

    if (this.value.length < 10) {
      showError(this, "Message must be at least 10 characters long");
    } else if (this.value.length > MESSAGE_MAX) {
      showError(this, `Message must be less than ${MESSAGE_MAX} characters`);
    } else {
      hideError(this);
    }
  });

  function showError(element, message) {
    const errorSpan = document.getElementById(element.id + "Error");
    errorSpan.textContent = message;
    errorSpan.classList.remove("hidden");
    element.classList.add("border-red-500", "bg-red-50");
    element.classList.remove("border-[#ccc]");
  }

  // Function to hide error
  function hideError(element) {
    const errorSpan = document.getElementById(element.id + "Error");
    errorSpan.classList.add("hidden");
    element.classList.remove("border-red-500", "bg-red-50");
    element.classList.add("border-[#ccc]");
  }

  nameInput.addEventListener("input", function () {
    if (this.value.length < 2) {
      showError(this, "Name must be at least 2 characters long");
    } else if (this.value.length > 50) {
      showError(this, "Name must be less than 50 characters");
    } else {
      hideError(this);
    }
  });

  emailInput.addEventListener("input", function () {
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailPattern.test(this.value)) {
      showError(this, "Please enter a valid email address");
    } else {
      hideError(this);
    }
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    hideError(nameInput);
    hideError(emailInput);
    hideError(messageInput);

    let isValid = true;

    if (nameInput.value.length < 2 || nameInput.value.length > 50) {
      showError(nameInput, "Name must be between 2 and 50 characters");
      isValid = false;
    }

    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailPattern.test(emailInput.value)) {
      showError(emailInput, "Please enter a valid email address");
      isValid = false;
    }

    if (messageInput.value.length < 10 || messageInput.value.length > MESSAGE_MAX) {
      showError(messageInput, `Message must be between 10 and ${MESSAGE_MAX} characters`);
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    const showStatus = (ok, text) => {
      formStatus.classList.remove("hidden", "bg-red-100", "text-red-700", "bg-green-100", "text-green-700");
      formStatus.classList.add(ok ? "bg-green-100" : "bg-red-100", ok ? "text-green-700" : "text-red-700");
      formStatus.textContent = text;
      formStatus.scrollIntoView({ behavior: "smooth", block: "nearest" });
    };

    if (!window.emailjs || EMAILJS_CONFIG.publicKey.startsWith("YOUR_")) {
      showStatus(false, "Contact form is not configured yet. Please email me directly.");
      return;
    }

    const originalButtonHTML = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.textContent = "Sending...";

    // These names must match the {{variables}} used in your EmailJS template
    const templateParams = {
      from_name: nameInput.value.trim(),
      from_email: emailInput.value.trim(),
      reply_to: emailInput.value.trim(),
      message: messageInput.value.trim(),
    };

    emailjs
      .send(EMAILJS_CONFIG.serviceId, EMAILJS_CONFIG.templateId, templateParams, {
        publicKey: EMAILJS_CONFIG.publicKey,
      })
      .then(() => {
        showStatus(true, "Message sent successfully! I'll get back to you soon.");
        form.reset();
        messageCount.textContent = "0";
      })
      .catch((error) => {
        console.error("EmailJS error:", error);
        showStatus(false, "Error sending message. Please try again or email me directly.");
      })
      .finally(() => {
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonHTML;
      });
  });
});

window.addEventListener("load", async () => {
  // Fix loader: smooth transition without 2.5s delay
  const loader = document.getElementById("loading");
  const dataContainer = document.getElementById("data");
  
  setTimeout(() => {
    // Quick fade out
    if(loader) {
        loader.style.opacity = "0";
        loader.style.transition = "opacity 0.5s ease";
    }
    
    setTimeout(() => {
      if(loader) loader.style.display = "none";
      if(dataContainer) dataContainer.style.display = "block";
      // GSAP needs the page visible to measure positions
      if (window.initTunnel) window.initTunnel();
    }, 500);
  }, 2500);

  // Fetch projects & testimonials dynamically
  fetchAndRenderTestimonials();
  await fetchAndRenderProjects();
  // page height changed → let the GSAP tunnel re-measure its pin positions
  if (window.ScrollTrigger) ScrollTrigger.refresh();
});

// ================= Testimonials infinite slider =================
async function fetchAndRenderTestimonials() {
  const section = document.getElementById("testimonials");
  const track = document.getElementById("testimonialsTrack");
  if (!section || !track) return;

  let items = [];
  try {
    const res = await fetch("api/testimonials.php");
    if (!res.ok) throw new Error("API response not ok");
    items = await res.json();
  } catch (e) {
    // Static hosting fallback (e.g. Netlify, where PHP doesn't run)
    try {
      const res = await fetch("data/testimonials.json");
      items = await res.json();
    } catch (_) {
      items = [];
    }
  }

  items = (Array.isArray(items) ? items : []).filter((t) => t.isActive !== false && t.image);
  if (items.length === 0) return; // keep the section hidden when there's nothing to show

  // Repeat the list so one "copy" is always wider than the screen (no empty gap)
  const minPerCopy = 8;
  let copy = [];
  while (copy.length < minPerCopy) copy = copy.concat(items);

  const makeCard = (t, hidden) => {
    const card = document.createElement("div");
    card.className = "testimonial-card";
    if (hidden) card.setAttribute("aria-hidden", "true");
    const img = document.createElement("img");
    img.src = t.image;
    img.alt = t.clientName ? `Testimonial from ${t.clientName}` : "Client testimonial";
    card.appendChild(img);
    card.addEventListener("click", () => openTestimonialLightbox(t.image, img.alt));
    return card;
  };

  track.innerHTML = "";
  copy.forEach((t) => track.appendChild(makeCard(t, false)));
  copy.forEach((t) => track.appendChild(makeCard(t, true))); // 2nd copy for seamless loop

  // ~5 seconds per card keeps speed constant no matter how many images
  track.style.setProperty("--t-duration", `${copy.length * 5}s`);
  section.classList.remove("hidden");

  // Lightbox close handlers
  const lightbox = document.getElementById("testimonialLightbox");
  if (lightbox && !lightbox.dataset.bound) {
    lightbox.dataset.bound = "1";
    lightbox.addEventListener("click", (e) => {
      if (e.target === lightbox || e.target.closest(".testimonial-lightbox__close")) closeTestimonialLightbox();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeTestimonialLightbox();
    });
  }
}

function openTestimonialLightbox(src, alt) {
  const lightbox = document.getElementById("testimonialLightbox");
  if (!lightbox) return;
  const img = lightbox.querySelector("img");
  img.src = src;
  img.alt = alt || "";
  lightbox.classList.add("open");
  lightbox.setAttribute("aria-hidden", "false");
}

function closeTestimonialLightbox() {
  const lightbox = document.getElementById("testimonialLightbox");
  if (!lightbox) return;
  lightbox.classList.remove("open");
  lightbox.setAttribute("aria-hidden", "true");
}

// ================= Project image sliders =================
const projectGalleries = {}; // id -> { title, images }

// Hover a card → images auto-slide. Click → full gallery popup.
function initProjectSliders(container) {
  container.querySelectorAll(".project-media").forEach((media) => {
    const slides = media.querySelectorAll(".project-slide");
    const bars = media.querySelectorAll(".project-progress span");
    let index = 0;
    let timer = null;

    const show = (i) => {
      slides[index].classList.replace("opacity-100", "opacity-0");
      bars[index] && bars[index].classList.replace("bg-white", "bg-white/40");
      index = i;
      slides[index].classList.replace("opacity-0", "opacity-100");
      bars[index] && bars[index].classList.replace("bg-white/40", "bg-white");
    };

    if (slides.length > 1) {
      media.addEventListener("mouseenter", () => {
        clearInterval(timer);
        show((index + 1) % slides.length); // react immediately
        timer = setInterval(() => show((index + 1) % slides.length), 1400);
      });
      media.addEventListener("mouseleave", () => {
        clearInterval(timer);
        show(0); // back to the cover
      });
    }

    media.addEventListener("click", () => openProjectGallery(media.dataset.projectId, index));
  });
}

// ---------- Popup gallery ----------
let galleryState = { images: [], index: 0 };
let galleryEl = null;

function buildProjectGallery() {
  galleryEl = document.createElement("div");
  galleryEl.id = "projectGallery";
  galleryEl.className = "fixed inset-0 z-[200] hidden flex-col bg-gray-950/95 backdrop-blur-sm opacity-0 transition-opacity duration-300";
  galleryEl.setAttribute("role", "dialog");
  galleryEl.setAttribute("aria-modal", "true");
  galleryEl.innerHTML = `
    <div class="flex items-center justify-between gap-4 px-4 sm:px-8 py-4 text-white">
      <div class="min-w-0">
        <h3 class="pg-title truncate text-lg sm:text-2xl font-black"></h3>
        <p class="pg-counter text-xs font-bold uppercase tracking-widest text-white/60"></p>
      </div>
      <button class="pg-close w-11 h-11 shrink-0 rounded-full bg-white/10 hover:bg-assent-secondary flex items-center justify-center text-2xl transition-colors" aria-label="Close"><i class="ri-close-line"></i></button>
    </div>
    <div class="pg-stage relative flex-1 min-h-0 flex items-center justify-center px-4 sm:px-20">
      <img class="pg-image max-h-full max-w-full object-contain rounded-lg shadow-2xl transition-opacity duration-300" alt="">
      <button class="pg-prev absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-assent-secondary text-white text-3xl flex items-center justify-center transition-colors" aria-label="Previous image"><i class="ri-arrow-left-s-line"></i></button>
      <button class="pg-next absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-assent-secondary text-white text-3xl flex items-center justify-center transition-colors" aria-label="Next image"><i class="ri-arrow-right-s-line"></i></button>
    </div>
    <div class="pg-thumbs flex gap-2 overflow-x-auto px-4 sm:px-8 py-4 justify-start sm:justify-center"></div>
  `;
  document.body.appendChild(galleryEl);

  galleryEl.querySelector(".pg-close").addEventListener("click", closeProjectGallery);
  galleryEl.querySelector(".pg-prev").addEventListener("click", () => stepGallery(-1));
  galleryEl.querySelector(".pg-next").addEventListener("click", () => stepGallery(1));
  // click on the dark background (not the image/buttons) closes
  galleryEl.querySelector(".pg-stage").addEventListener("click", (e) => {
    if (e.target.classList.contains("pg-stage")) closeProjectGallery();
  });

  document.addEventListener("keydown", (e) => {
    if (galleryEl.classList.contains("hidden")) return;
    if (e.key === "Escape") closeProjectGallery();
    if (e.key === "ArrowRight") stepGallery(1);
    if (e.key === "ArrowLeft") stepGallery(-1);
  });

  // swipe on touch screens
  let startX = null;
  galleryEl.addEventListener("touchstart", (e) => (startX = e.touches[0].clientX), { passive: true });
  galleryEl.addEventListener("touchend", (e) => {
    if (startX === null) return;
    const dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 50) stepGallery(dx < 0 ? 1 : -1);
    startX = null;
  });
}

function renderGallery() {
  const { images, index } = galleryState;
  const img = galleryEl.querySelector(".pg-image");
  img.style.opacity = "0";
  setTimeout(() => {
    img.src = images[index];
    img.alt = `${galleryState.title} screenshot ${index + 1}`;
    img.onload = () => (img.style.opacity = "1");
    if (img.complete) img.style.opacity = "1";
  }, 120);

  galleryEl.querySelector(".pg-counter").textContent = `${index + 1} / ${images.length}`;
  const multi = images.length > 1;
  galleryEl.querySelector(".pg-prev").style.display = multi ? "" : "none";
  galleryEl.querySelector(".pg-next").style.display = multi ? "" : "none";

  const thumbs = galleryEl.querySelector(".pg-thumbs");
  thumbs.style.display = multi ? "" : "none";
  thumbs.querySelectorAll("button").forEach((b, i) => {
    const active = i === index;
    b.classList.toggle("ring-assent-secondary", active);
    b.classList.toggle("opacity-100", active);
    b.classList.toggle("ring-transparent", !active);
    b.classList.toggle("opacity-50", !active);
    if (active) b.scrollIntoView({ block: "nearest", inline: "center", behavior: "smooth" });
  });
}

function stepGallery(dir) {
  const n = galleryState.images.length;
  if (n < 2) return;
  galleryState.index = (galleryState.index + dir + n) % n;
  renderGallery();
}

function openProjectGallery(id, startIndex = 0) {
  const data = projectGalleries[id];
  if (!data || !data.images.length) return;
  if (!galleryEl) buildProjectGallery();

  galleryState = { images: data.images, index: startIndex, title: data.title };
  galleryEl.querySelector(".pg-title").textContent = data.title;

  const thumbs = galleryEl.querySelector(".pg-thumbs");
  thumbs.innerHTML = "";
  data.images.forEach((src, i) => {
    const b = document.createElement("button");
    b.className = "shrink-0 w-24 h-16 sm:w-28 sm:h-[72px] overflow-hidden rounded-md ring-2 ring-transparent opacity-50 hover:opacity-100 transition-all";
    b.innerHTML = `<img src="${src}" class="w-full h-full object-cover object-top" alt="">`;
    b.addEventListener("click", () => {
      galleryState.index = i;
      renderGallery();
    });
    thumbs.appendChild(b);
  });

  galleryEl.classList.remove("hidden");
  galleryEl.classList.add("flex");
  document.body.style.overflow = "hidden";
  requestAnimationFrame(() => galleryEl.classList.remove("opacity-0"));
  renderGallery();
}

function closeProjectGallery() {
  if (!galleryEl) return;
  galleryEl.classList.add("opacity-0");
  document.body.style.overflow = "";
  setTimeout(() => {
    galleryEl.classList.add("hidden");
    galleryEl.classList.remove("flex");
  }, 300);
}

async function fetchAndRenderProjects() {
  const container = document.querySelector('.mix-container .grid');
  if (!container) return;

  try {
    let allProjects;
    try {
        // Try to fetch from PHP API
        let res = await fetch('api/projects.php');
        if (!res.ok) throw new Error("API response not ok");
        // If hosted on Netlify, this will return the raw PHP text and throw a SyntaxError here
        allProjects = await res.json(); 
    } catch (apiError) {
        console.warn('PHP API unavailable or returned non-JSON. Falling back to static JSON.', apiError);
        // Fallback to static JSON
        let fallbackRes = await fetch('data/projects.json');
        allProjects = await fallbackRes.json();
    }
    
    const projects = allProjects.filter(p => p.isActive !== false);
    
    container.innerHTML = '';
    
    projects.forEach(p => {
      let techHTML = '';
      p.technologies.forEach((tech, index) => {
          const color = (p.techColors && p.techColors[index]) ? p.techColors[index] : '#333';
          const textColor = (tech.toLowerCase() === 'javascript' || tech.toLowerCase() === 'firebase') ? '#000' : '#fff';
          techHTML += `<li class="px-3 py-1 rounded-full font-bold text-[11px] shadow-sm ring-1 ring-black/5" style="background-color: ${color}; color: ${textColor};">${tech}</li>`;
      });

      const countryBadge = p.country && p.country !== '' ? `<img src="${p.country}" class="w-8 h-6 object-cover rounded-[2px] shadow-sm ring-1 ring-black/10" alt="Project country">` : '';
      const techCount = p.technologies.length;
      const hasIssue = p.hasIssue === true;
      const isInProgress = p.isInProgress === true;
      const isUnavailable = hasIssue || isInProgress;
      const projectStatusRibbon = hasIssue
        ? `<div class="absolute inset-x-0 bottom-0 z-20 bg-red-600 px-4 py-2 text-center text-xs font-black uppercase tracking-wider text-white shadow-lg"><i class="ri-error-warning-fill"></i> Current Issue</div>`
        : (isInProgress ? `<div class="absolute inset-x-0 bottom-0 z-20 bg-orange-500 px-4 py-2 text-center text-xs font-black uppercase tracking-wider text-white shadow-lg"><i class="ri-tools-fill"></i> Under Work</div>` : '');
      const projectStatusOverlay = hasIssue
        ? `<div class="absolute inset-0 z-10 flex items-center justify-center bg-gray-950/65 px-6 text-center backdrop-blur-[2px]">
            <div class="border border-white/20 bg-white/10 px-5 py-4 shadow-xl">
              <i class="ri-error-warning-fill block text-3xl text-red-300 mb-2"></i>
              <p class="text-sm font-black uppercase tracking-wider text-white">Temporarily Unavailable</p>
              <p class="mt-1 text-xs font-semibold text-red-100">This project has a current issue.</p>
            </div>
          </div>`
        : (isInProgress ? `<div class="absolute inset-0 z-10 flex items-center justify-center bg-gray-950/55 px-6 text-center backdrop-blur-[2px]">
            <div class="border border-white/20 bg-white/10 px-5 py-4 shadow-xl">
              <i class="ri-tools-fill block text-3xl text-orange-300 mb-2"></i>
              <p class="text-sm font-black uppercase tracking-wider text-white">Under Work</p>
              <p class="mt-1 text-xs font-semibold text-orange-100">Preview is disabled for now.</p>
            </div>
          </div>` : '');
      const previewButton = p.previewLink
        ? (isUnavailable
            ? `<span aria-disabled="true" class="min-h-12 cursor-not-allowed bg-gray-200 px-4 py-3 text-center text-sm font-black text-gray-500 flex items-center justify-center gap-2 opacity-80"><i class="ri-lock-2-fill text-lg"></i> Preview Disabled</span>`
            : `<a href="${p.previewLink}" target="_blank" class="min-h-12 bg-gray-950 px-4 py-3 text-center text-sm font-black text-white transition-all duration-300 hover:bg-assent-secondary flex items-center justify-center gap-2"><i class="ri-eye-fill text-lg"></i> Live Preview</a>`)
        : '';
      const titleOffsetClass = isUnavailable ? 'bottom-12' : 'bottom-4';

      // Gallery images (older projects only have "image")
      const images = (Array.isArray(p.images) && p.images.length) ? p.images : (p.image ? [p.image] : []);
      projectGalleries[p.id] = { title: p.title, images };
      const slidesHTML = images.map((src, i) => `
                <img src="${src}" ${i > 0 ? 'loading="lazy"' : ''} class="project-slide absolute inset-0 h-full w-full object-cover object-top transition-[opacity,transform] duration-700 group-hover:scale-105 ${i === 0 ? 'opacity-100' : 'opacity-0'}" alt="${p.title} screenshot ${i + 1}">`).join('');
      const progressHTML = images.length > 1
        ? `<div class="project-progress pointer-events-none absolute inset-x-3 top-1.5 z-40 flex gap-1 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
             ${images.map((_, i) => `<span class="h-[3px] flex-1 rounded-full ${i === 0 ? 'bg-white' : 'bg-white/40'}"></span>`).join('')}
           </div>`
        : '';
      const photoBadge = images.length > 1
        ? `<span class="shrink-0 bg-white/95 px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-gray-950"><i class="ri-image-2-line"></i> ${images.length}</span>`
        : '';

      const cardHTML = `
        <article class="group flex h-full flex-col overflow-hidden bg-white border border-gray-200 shadow-sm hover:shadow-[0_22px_55px_rgba(15,23,42,0.12)] transition-all duration-500 hover:-translate-y-1 mix ${p.category}">
            <div class="project-media relative aspect-[16/10] overflow-hidden bg-gray-100 cursor-zoom-in" data-project-id="${p.id}" title="Click to view all images">
                ${slidesHTML}
                ${progressHTML}
                <div class="absolute inset-x-0 top-0 z-30 flex items-start justify-between gap-3 p-4">
                    ${p.isFeatured ? `<span class="inline-flex items-center gap-1.5 bg-white/95 px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-gray-950 shadow-sm"><i class="ri-star-fill text-yellow-500"></i> Featured</span>` : `<span class="inline-flex items-center bg-white/90 px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-gray-700 shadow-sm">Project</span>`}
                    ${countryBadge}
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-gray-950/10 to-transparent opacity-80"></div>
                ${projectStatusOverlay}
                <div class="absolute ${titleOffsetClass} left-4 right-4 z-20 flex items-end justify-between gap-3">
                    <h3 class="text-xl sm:text-2xl font-black leading-tight text-white drop-shadow-md">${p.title}</h3>
                    <div class="flex shrink-0 gap-1.5">
                        ${photoBadge}
                        <span class="shrink-0 bg-white/95 px-3 py-1.5 text-[11px] font-black uppercase tracking-wider text-gray-950">${techCount} Tech</span>
                    </div>
                </div>
                <div class="z-30">
                    ${projectStatusRibbon}
                </div>
            </div>
            
            <div class="flex flex-1 flex-col p-5 sm:p-6">
                <div class="mb-5 flex items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-assent-secondary">Case Study</p>
                        <p class="mt-1 text-sm font-semibold text-gray-500">Frontend implementation</p>
                    </div>
                    <i class="ri-arrow-right-up-line text-2xl text-gray-300 transition-colors duration-300 group-hover:text-assent-secondary"></i>
                </div>

                <ul class="flex flex-wrap mb-6 gap-2">
                    ${techHTML}
                </ul>
                
                <div class="mt-auto grid ${p.githubLink && p.previewLink ? 'grid-cols-2' : 'grid-cols-1'} gap-3">
                    ${p.githubLink ? `<a href="${p.githubLink}" target="_blank" class="min-h-12 border border-gray-200 bg-white px-4 py-3 text-center text-sm font-black text-gray-900 transition-all duration-300 hover:border-gray-950 hover:bg-gray-950 hover:text-white flex items-center justify-center gap-2"><i class="ri-github-fill text-lg"></i> Github</a>` : ''}
                    ${previewButton}
                </div>
            </div>
        </article>
      `;
      container.innerHTML += cardHTML;
    });

    initProjectSliders(container);
    initMixitUp();

  } catch (err) {
    console.error('Error fetching projects:', err);
    container.innerHTML = '<p class="text-center w-full col-span-full text-red-500 font-bold">Failed to load projects.</p>';
  }
}

// Floating Island Navbar & Mobile Menu
document.addEventListener("DOMContentLoaded", function () {
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mobileMenu = document.getElementById("mobileMenu");
  const menuIcon = document.getElementById("menuIcon");
  const mobileLinks = document.querySelectorAll(".mobile-link");
  const navbarPill = document.getElementById("navbarPill");
  const navLinks = document.querySelectorAll(".nav-link");

  // Mobile menu open / close helper
  function closeMobileMenu() {
    if (!mobileMenu) return;
    mobileMenu.classList.add("opacity-0", "invisible", "scale-95");
    mobileMenu.classList.remove("opacity-100", "visible", "scale-100");
    if (menuIcon) {
      menuIcon.classList.remove("ri-close-line");
      menuIcon.classList.add("ri-menu-4-line");
    }
  }

  function openMobileMenu() {
    if (!mobileMenu) return;
    mobileMenu.classList.remove("opacity-0", "invisible", "scale-95");
    mobileMenu.classList.add("opacity-100", "visible", "scale-100");
    if (menuIcon) {
      menuIcon.classList.remove("ri-menu-4-line");
      menuIcon.classList.add("ri-close-line");
    }
  }

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      const isOpen = !mobileMenu.classList.contains("opacity-0");
      if (isOpen) {
        closeMobileMenu();
      } else {
        openMobileMenu();
      }
    });

    // Close menu when clicking a link
    mobileLinks.forEach((link) => {
      link.addEventListener("click", () => {
        closeMobileMenu();
      });
    });

    // Close menu when clicking outside
    document.addEventListener("click", function (e) {
      if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
        closeMobileMenu();
      }
    });

    // Close menu on Escape key
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        closeMobileMenu();
      }
    });
  }

  // Scrollspy & Navbar Pill elevation on scroll
  const sections = document.querySelectorAll("section[id]");

  function handleNavbarScroll() {
    const scrollY = window.scrollY;

    // Navbar pill elevation
    if (navbarPill) {
      if (scrollY > 40) {
        navbarPill.classList.add("bg-white/95", "shadow-[0_12px_40px_rgba(0,0,0,0.1)]", "border-gray-200/80");
        navbarPill.classList.remove("bg-white/80", "shadow-[0_8px_30px_rgb(0,0,0,0.06)]", "border-white/80");
      } else {
        navbarPill.classList.remove("bg-white/95", "shadow-[0_12px_40px_rgba(0,0,0,0.1)]", "border-gray-200/80");
        navbarPill.classList.add("bg-white/80", "shadow-[0_8px_30px_rgb(0,0,0,0.06)]", "border-white/80");
      }
    }

    // Scrollspy section detection
    let currentSectionId = "";
    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 140;
      const sectionHeight = section.offsetHeight;
      if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
        currentSectionId = section.getAttribute("id");
      }
    });

    if (currentSectionId && navLinks.length > 0) {
      navLinks.forEach((link) => {
        const href = link.getAttribute("href");
        if (href === `#${currentSectionId}`) {
          link.classList.add("active-nav");
        } else {
          link.classList.remove("active-nav");
        }
      });
    }
  }

  window.addEventListener("scroll", handleNavbarScroll, { passive: true });
  handleNavbarScroll();
});
