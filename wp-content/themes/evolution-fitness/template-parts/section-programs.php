<?php

/**
 * Template part for displaying the Programs Section
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Fetch header values from ACF or use default translations
$section_label = get_field('programs_section_label') ?: esc_html__('Our Programs', 'evolution-fitness');
$title_line_1  = get_field('programs_title_line_1') ?: esc_html__('Built For Every', 'evolution-fitness');
$title_line_2  = get_field('programs_title_line_2') ?: esc_html__('Fitness Level.', 'evolution-fitness');
$description   = get_field('programs_description') ?: esc_html__('From beginner to advanced — every program is coached by certified professionals with proven track records.', 'evolution-fitness');

// Default static fallback data
$fallback_programs = array(
    array(
        'title'       => esc_html__('Strength Training', 'evolution-fitness'),
        'description' => esc_html__('Build raw power and muscle with periodized programming. Free weights, cables & machines — coached by certified strength specialists.', 'evolution-fitness'),
        'image'       => 'http://img.rocket.new/generatedImages/rocket_gen_img_138f95160-1768610909421.png',
        'image-hover' => 'http://staging.one2onetaxi.com/wp-content/uploads/2026/07/strength-training.gif',
        'alt'         => esc_html__('Athlete performing heavy barbell squat in well-lit gym, bright spotlights, gleaming chrome weights', 'evolution-fitness'),
        'tag'         => esc_html__('Most Popular', 'evolution-fitness'),
        'page-link'   => 'http://staging.one2onetaxi.com/strength-training-coimbatore/'
    ),
    array(
        'title'       => esc_html__('Weight Loss Program', 'evolution-fitness'),
        'description' => esc_html__('Science-backed fat loss combining HIIT, metabolic conditioning, and customized nutrition planning for visible results in 8 weeks.', 'evolution-fitness'),
        'image'       => 'http://img.rocket.new/generatedImages/rocket_gen_img_1d9012db6-1764730666719.png',
        'image-hover' => 'http://staging.one2onetaxi.com/wp-content/uploads/2026/07/weight-loss.gif',
        'alt'         => esc_html__('Person running on treadmill in bright modern gym, energetic movement, well-lit fitness space', 'evolution-fitness'),
        'tag'         => esc_html__('8-Week Results', 'evolution-fitness'),
        'page-link'   => 'http://staging.one2onetaxi.com/crossfit-training-coimbatore/'
    ),
    array(
        'title'       => esc_html__('Personal Training', 'evolution-fitness'),
        'description' => esc_html__('1-on-1 sessions with a dedicated certified trainer. Custom plans, real-time form correction, and weekly progress tracking.', 'evolution-fitness'),
        'image'       => 'http://img.rocket.new/generatedImages/rocket_gen_img_127da18bf-1772402520116.png',
        'image-hover' => 'http://staging.one2onetaxi.com/wp-content/uploads/2026/07/personal-trainer.gif',
        'alt'         => esc_html__('Trainer coaching client on proper exercise form in bright fitness studio, professional gym setting', 'evolution-fitness'),
        'tag'         => esc_html__('1-on-1', 'evolution-fitness'),
        'page-link'   => 'http://staging.one2onetaxi.com/zumba-training-classes-coimbatore/'
    ),
);

// Populate programs array from ACF repeater if available
$acf_programs = get_field('programs_list');
$programs = array();

if (!empty($acf_programs) && is_array($acf_programs)) {
    foreach ($acf_programs as $item) {
        $img_static = is_array($item['static_image']) ? $item['static_image']['url'] : $item['static_image'];
        $img_hover  = is_array($item['hover_image']) ? $item['hover_image']['url'] : $item['hover_image'];
        $alt_text   = is_array($item['static_image']) ? $item['static_image']['alt'] : $item['program_title'];

        $programs[] = array(
            'title'       => $item['program_title'],
            'description' => $item['program_description'],
            'image'       => $img_static,
            'image-hover' => $img_hover,
            'alt'         => $alt_text,
            'tag'         => $item['program_tag'],
            'page-link'   => $item['program_link']
        );
    }
} else {
    $programs = $fallback_programs;
}
?>
<section id="programs" class="py-24 bg-secondary">
    <div class="max-w-[1200px] mx-auto px-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div class="reveal">
                <span class="section-label block mb-3"><?php echo esc_html($section_label); ?></span>
                <h2 class="text-section-title font-800 text-foreground leading-tight">
                    <?php echo esc_html($title_line_1); ?><br />
                    <span class="text-primary"><?php echo esc_html($title_line_2); ?></span>
                </h2>
            </div>
            <p class="reveal text-[#888888] text-base sm:text-lg leading-relaxed max-w-md border-l-2 border-primary/30 pl-5">
                <?php echo esc_html($description); ?>
            </p>
        </div>

        <!-- Programs Bento Grid -->
        <div class="evolution-swiper swiper">
            <div class="swiper-wrapper">
                <?php foreach ($programs as $index => $program): ?>
                    <div class="swiper-slide">
                        <div class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr(min($index + 1, 6)); ?> group h-full">

                            <div class="image-zoom-wrap relative aspect-[16/14] relative group">
                                <!-- <img src="<`?php echo esc_url($program['image']); ?>"
                                    alt="<`?php echo esc_attr($program['alt']); ?>"
                                    class="object-cover object-top w-full h-full group-hover:hidden"
                                    loading="lazy" /> -->

                                <img src="<?php echo esc_url($program['image-hover']); ?>"
                                    alt="<?php echo esc_attr($program['alt']); ?>"
                                    class="object-cover object-top w-full h-full"
                                    loading="lazy" />

                                <?php if (!empty($program['tag'])): ?>
                                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-primary text-primary-foreground text-[11px] font-700 tracking-wide">
                                        <?php echo esc_html($program['tag']); ?>
                                    </span>
                                <?php endif; ?>

                                <div class="absolute top-0 right-0 w-full h-full bg-linear-to-t from-[#131313] to-[#ffffff00]"></div>
                            </div>

                            <div class="p-6 flex flex-col gap-3">
                                <h3 class="text-lg sm:text-2xl font-700 text-foreground leading-tight">
                                    <?php echo esc_html($program['title']); ?>
                                </h3>

                                <p class="text-base text-[#888888] font-400 leading-relaxed">
                                    <?php echo esc_html($program['description']); ?>
                                </p>

                                <?php if (!empty($program['page-link'])): ?>
                                    <a href="<?php echo esc_url($program['page-link']); ?>"
                                        class="mt-2 btn-primary px-5 py-2.5 rounded-lg text-[13px] uppercase justify-center font-700 tracking-wide inline-flex items-center gap-2 group">
                                        <?php esc_html_e('Know More', 'evolution-fitness'); ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14M12 5l7 7-7 7" />
                                        </svg>
                                    </a>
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