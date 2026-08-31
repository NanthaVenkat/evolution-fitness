<?php

/**
 * Template part for displaying the Why Choose Us section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Left Column: Video/image poster & Floating Badge
$video_poster_url = get_field('why_video_poster');
$video_poster_image = get_field('why_video_poster_thumbnail');
$video_poster_img_url = is_array($video_poster_image) && ! empty($video_poster_image['url']) ? $video_poster_image['url'] : $video_poster_url;

$video_poster_is_image = ! empty($video_poster_url) && preg_match('/\.(jpg|jpeg|png|webp|gif|svg)(\?.*)?$/i', $video_poster_url);
$video_poster_is_video = ! empty($video_poster_url) && preg_match('/\.(mp4|webm|ogg|mov)(\?.*)?$/i', $video_poster_url);

// Calculate experience dynamically (defaults to current year - 2009)
$calculated_years = (int) date('Y') - 2009;
$years_exp_num    = get_field('why_years_experience') ?: $calculated_years . '+';
$years_exp_lbl    = get_field('why_years_label') ?: esc_html__('Years of Excellence', 'evolution-fitness');

// Right Column: Content Headers
$section_label  = get_field('why_section_label') ?: esc_html__('Why Choose Us', 'evolution-fitness');
$title_line_1   = get_field('why_title_line_1') ?: esc_html__('Not Just a Gym —', 'evolution-fitness');
$title_highlight = get_field('why_title_highlight') ?: esc_html__('A Transformation', 'evolution-fitness');
$title_line_2   = get_field('why_title_line_2') ?: esc_html__('Engine.', 'evolution-fitness');
$description    = get_field('why_description') ?: esc_html__("We've been engineering real fitness results for Coimbatore since 2009. Every program, every trainer, every rep — designed for measurable outcomes.", 'evolution-fitness');

// CTAs Setup
$btn_visit_text = get_field('why_btn_visit_text') ?: esc_html__('Schedule a Visit', 'evolution-fitness');
$btn_visit_url  = get_field('why_btn_visit_url') ?: '#contact';

$phone_number   = get_field('why_phone_number') ?: '+919514405144';
$btn_call_text  = get_field('why_btn_call_text') ?: esc_html__('Call Us Now', 'evolution-fitness');
$clean_phone    = preg_replace('/[^0-9+]/', '', $phone_number);

// Benefits List Setup (ACF Repeater with Fallback)
$default_benefits = array(
    esc_html__('Certified Trainers with 5+ years experience each', 'evolution-fitness'),
    esc_html__('Modern Equipment — 200+ machines & free weights', 'evolution-fitness'),
    esc_html__('Customized Workout Plans for every body type', 'evolution-fitness'),
    esc_html__('Scientific Weight Loss Programs with nutrition guidance', 'evolution-fitness'),
    esc_html__('Separate Ladies & Gents Training Zones', 'evolution-fitness'),
    esc_html__('Daily Yoga, Zumba & Group Fitness Classes', 'evolution-fitness'),
);

$acf_benefits = get_field('why_benefits_list');
$benefits     = array();

if (! empty($acf_benefits) && is_array($acf_benefits)) {
    foreach ($acf_benefits as $item) {
        if (! empty($item['benefit_text'])) {
            $benefits[] = $item['benefit_text'];
        }
    }
} else {
    $benefits = $default_benefits;
}
?>
<section id="about" class="py-24 px-6 max-w-[1200px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

        <!-- Left Column: Walkthrough Video Placeholder -->
        <div class="reveal-left relative">
            <div id="video-player-wrap" class="relative rounded-2xl overflow-hidden aspect-[16/9] cursor-pointer group border border-white/10 bg-[#111111]">
                <?php if (! empty($video_poster_url)) : ?>
                    <?php if ($video_poster_is_image) : ?>
                        <img src="<?php echo esc_url($video_poster_url); ?>" alt="<?php echo esc_attr($section_label); ?>" class="w-full h-full object-cover" loading="lazy" />
                    <?php elseif ($video_poster_is_video) : ?>
                        <video class="w-full h-full object-cover" poster="<?php echo esc_url($video_poster_img_url); ?>" controls playsinline preload="metadata">
                            <source src="<?php echo esc_url($video_poster_url); ?>" type="video/mp4">
                            <?php esc_html_e('Your browser does not support the video.', 'evolution-fitness'); ?>
                        </video>
                    <?php else : ?>
                        <img src="<?php echo esc_url($video_poster_url); ?>" alt="<?php echo esc_attr($section_label); ?>" class="w-full h-full object-cover" loading="lazy" />
                    <?php endif; ?>
                <?php else : ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary/20 via-[#111111] to-[#141414] flex items-center justify-center">
                        <span class="text-3xl font-800 text-primary/80"><?php esc_html_e('Evo', 'evolution-fitness'); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Floating stat badge (Visible on desktop) -->
            <div class="absolute -bottom-6 -right-6 glass-card rounded-2xl p-5 border border-[#222222] animate-badge hidden lg:block">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="text-xl" role="img" aria-hidden="true">🏆</span>
                    </div>
                    <div>
                        <span class="text-xl font-800 text-primary block leading-none"><?php echo esc_html($years_exp_num); ?></span>
                        <span class="text-xs text-[#888888] font-500"><?php echo esc_html($years_exp_lbl); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Copy & Staggered Benefits List -->
        <div class="reveal-right flex flex-col gap-8">
            <div>
                <?php if ($section_label) : ?>
                    <span class="section-label block mb-3"><?php echo esc_html($section_label); ?></span>
                <?php endif; ?>

                <h2 class="text-section-title font-800 text-foreground leading-tight">
                    <?php echo esc_html($title_line_1); ?><br />
                    <span class="text-primary"><?php echo esc_html($title_highlight); ?></span> <?php echo esc_html($title_line_2); ?>
                </h2>

                <?php if ($description) : ?>
                    <p class="text-[#888888] text-base sm:text-lg leading-relaxed mt-4 max-w-md">
                        <?php echo esc_html($description); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Benefits List -->
            <?php if (! empty($benefits)) : ?>
                <ul class="flex flex-col gap-4">
                    <?php foreach ($benefits as $index => $benefit) :
                        $split_benefit = explode('—', $benefit);
                        $bold_part     = isset($split_benefit[0]) ? trim($split_benefit[0]) : '';
                        $regular_part  = isset($split_benefit[1]) ? ' — ' . trim($split_benefit[1]) : '';
                    ?>
                        <li class="flex items-start gap-3 reveal stagger-<?php echo esc_attr($index + 1); ?>">
                            <div class="w-8 h-8 rounded-lg bg-primary/10 border border-[#222222] flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                            <span class="text-base text-[#888888] font-400 leading-relaxed">
                                <strong class="text-foreground font-600"><?php echo esc_html($bold_part); ?></strong><?php echo esc_html($regular_part); ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- CTAs -->
            <div class="flex flex-wrap gap-3 mt-2">
                <?php if ($btn_visit_text) : ?>
                    <a href="<?php echo esc_url($btn_visit_url); ?>" class="btn-primary px-7 py-3.5 rounded-xl text-[15px] font-700 inline-flex items-center gap-2">
                        <?php echo esc_html($btn_visit_text); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if ($clean_phone && $btn_call_text) : ?>
                    <a href="tel:<?php echo esc_attr($clean_phone); ?>" class="btn-outline px-7 py-3.5 rounded-xl text-[15px] font-600 inline-flex items-center gap-2">
                        <?php echo esc_html($btn_call_text); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>