/**
 * Theme Main Javascript Core
 */
document.addEventListener("DOMContentLoaded", () => {
  // 1. Sticky Nav Scroll transition
  const nav = document.getElementById("main-nav");
  if (nav) {
    const handleScroll = () => {
      if (window.scrollY > 60) {
        nav.classList.add("glass-nav", "py-3", "border-b");
        nav.classList.remove("py-5");
        nav.style.backgroundColor = "";
      } else {
        nav.classList.remove("glass-nav", "py-3", "border-b");
        nav.classList.add("py-5");
        nav.style.backgroundColor = "transparent";
      }
    };
    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll(); // Initial check
  }

  // 2. Mobile Menu Toggle
  const menuBtn = document.getElementById("mobile-menu-btn");
  const menuOverlay = document.getElementById("mobile-menu-overlay");
  if (menuBtn && menuOverlay) {
    const spans = menuBtn.querySelectorAll("span");
    const links = menuOverlay.querySelectorAll("a");

    const toggleMenu = (forceClose = false) => {
      const isOpen = forceClose
        ? true
        : menuOverlay.classList.contains("opacity-100");
      if (isOpen) {
        // Close
        menuOverlay.classList.remove("opacity-100", "pointer-events-auto");
        menuOverlay.classList.add("opacity-0", "pointer-events-none");
        document.body.style.overflow = "";
        if (spans.length >= 3) {
          spans[0].classList.remove("rotate-45", "translate-y-2");
          spans[1].classList.remove("opacity-0");
          spans[2].classList.remove("-rotate-45", "-translate-y-2");
        }
      } else {
        // Open
        menuOverlay.classList.add("opacity-100", "pointer-events-auto");
        menuOverlay.classList.remove("opacity-0", "pointer-events-none");
        document.body.style.overflow = "hidden";
        if (spans.length >= 3) {
          spans[0].classList.add("rotate-45", "translate-y-2");
          spans[1].classList.add("opacity-0");
          spans[2].classList.add("-rotate-45", "-translate-y-2");
        }
      }
    };

    menuBtn.addEventListener("click", () => toggleMenu());
    links.forEach((link) => {
      link.addEventListener("click", () => toggleMenu(true));
    });
  }

  // 3. Floating Mobile CTA bar trigger
  const mobileCtaBar = document.getElementById("mobile-cta-bar");
  if (mobileCtaBar) {
    const handleCtaScroll = () => {
      if (window.scrollY > 300) {
        mobileCtaBar.classList.remove("translate-y-full");
        mobileCtaBar.classList.add("translate-y-0");
      } else {
        mobileCtaBar.classList.remove("translate-y-0");
        mobileCtaBar.classList.add("translate-y-full");
      }
    };
    window.addEventListener("scroll", handleCtaScroll, { passive: true });
    handleCtaScroll(); // Initial check
  }

  // 4. Video Placeholder Click Handler
  const videoTrigger = document.getElementById("video-placeholder-trigger");
  const videoPlayerWrap = document.getElementById("video-player-wrap");
  if (videoTrigger && videoPlayerWrap) {
    videoTrigger.addEventListener("click", () => {
      // Replace trigger elements with a standard embed or simulated player
      videoPlayerWrap.innerHTML = `
                <div class="absolute inset-0 flex items-center justify-center bg-black/95">
                    <iframe 
                        width="100%" 
                        height="100%" 
                        src="https://www.youtube.com/embed/LotY3M4ejI4?si=yGTClh940Beg8Zne" 
                        title="Gym Walkthrough" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen 
                        class="w-full h-full object-cover">
                    </iframe>
                </div>
            `;
    });
  }
});

function toggleAccordion(index) {
  const content = document.getElementById(`content-${index}`);
  const icon = document.getElementById(`icon-${index}`);

  // SVG for Down icon
  const downSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#fff" class="w-4 h-4">
        <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
      </svg>
    `;

  // SVG for Up icon
  const upSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#fff" class="w-4 h-4">
        <path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
      </svg>
    `;

  // Toggle the content's max-height for smooth opening and closing
  if (content.style.maxHeight && content.style.maxHeight !== "0px") {
    content.style.maxHeight = "0";
    icon.innerHTML = upSVG;
  } else {
    content.style.maxHeight = content.scrollHeight + "px";
    icon.innerHTML = downSVG;
  }
}

document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".evolution-swiper", {
    loop: true,
    spaceBetween: 24,
    slidesPerView: 1,
    grabCursor: true,
    pagination: {
      el: ".evolution-swiper .swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".evolution-swiper .swiper-button-next",
      prevEl: ".evolution-swiper .swiper-button-prev",
    },
    breakpoints: {
      640: {
        slidesPerView: 2,
      },
      1024: {
        slidesPerView: 3,
      },
    },
  });
});
