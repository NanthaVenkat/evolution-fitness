<?php
/**
 * Template part for displaying the Final CTA Section
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Fetch header values from ACF or fall back to defaults
$section_label  = get_field( 'cta_section_label' ) ?: esc_html__( 'Start Today', 'evolution-fitness' );
$title_line_1   = get_field( 'cta_title_line_1' ) ?: esc_html__( 'Ready To Transform', 'evolution-fitness' );
$title_line_2   = get_field( 'cta_title_line_2' ) ?: esc_html__( 'Your Life?', 'evolution-fitness' );
$description    = get_field( 'cta_description' ) ?: esc_html__( 'Join 5,000+ members who chose Evolution Fitness Club and never looked back. Your first trial session is completely free — no commitment required.', 'evolution-fitness' );

// Action buttons setup
$btn_trial_text = get_field( 'cta_btn_trial_text' ) ?: esc_html__( 'Book Free Trial', 'evolution-fitness' );
$btn_trial_url  = get_field( 'cta_btn_trial_url' ) ?: '#hero-form';

$phone_number   = get_field( 'cta_phone_number' ) ?: '+919876543210';
$btn_call_text  = get_field( 'cta_btn_call_text' ) ?: esc_html__( 'Call Now', 'evolution-fitness' );

$wa_number      = get_field( 'cta_whatsapp_number' ) ?: '919876543210';
$wa_message     = get_field( 'cta_whatsapp_message' ) ?: 'Hi! I want to book a free trial at Evolution Fitness Club';

// Clean numbers for tel: and wa.me URIs
$clean_phone    = preg_replace( '/[^0-9+]/', '', $phone_number );
$clean_wa       = preg_replace( '/[^0-9]/', '', $wa_number );

// Trust points setup (ACF Repeater with static fallback)
$acf_trust_points = get_field( 'cta_trust_points' );
$cta_trust        = array();

if ( ! empty( $acf_trust_points ) && is_array( $acf_trust_points ) ) {
    foreach ( $acf_trust_points as $point ) {
        if ( ! empty( $point['point_text'] ) ) {
            $cta_trust[] = $point['point_text'];
        }
    }
} else {
    $cta_trust = array(
        esc_html__( 'No Joining Fee This Month', 'evolution-fitness' ),
        esc_html__( 'Free Trial — No Credit Card', 'evolution-fitness' ),
        esc_html__( '7-Day Money Back Guarantee', 'evolution-fitness' ),
    );
}
?>
<section class="py-24 lg:py-32 px-6 relative overflow-hidden bg-secondary border-y border-border">
    <!-- Background accent blobs -->
    <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[500px] h-[500px] blob-accent opacity-15 pointer-events-none"></div>
    <div class="absolute top-1/2 right-1/4 -translate-y-1/2 w-[300px] h-[300px] blob-accent opacity-10 pointer-events-none"></div>

    <div class="max-w-[1200px] mx-auto relative z-10 text-center">
        <div class="reveal">
            
            <?php if ( $section_label ) : ?>
                <span class="section-label block mb-4"><?php echo esc_html( $section_label ); ?></span>
            <?php endif; ?>
            
            <h2 class="text-hero-xl font-800 text-foreground leading-[1.05] mb-6">
                <?php echo esc_html( $title_line_1 ); ?><br />
                <span class="text-primary accent-glow-text"><?php echo esc_html( $title_line_2 ); ?></span>
            </h2>
            
            <?php if ( $description ) : ?>
                <p class="text-lg text-[#888888] max-w-xl mx-auto leading-relaxed mb-10">
                    <?php echo esc_html( $description ); ?>
                </p>
            <?php endif; ?>

            <!-- Buttons Row -->
            <div class="flex flex-wrap items-center justify-center gap-4 mb-12">
                
                <!-- Main trial CTA -->
                <?php if ( $btn_trial_text ) : ?>
                    <a href="<?php echo esc_url( $btn_trial_url ); ?>" class="btn-primary px-10 py-4 rounded-xl text-[16px] font-700 tracking-wide inline-flex items-center gap-2">
                        <?php echo esc_html( $btn_trial_text ); ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                <?php endif; ?>
                
                <!-- Call -->
                <?php if ( $clean_phone ) : ?>
                    <a href="tel:<?php echo esc_attr( $clean_phone ); ?>" class="btn-outline px-10 py-4 rounded-xl text-[16px] font-600 inline-flex items-center gap-2">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.81-.81a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <?php echo esc_html( $btn_call_text ); ?>
                    </a>
                <?php endif; ?>

                <!-- WhatsApp -->
                <?php if ( $clean_wa ) : ?>
                    <a href="https://wa.me/<?php echo esc_attr( $clean_wa ); ?>?text=<?php echo rawurlencode( $wa_message ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 px-10 py-4 rounded-xl border border-white/15 text-foreground font-600 text-[16px] hover:border-primary hover:text-primary transition-all duration-300 bg-white/3">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                        </svg>
                        WhatsApp
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mini trust row -->
            <?php if ( ! empty( $cta_trust ) ) : ?>
                <div class="flex flex-wrap items-center justify-center gap-8 pt-8 border-t border-border">
                    <?php foreach ( $cta_trust as $item ) : ?>
                        <div class="flex items-center gap-2 text-sm text-[#888888]">
                            <span class="text-primary font-800" role="img" aria-label="<?php esc_attr_e( 'Yes', 'evolution-fitness' ); ?>">✓</span>
                            <span><?php echo esc_html( $item ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>