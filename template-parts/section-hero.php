<?php

/**
 * Template part for displaying the Hero Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Background Image Setup
$bg_image_field = get_field('hero_background_image');
$bg_image_url   = is_array($bg_image_field) ? $bg_image_field['url'] : $bg_image_field;
$bg_image_alt   = is_array($bg_image_field) && !empty($bg_image_field['alt']) 
    ? $bg_image_field['alt'] 
    : esc_attr__('Dark moody gym interior with heavy iron weights, dim industrial lighting, premium fitness equipment', 'evolution-fitness');

if (empty($bg_image_url)) {
    $bg_image_url = 'https://img.rocket.new/generatedImages/rocket_gen_img_146f5083a-1772147435432.png';
}

// Left Column Content
$badge_text     = get_field('hero_badge_text') ?: esc_html__("Saibaba Colony's Premium Fitness Destination", 'evolution-fitness');
$headline_line1 = get_field('hero_headline_line1') ?: esc_html__('Transform Your', 'evolution-fitness');
$headline_acc1  = get_field('hero_headline_accent1') ?: esc_html__('Body.', 'evolution-fitness');
$headline_line2 = get_field('hero_headline_line2') ?: esc_html__('Transform Your', 'evolution-fitness');
$headline_acc2  = get_field('hero_headline_accent2') ?: esc_html__('Life.', 'evolution-fitness');
$subheadline    = get_field('hero_subheadline') ?: esc_html__('Premium Gym, Personal Training, Yoga & Zumba Programs Designed For Real Results in Coimbatore.', 'evolution-fitness');

// Metrics
$rating_score   = get_field('hero_rating_score') ?: '4.9';
$rating_label   = get_field('hero_rating_label') ?: esc_html__('Google Rating', 'evolution-fitness');
$members_count  = get_field('hero_members_count') ?: '5000+';
$members_label  = get_field('hero_members_label') ?: esc_html__('Members Trained', 'evolution-fitness');

// Form Column Content
$form_badge     = get_field('hero_form_badge') ?: esc_html__('Free Consultation', 'evolution-fitness');
$form_title     = get_field('hero_form_title') ?: esc_html__('Start Your Fitness Journey Today', 'evolution-fitness');
$form_sub       = get_field('hero_form_subtitle') ?: esc_html__('Talk to our certified trainer — 100% free, no commitment.', 'evolution-fitness');
$form_shortcode = get_field('hero_form_shortcode') ?: '[wpforms id="67"]';
$form_note      = get_field('hero_form_privacy_note') ?: esc_html__("🔒 No spam. We'll call you within 2 hours.", 'evolution-fitness');
?>
<section id="home" class="relative min-h-screen flex items-center overflow-hidden" style="min-height: 850px;">

    <!-- Background Image with Parallax wrapper -->
    <div class="absolute inset-0 z-0 hero-bg-img">
        <img src="<?php echo esc_url($bg_image_url); ?>"
            alt="<?php echo esc_attr($bg_image_alt); ?>"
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
                <?php if ($badge_text): ?>
                    <div class="hero-badge-tag inline-flex items-center gap-2 px-4 py-2 rounded-full border border-primary/30 bg-primary/5 w-fit">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse-glow"></span>
                        <span class="section-label text-primary" style="font-size: 0.65rem;">
                            <?php echo esc_html($badge_text); ?>
                        </span>
                    </div>
                <?php endif; ?>

                <!-- Headline -->
                <h1 class="hero-headline text-hero-xl font-800 text-foreground leading-[1.0] tracking-tight">
                    <?php echo esc_html($headline_line1); ?>
                    <span class="text-primary accent-glow-text"><?php echo esc_html($headline_acc1); ?></span>
                    <br />
                    <?php echo esc_html($headline_line2); ?>
                    <span class="relative">
                        <?php echo esc_html($headline_acc2); ?>
                        <svg class="absolute -bottom-2 left-0 w-full" height="6" viewBox="0 0 200 6" fill="none" preserveAspectRatio="none">
                            <path d="M0 5 Q100 0 200 5" stroke="var(--primary)" stroke-width="2" fill="none" opacity="0.6" />
                        </svg>
                    </span>
                </h1>

                <!-- Subheadline -->
                <?php if ($subheadline): ?>
                    <p class="hero-subheadline text-lg text-[#888888] font-400 leading-relaxed max-w-lg">
                        <?php echo esc_html($subheadline); ?>
                    </p>
                <?php endif; ?>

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
                        <span class="text-sm font-600 text-foreground"><?php echo esc_html($rating_score); ?></span>
                        <span class="text-sm text-[#888888]"><?php echo esc_html($rating_label); ?></span>
                    </div>
                    <div class="h-4 w-px bg-white/15 hidden sm:block"></div>
                    <div class="flex items-center gap-2">
                        <span class="text-primary font-800 text-lg"><?php echo esc_html($members_count); ?></span>
                        <span class="text-sm text-[#888888]"><?php echo esc_html($members_label); ?></span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Consultation Card -->
            <div>
                <div id="hero-form" class="glass-card rounded-2xl p-7 border border-white/10">
                    <div class="mb-6" id="form-header-wrap">
                        <?php if ($form_badge): ?>
                            <span class="section-label block mb-2"><?php echo esc_html($form_badge); ?></span>
                        <?php endif; ?>
                        
                        <?php if ($form_title): ?>
                            <h2 class="text-2xl font-700 text-foreground leading-tight">
                                <?php echo esc_html($form_title); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if ($form_sub): ?>
                            <p class="text-sm text-[#888888] mt-2">
                                <?php echo esc_html($form_sub); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <?php 
                    if ($form_shortcode) {
                        echo do_shortcode($form_shortcode);
                    }
                    ?>

                    <?php if ($form_note): ?>
                        <p class="text-center text-[11px] text-[#888888] mt-4">
                            <?php echo esc_html($form_note); ?>
                        </p>
                    <?php endif; ?>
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