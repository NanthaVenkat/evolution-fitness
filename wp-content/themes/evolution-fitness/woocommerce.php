<?php
/**
 * The template for displaying WooCommerce shop pages.
 *
 * @package Evolution_Fitness
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header();
?>

<!-- Ensure this container matches your theme's layout grid spacing -->
<main id="primary" class="py-24 lg:py-32 bg-secondary text-foreground min-h-screen">
    <div class="max-w-[1200px] mx-auto px-6">
        
        <?php 
        // This single function outputs the entire WooCommerce loop or page layout dynamically
        woocommerce_content(); 
        ?>
        
    </div>
</main>

<?php 
get_footer();