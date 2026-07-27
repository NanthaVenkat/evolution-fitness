<?php
/**
 * Template part for displaying the Why Choose Us section
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$benefits = array(
	esc_html__( 'Certified Trainers with 5+ years experience each', 'evolution-fitness' ),
	esc_html__( 'Modern Equipment — 200+ machines & free weights', 'evolution-fitness' ),
	esc_html__( 'Customized Workout Plans for every body type', 'evolution-fitness' ),
	esc_html__( 'Scientific Weight Loss Programs with nutrition guidance', 'evolution-fitness' ),
	esc_html__( 'Separate Ladies & Gents Training Zones', 'evolution-fitness' ),
	esc_html__( 'Daily Yoga, Zumba & Group Fitness Classes', 'evolution-fitness' ),
);
?>
<section id="about" class="py-24 lg:py-32 px-6 max-w-[1200px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

        <!-- Left Column: Walkthrough Video Placeholder -->
        <div class="reveal-left relative">
            <div id="video-player-wrap" class="relative rounded-2xl overflow-hidden aspect-video cursor-pointer group border border-white/10">
                <div id="video-placeholder-trigger" class="w-full h-full relative">
                    <img src="https://images.unsplash.com/photo-1599121118834-14b8ab00020c" 
                         alt="<?php esc_attr_e( 'Bright modern gym floor with rows of treadmills and weight machines, well-lit open space, premium fitness equipment', 'evolution-fitness' ); ?>" 
                         class="object-cover w-full h-full transition-transform duration-700 group-hover:scale-105" />
                    
                    <!-- Dark overlay -->
                    <div class="absolute inset-0 bg-black/40"></div>

                    <!-- Play icon -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-20 h-20 rounded-full bg-primary/90 flex items-center justify-center shadow-2xl animate-pulse-glow group-hover:scale-110 transition-transform duration-300">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--primary-foreground)">
                                <polygon points="5 3 19 12 5 21 5 3" />
                            </svg>
                        </div>
                    </div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="text-xs font-600 text-white/80 tracking-wider uppercase">
                            <?php esc_html_e( '▶ Gym Walkthrough — 2 min', 'evolution-fitness' ); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Floating stat badge (Visible on desktop) -->
            <div class="absolute -bottom-6 -right-6 glass-card rounded-2xl p-5 border border-[#222222] animate-badge hidden lg:block">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="text-xl" role="img" aria-hidden="true">🏆</span>
                    </div>
                    <div>
                        <span class="text-xl font-800 text-primary block leading-none"><?php echo date('y') - 11 ?>+</span>
                        <span class="text-xs text-[#888888] font-500"><?php esc_html_e( 'Years of Excellence', 'evolution-fitness' ); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Copy & Staggered Benefits List -->
        <div class="reveal-right flex flex-col gap-8">
            <div>
                <span class="section-label block mb-3"><?php esc_html_e( 'Why Choose Us', 'evolution-fitness' ); ?></span>
                <h2 class="text-section-title font-800 text-foreground leading-tight">
                    <?php esc_html_e( 'Not Just a Gym —', 'evolution-fitness' ); ?><br />
                    <span class="text-primary"><?php esc_html_e( 'A Transformation', 'evolution-fitness' ); ?></span> <?php esc_html_e( 'Engine.', 'evolution-fitness' ); ?>
                </h2>
                <p class="text-[#888888] text-base leading-relaxed mt-4 max-w-md">
                    <?php esc_html_e( "We've been engineering real fitness results for Coimbatore since 2009. Every program, every trainer, every rep — designed for measurable outcomes.", 'evolution-fitness' ); ?>
                </p>
            </div>

            <!-- Benefits List -->
            <ul class="flex flex-col gap-4">
                <?php foreach ( $benefits as $index => $benefit ) : 
                    $split_benefit = explode( '—', $benefit );
                    $bold_part = isset( $split_benefit[0] ) ? trim( $split_benefit[0] ) : '';
                    $regular_part = isset( $split_benefit[1] ) ? ' — ' . trim( $split_benefit[1] ) : '';
                    ?>
                    <li class="flex items-start gap-3 reveal stagger-<?php echo esc_attr( $index + 1 ); ?>">
                        <div class="w-8 h-8 rounded-lg bg-primary/10 border border-[#222222] flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </div>
                        <span class="text-sm text-[#888888] font-400 leading-relaxed">
                            <strong class="text-foreground font-600"><?php echo esc_html( $bold_part ); ?></strong><?php echo esc_html( $regular_part ); ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- CTAs -->
            <div class="flex flex-wrap gap-3 mt-2">
                <a href="#contact" class="btn-primary px-7 py-3.5 rounded-xl text-[15px] font-700 inline-flex items-center gap-2">
                    <?php esc_html_e( 'Schedule a Visit', 'evolution-fitness' ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
                <a href="tel:+919876543210" class="btn-outline px-7 py-3.5 rounded-xl text-[15px] font-600 inline-flex items-center gap-2">
                    <?php esc_html_e( 'Call Us Now', 'evolution-fitness' ); ?>
                </a>
            </div>
        </div>

    </div>
</section>
