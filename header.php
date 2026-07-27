<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <!-- SEO Meta Tags -->
    <?php
    $site_desc = get_bloginfo('description', 'display');
    if (empty($site_desc)) {
        $site_desc = esc_html__("Evolution Fitness Club in Saibaba Colony, Coimbatore offers premium gym, personal training, yoga & zumba. 5000+ members trained. Book your free trial today.", "evolution-fitness");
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <!-- Schema-ready JSON-LD -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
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
                    aria-label="Evolution Fitness Club Home">
                    <img src="http://localhost/evolution-fitness/wp-content/uploads/2026/07/evalution-fitness.svg"
                        alt="" class="w-[180px] invert">
                    <!--<   ?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        // Custom inline SVGs representing our logo icon
                        ?>
                        <div class="flex items-center cursor-pointer hover:opacity-80 transition-opacity flex-shrink-0"
                            id="logo-icon-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" fill="none" viewBox="0 0 48 46" class="flex-shrink-0">
                            <path fill="var(--primary)" d="M25.946 44.938c-.664.845-2.021.375-2.021-.698V33.937a2.26 2.26 0 0 0-2.262-2.262H10.287c-.92 0-1.456-1.04-.92-1.788l7.48-10.471c1.07-1.497 0-3.578-1.842-3.578H1.237c-.92 0-1.456-1.04-.92-1.788L10.013.474c.214-.297.556-.474.92-.474h28.894c.92 0 1.456 1.04.92 1.788l-7.48 10.471c-1.07 1.498 0 3.579 1.842 3.579h11.377c.943 0 1.473 1.088.89 1.83L25.947 44.94z" />
                        </svg>
                            <img src="http://localhost/evolution-fitness/wp-content/uploads/2026/07/evalution-fitness.svg"
                                alt="">
                        </div>
                         <div class="flex flex-col">
                        <span class="font-display text-lg font-800 tracking-tight text-foreground leading-none">
                            Evolution<span class="text-primary">.</span>
                        </span>
                        <span class="text-[#888888] text-[9px] tracking-[0.18em] uppercase font-500 leading-none mt-0.5">
                            Fitness Club
                        </span>
                    </div> -->
                    <!-- <`?php
                    }
                    ?> -->
                </a>

                <!-- Desktop Nav Menu -->
                <div class="hidden lg:flex items-center gap-8">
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
                                        class="text-[13px] font-500 tracking-wide text-[#888888] hover:text-foreground transition-colors duration-200 relative group">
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
                            array('label' => 'Home', 'href' => 'http://localhost/evolution-fitness/'),
                            array('label' => 'Services', 'href' => 'http://localhost/evolution-fitness/#programs'),
                            array('label' => 'Transformations', 'href' => 'http://localhost/evolution-fitness/#transformations'),
                            array('label' => 'Membership', 'href' => 'http://localhost/evolution-fitness/membership/'),
                            array('label' => 'Blog', 'href' => esc_url(evolution_fitness_get_posts_page_link())),
                            array('label' => 'Contact', 'href' => 'http://localhost/evolution-fitness/#contact'),
                        );
                        foreach ($fallback_links as $link) {
                            ?>
                            <a href="<?php echo esc_url($link['href']); ?>"
                                class="text-[13px] font-500 tracking-wide text-[#888888] hover:text-foreground transition-colors duration-200 relative group">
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
                <div class="hidden lg:flex items-center gap-3">
                    <a href="tel:+919876543210"
                        class="text-[12px] font-600 tracking-wide text-[#888888] hover:text-primary transition-colors flex items-center gap-1.5"
                        aria-label="Call +91 98765 43210">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        +91 98765 43210
                    </a>
                    <a href="#hero-form"
                        class="btn-primary px-5 py-2.5 rounded-lg text-[13px] font-700 tracking-wide inline-flex items-center gap-2">
                        <?php esc_html_e('Book Free Trial', 'evolution-fitness'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Mobile Hamburger Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 text-foreground z-50 relative"
                    aria-label="<?php esc_attr_e('Open menu', 'evolution-fitness'); ?>">
                    <div class="w-6 flex flex-col gap-1.5 transition-all">
                        <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                        <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                        <span class="h-0.5 bg-current rounded transition-all duration-300"></span>
                    </div>
                </button>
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
                            class="font-display text-4xl font-700 uppercase tracking-tight text-foreground hover:text-primary transition-colors duration-200">
                            <?php echo esc_html($item->title); ?>
                        </a>
                    <?php
                    }
                } else {
                    foreach ($fallback_links as $link) {
                    ?>
                        <a href="<?php echo esc_url($link['href']); ?>"
                            class="font-display text-4xl font-700 uppercase tracking-tight text-foreground hover:text-primary transition-colors duration-200">
                            <?php echo esc_html($link['label']); ?>
                        </a>
                <?php
                    }
                }
                ?>
                <a href="#hero-form"
                    class="btn-primary mt-4 px-8 py-4 rounded-xl text-base font-700 tracking-wide text-center">
                    <?php esc_html_e('Book Free Trial', 'evolution-fitness'); ?>
                </a>
            </div>
        </div>

        <!-- Main Content Container wrapper -->
        <div id="content" class="site-content">
            <main id="primary-content" class="site-main">