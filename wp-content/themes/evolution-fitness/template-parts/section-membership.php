<?php
/**
 * Template part for displaying the Membership Plans Section
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$plans = array(
	array(
		'name'        => esc_html__( 'Starter', 'evolution-fitness' ),
		'price'       => '1,299',
		'period'      => esc_html__( '/month', 'evolution-fitness' ),
		'description' => esc_html__( 'Perfect for beginners starting their fitness journey.', 'evolution-fitness' ),
		'features'    => array(
			array( 'text' => esc_html__( 'Full Gym Access (6am–10pm)', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( '2 Group Classes/Week', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Locker Room Access', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Basic Fitness Assessment', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'App Access & Progress Tracking', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'No Personal Training', 'evolution-fitness' ), 'available' => false ),
		),
		'cta'         => esc_html__( 'Join Starter', 'evolution-fitness' ),
		'featured'    => false,
	),
	array(
		'name'        => esc_html__( 'Premium', 'evolution-fitness' ),
		'price'       => '2,499',
		'period'      => esc_html__( '/month', 'evolution-fitness' ),
		'description' => esc_html__( 'Most popular — for serious members who want real results.', 'evolution-fitness' ),
		'features'    => array(
			array( 'text' => esc_html__( 'Unlimited Gym Access (24/7)', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Unlimited Group Classes', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( '4 Personal Training Sessions/Mo', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Custom Nutrition Plan', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Body Composition Analysis', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Priority Locker + Towel Service', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Monthly Progress Review', 'evolution-fitness' ), 'available' => true ),
		),
		'cta'         => esc_html__( 'Join Premium', 'evolution-fitness' ),
		'featured'    => true,
	),
	array(
		'name'        => esc_html__( 'Elite', 'evolution-fitness' ),
		'price'       => '4,999',
		'period'      => esc_html__( '/month', 'evolution-fitness' ),
		'description' => esc_html__( 'The ultimate package for complete body transformation.', 'evolution-fitness' ),
		'features'    => array(
			array( 'text' => esc_html__( 'Everything in Premium', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Unlimited Personal Training', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Dedicated Head Trainer', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Supplement Guidance', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Transformation Guarantee', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'Guest Passes (2/month)', 'evolution-fitness' ), 'available' => true ),
			array( 'text' => esc_html__( 'VIP Lounge Access', 'evolution-fitness' ), 'available' => true ),
		),
		'cta'         => esc_html__( 'Join Elite', 'evolution-fitness' ),
		'featured'    => false,
	),
);
?>
<section id="membership" class="py-24 px-6">
    <div class="max-w-[1200px] mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-14 reveal">
            <span class="section-label block mb-3"><?php esc_html_e( 'Membership', 'evolution-fitness' ); ?></span>
            <h2 class="text-section-title font-800 text-foreground leading-tight mb-4">
                <?php esc_html_e( 'Simple,', 'evolution-fitness' ); ?> <span class="text-primary"><?php esc_html_e( 'Transparent', 'evolution-fitness' ); ?></span> <?php esc_html_e( 'Pricing.', 'evolution-fitness' ); ?>
            </h2>
            <p class="text-[#888888] text-base sm:text-lg max-w-lg mx-auto">
                <?php esc_html_e( 'No hidden fees. No contracts. Cancel anytime. All plans include free access to our mobile app.', 'evolution-fitness' ); ?>
            </p>
        </div>

        <!-- Plans Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch mt-12 max-w-[1080px] mx-auto">
            <?php foreach ( $plans as $index => $plan ) : 
                $card_class = $plan['featured'] 
                    ? 'glass-card rounded-2xl p-8 border pricing-featured card-hover flex flex-col justify-between reveal stagger-' . ( $index + 1 ) . ' relative'
                    : 'glass-card rounded-2xl p-8 border border-border card-hover flex flex-col justify-between reveal stagger-' . ( $index + 1 );
                ?>
                <div class="<?php echo esc_attr( $card_class ); ?>">
                    
                    <?php if ( $plan['featured'] ) : ?>
                        <!-- Most Popular Tag -->
                        <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-primary text-primary-foreground text-[10px] font-800 tracking-wider uppercase shadow-md">
                            <?php esc_html_e( 'Most Popular', 'evolution-fitness' ); ?>
                        </span>
                    <?php endif; ?>

                    <div>
                        <!-- Plan Header -->
                        <div class="mb-6">
                            <h3 class="text-xl font-800 text-foreground mb-2"><?php echo esc_html( $plan['name'] ); ?></h3>
                            <p class="text-xs text-[#888888] leading-relaxed min-h-[36px]"><?php echo esc_html( $plan['description'] ); ?></p>
                            <div class="mt-4 flex items-baseline">
                                <span class="text-sm font-700 text-[#888888] mr-1">₹</span>
                                <span class="text-4xl font-800 text-foreground tracking-tight"><?php echo esc_html( $plan['price'] ); ?></span>
                                <span class="text-sm font-500 text-[#888888] ml-1"><?php echo esc_html( $plan['period'] ); ?></span>
                            </div>
                        </div>

                        <hr class="border-border my-6" />

                        <!-- Plan Features -->
                        <ul class="flex flex-col gap-3.5 mb-8">
                            <?php foreach ( $plan['features'] as $feature ) : ?>
                                <li class="flex items-start gap-3">
                                    <?php if ( $feature['available'] ) : ?>
                                        <span class="text-primary font-800 text-sm flex-shrink-0 mt-0.5" role="img" aria-label="<?php esc_attr_e( 'Included feature', 'evolution-fitness' ); ?>">✓</span>
                                        <span class="text-xs text-[#888888] font-500 leading-normal"><?php echo esc_html( $feature['text'] ); ?></span>
                                    <?php else : ?>
                                        <span class="text-red-400 font-800 text-sm flex-shrink-0 mt-0.5" role="img" aria-label="<?php esc_attr_e( 'Excluded feature', 'evolution-fitness' ); ?>">✕</span>
                                        <span class="text-xs text-[#888888]/50 font-400 line-through leading-normal"><?php echo esc_html( $feature['text'] ); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Call To Action Button -->
                    <div>
                        <?php if ( $plan['featured'] ) : ?>
                            <a href="#hero-form" class="btn-primary w-full py-3.5 rounded-xl text-xs font-700 tracking-wider uppercase text-center block shadow-lg">
                                <?php echo esc_html( $plan['cta'] ); ?>
                            </a>
                        <?php else : ?>
                            <a href="#hero-form" class="btn-outline w-full py-3.5 rounded-xl text-xs font-700 tracking-wider uppercase text-center block">
                                <?php echo esc_html( $plan['cta'] ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Bottom Note -->
        <p class="text-center text-sm text-[#888888] mt-12">
            <?php esc_html_e( 'All plans include a', 'evolution-fitness' ); ?> <span class="text-primary font-600"><?php esc_html_e( '7-day free trial', 'evolution-fitness' ); ?></span> <?php esc_html_e( '— no credit card required.', 'evolution-fitness' ); ?> 
            <a href="tel:+919876543210" class="text-foreground hover:text-primary transition-colors ml-2 underline underline-offset-2">
                <?php esc_html_e( 'Call us to customize a plan.', 'evolution-fitness' ); ?>
            </a>
        </p>

    </div>
</section>
