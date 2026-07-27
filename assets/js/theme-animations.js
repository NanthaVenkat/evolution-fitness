/**
 * Theme GSAP Animations JS
 */
document.addEventListener('DOMContentLoaded', () => {
    // Register GSAP plugins
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        initHeroTimeline();
        initParallaxEffects();
        initScrollReveals();
        initStatsCounters();
    }
});

/**
 * 1. Hero Load Timeline
 */
function initHeroTimeline() {
    const heroTl = gsap.timeline({
        defaults: { ease: 'power3.out', duration: 0.8 }
    });

    // Animate Nav elements
    heroTl.from('#main-nav', {
        y: -100,
        opacity: 0,
        duration: 1.2
    });

    // Animate Left column contents
    heroTl.from('.hero-badge-tag', {
        y: 30,
        opacity: 0
    }, '-=0.8');

    heroTl.from('.hero-headline', {
        y: 40,
        opacity: 0,
        duration: 1.0
    }, '-=0.6');

    heroTl.from('.hero-subheadline', {
        y: 20,
        opacity: 0
    }, '-=0.8');

    heroTl.from('.hero-cta-btns', {
        y: 20,
        opacity: 0
    }, '-=0.7');

    heroTl.from('.hero-trust-indicators', {
        scale: 0.95,
        opacity: 0
    }, '-=0.7');

    // Animate Right lead-gen form
    heroTl.from('#hero-form', {
        x: 60,
        opacity: 0,
        duration: 1.0,
        clearProps: 'transform,opacity'
    }, '-=0.9');
}

/**
 * 2. Background Parallax Scrolling
 */
function initParallaxEffects() {
    // Hero background image parallax
    const bgImg = document.querySelector('.hero-bg-img img');
    if (bgImg) {
        gsap.to(bgImg, {
            yPercent: 12,
            ease: 'none',
            scrollTrigger: {
                trigger: '#home',
                start: 'top top',
                end: 'bottom top',
                scrub: true
            }
        });
    }

    // Accent blobs subtle parallax movement
    const blobs = document.querySelectorAll('.blob-accent');
    blobs.forEach((blob) => {
        gsap.to(blob, {
            yPercent: -15,
            ease: 'none',
            scrollTrigger: {
                trigger: blob.parentElement,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true
            }
        });
    });
}

/**
 * 3. Scroll Triggered Class Reveals (For responsive staggered entries)
 */
function initScrollReveals() {
    const revealElements = gsap.utils.toArray('.reveal, .reveal-left, .reveal-right');
    
    revealElements.forEach((el) => {
        ScrollTrigger.create({
            trigger: el,
            start: 'top 88%',
            onEnter: () => {
                el.classList.add('visible');
            },
            once: true // Trigger entrance animation only once
        });
    });
}

/**
 * 4. GSAP Stats Count-Up Counters
 */
function initStatsCounters() {
    const statNumbers = document.querySelectorAll('.stat-count-num');
    
    statNumbers.forEach((el) => {
        const targetVal = parseFloat(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';
        const isDecimal = el.getAttribute('data-decimal') === 'true';

        const countObj = { value: 0 };

        gsap.to(countObj, {
            value: targetVal,
            duration: 2.0,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 92%',
                toggleActions: 'play none none none'
            },
            onUpdate: () => {
                if (isDecimal) {
                    el.textContent = countObj.value.toFixed(1) + suffix;
                } else {
                    el.textContent = Math.floor(countObj.value).toLocaleString() + suffix;
                }
            }
        });
    });
}
