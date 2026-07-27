<?php

/**
 * Template part for displaying the Transformation Stories Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$transformations = array(
    array(
        'name'        => esc_html__('Aravind Murugan', 'evolution-fitness'),
        'duration'    => esc_html__('4 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('18 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Weight Loss', 'evolution-fitness'),
        'before'      => 'https://img.rocket.new/generatedImages/rocket_gen_img_1cfb134e2-1783182007801.png',
        'after'       => 'https://img.rocket.new/generatedImages/rocket_gen_img_1cfb134e2-1783182007801.png',
        'before_alt'  => esc_html__('Before transformation - person in casual clothes, dim lighting, soft shadows, overcast indoor environment', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - fit athletic person in bright gym setting, well-lit, confident posture', 'evolution-fitness'),
        'quote'       => esc_html__('The trainers at Evolution kept me accountable every single day. I lost 18 kg and gained my confidence back.', 'evolution-fitness')
    ),
    array(
        'name'        => esc_html__('Deepika Natarajan', 'evolution-fitness'),
        'duration'    => esc_html__('3 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('12 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Toning & Yoga', 'evolution-fitness'),
        'before'      => 'https://img.rocket.new/generatedImages/rocket_gen_img_106a156e4-1778005733107.png',
        'after'       => 'https://img.rocket.new/generatedImages/rocket_gen_img_106a156e4-1778005733107.png',
        'before_alt'  => esc_html__('Before transformation - woman in casual wear, neutral indoor lighting, muted tones, soft background', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - woman in athletic wear exercising in bright modern gym, energetic, fit physique', 'evolution-fitness'),
        'quote'       => esc_html__('The yoga and zumba combination changed everything. I feel stronger, lighter, and more energetic than ever.', 'evolution-fitness')
    ),
    array(
        'name'        => esc_html__('Suresh Krishnamurthy', 'evolution-fitness'),
        'duration'    => esc_html__('6 Months', 'evolution-fitness'),
        'weight_lost' => esc_html__('22 kg', 'evolution-fitness'),
        'goal'        => esc_html__('Strength & Fat Loss', 'evolution-fitness'),
        'before'      => 'https://images.unsplash.com/photo-1600140447040-8b505b43280c',
        'after'       => 'https://images.unsplash.com/photo-1600140447040-8b505b43280c',
        'before_alt'  => esc_html__('Before transformation - man in casual shirt, soft neutral lighting, relaxed pose, indoor setting', 'evolution-fitness'),
        'after_alt'   => esc_html__('After transformation - muscular man in bright gym, strong athletic build, weights visible in background', 'evolution-fitness'),
        'quote'       => esc_html__('Personal training at Evolution is the real deal. My trainer Senthil pushed me beyond what I thought possible.', 'evolution-fitness')
    ),
);
?>
<section id="transformations" class="py-24 lg:py-32 bg-secondary">
    <div class="max-w-[1200px] mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-14 reveal">
            <span class="section-label block mb-3"><?php esc_html_e('Real Results', 'evolution-fitness'); ?></span>
            <h2 class="text-section-title font-800 text-foreground leading-tight mb-4">
                <?php esc_html_e('Transformation', 'evolution-fitness'); ?> <span class="text-primary"><?php esc_html_e('Stories', 'evolution-fitness'); ?></span>
            </h2>
            <p class="text-[#888888] text-base max-w-xl mx-auto">
                <?php esc_html_e('Real members. Real results. No filters, no photoshop — just consistent training and expert guidance.', 'evolution-fitness'); ?>
            </p>
        </div>

        <!-- Staggered Cards List -->
        <div class="evolution-swiper swiper">
            <div class="swiper-wrapper">
                <?php foreach ($transformations as $index => $t) : ?>
                    <div class="swiper-slide">
                        <div class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr($index + 1); ?> h-full">

                            <div class="before-after-slider relative aspect-[4/3] cursor-col-resize select-none overflow-hidden">

                                <img src="<?php echo esc_url($t['after']); ?>"
                                    alt="<?php echo esc_attr($t['after_alt']); ?>"
                                    class="absolute inset-0 object-cover w-full h-full"
                                    loading="lazy" />

                                <div class="before-image-wrap absolute inset-0 overflow-hidden" style="width: 50%;">
                                    <img src="<?php echo esc_url($t['before']); ?>"
                                        alt="<?php echo esc_attr($t['before_alt']); ?>"
                                        class="absolute inset-0 object-cover w-full h-full max-w-none"
                                        style="width: 100%; height: 100%;"
                                        loading="lazy" />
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
                                        <h3 class="text-base font-700 text-foreground"><?php echo esc_html($t['name']); ?></h3>
                                        <span class="text-xs text-[#888888]"><?php echo esc_html($t['goal']); ?></span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-2xl font-800 text-primary block leading-none"><?php echo esc_html($t['weight_lost']); ?></span>
                                        <span class="text-[10px] text-[#888888] uppercase tracking-wide">
                                            <?php echo sprintf(esc_html__('in %s', 'evolution-fitness'), $t['duration']); ?>
                                        </span>
                                    </div>
                                </div>

                                <p class="text-sm text-[#888888] italic leading-relaxed border-l-2 border-primary/30 pl-3">
                                    &quot;<?php echo esc_html($t['quote']); ?>&quot;
                                </p>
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