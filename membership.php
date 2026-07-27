<?php
/*
Template Name: Membership
*/
?>

<?php get_header(); ?>

<!-- Membership Section -->
<section class="py-24 bg-secondary text-foreground">
    <div class="max-w-7xl mx-auto px-6">

        <h1 class="section-label block mb-3">
            Membership Plans
        </h1>

        <div>

            <h2 class="text-section-title font-800 text-foreground leading-tight">Online Personal <span class="text-primary">Training</span></h2>

            <p class="mt-5 text-lg text-[#888888] leading-relaxed">Online personal training is a great way to make sure you don’t skip your training if your motivation is just not there to do it alone. Our training includes 45 mins of workout and 15 min of discussion.</p>

            <p class="mt-5 text-lg text-[#888888] leading-relaxed">This also Includes Customized Diet Consultation as per your validity period. Your purchased sessions are valid for 30days. After your purchase, we will contact you within 24 hours.</p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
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

                <div class="membership-card mt-18 glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-1 group cursor-pointer visible">

                    <div class="image-zoom-wrap aspect-video relative"><?php the_post_thumbnail(); ?></div>

                    <div class="p-6 flex flex-col gap-3">

                        <h3 class="text-base font-700 text-foreground leading-snug group-hover:text-primary transition-colors duration-200 line-clamp-2"><?php the_title(); ?></h3>
                        <p><?php echo $product->get_price_html(); ?></p>

                        <a href="<?php the_permalink(); ?>" class="mt-2 inline-flex items-center gap-2 text-primary text-sm font-700 hover:gap-3 transition-all duration-200">
                            Buy Now

                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                </div>

            <?php endwhile;
            wp_reset_postdata();
            ?>
        </div>

    </div>
</section>

<!-- <  ?php include 'section-membership.php'; ?> -->

<?php get_footer(); ?>