<?php
/**
 * Template part for displaying the Trainers Section
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$trainers = array(
	array(
		'name'           => esc_html__( 'Senthil Kumar', 'evolution-fitness' ),
		'role'           => esc_html__( 'Head Strength Coach', 'evolution-fitness' ),
		'experience'     => esc_html__( '12 Years', 'evolution-fitness' ),
		'certifications' => array( 'ACE Certified', 'NSCA-CSCS', 'Nutrition Coach' ),
		'specialization' => esc_html__( 'Powerlifting & Body Transformation', 'evolution-fitness' ),
		'image'          => 'https://img.rocket.new/generatedImages/rocket_gen_img_1fa965c95-1772532604600.png',
		'alt'            => esc_html__( 'Professional male fitness trainer in athletic wear, confident posture, bright gym background with equipment', 'evolution-fitness' ),
		'trained'        => esc_html__( '800+ clients', 'evolution-fitness' )
	),
	array(
		'name'           => esc_html__( 'Priya Venkataraman', 'evolution-fitness' ),
		'role'           => esc_html__( 'Yoga & Wellness Coach', 'evolution-fitness' ),
		'experience'     => esc_html__( '8 Years', 'evolution-fitness' ),
		'certifications' => array( 'RYT-500', 'ISSA Certified', 'Zumba Licensed' ),
		'specialization' => esc_html__( 'Yoga, Zumba & Women\'s Fitness', 'evolution-fitness' ),
		'image'          => 'https://img.rocket.new/generatedImages/rocket_gen_img_126e1d4a6-1772819637207.png',
		'alt'            => esc_html__( 'Professional female yoga instructor in athletic wear, calm confident expression, bright studio background', 'evolution-fitness' ),
		'trained'        => esc_html__( '600+ clients', 'evolution-fitness' )
	),
	array(
		'name'           => esc_html__( 'Rajesh Palaniswamy', 'evolution-fitness' ),
		'role'           => esc_html__( 'Weight Loss Specialist', 'evolution-fitness' ),
		'experience'     => esc_html__( '9 Years', 'evolution-fitness' ),
		'certifications' => array( 'NASM-CPT', 'Precision Nutrition', 'TRX Certified' ),
		'specialization' => esc_html__( 'HIIT, Fat Loss & Metabolic Training', 'evolution-fitness' ),
		'image'          => 'https://img.rocket.new/generatedImages/rocket_gen_img_184d0d3ba-1772138383057.png',
		'alt'            => esc_html__( 'Athletic male personal trainer demonstrating exercise form in bright modern gym, professional fitness setting', 'evolution-fitness' ),
		'trained'        => esc_html__( '700+ clients', 'evolution-fitness' )
	),
	array(
		'name'           => esc_html__( 'Kavitha Sundaram', 'evolution-fitness' ),
		'role'           => esc_html__( 'Personal Training Director', 'evolution-fitness' ),
		'experience'     => esc_html__( '10 Years', 'evolution-fitness' ),
		'certifications' => array( 'ACSM-EP', 'Pre/Postnatal', 'Corrective Exercise' ),
		'specialization' => esc_html__( 'Personal Training & Rehabilitation', 'evolution-fitness' ),
		'image'          => 'https://img.rocket.new/generatedImages/rocket_gen_img_184d0d3ba-1772138383057.png', // Fallback as in original
		'alt'            => esc_html__( 'Professional female personal trainer in gym setting, bright fitness studio, athletic professional appearance', 'evolution-fitness' ),
		'trained'        => esc_html__( '500+ clients', 'evolution-fitness' )
	),
);
?>
<section id="trainers" class="py-24 lg:py-32 bg-secondary px-6">
    <div class="max-w-[1200px] mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div class="reveal">
                <span class="section-label block mb-3"><?php esc_html_e( 'Our Team', 'evolution-fitness' ); ?></span>
                <h2 class="text-section-title font-800 text-foreground leading-tight">
                    <?php esc_html_e( 'Certified', 'evolution-fitness' ); ?> <span class="text-primary"><?php esc_html_e( 'Experts.', 'evolution-fitness' ); ?></span><br /><?php esc_html_e( 'Real Results.', 'evolution-fitness' ); ?>
                </h2>
            </div>
            <p class="reveal text-[#888888] text-sm leading-relaxed max-w-xs">
                <?php esc_html_e( 'Every trainer at Evolution holds internationally recognized certifications and has transformed hundreds of lives.', 'evolution-fitness' ); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
            
            <!-- Left: Trainer Images (Stacked in DOM, enlivened via visibility toggle) -->
            <div class="reveal-left relative">
                <?php foreach ( $trainers as $index => $t ) : 
                    $img_class = $index === 0 ? 'trainer-image-card aspect-[4/5] rounded-2xl overflow-hidden border border-border image-zoom-wrap relative' : 'trainer-image-card aspect-[4/5] rounded-2xl overflow-hidden border border-border image-zoom-wrap relative hidden';
                    ?>
                    <div id="trainer-image-<?php echo esc_attr( $index ); ?>" class="<?php echo esc_attr( $img_class ); ?>">
                        <img src="<?php echo esc_url( $t['image'] ); ?>" 
                             alt="<?php echo esc_attr( $t['alt'] ); ?>" 
                             class="object-cover w-full h-full"
                             loading="lazy" />
                        <div class="absolute inset-0 bg-gradient-to-t from-background/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6">
                            <span class="text-xs font-700 text-primary uppercase tracking-wider"><?php echo esc_html( $t['role'] ); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Trainer Details & Tabs Controls -->
            <div class="reveal-right flex flex-col justify-between min-h-[400px] gap-8">
                
                <!-- Details Cards (Stacked, enlivened via visibility toggle) -->
                <div>
                    <?php foreach ( $trainers as $index => $t ) : 
                        $card_class = $index === 0 ? 'trainer-details-card' : 'trainer-details-card hidden';
                        ?>
                        <div id="trainer-detail-<?php echo esc_attr( $index ); ?>" class="<?php echo esc_attr( $card_class ); ?>">
                            <span class="text-[11px] font-700 text-[#888888] uppercase tracking-widest block mb-3">
                                <?php echo sprintf( esc_html__( '%s of Experience · Trained %s', 'evolution-fitness' ), $t['experience'], $t['trained'] ); ?>
                            </span>
                            <h3 class="text-4xl font-800 text-foreground tracking-tight mb-4 leading-tight">
                                <?php echo esc_html( $t['name'] ); ?>
                            </h3>
                            <p class="text-[#888888] text-base leading-relaxed mb-6">
                                <?php esc_html_e( 'Specializing in', 'evolution-fitness' ); ?> <span class="text-foreground font-600"><?php echo esc_html( $t['specialization'] ); ?></span>
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php foreach ( $t['certifications'] as $cert ) : ?>
                                    <span class="px-3 py-1.5 rounded-full text-[11px] font-600 border border-primary/25 text-primary bg-primary/5">
                                        <?php echo esc_html( $cert ); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Dynamic named CTA button -->
                            <a href="#hero-form" class="btn-primary px-8 py-4 rounded-xl text-[14px] font-700 tracking-wide inline-flex items-center gap-2 mt-4">
                                <?php echo sprintf( esc_html__( 'Book a Session with %s', 'evolution-fitness' ), explode( ' ', $t['name'] )[0] ); ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Controls: Thumbnails Row + Nav Arrows -->
                <div>
                    <!-- Thumbnails row -->
                    <div class="flex gap-3 mb-8">
                        <?php foreach ( $trainers as $index => $t ) : 
                            $thumb_class = $index === 0 ? 'trainer-thumb relative w-16 h-16 rounded-xl overflow-hidden border-2 border-primary scale-105 transition-all duration-300 flex-shrink-0' : 'trainer-thumb relative w-16 h-16 rounded-xl overflow-hidden border-2 border-border opacity-50 hover:opacity-80 transition-all duration-300 flex-shrink-0';
                            ?>
                            <button class="<?php echo esc_attr( $thumb_class ); ?>" aria-label="<?php echo sprintf( esc_attr__( 'View details for trainer %s', 'evolution-fitness' ), $t['name'] ); ?>">
                                <img src="<?php echo esc_url( $t['image'] ); ?>" 
                                     alt="<?php echo esc_attr( $t['name'] ); ?>" 
                                     class="object-cover w-full h-full"
                                     style="position: absolute; inset: 0;" />
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Navigation Arrows -->
                    <div class="flex gap-4">
                        <button id="trainer-prev-btn" class="w-12 h-12 rounded-xl border border-border flex items-center justify-center text-[#888888] hover:text-foreground hover:border-primary transition-all duration-200" aria-label="<?php esc_attr_e( 'Previous trainer', 'evolution-fitness' ); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button id="trainer-next-btn" class="w-12 h-12 rounded-xl border border-border flex items-center justify-center text-[#888888] hover:text-foreground hover:border-primary transition-all duration-200" aria-label="<?php esc_attr_e( 'Next trainer', 'evolution-fitness' ); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
