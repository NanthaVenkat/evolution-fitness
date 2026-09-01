<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link http://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
</main><!-- #primary-content -->
</div><!-- #content -->

<!-- Theme Footer -->
<footer class="border-t border-border py-16 px-6"
    aria-label="<?php esc_attr_e('Site Footer', 'evolution-fitness'); ?>"
    style="backdrop-filter: blur(12px); background-color: #ffffff08;">
    <div class="max-w-[1200px] mx-auto">

        <!-- Bento Split Column Layout -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8">

            <!-- Left: Branding -->
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 48 46" class="flex-shrink-0">
                            <path fill="var(--primary)" d="M25.946 44.938c-.664.845-2.021.375-2.021-.698V33.937a2.26 2.26 0 0 0-2.262-2.262H10.287c-.92 0-1.456-1.04-.92-1.788l7.48-10.471c1.07-1.497 0-3.578-1.842-3.578H1.237c-.92 0-1.456-1.04-.92-1.788L10.013.474c.214-.297.556-.474.92-.474h28.894c.92 0 1.456 1.04.92 1.788l-7.48 10.471c-1.07 1.498 0 3.579 1.842 3.579h11.377c.943 0 1.473 1.088.89 1.83L25.947 44.94z" />
                        </svg>
                        <span class="font-display text-xl font-800 tracking-tight text-foreground">
                            Evolution<span class="text-primary">.</span>
                        </span> -->
                    <img
                        src="http://localhost/evolution-fitness/wp-content/uploads/2026/07/evolution-fitness-3.png"
                        alt="Evolutions Fitness Club"
                        class="w-[180px]">
                </div>
                <p class="text-[#888888] text-bases font-400 max-w-xs leading-relaxed">
                    <?php esc_html_e("Saibaba Colony's premium fitness destination since 2017.", "evolution-fitness"); ?>
                </p>
            </div>

            <!-- Middle: Navigation Links -->
            <!-- <div class="flex flex-wrap gap-x-8 gap-y-3">
                <`?php
                $footer_links = array(
                    array('label' => 'Services', 'href' => '#programs'),
                    array('label' => 'Membership', 'href' => 'http://staging.one2onetaxi.com/membership/'),
                    array('label' => 'Trainers', 'href' => '#trainers'),
                    array('label' => 'Contact', 'href' => '#contact'),
                );
                foreach ($footer_links as $link) {
                ?>
                    <a href="<`?php echo esc_url($link['href']); ?>"
                        class="text-base font-500 text-[#888888] hover:text-foreground transition-colors min-h-[44px] flex items-center">
                        <`?php echo esc_html($link['label']); ?>
                    </a>
                <`?php
                }
                ?>
            </div> -->

            <div class="space-y-6">

                <!-- Right: Social Media -->
                <div class="flex items-center gap-3">
                    <!-- Facebook -->
                    <a href="http://www.facebook.com/evolutionsfitnessclubs" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="w-10 h-10 rounded-lg border border-border flex items-center justify-center text-[#888888] hover:text-primary hover:border-primary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary hover:brightness-0 hover:invert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                    </a>
                    <!-- Instagram -->
                    <a href="http://www.instagram.com/evolutionsfitness/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="w-10 h-10 rounded-lg border border-border flex items-center justify-center text-[#888888] hover:text-primary hover:border-primary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary hover:brightness-0 hover:invert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                        </svg>
                    </a>
                    <!-- YouTube -->
                    <a href="http://www.youtube.com/channel/UCCwfEXlYfuFBlu-dm1nhh5g/videos" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                        class="w-10 h-10 rounded-lg border border-border flex items-center justify-center text-[#888888] hover:text-primary hover:border-primary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary hover:brightness-0 hover:invert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z" />
                            <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" />
                        </svg>
                    </a>
                    <!-- Pinterest -->
                    <a href="http://in.pinterest.com/evolutionsfitnessclub/_created/" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                        class="w-10 h-10 rounded-lg border border-border flex items-center justify-center text-[#888888] hover:text-primary hover:border-primary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary hover:brightness-0 hover:invert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8.5 21c.5-1.4 1.9-6.7 1.9-6.7" />
                            <path d="M10.4 14.3c.4 1.1 1.4 2 2.9 2 3.2 0 5.4-2.9 5.4-6.4 0-2.9-2.4-5.9-6.2-5.9C7.9 4 5 6.6 5 9.9c0 1.6.9 3 2.1 3.7" />
                        </svg>
                    </a>
                    <!-- WhatsApp -->
                    <a href="http://api.whatsapp.com/send?phone=919514405144" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                        class="w-10 h-10 rounded-lg border border-border flex items-center justify-center text-[#888888] hover:text-primary hover:border-primary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary hover:brightness-0 hover:invert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.6 6.32A8.86 8.86 0 0 0 12.05 4a8.94 8.94 0 0 0-7.75 13.4L3 21l3.72-1.24a8.9 8.9 0 0 0 4.32 1.1h.01a8.94 8.94 0 0 0 6.55-15.54z" />
                            <path d="M9.5 8.8c.2-.4.4-.4.6-.4h.4c.15 0 .35 0 .5.4.2.5.6 1.4.65 1.5.06.1.1.25.02.4-.08.15-.13.25-.25.38-.13.14-.27.3-.38.4-.13.13-.26.27-.11.53.15.27.68 1.1 1.46 1.78.98.9 1.8 1.18 2.07 1.3.27.14.43.12.6-.07.16-.2.68-.78.87-1.05.18-.27.36-.22.6-.13.27.1 1.65.78 1.93.92.28.14.46.2.53.32.07.13.07.72-.17 1.4-.24.68-1.4 1.3-1.95 1.38-.5.08-1.13.11-1.83-.12a15.5 15.5 0 0 1-5.86-3.68 16.3 16.3 0 0 1-3.15-4.05c-.32-.55-.65-1.2-.65-1.9 0-.83.42-1.2.57-1.37.15-.16.32-.2.43-.2z" />
                        </svg>
                    </a>
                </div>

                <!-- Desktop CTA -->
                <div class="space-y-2">

                    <!-- <h1 class="mb-2 text-xl font-medium text-primary">Contact</h1> -->

                    <a href="tel:+919876543210"
                        class="text-[16px] font-600 tracking-wide text-[#fff] hover:text-primary transition-colors flex items-center gap-1.5"
                        aria-label="Call 0422-4953010">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        0422-4953010
                    </a>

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
                </div>
            </div>
        </div>

        <!-- Bottom Copyright & Policies Row -->
        <div class="mt-10 pt-6 border-t border-border flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-[#888888] text-base">
                <?php echo sprintf(esc_html__('© %d Evolutions Fitness Club. All rights reserved.', 'evolution-fitness'), date('Y')); ?>
            </p>
            <div class="flex items-center gap-6 text-base text-[#888888]">
                <a href="#"
                    class="hover:text-foreground transition-colors"><?php esc_html_e('Privacy Policy', 'evolution-fitness'); ?></a>
                <a href="#"
                    class="hover:text-foreground transition-colors"><?php esc_html_e('Terms of Use', 'evolution-fitness'); ?></a>
            </div>
        </div>

    </div>
</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>

</html>