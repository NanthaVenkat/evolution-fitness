/**
 * Theme Interactive Sliders & Switchers JS
 */
document.addEventListener("DOMContentLoaded", () => {
  // 1. Before/After Image Sliders
  const sliders = document.querySelectorAll(".before-after-slider");
  sliders.forEach((slider) => {
    const beforeImgWrap = slider.querySelector(".before-image-wrap");
    const handle = slider.querySelector(".slider-handle");

    const moveSlider = (clientX) => {
      const rect = slider.getBoundingClientRect();
      // Calculate percentage position
      let pct = ((clientX - rect.left) / rect.width) * 100;
      // Bound percentage
      pct = Math.max(5, Math.min(95, pct));

      if (beforeImgWrap) {
        beforeImgWrap.style.width = `${pct}%`;
      }
      if (handle) {
        handle.style.left = `${pct}%`;
      }
    };

    // Desktop Events
    slider.addEventListener("mousemove", (e) => {
      moveSlider(e.clientX);
    });

    // Touch Devices Events
    slider.addEventListener(
      "touchmove",
      (e) => {
        if (e.touches && e.touches[0]) {
          moveSlider(e.touches[0].clientX);
        }
      },
      { passive: true },
    );
  });

  // 2. Trainers Section Switcher
  const trainerThumbs = document.querySelectorAll(".trainer-thumb");
  const trainerImages = document.querySelectorAll(".trainer-image-card");
  const trainerDetails = document.querySelectorAll(".trainer-details-card");
  const prevTrainerBtn = document.getElementById("trainer-prev-btn");
  const nextTrainerBtn = document.getElementById("trainer-next-btn");

  if (trainerThumbs.length > 0) {
    let currentTrainerIdx = 0;

    const selectTrainer = (index) => {
      // Normalize index
      currentTrainerIdx = (index + trainerThumbs.length) % trainerThumbs.length;

      // Update thumbnails classes
      trainerThumbs.forEach((thumb, i) => {
        if (i === currentTrainerIdx) {
          thumb.classList.add("border-primary", "scale-105");
          thumb.classList.remove("border-border", "opacity-50");
        } else {
          thumb.classList.remove("border-primary", "scale-105");
          thumb.classList.add("border-border", "opacity-50");
        }
      });

      // Update main details cards
      trainerDetails.forEach((card, i) => {
        if (i === currentTrainerIdx) {
          card.classList.remove("hidden");
        } else {
          card.classList.add("hidden");
        }
      });

      // Update main images
      trainerImages.forEach((img, i) => {
        if (i === currentTrainerIdx) {
          img.classList.remove("hidden");
        } else {
          img.classList.add("hidden");
        }
      });
    };

    // Click on thumbnails
    trainerThumbs.forEach((thumb, index) => {
      thumb.addEventListener("click", () => {
        selectTrainer(index);
      });
    });

    // Navigation Arrows
    if (prevTrainerBtn) {
      prevTrainerBtn.addEventListener("click", () => {
        selectTrainer(currentTrainerIdx - 1);
      });
    }
    if (nextTrainerBtn) {
      nextTrainerBtn.addEventListener("click", () => {
        selectTrainer(currentTrainerIdx + 1);
      });
    }

    // Initialize first trainer
    selectTrainer(0);
  }

  // 3. Google Reviews Slider
  const reviewCards = document.querySelectorAll(".review-slide-card");
  const reviewDots = document.querySelectorAll(".review-dot-indicator");
  const prevReviewBtn = document.getElementById("reviews-prev-btn");
  const nextReviewBtn = document.getElementById("reviews-next-btn");

  if (reviewCards.length > 0) {
    let currentReviewIdx = 0;

    const showReviews = (index) => {
      currentReviewIdx = (index + reviewCards.length) % reviewCards.length;

      // Hide all reviews
      reviewCards.forEach((card) => {
        card.classList.add("hidden");
      });

      // Show 3 reviews in loop (desktop/tablet) or 1 on mobile?
      // Actually, showing 3 consecutive reviews modularly matching the React code:
      for (let i = 0; i < 3; i++) {
        const targetIdx = (currentReviewIdx + i) % reviewCards.length;
        const card = reviewCards[targetIdx];
        if (card) {
          card.classList.remove("hidden");
          // Reset stagger delay in JS to match current transition
          card.style.transitionDelay = `${i * 100}ms`;
        }
      }

      // Update active dot indicator
      reviewDots.forEach((dot, i) => {
        if (i === currentReviewIdx) {
          dot.classList.add("w-6", "bg-primary");
          dot.classList.remove("w-1.5", "bg-border");
        } else {
          dot.classList.remove("w-6", "bg-primary");
          dot.classList.add("w-1.5", "bg-border");
        }
      });
    };

    if (prevReviewBtn) {
      prevReviewBtn.addEventListener("click", () => {
        showReviews(currentReviewIdx - 1);
      });
    }
    if (nextReviewBtn) {
      nextReviewBtn.addEventListener("click", () => {
        showReviews(currentReviewIdx + 1);
      });
    }

    reviewDots.forEach((dot, idx) => {
      dot.addEventListener("click", () => {
        showReviews(idx);
      });
    });

    // Initialize first set
    showReviews(0);
  }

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

  new Swiper('.evolution-swiper-hero', {
    loop: true,
    slidesPerView: 1,
    grapCursor: true,
    pagination: {
        el: ".evolution-swiper-hero .swiper-pagination",
        clickable: true
    },
    navigation: {
        nextEl: ".evolution-swiper-hero .swiper-button-next",
        prevEl: ".evolution-swiper-hero .swiper-button-prev"
    }
  });
});
