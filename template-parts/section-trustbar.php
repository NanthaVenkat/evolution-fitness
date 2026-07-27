<?php
/**
 * Template part for displaying the Trust/Stats Bar
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// <?php echo date('y') - 11 
$experience = date('y') - 11;
// $memberstrained = date('y') - 11;

$stats = array(
	array( 'target' => 5000, 'suffix' => '+', 'label' => esc_html__( 'Members Trained', 'evolution-fitness' ), 'icon' => '👥', 'decimal' => 'false' ),
	array( 'target' => $experience,   'suffix' => '+', 'label' => esc_html__( 'Years Experience', 'evolution-fitness' ), 'icon' => '🏆', 'decimal' => 'false' ),
	array( 'target' => 4.9,  'suffix' => '★', 'label' => esc_html__( 'Google Rating', 'evolution-fitness' ), 'icon' => '⭐', 'decimal' => 'true' ),
	array( 'target' => 100,  'suffix' => '+', 'label' => esc_html__( 'Transformations', 'evolution-fitness' ), 'icon' => '💪', 'decimal' => 'false' ),
	array( 'target' => 12,   'suffix' => '',  'label' => esc_html__( 'Certified Trainers', 'evolution-fitness' ), 'icon' => '🎓', 'decimal' => 'false' ),
);
?>
<section class="bg-[#141414] border-y py-14" style="border-color: #8080803b;">
	<div class="max-w-[1200px] mx-auto px-6">
		<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
			<?php foreach ( $stats as $index => $stat ) : ?>
				<div class="reveal flex flex-col items-center text-center gap-2 stagger-<?php echo esc_attr( $index + 1 ); ?>">
					<!-- Icon -->
					<span class="text-2xl mb-1" role="img" aria-hidden="true"><?php echo esc_html( $stat['icon'] ); ?></span>
					<!-- Number (Animated by GSAP) -->
					<span class="stat-count-num text-4xl lg:text-5xl font-800 text-primary tabular-nums" 
						  data-target="<?php echo esc_attr( $stat['target'] ); ?>" 
						  data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>" 
						  data-decimal="<?php echo esc_attr( $stat['decimal'] ); ?>">
						0<?php echo esc_html( $stat['suffix'] ); ?>
					</span>
					<!-- Label -->
					<span class="text-sm text-[#888888] font-500 leading-tight"><?php echo esc_html( $stat['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
