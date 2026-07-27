<?php

/**
 * Template part for displaying the Hero Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<section id="home" class="relative min-h-screen flex items-center overflow-hidden" style="min-height: 850px;">

    <!-- Background Image with Parallax wrapper -->
    <div class="absolute inset-0 z-0 hero-bg-img">
        <img src="https://img.rocket.new/generatedImages/rocket_gen_img_146f5083a-1772147435432.png"
            alt="<?php esc_attr_e('Dark moody gym interior with heavy iron weights, dim industrial lighting, premium fitness equipment', 'evolution-fitness'); ?>"
            class="object-cover w-full h-full"
            loading="eager" />

        <!-- Scrim -->
        <div class="absolute inset-0 hero-scrim"></div>
        <!-- Accent glow blob -->
        <div class="absolute top-1/3 left-1/4 w-96 h-96 blob-accent opacity-40 pointer-events-none"></div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1200px] mx-auto px-6 pt-28 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Left Column: Copy & Actions -->
            <div class="flex flex-col gap-6">

                <!-- Location Tag -->
                <div class="hero-badge-tag inline-flex items-center gap-2 px-4 py-2 rounded-full border border-primary/30 bg-primary/5 w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse-glow"></span>
                    <span class="section-label text-primary" style="font-size: 0.65rem;">
                        <?php esc_html_e("Saibaba Colony's Premium Fitness Destination", "evolution-fitness"); ?>
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="hero-headline text-hero-xl font-800 text-foreground leading-[1.0] tracking-tight">
                    <?php esc_html_e('Transform Your', 'evolution-fitness'); ?>
                    <span class="text-primary accent-glow-text"><?php esc_html_e('Body.', 'evolution-fitness'); ?></span>
                    <br />
                    <?php esc_html_e('Transform Your', 'evolution-fitness'); ?>
                    <span class="relative">
                        <?php esc_html_e('Life.', 'evolution-fitness'); ?>
                        <svg class="absolute -bottom-2 left-0 w-full" height="6" viewBox="0 0 200 6" fill="none" preserveAspectRatio="none">
                            <path d="M0 5 Q100 0 200 5" stroke="var(--primary)" stroke-width="2" fill="none" opacity="0.6" />
                        </svg>
                    </span>
                </h1>

                <!-- Subheadline -->
                <p class="hero-subheadline text-lg text-[#888888] font-400 leading-relaxed max-w-lg">
                    <?php esc_html_e('Premium Gym, Personal Training, Yoga & Zumba Programs Designed For Real Results in Coimbatore.', 'evolution-fitness'); ?>
                </p>

                <!-- Action Button -->
                <!-- <div class="hero-cta-btns flex flex-wrap gap-3 mt-2">
                    <a href="#hero-form" class="btn-primary px-7 py-3.5 rounded-xl text-[15px] font-700 inline-flex items-center gap-2">
                        <`?php esc_html_e( 'Book Free Trial', 'evolution-fitness' ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                </div> -->

                <!-- Trust Metrics -->
                <div class="hero-trust-indicators flex flex-wrap items-center gap-6 mt-4 pt-6 border-t border-white/10">
                    <div class="flex items-center gap-2">
                        <div class="flex">
                            <?php for ($i = 1; $i <= 5; $i++) : ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--primary)" class="drop-shadow-sm">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            <?php endfor; ?>
                        </div>
                        <span class="text-sm font-600 text-foreground">4.9</span>
                        <span class="text-sm text-[#888888]"><?php esc_html_e('Google Rating', 'evolution-fitness'); ?></span>
                    </div>
                    <div class="h-4 w-px bg-white/15 hidden sm:block"></div>
                    <div class="flex items-center gap-2">
                        <span class="text-primary font-800 text-lg">5000+</span>
                        <span class="text-sm text-[#888888]"><?php esc_html_e('Members Trained', 'evolution-fitness'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Consultation Card -->
            <div>
                <div id="hero-form" class="glass-card rounded-2xl p-7 border border-white/10">
                    <div class="mb-6" id="form-header-wrap">
                        <span class="section-label block mb-2"><?php esc_html_e('Free Consultation', 'evolution-fitness'); ?></span>
                        <h2 class="text-2xl font-700 text-foreground leading-tight">
                            <?php esc_html_e('Start Your Fitness Journey Today', 'evolution-fitness'); ?>
                        </h2>
                        <p class="text-sm text-[#888888] mt-2">
                            <?php esc_html_e('Talk to our certified trainer — 100% free, no commitment.', 'evolution-fitness'); ?>
                        </p>
                    </div>

                    <?php echo do_shortcode('[wpforms id="67"]') ?>

                    <!-- <form id="consultation-form-el" class="flex flex-col gap-4">
                        <div>
                            <label for="lead-name" class="text-[12px] font-600 text-[#888888] uppercase tracking-wider block mb-1.5"><`?php esc_html_e('Your Name', 'evolution-fitness'); ?></label>
                            <input type="text" id="lead-name" name="name" required placeholder="<`?php esc_attr_e('Karthik Rajan', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm font-400" />
                        </div>
                        <div>
                            <label for="lead-phone" class="text-[12px] font-600 text-[#888888] uppercase tracking-wider block mb-1.5"><`?php esc_html_e('Phone Number', 'evolution-fitness'); ?></label>
                            <input type="tel" id="lead-phone" name="phone" required placeholder="<`?php esc_attr_e('+91 98765 43210', 'evolution-fitness'); ?>" class="input-field w-full px-4 py-3 rounded-xl text-sm font-400" />
                        </div>
                        <div>
                            <label for="lead-goal" class="text-[12px] font-600 text-[#888888] uppercase tracking-wider block mb-1.5"><`?php esc_html_e('Fitness Goal', 'evolution-fitness'); ?></label>
                            <select id="lead-goal" name="goal" required class="input-field w-full px-4 py-3 rounded-xl text-sm font-400 appearance-none cursor-pointer">
                                <option value="" disabled selected><`?php esc_html_e('Select your goal', 'evolution-fitness'); ?></option>
                                <option value="weight-loss"><`?php esc_html_e('Weight Loss', 'evolution-fitness'); ?></option>
                                <option value="muscle-gain"><`?php esc_html_e('Muscle Gain', 'evolution-fitness'); ?></option>
                                <option value="strength"><`?php esc_html_e('Strength Training', 'evolution-fitness'); ?></option>
                                <option value="yoga"><`?php esc_html_e('Yoga & Flexibility', 'evolution-fitness'); ?></option>
                                <option value="zumba"><`?php esc_html_e('Zumba & Dance Fitness', 'evolution-fitness'); ?></option>
                                <option value="general"><`?php esc_html_e('General Fitness', 'evolution-fitness'); ?></option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary w-full py-4 rounded-xl text-[15px] font-700 tracking-wide mt-2 flex items-center justify-center gap-2">
                            <?php esc_html_e('Get Free Consultation', 'evolution-fitness'); ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </button>
                    </form> -->
                    <p class="text-center text-[11px] text-[#888888]">
                        🔒 <?php esc_html_e("No spam. We'll call you within 2 hours.", "evolution-fitness"); ?>
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 z-10 animate-float">
        <span class="text-[10px] tracking-[0.3em] uppercase text-[#888888]"><?php esc_html_e('Scroll', 'evolution-fitness'); ?></span>
        <div class="w-px h-10 bg-gradient-to-b from-primary/60 to-transparent"></div>
    </div>
</section>