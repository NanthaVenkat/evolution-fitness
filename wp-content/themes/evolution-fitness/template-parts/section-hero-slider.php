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
<section id="home" class="relative flex items-center overflow-hidden">

    <!-- Background Image with Parallax wrapper -->
    <!-- <div class="absolute inset-0 z-0 hero-bg-img">
        <img src=""
            alt=""
            class="object-cover w-full h-full"
            loading="eager" />
        <div class="absolute inset-0 hero-scrim"></div>
        <div class="absolute top-1/3 left-1/4 w-96 h-96 blob-accent opacity-40 pointer-events-none"></div>
    </div> -->

    <!-- Content Container -->
    <div class="relative z-10 w-full mx-auto">

        <!-- Left Column: Copy & Actions -->
        <div class="swiper evolution-swiper-hero w-full min-w-0 overflow-hidden relative">
            <div class="swiper-wrapper">
                <?php
                // Replace 'hero_banners' with the exact ACF repeater field name you set in your field group
                if (have_rows('hero_banner')) :
                    while (have_rows('hero_banner')) : the_row();
                        $banner_dsk = get_sub_field('hero_banner_dsk');
                        $banner_mbl = get_sub_field('hero_banner_mbl');

                        // Handle both Image Array and Image URL return formats
                        if (is_array($banner_dsk) && !empty($banner_dsk['url']) && is_array($banner_mbl) && !empty($banner_mbl['url'])) {
                            $img_url = $banner_dsk['url'];
                            $img_alt = ! empty($banner_dsk['alt']) ? $banner_dsk['alt'] : 'Banner Image';
                            $img_url_mbl = $banner_mbl['url'];
                            $img_alt_mbl = ! empty($banner_mbl['alt']) ? $banner_mbl['alt'] : 'Banner Image';
                        } elseif (is_string($banner_dsk) && ! empty($banner_dsk) && is_string($banner_mbl) && ! empty($banner_mbl)) {
                            $img_url = $banner_dsk;
                            $img_alt = 'Banner Image';
                            $img_url_mbl = $banner_mbl;
                            $img_alt_mbl = 'Banner Image';
                        } else {
                            $img_url = 'http://staging.one2onetaxi.com/wp-content/uploads/2026/08/Strength-training-banner.jpg';
                            $img_alt = 'Strength training';
                        }
                ?>
                        <div class="swiper-slide aspect-[4/6] lg:aspect-[16/7]">
                            <img src="<?php echo esc_url($img_url); ?>"
                                alt="<?php echo esc_attr($img_alt); ?>"
                                class="object-cover w-full h-full hidden sm:block"
                                loading="eager" />
                            <img src="<?php echo esc_url($img_url_mbl); ?>"
                                alt="<?php echo esc_attr($img_alt_mbl); ?>"
                                class="object-cover w-full h-full block sm:hidden"
                                loading="eager" />
                        </div>
                <?php
                    endwhile;
                endif; ?>
            </div>

            <!-- Controls -->
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev !text-primary"></div>
            <div class="swiper-button-next !text-primary"></div>
        </div>

        <button command="show-modal" commandfor="dialog" class="absolute right-1/2 translate-x-1/2 md:-translate-x-1/2 -translate-y-1/2 md:bottom-12 bottom-6 md:right-12 w-max btn-primary w-full py-4 px-6 rounded-xl text-[15px] font-700 tracking-wide flex items-center justify-center gap-2 mt-2 z-10">
            <span>Get Free Consultation</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
        </button>

    </div>

    <!-- Scroll Indicator -->
    <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 z-10 animate-float">
        <span class="text-[10px] tracking-[0.3em] uppercase text-[#888888]"><?php esc_html_e('Scroll', 'evolution-fitness'); ?></span>
        <div class="w-px h-10 bg-gradient-to-b from-primary/60 to-transparent"></div>
    </div>
</section>