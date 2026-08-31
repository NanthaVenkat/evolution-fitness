<?php

/**
 * Template part for displaying the Transformation Stories Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Fetch header values from ACF or fall back to default translations
$section_label = get_field('transformations_section_label') ?: esc_html__('Real Results', 'evolution-fitness');
$title_line_1  = get_field('transformations_title_line_1') ?: esc_html__('Transformation', 'evolution-fitness');
$title_line_2  = get_field('transformations_title_line_2') ?: esc_html__('Stories', 'evolution-fitness');
$description   = get_field('transformations_description') ?: esc_html__('Real members. Real results. No filters, no photoshop — just consistent training and expert guidance.', 'evolution-fitness');

// Default static fallback data
$fallback_transformations = array(
    array(
        'name'        => esc_html__('Aravind Murugan', 'evolution-fitness'),
        'duration'    => esc_html__('4 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('18 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Weight Loss', 'evolution-fitness'),
        'before'      => 'http://img.rocket.new/generatedImages/rocket_gen_img_1cfb134e2-1783182007801.png',
        'after'       => 'http://img.rocket.new/generatedImages/rocket_gen_img_1cfb134e2-1783182007801.png',
        'before_alt'  => esc_html__('Before transformation - person in casual clothes, dim lighting, soft shadows, overcast indoor environment', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - fit athletic person in bright gym setting, well-lit, confident posture', 'evolution-fitness'),
        'quote'       => esc_html__('The trainers at Evolution kept me accountable every single day. I lost 18 kg and gained my confidence back.', 'evolution-fitness')
    ),
    array(
        'name'        => esc_html__('Deepika Natarajan', 'evolution-fitness'),
        'duration'    => esc_html__('3 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('12 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Toning & Yoga', 'evolution-fitness'),
        'before'      => 'http://img.rocket.new/generatedImages/rocket_gen_img_106a156e4-1778005733107.png',
        'after'       => 'http://img.rocket.new/generatedImages/rocket_gen_img_106a156e4-1778005733107.png',
        'before_alt'  => esc_html__('Before transformation - woman in casual wear, neutral indoor lighting, muted tones, soft background', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - woman in athletic wear exercising in bright modern gym, energetic, fit physique', 'evolution-fitness'),
        'quote'       => esc_html__('The yoga and zumba combination changed everything. I feel stronger, lighter, and more energetic than ever.', 'evolution-fitness')
    ),
    array(
        'name'        => esc_html__('Suresh Krishnamurthy', 'evolution-fitness'),
        'duration'    => esc_html__('6 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('22 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Strength & Fat Loss', 'evolution-fitness'),
        'before'      => 'http://images.unsplash.com/photo-1600140447040-8b505b43280c',
        'after'       => 'http://images.unsplash.com/photo-1600140447040-8b505b43280c',
        'before_alt'  => esc_html__('Before transformation - man in casual shirt, soft neutral lighting, relaxed pose, indoor setting', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - muscular man in bright gym, strong athletic build, weights visible in background', 'evolution-fitness'),
        'quote'       => esc_html__('Personal training at Evolution is the real deal. My trainer Senthil pushed me beyond what I thought possible.', 'evolution-fitness')
    ),
);

// Helper function to handle image extraction from ACF fields safely
if (!function_exists('ef_get_acf_image_data')) {
    function ef_get_acf_image_data($field, $default_alt = '') {
        $url = '';
        $alt = $default_alt;

        if (is_array($field)) {
            $url = $field['url'] ?? '';
            $alt = !empty($field['alt']) ? $field['alt'] : $default_alt;
        } elseif (is_numeric($field)) {
            $url = wp_get_attachment_image_url($field, 'full');
            $alt_meta = get_post_meta($field, '_wp_attachment_image_alt', true);
            if (!empty($alt_meta)) {
                $alt = $alt_meta;
            }
        } elseif (is_string($field)) {
            $url = $field;
        }

        return array('url' => $url, 'alt' => $alt);
    }
}

// Populate transformations array from ACF repeater if available
$acf_transformations = get_field('transformations_list');
$transformations     = array();

if (!empty($acf_transformations) && is_array($acf_transformations)) {
    foreach ($acf_transformations as $item) {
        $before_img = ef_get_acf_image_data($item['before_image'] ?? '', $item['member_name'] . ' Before');
        $after_img  = ef_get_acf_image_data($item['after_image'] ?? '', $item['member_name'] . ' After');

        $transformations[] = array(
            'name'        => $item['member_name'] ?? '',
            'duration'    => $item['transformation_duration'] ?? '',
            'weight_lost' => $item['weight_lost'] ?? '',
            'goal'        => $item['fitness_goal'] ?? '',
            'before'      => $before_img['url'],
            'after'       => $after_img['url'],
            'before_alt'  => $before_img['alt'],
            'after_alt'   => $after_img['alt'],
            'quote'       => $item['testimonial_quote'] ?? ''
        );
    }
} else {
    $transformations = $fallback_transformations;
}
?>
<section id="transformations" class="py-24 bg-secondary">
    <div class="max-w-[1200px] mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-14 reveal">
            <?php if (!empty($section_label)): ?>
                <span class="section-label block mb-3"><?php echo esc_html($section_label); ?></span>
            <?php endif; ?>

            <h2 class="text-section-title font-800 text-foreground leading-tight mb-4">
                <?php echo esc_html($title_line_1); ?> <span class="text-primary"><?php echo esc_html($title_line_2); ?></span>
            </h2>

            <?php if (!empty($description)): ?>
                <p class="text-[#888888] text-base sm:text-lg max-w-xl mx-auto">
                    <?php echo esc_html($description); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Staggered Cards List -->
        <div class="evolution-swiper swiper">
            <div class="swiper-wrapper">
                <?php foreach ($transformations as $index => $t) : ?>
                    <div class="swiper-slide">
                        <div class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr($index + 1); ?> h-full">

                            <div class="before-after-slider relative aspect-[4/3] cursor-col-resize select-none overflow-hidden">

                                <?php if (!empty($t['after'])): ?>
                                    <img src="<?php echo esc_url($t['after']); ?>"
                                        alt="<?php echo esc_attr($t['after_alt']); ?>"
                                        class="absolute inset-0 object-cover w-full h-full"
                                        loading="lazy" />
                                <?php endif; ?>

                                <div class="before-image-wrap absolute inset-0 overflow-hidden" style="width: 50%;">
                                    <?php if (!empty($t['before'])): ?>
                                        <img src="<?php echo esc_url($t['before']); ?>"
                                            alt="<?php echo esc_attr($t['before_alt']); ?>"
                                            class="absolute inset-0 object-cover w-full h-full max-w-none"
                                            style="width: 100%; height: 100%;"
                                            loading="lazy" />
                                    <?php endif; ?>
                                    <div class="absolute inset-0 bg-black/10"></div>
                                </div>

                                <div class="slider-handle absolute top-0 bottom-0 w-0.5 bg-white/80 shadow-lg" style="left: 50%;">
                                    <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-white shadow-xl flex items-center justify-center">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0B0B0B" stroke-width="2.5">
                                            <path d="M21 12H3M8 7l-5 5 5 5M16 7l5 5-5 5" />
                                        </svg>
                                    </div>
                                </div>

                                <span class="absolute top-3 left-3 px-2 py-1 rounded bg-black/60 text-[10px] font-700 text-white uppercase tracking-wide">
                                    <?php esc_html_e('Before', 'evolution-fitness'); ?>
                                </span>
                                <span class="absolute top-3 right-3 px-2 py-1 rounded bg-primary text-primary-foreground text-[10px] font-700 uppercase tracking-wide">
                                    <?php esc_html_e('After', 'evolution-fitness'); ?>
                                </span>
                            </div>

                            <div class="p-6 flex flex-col gap-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-base sm:text-lg font-700 text-foreground"><?php echo esc_html($t['name']); ?></h3>
                                        <span class="text-xs text-[#888888]"><?php echo esc_html($t['goal']); ?></span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-2xl font-800 text-primary block leading-none"><?php echo esc_html($t['weight_lost']); ?></span>
                                        <?php if (!empty($t['duration'])): ?>
                                            <span class="text-[10px] text-[#888888] uppercase tracking-wide">
                                                <?php echo sprintf(esc_html__('in %s', 'evolution-fitness'), $t['duration']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!empty($t['quote'])): ?>
                                    <p class="text-sm text-[#888888] italic leading-relaxed border-l-2 border-primary/30 pl-3">
                                        &quot;<?php echo esc_html($t['quote']); ?>&quot;
                                    </p>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

    </div>
</section>