<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link http://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Form Column Content
$form_badge     = get_field('hero_form_badge') ?: esc_html__('Free Consultation', 'evolution-fitness');
$form_title     = get_field('hero_form_title') ?: esc_html__('Start Your Fitness Journey Today', 'evolution-fitness');
$form_sub       = get_field('hero_form_subtitle') ?: esc_html__('Talk to our certified trainer — 100% free, no commitment.', 'evolution-fitness');
$form_shortcode = get_field('hero_form_shortcode') ?: '[wpforms id="67"]';
$form_note      = get_field('hero_form_privacy_note') ?: esc_html__("🔒 No spam. We'll call you within 2 hours.", 'evolution-fitness');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="http://gmpg.org/xfn/11">

    <!-- SEO Meta Tags -->
    <?php
    $site_desc = get_bloginfo('description', 'display');
    if (empty($site_desc)) {
        $site_desc = esc_html__("Evolutions Fitness Club in Saibaba Colony, Coimbatore offers premium gym, personal training, yoga & zumba. 5000+ members trained. Book your free trial today.", "evolution-fitness");
    }
    ?>
    <meta name="description" content="<?php echo esc_attr($site_desc); ?>" />

    <!-- Open Graph (Facebook / LinkedIn) Placeholders -->
    <meta property="og:title" content="<?php wp_title('|', true, 'right'); ?>" />
    <meta property="og:description" content="<?php echo esc_attr($site_desc); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>" />
    <?php if (has_site_icon()): ?>
        <meta property="og:image" content="<?php echo esc_url(get_site_icon_url(512)); ?>" />
    <?php else: ?>
        <meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/favicon.svg'); ?>" />
    <?php endif; ?>
    <!-- Google font jakarta-sans -->
    <link rel="preconnect" href="http://fonts.googleapis.com">
    <link rel="preconnect" href="http://fonts.gstatic.com" crossorigin>
    <link href="http://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <!-- Schema-ready JSON-LD -->
    <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "FitnessCenter",
            "name": "<?php bloginfo('name'); ?>",
            "image": "<?php echo esc_url(get_template_directory_uri() . '/favicon.svg'); ?>",
            "url": "<?php echo esc_url(home_url('/')); ?>",
            "telephone": "+919876543210",
            "priceRange": "$$",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "No. 14/2, Mettupalayam Road, Saibaba Colony",
                "addressLocality": "Coimbatore",
                "postalCode": "641011",
                "addressRegion": "Tamil Nadu",
                "addressCountry": "IN"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 11.0168,
                "longitude": 76.9558
            },
            "openingHoursSpecification": [{
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
                    "opens": "05:30",
                    "closes": "22:00"
                },
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": "Saturday",
                    "opens": "06:00",
                    "closes": "21:00"
                },
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": "Sunday",
                    "opens": "07:00",
                    "closes": "19:00"
                }
            ]
        }
    </script>

    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-background text-foreground overflow-x-hidden antialiased'); ?>>
    <?php wp_body_open(); ?>

    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary-content"
            style="position: absolute; left: -9999px; top: auto; width: 1px; height: 1px; overflow: hidden;"><?php esc_html_e('Skip to content', 'evolution-fitness'); ?></a>

        <!-- Header Navigation -->
        <nav id="main-nav" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 py-5 border-border"
            style="background-color: transparent;"
            aria-label="<?php esc_attr_e('Main Navigation', 'evolution-fitness'); ?>">
            <div class="max-w-[1200px] mx-auto px-6 flex items-center justify-between">

                <!-- Logo Section -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 group"
                    aria-label="Evolutions Fitness Club Home">
                    <img src="http://staging.one2onetaxi.com/wp-content/uploads/2026/07/evalution-fitness.svg"
                        alt="" class="w-[120px] sm:w-[140px] invert">
                </a>

                <!-- Desktop Nav Menu -->
                <div class="hidden xl:flex items-center gap-8">
                    <?php
                    // Fetch dynamic WordPress menu or fallback to default
                    $menu_locations = get_nav_menu_locations();
                    $has_menu = false;
                    if (isset($menu_locations['primary-menu'])) {
                        $menu = wp_get_nav_menu_object($menu_locations['primary-menu']);
                        if ($menu) {
                            $menu_items = wp_get_nav_menu_items($menu->term_id);
                            if (!empty($menu_items)) {
                                $has_menu = true;
                                foreach ($menu_items as $item) {
                    ?>
                                    <a href="<?php echo esc_url($item->url); ?>"
                                        class="text-[16px] font-500 tracking-wide text-[#fff] hover:text-foreground transition-colors duration-200 relative group">
                                        <?php echo esc_html($item->title); ?>
                                        <span
                                            class="absolute -bottom-0.5 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full" />
                                    </a>
                            <?php
                                }
                            }
                        }
                    }

                    // Hardcoded fallback menu
                    if (!$has_menu) {
                        $fallback_links = array(
                            array('label' => 'Home', 'href' => 'http://staging.one2onetaxi.com/'),
                            array('label' => 'Services', 'href' => 'http://staging.one2onetaxi.com/#programs'),
                            array('label' => 'Transformations', 'href' => 'http://staging.one2onetaxi.com/#transformations'),
                            array('label' => 'Membership', 'href' => 'http://staging.one2onetaxi.com/membership/'),
                            array('label' => 'Blog', 'href' => esc_url(evolution_fitness_get_posts_page_link())),
                            array('label' => 'Contact', 'href' => 'http://staging.one2onetaxi.com/#contact'),
                        );
                        foreach ($fallback_links as $link) {
                            ?>
                            <a href="<?php echo esc_url($link['href']); ?>"
                                class="text-[16px] font-500 tracking-wide text-[#fff] hover:text-foreground transition-colors duration-200 relative group">
                                <?php echo esc_html($link['label']); ?>
                                <span
                                    class="absolute -bottom-0.5 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full" />
                            </a>
                    <?php
                        }
                    }
                    ?>
                </div>

                <!-- Desktop CTA -->
                <a href="tel:+919876543210"
                    class="text-[16px] font-600 tracking-wide text-[#fff] hover:text-primary transition-colors flex items-center gap-1.5"
                    aria-label="Call +91 95144 05144">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    +91 95144 05144
                </a>
                <!-- <div class="hidden xl:flex items-center gap-3">
                    <div>
                        <a href="tel:+919876543210"
                            class="text-[16px] font-600 tracking-wide text-[#fff] hover:text-primary transition-colors flex items-center gap-1.5"
                            aria-label="Call +91 95144 05144">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            +91 95144 05144
                        </a>
                        <a href="tel:04224953010"
                            class="text-[16px] font-600 tracking-wide text-[#fff] hover:text-primary transition-colors flex items-center gap-1.5"
                            aria-label="Call 0422-4953010">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            0422-4953010
                        </a>
                    </div> -->

                    <button command="show-modal" commandfor="dialog"
                        class="btn-primary px-5 py-2.5 rounded-lg text-[13px] font-700 tracking-wide hidden xl:inline-flex items-center gap-2">
                        <?php esc_html_e('Book Free Trial', 'evolution-fitness'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </button>
                    <!-- Mobile Hamburger Menu Button -->
                    <button id="mobile-menu-btn" class="xl:hidden p-2 text-foreground z-50 relative"
                        aria-label="<?php esc_attr_e('Open menu', 'evolution-fitness'); ?>">
                        <div class="w-6 flex flex-col gap-1.5 transition-all">
                            <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                            <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                            <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                        </div>
                    </button>
                </div>

            </div>
        </nav>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu-overlay"
            class="fixed inset-0 z-40 bg-background/98 backdrop-blur-xl flex flex-col justify-center items-center opacity-0 pointer-events-none transition-all duration-500">
            <div class="flex flex-col gap-6 text-center px-8 w-full max-w-sm">
                <?php
                if ($has_menu) {
                    foreach ($menu_items as $item) {
                ?>
                        <a href="<?php echo esc_url($item->url); ?>"
                            class="font-display text-2xl font-700 uppercase tracking-tight text-foreground hover:text-primary transition-colors duration-200">
                            <?php echo esc_html($item->title); ?>
                        </a>
                    <?php
                    }
                } else {
                    foreach ($fallback_links as $link) {
                    ?>
                        <a href="<?php echo esc_url($link['href']); ?>"
                            class="font-display text-2xl font-700 uppercase tracking-tight text-foreground hover:text-primary transition-colors duration-200">
                            <?php echo esc_html($link['label']); ?>
                        </a>
                <?php
                    }
                }
                ?>
                <button command="show-modal" commandfor="dialog"
                    class="btn-primary mt-4 px-8 py-4 rounded-xl text-base font-700 tracking-wide text-center flex items-center justify-center gap-4 w-max mx-auto">
                    <?php esc_html_e('Book Free Trial', 'evolution-fitness'); ?>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- popup form -->
        <el-dialog>
            <dialog id="dialog" aria-labelledby="dialog-title" class="fixed inset-0 px-5 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

                <div tabindex="0" id="hero-form" class="glass-card rounded-2xl p-7 border border-white/10 max-w-lg mx-auto mt-35">
                    <el-dialog-panel class="relative transform">

                        <button type="button" command="close" commandfor="dialog" class="inline-flex justify-center absolute top-0 right-0">
                            <img src="http://staging.one2onetaxi.com/wp-content/uploads/2026/08/circle-close-multiple-svgrepo-com.svg" alt="" class="w-8">
                        </button>

                        <div class="mb-6" id="form-header-wrap">
                            <?php if ($form_badge): ?>
                                <span class="section-label block mb-2"><?php echo esc_html($form_badge); ?></span>
                            <?php endif; ?>

                            <?php if ($form_title): ?>
                                <h2 class="text-2xl font-700 text-foreground text-white leading-tight">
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
                    </el-dialog-panel>
                </div>
            </dialog>
        </el-dialog>

        <!-- Main Content Container wrapper -->
        <div id="content" class="site-content">
            <main id="primary-content" class="site-main overflow-x-hidden">