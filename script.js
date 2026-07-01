const revealElements = document.querySelectorAll(".reveal");
const counters = document.querySelectorAll(".count");
const navLinks = document.querySelectorAll(".nav a");
const header = document.querySelector(".site-header");
const clients = document.querySelector(".clients");
const selectedWork = document.querySelector(".selected");
const caseCollage = document.querySelector(".case-collage");
const cursorRing = document.querySelector(".cursor-ring");
const testimonialRow = document.querySelector(".testimonial-row");
const featureCanvas = document.querySelector(".feature-motion");
const introPhoto = document.querySelector(".intro-photo");
const clientTitle = document.querySelector("#client-title");
const printCvButton = document.querySelector(".cv-print-button");
let ticking = false;

const pageLinks = document.querySelectorAll(".page-link");

document.addEventListener("dragstart", (event) => {
  if (event.target instanceof HTMLImageElement) {
    event.preventDefault();
  }
});

const updateHeader = () => {
  if (header) {
    header.classList.toggle("is-scrolled", window.scrollY > 24);
  }

  if (introPhoto) {
    const progress = Math.min(window.scrollY / window.innerHeight, 1);
    introPhoto.style.setProperty("--intro-scroll-progress", progress.toFixed(3));
  }

  ticking = false;
};

window.addEventListener(
  "scroll",
  () => {
    if (!ticking) {
      requestAnimationFrame(updateHeader);
      ticking = true;
    }
  },
  { passive: true }
);

updateHeader();

if (cursorRing && window.matchMedia("(pointer: fine)").matches) {
  const cursorAreas = [
    { container: clients, items: ".client-grid a" },
    { container: selectedWork, items: ".work-row" },
    { container: caseCollage, items: ".case-tile" },
    { container: testimonialRow, items: ".testimonial-card", directional: true, scrollable: true },
  ].filter(({ container }) => container);
  const pointer = { x: -200, y: -200 };
  const cursor = { x: -200, y: -200 };
  let cursorFrame = 0;

  const renderCursor = () => {
    cursor.x += (pointer.x - cursor.x) * 0.22;
    cursor.y += (pointer.y - cursor.y) * 0.22;
    cursorRing.style.left = `${cursor.x}px`;
    cursorRing.style.top = `${cursor.y}px`;
    cursorFrame = requestAnimationFrame(renderCursor);
  };

  const moveCursor = (event) => {
    pointer.x = event.clientX;
    pointer.y = event.clientY;
  };

  cursorAreas.forEach(({ container, items, directional, scrollable }) => {
    container.addEventListener("pointerenter", (event) => {
      moveCursor(event);
      cursor.x = event.clientX;
      cursor.y = event.clientY;
      cursorRing.style.left = `${cursor.x}px`;
      cursorRing.style.top = `${cursor.y}px`;
      container.classList.add("cursor-active");
      cursorRing.classList.add("is-active");
      cursorRing.classList.toggle("is-left", false);
      cancelAnimationFrame(cursorFrame);
      renderCursor();
    });

    container.addEventListener("pointerleave", () => {
      container.classList.remove("cursor-active");
      cursorRing.classList.remove("is-active", "is-hovering", "is-left");
      cancelAnimationFrame(cursorFrame);
    });

    container.addEventListener(
      "pointermove",
      (event) => {
        moveCursor(event);

        if (directional && items) {
          const activeItem = event.target.closest(items);

          if (activeItem) {
            const rect = activeItem.getBoundingClientRect();
            cursorRing.classList.toggle("is-left", event.clientX < rect.left + rect.width / 2);
          }
        }
      },
      { passive: true }
    );

    if (scrollable && items) {
      container.addEventListener("click", (event) => {
        const activeItem = event.target.closest(items);
        if (!activeItem) return;

        const rect = activeItem.getBoundingClientRect();
        const direction = event.clientX < rect.left + rect.width / 2 ? -1 : 1;
        const gap = 28;

        container.scrollBy({
          left: direction * (activeItem.getBoundingClientRect().width + gap),
          behavior: "smooth",
        });
      });
    }

    const hoverItems = items ? container.querySelectorAll(items) : [container];

    hoverItems.forEach((item) => {
      item.addEventListener("pointerenter", () => {
        cursorRing.classList.add("is-hovering");
      });

      item.addEventListener("pointerleave", () => {
        cursorRing.classList.remove("is-hovering");
      });
    });
  });
}

const clientContent = {
  visionforge: {
    title: "VisionForge",
    year: "2026",
    summary: "An AI-powered visual campaign for a modern creator brand, built across identity, social graphics, motion assets, edited reels, and generated campaign visuals.",
    scope: "brand identity, AI design, social media design, motion graphics, video editing",
    ticker: ["AI design", "brand identity", "campaign visuals", "social graphics", "motion assets"],
  },
  framelab: {
    title: "FrameLab",
    year: "2026",
    summary: "A social-first editing system for reels, short-form videos, motion captions, transitions, and content templates designed for faster publishing.",
    scope: "video editing, motion graphics, content templates, social media design",
    ticker: ["reels editing", "motion graphics", "short-form video", "social content", "editing rhythm"],
  },
  "orbit-studio": {
    title: "Orbit Studio",
    year: "2025",
    summary: "A visual identity for a creative production brand, including logo direction, graphic language, motion cues, and digital presentation assets.",
    scope: "brand design, visual identity, graphic design, motion direction",
    ticker: ["visual identity", "brand system", "graphics", "motion direction", "creator brand"],
  },
  pixelhaus: {
    title: "PixelHaus",
    year: "2025",
    summary: "A clean graphic design kit for a digital product launch, covering social posts, key visuals, ad creatives, and polished presentation layouts.",
    scope: "graphic design, launch creatives, social media design, digital ads",
    ticker: ["launch graphics", "social media design", "key visuals", "digital ads", "product launch"],
  },
  motionmint: {
    title: "MotionMint",
    year: "2024",
    summary: "An animated content package for Instagram campaigns, built with motion posts, promo videos, animated typography, and branded transitions.",
    scope: "motion graphics, animated promos, typography animation, social campaign assets",
    ticker: ["animated promos", "brand motion", "Instagram campaign", "motion posts", "transitions"],
  },
  novagrid: {
    title: "NovaGrid",
    year: "2024",
    summary: "AI-assisted brand visuals for a startup launch, combining generated art direction, ad layouts, content templates, and campaign-ready exports.",
    scope: "AI design, brand visuals, digital ads, campaign direction, graphic design",
    ticker: ["AI visuals", "startup launch", "digital ads", "campaign direction", "design system"],
  },
  mediacraft: {
    title: "MediaCraft",
    year: "2024",
    summary: "A social media design direction for a content brand, including recurring layouts, thumbnails, content graphics, and video cover systems.",
    scope: "social media design, graphic design, thumbnails, content direction",
    ticker: ["social graphics", "thumbnail design", "content direction", "visual templates", "digital brand"],
  },
  brandnest: {
    title: "BrandNest",
    year: "2023",
    summary: "A premium brand refresh for a digital business, focused on sharper identity assets, cleaner presentation graphics, and consistent visual tone.",
    scope: "brand design, visual refresh, graphic design, presentation design",
    ticker: ["brand refresh", "visual identity", "presentation design", "premium graphics", "brand assets"],
  },
  creativebay: {
    title: "CreativeBay",
    year: "2023",
    summary: "A content direction system for a creator-led brand, covering edited videos, visual themes, AI moodboards, and social-ready assets.",
    scope: "content direction, video editing, AI moodboards, social media design",
    ticker: ["content direction", "video editing", "AI moodboards", "social assets", "creator visuals"],
  },
  designroom: {
    title: "DesignRoom",
    year: "2023",
    summary: "A clean design system for a digital studio, including brand graphics, reusable social layouts, campaign templates, and motion-ready assets.",
    scope: "graphic design, design system, brand templates, motion-ready assets",
    ticker: ["design system", "graphic design", "brand templates", "campaign layouts", "motion-ready assets"],
  },
};

const renderClientPage = () => {
  const title = clientTitle;
  if (!title) return;

  const params = new URLSearchParams(window.location.search);
  const slug = params.get("name") || "visionforge";
  const content = clientContent[slug] || clientContent.visionforge;
  const year = document.querySelector("#client-year");
  const summary = document.querySelector("#client-summary");
  const scope = document.querySelector("#client-scope");
  const ticker = document.querySelector("#client-ticker-track");

  document.title = `${content.title} - Sajjad`;
  title.textContent = content.title;
  if (year) year.textContent = content.year;
  if (summary) summary.textContent = content.summary;
  if (scope) scope.textContent = content.scope;
  if (ticker) {
    const words = [...content.ticker, ...content.ticker];
    ticker.innerHTML = words.map((word) => `<span>${word}</span><b>&middot;</b>`).join("");
  }

};

renderClientPage();

if (sessionStorage.getItem("pageTransition") === "active") {
  sessionStorage.removeItem("pageTransition");
  document.documentElement.classList.add("is-page-entering");
  document.body.classList.add("is-page-entering");

  window.setTimeout(() => {
    document.documentElement.classList.remove("is-page-entering");
    document.body.classList.remove("is-page-entering");
  }, 420);
}

pageLinks.forEach((link) => {
  link.addEventListener("click", (event) => {
    const href = link.getAttribute("href");
    const target = new URL(link.href, window.location.href);

    if (
      !href ||
      link.target ||
      event.metaKey ||
      event.ctrlKey ||
      event.shiftKey ||
      event.altKey ||
      target.origin !== window.location.origin ||
      target.pathname === window.location.pathname &&
        target.search === window.location.search &&
        target.hash
    ) {
      return;
    }

    event.preventDefault();
    document.documentElement.classList.add("is-transitioning");
    document.body.classList.add("is-transitioning");
    sessionStorage.setItem("pageTransition", "active");

    window.setTimeout(() => {
      window.location.href = href;
    }, 280);
  });
});

const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-visible");
        revealObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.15 }
);

revealElements.forEach((element) => revealObserver.observe(element));

const animateCounter = (counter) => {
  const target = Number(counter.dataset.target);
  const duration = 1200;
  const startTime = performance.now();

  const tick = (now) => {
    const progress = Math.min((now - startTime) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    counter.textContent = Math.round(target * eased);

    if (progress < 1) {
      requestAnimationFrame(tick);
    }
  };

  requestAnimationFrame(tick);
};

const counterObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.6 }
);

counters.forEach((counter) => counterObserver.observe(counter));

if (featureCanvas) {
  const context = featureCanvas.getContext("2d");
  const particles = [];
  let width = 0;
  let height = 0;
  let animationFrame = 0;

  const resizeFeatureCanvas = () => {
    const rect = featureCanvas.getBoundingClientRect();
    const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);

    width = rect.width;
    height = rect.height;
    featureCanvas.width = Math.floor(width * pixelRatio);
    featureCanvas.height = Math.floor(height * pixelRatio);
    context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

    particles.length = 0;
    const total = Math.max(34, Math.floor(width / 38));

    for (let index = 0; index < total; index += 1) {
      particles.push({
        x: Math.random() * width,
        y: Math.random() * height,
        radius: Math.random() * 1.8 + 0.7,
        vx: (Math.random() - 0.5) * 0.18,
        vy: (Math.random() - 0.5) * 0.18,
      });
    }
  };

  const drawFeatureCanvas = () => {
    context.clearRect(0, 0, width, height);
    context.fillStyle = "rgba(171, 196, 86, 0.42)";
    context.strokeStyle = "rgba(239, 242, 223, 0.075)";
    context.lineWidth = 1;

    particles.forEach((particle, index) => {
      particle.x += particle.vx;
      particle.y += particle.vy;

      if (particle.x < 0 || particle.x > width) particle.vx *= -1;
      if (particle.y < 0 || particle.y > height) particle.vy *= -1;

      context.beginPath();
      context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
      context.fill();

      for (let nextIndex = index + 1; nextIndex < particles.length; nextIndex += 1) {
        const next = particles[nextIndex];
        const distance = Math.hypot(particle.x - next.x, particle.y - next.y);

        if (distance < 150) {
          context.globalAlpha = 1 - distance / 150;
          context.beginPath();
          context.moveTo(particle.x, particle.y);
          context.lineTo(next.x, next.y);
          context.stroke();
          context.globalAlpha = 1;
        }
      }
    });

    animationFrame = requestAnimationFrame(drawFeatureCanvas);
  };

  resizeFeatureCanvas();
  drawFeatureCanvas();
  window.addEventListener("resize", resizeFeatureCanvas);
  window.addEventListener("beforeunload", () => cancelAnimationFrame(animationFrame));
}

if (printCvButton) {
  printCvButton.addEventListener("click", () => {
    window.print();
  });
}
