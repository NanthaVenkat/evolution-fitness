<?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1
);

$products = new WP_Query($args);

while ($products->have_posts()) :
    $products->the_post();

    global $product;
?>

<div class="membership-card">

    <?php the_post_thumbnail(); ?>

    <h3><?php the_title(); ?></h3>

    <p><?php echo $product->get_price_html(); ?></p>

    <a href="<?php the_permalink(); ?>">
        Buy Now
    </a>

</div>

<?php endwhile; wp_reset_postdata(); ?>