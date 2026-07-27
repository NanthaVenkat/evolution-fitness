<?php
/**
 * Template part for displaying the Google Reviews Section
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$reviews = array(
	array(
		'name'       => esc_html__( 'Murugan Chandrasekaran', 'evolution-fitness' ),
		'date'       => esc_html__( '2 weeks ago', 'evolution-fitness' ),
		'rating'     => 5,
		'text'       => esc_html__( "Best gym in Coimbatore, no doubt. The trainers are incredibly knowledgeable and the equipment is top-notch. I lost 15 kg in 5 months under Senthil sir's guidance. Highly recommended!", 'evolution-fitness' ),
		'avatar'     => 'https://img.rocket.new/generatedImages/rocket_gen_img_19b845b22-1763296400025.png',
		'avatar_alt' => esc_html__( 'Profile photo of male reviewer with short hair, neutral background', 'evolution-fitness' )
	),
	array(
		'name'       => esc_html__( 'Anitha Subramanian', 'evolution-fitness' ),
		'date'       => esc_html__( '1 month ago', 'evolution-fitness' ),
		'rating'     => 5,
		'text'       => esc_html__( "I joined for yoga classes and ended up doing zumba and strength training too! Priya ma'am is exceptional. The ladies' zone is clean, safe, and well-maintained. Worth every rupee.", 'evolution-fitness' ),
		'avatar'     => 'https://img.rocket.new/generatedImages/rocket_gen_img_1d40a5802-1766172527262.png',
		'avatar_alt' => esc_html__( 'Profile photo of female reviewer, warm smile, natural lighting', 'evolution-fitness' )
	),
	array(
		'name'       => esc_html__( 'Balakrishnan Vikram', 'evolution-fitness' ), // Vikram Balakrishnan
		'date'       => esc_html__( '3 weeks ago', 'evolution-fitness' ),
		'rating'     => 5,
		'text'       => esc_html__( "Shifted from a big chain gym to Evolution and the difference is night and day. Personal attention, proper form correction, and real results. The AI workout plan tool is surprisingly accurate!", 'evolution-fitness' ),
		'avatar'     => 'https://img.rocket.new/generatedImages/rocket_gen_img_1089ae9e1-1773077689564.png',
		'avatar_alt' => esc_html__( 'Profile photo of male reviewer with glasses, professional appearance', 'evolution-fitness' )
	),
	array(
		'name'       => esc_html__( 'Meenakshi Rajan', 'evolution-fitness' ),
		'date'       => esc_html__( '5 days ago', 'evolution-fitness' ),
		'rating'     => 5,
		'text'       => esc_html__( 'The facilities are premium, the trainers are certified and caring. My BMI has improved dramatically in just 3 months. The free trial convinced me to sign up immediately.', 'evolution-fitness' ),
		'avatar'     => 'https://img.rocket.new/generatedImages/rocket_gen_img_1601ae6e1-1768399301534.png',
		'avatar_alt' => esc_html__( 'Profile photo of female reviewer, confident expression, casual setting' )
	),
	array(
		'name'       => esc_html__( 'Karthikeyan Pillai', 'evolution-fitness' ),
		'date'       => esc_html__( '2 months ago', 'evolution-fitness' ),
		'rating'     => 5,
		'text'       => esc_html__( "Rajesh sir's HIIT program is brutal but results are insane. Down 20 kg, up in energy. The nutrition guidance included in the premium plan is worth the extra cost alone.", 'evolution-fitness' ),
		'avatar'     => 'https://img.rocket.new/generatedImages/rocket_gen_img_1195c183c-1772228301393.png',
		'avatar_alt' => esc_html__( 'Profile photo of male reviewer, athletic build, outdoor setting', 'evolution-fitness' )
	),
);
?>
<section id="reviews" class="py-24 lg:py-32 px-6">
    <div class="max-w-[1200px] mx-auto">
        
        <!-- Header & Brand Widget -->
        <div class="text-center mb-14 reveal">
            
            <!-- Google Rating Widget -->
            <div class="inline-flex items-center gap-3 px-6 py-3 rounded-2xl bg-secondary border border-border mb-8">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4" />
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853" />
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05" />
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335" />
                </svg>
                <div class="flex flex-col items-start text-left">
                    <div class="flex items-center gap-1.5">
                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="#FBBC05">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                        <?php endfor; ?>
                        <span class="text-foreground font-800 text-base ml-1">4.9</span>
                    </div>
                    <span class="text-[11px] text-[#888888]"><?php esc_html_e( 'Based on 340+ Google Reviews', 'evolution-fitness' ); ?></span>
                </div>
            </div>
            
            <h2 class="text-section-title font-800 text-foreground leading-tight">
                <?php esc_html_e( 'What Members', 'evolution-fitness' ); ?> <span class="text-primary"><?php esc_html_e( 'Say.', 'evolution-fitness' ); ?></span>
            </h2>
        </div>

        <!-- Slider Reviews Wrapper -->
        <!-- <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 min-h-[300px]">
            <`?php foreach ( $reviews as $index => $review ) : 
                // Initially show first three, hide others
                $card_class = $index < 3 ? 'review-slide-card glass-card rounded-2xl p-6 border border-border flex flex-col gap-4 reveal' : 'review-slide-card glass-card rounded-2xl p-6 border border-border flex flex-col gap-4 reveal hidden';
                ?>
                <div class="<`?php echo esc_attr( $card_class ); ?>" style="transition-delay: <`?php echo esc_attr( ( $index % 3 ) * 100 ); ?>ms;">
                    
                    <div class="flex gap-0.5" aria-label="<`?php echo sprintf( esc_attr__( '%d out of 5 stars', 'evolution-fitness' ), $review['rating'] ); ?>">
                        <`?php for ( $s = 0; $s < $review['rating']; $s++ ) : ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="#FBBC05" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                        <`?php endfor; ?>
                    </div>

                    <p class="text-sm text-[#888888] leading-relaxed flex-1">
                        &quot;<`?php echo esc_html( $review['text'] ); ?>&quot;
                    </p>

                    <div class="flex items-center gap-3 pt-3 border-t border-border">
                        <div class="w-10 h-10 rounded-full overflow-hidden flex-shrink-0 border border-border relative">
                            <img src="<`?php echo esc_url( $review['avatar'] ); ?>" 
                                 alt="<`?php echo esc_attr( $review['avatar_alt'] ); ?>" 
                                 class="object-cover w-full h-full absolute inset-0"
                                 loading="lazy" />
                        </div>
                        <div class="text-left">
                            <span class="text-sm font-700 text-foreground block leading-tight"><`?php echo esc_html( $review['name'] ); ?></span>
                            <span class="text-[11px] text-[#888888]"><`?php echo esc_html( $review['date'] ); ?></span>
                        </div>
                    </div>
                </div>
            <`?php endforeach; ?>
        </div> -->

        <!-- Slider Controls Navigation -->
        <!-- <div class="flex items-center justify-center gap-4">
            <button id="reviews-prev-btn" class="w-10 h-10 rounded-xl border border-border flex items-center justify-center text-[#888888] hover:text-foreground hover:border-primary transition-all" aria-label="<`?php esc_attr_e( 'Previous reviews', 'evolution-fitness' ); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </button>
            
            <div class="flex gap-2">
                <`?php foreach ( $reviews as $index => $r ) : 
                    $dot_class = $index === 0 ? 'review-dot-indicator h-1.5 rounded-full transition-all duration-300 w-6 bg-primary' : 'review-dot-indicator h-1.5 rounded-full transition-all duration-300 w-1.5 bg-border hover:bg-muted-foreground';
                    ?>
                    <button class="<`?php echo esc_attr( $dot_class ); ?>" aria-label="<`?php echo sprintf( esc_attr__( 'Go to review %d', 'evolution-fitness' ), $index + 1 ); ?>"></button>
                <`?php endforeach; ?>
            </div>

            <button id="reviews-next-btn" class="w-10 h-10 rounded-xl border border-border flex items-center justify-center text-[#888888] hover:text-foreground hover:border-primary transition-all" aria-label="<`?php esc_attr_e( 'Next reviews', 'evolution-fitness' ); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        </div> -->

        <!-- External link -->
        <!-- <div class="text-center mt-8">
            <a href="https://g.page/r/evolution-fitness-coimbatore" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-primary font-600 hover:underline underline-offset-4">
                <   ?php esc_html_e( 'Read All 340+ Reviews on Google', 'evolution-fitness' ); ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>
        </div> -->

    </div>
</section>
