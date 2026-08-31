<?php

/**
 * Template part for displaying the Location and Contact Section
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Fetch header values from ACF or fallback to default translations
$section_label = get_field('contact_section_label') ?: esc_html__('Find Us', 'evolution-fitness');
$title_line_1  = get_field('contact_title_line_1') ?: esc_html__('Visit', 'evolution-fitness');
$title_line_hl = get_field('contact_title_highlight') ?: esc_html__('Evolutions Fitness Club', 'evolution-fitness');

// Google Maps Embed & Directions Link
$map_iframe_src  = get_field('contact_map_iframe_src') ?: 'http://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.2!2d76.9558!3d11.0168!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sSaibaba+Colony+Coimbatore!5e0!3m2!1sen!2sin!4v1718000000000!5m2!1sen!2sin';
$directions_url  = get_field('contact_directions_url') ?: 'http://www.google.com/maps/dir/?api=1&destination=Saibaba+Colony+Coimbatore+Tamil+Nadu';

// Address Card
$address_html = get_field('contact_address_text') ?: "No. 14/2, Mettupalayam Road,<br />Saibaba Colony, Coimbatore – 641 011,<br />Tamil Nadu, India";

// Contact Methods
$phone_number   = get_field('contact_phone_number') ?: '+91 9514405144';
$phone_display  = get_field('contact_phone_display') ?: '+91 9514405144';
$phone_lan = get_field('contact_phone_lan') ?: '0422-4953010';
$clean_phone    = preg_replace('/[^0-9+]/', '', $phone_number);

$wa_number      = get_field('contact_whatsapp_number') ?: '91 9514405144';
$wa_message     = get_field('contact_whatsapp_message') ?: 'Hi! I want to know more about Evolutions Fitness Club';
$clean_wa       = preg_replace('/[^0-9]/', '', $wa_number);

// Business Hours Setup (ACF Repeater with Fallback)
$default_hours = array(
    array('day' => esc_html__('Monday – Friday', 'evolution-fitness'), 'time' => '5:30 AM – 10:00 PM'),
    array('day' => esc_html__('Saturday', 'evolution-fitness'),        'time' => '6:00 AM – 9:00 PM'),
    array('day' => esc_html__('Sunday', 'evolution-fitness'),          'time' => '7:00 AM – 7:00 PM'),
    array('day' => esc_html__('Public Holidays', 'evolution-fitness'), 'time' => '8:00 AM – 6:00 PM'),
);

$acf_hours = get_field('contact_business_hours');
$hours     = array();

if (! empty($acf_hours) && is_array($acf_hours)) {
    foreach ($acf_hours as $item) {
        if (! empty($item['day_label']) && ! empty($item['time_range'])) {
            $hours[] = array(
                'day'  => $item['day_label'],
                'time' => $item['time_range'],
            );
        }
    }
} else {
    $hours = $default_hours;
}
?>
<section id="contact" class="py-24 px-6">
    <div class="max-w-[1200px] mx-auto">

        <!-- Header -->
        <div class="text-center mb-14 reveal">
            <?php if ($section_label) : ?>
                <span class="section-label block mb-3"><?php echo esc_html($section_label); ?></span>
            <?php endif; ?>

            <h2 class="text-section-title font-800 text-foreground leading-tight">
                <?php echo esc_html($title_line_1); ?>
                <span class="text-primary"><?php echo esc_html($title_line_hl); ?></span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">

            <!-- Left: Google Map embed -->
            <div class="reveal-left rounded-2xl overflow-hidden border border-border min-h-[400px] lg:min-h-[480px]">
                <iframe
                    src="<?php echo esc_url($map_iframe_src); ?>"
                    width="100%"
                    height="100%"
                    style="min-height: 420px; border: 0; filter: invert(90%) hue-rotate(180deg);"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="<?php esc_attr_e('Evolutions Fitness Club Location — Saibaba Colony, Coimbatore', 'evolution-fitness'); ?>"></iframe>
            </div>

            <!-- Right: Contact Cards -->
            <div class="reveal-right flex flex-col gap-6">

                <!-- Address card -->
                <div class="glass-card rounded-2xl p-6 border border-border flex gap-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-1"><?php esc_html_e('Address', 'evolution-fitness'); ?></span>
                        <p class="text-sm text-foreground font-500 leading-relaxed">
                            <?php echo wp_kses_post($address_html); ?>
                        </p>
                    </div>
                </div>

                <!-- Business Hours card -->
                <?php if (! empty($hours)) : ?>
                    <div class="glass-card rounded-2xl p-6 border border-border">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider"><?php esc_html_e('Business Hours', 'evolution-fitness'); ?></span>
                        </div>
                        <div class="flex flex-col gap-2.5">
                            <?php foreach ($hours as $h) : ?>
                                <div class="flex items-center justify-between text-sm border-b border-border pb-2 last:border-0 last:pb-0">
                                    <span class="text-[#888888] font-400"><?php echo esc_html($h['day']); ?></span>
                                    <span class="text-foreground font-600"><?php echo esc_html($h['time']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Contact methods links -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Phone -->
                    <?php if ($clean_phone && $phone_lan) : ?>
                        <div class="glass-card rounded-2xl p-5 border border-border flex flex-col gap-3 hover:border-primary/30 transition-all duration-200 group text-left">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-0.5"><?php esc_html_e('Call Us', 'evolution-fitness'); ?></span>
                                <a href="tel:<?php echo esc_attr($clean_phone); ?>" class="text-sm font-700 text-foreground group-hover:text-primary transition-colors"><?php echo esc_html($phone_display); ?></a><br>
                                <a href="tel:<?php echo esc_attr($$phone_lan); ?>" class="text-sm font-700 text-foreground group-hover:text-primary transition-colors"><?php echo esc_html($phone_lan); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- WhatsApp -->
                    <?php if ($clean_wa) : ?>
                        <a href="http://wa.me/<?php echo esc_attr($clean_wa); ?>?text=<?php echo rawurlencode($wa_message); ?>" target="_blank" rel="noopener noreferrer" class="glass-card rounded-2xl p-5 border border-border flex flex-col gap-3 hover:border-primary/30 transition-all duration-200 group text-left">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--primary)">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-[11px] font-700 text-[#888888] uppercase tracking-wider block mb-0.5"><?php esc_html_e('WhatsApp', 'evolution-fitness'); ?></span>
                                <span class="text-sm font-700 text-foreground group-hover:text-primary transition-colors"><?php esc_html_e('Chat Now', 'evolution-fitness'); ?></span>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Google Maps Directions Link Button -->
                <!-- <`?php if ($directions_url) : ?>
                    <a href="<`?php echo esc_url($directions_url); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary w-full py-4 rounded-xl text-[14px] font-700 tracking-wide text-center flex items-center justify-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="3 11 22 2 13 21 11 13 3 11" />
                        </svg>
                        <`?php esc_html_e('Get Directions on Google Maps', 'evolution-fitness'); ?>
                    </a>
                <`?php endif; ?> -->
            </div>

        </div>
    </div>
</section>