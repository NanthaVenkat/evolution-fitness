<?php
/**
 * Template part for displaying the Blog Section
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Query the latest 3 posts
$args = array(
    'post_type' => 'post',
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
);
$blog_query = new WP_Query($args);
?>
<section id="blog" class="py-24 bg-secondary px-6">
    <div class="max-w-[1200px] mx-auto">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div class="reveal">
                <span
                    class="section-label block mb-3"><?php esc_html_e('Fitness Blog', 'evolution-fitness'); ?></span>
                <h2 class="text-section-title font-800 text-foreground leading-tight">
                    <?php esc_html_e('Expert Insights.', 'evolution-fitness'); ?><br />
                    <span class="text-primary"><?php esc_html_e('Real Knowledge.', 'evolution-fitness'); ?></span>
                </h2>
            </div>
            <a href="<?php echo esc_url(evolution_fitness_get_posts_page_link()); ?>"
                class="reveal flex items-center gap-2 text-sm font-700 text-[#888888] hover:text-primary transition-colors">
                <?php esc_html_e('View All Articles', 'evolution-fitness'); ?>
                <div
                    class="w-9 h-9 rounded-full border border-border flex items-center justify-center hover:border-primary hover:text-primary transition-all">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            if ($blog_query->have_posts()):
                $index = 0;
                while ($blog_query->have_posts()):
                    $blog_query->the_post();
                    $index++;

                    // Fetch categories
                    $categories = get_the_category();
                    $category_name = !empty($categories) ? $categories[0]->name : esc_html__('Fitness', 'evolution-fitness');

                    // Calculate Reading Time (avg 200 words per minute)
                    $word_count = str_word_count(strip_tags(get_the_content()));
                    $read_time = ceil($word_count / 200);
                    $read_time_label = $read_time > 0 ? $read_time . esc_html__(' min read', 'evolution-fitness') : esc_html__('2 min read', 'evolution-fitness');

                    // Get thumbnail
                    $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                    if (!$thumb_url) {
                        // Fallbacks from assets
                        $fallbacks = array(
                            'http://img.rocket.new/generatedImages/rocket_gen_img_19024ca85-1772279117972.png',
                            'http://img.rocket.new/generatedImages/rocket_gen_img_1be60ee83-1767672039305.png',
                            'http://images.unsplash.com/photo-1608405059861-b21a68ae76a2'
                        );
                        $thumb_url = $fallbacks[($index - 1) % 3];
                    }
                    ?>
                    <article
                        class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr($index); ?> group cursor-pointer"
                        onclick="location.href='<?php the_permalink(); ?>'">

                        <!-- Image -->
                        <div class="image-zoom-wrap aspect-[16/10] relative">
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                class="object-cover object-top w-full h-full" loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-card/60 via-transparent to-transparent"></div>
                            <span
                                class="absolute top-4 left-4 px-3 py-1 rounded-full bg-background/70 backdrop-blur-md text-[10px] font-700 text-foreground uppercase tracking-wider border border-border">
                                <?php echo esc_html($category_name); ?>
                            </span>
                        </div>

                        <!-- Content details -->
                        <div class="p-6 flex flex-col gap-3">
                            <div class="flex items-center gap-3 text-[11px] text-[#888888]">
                                <span><?php echo esc_html(get_the_date()); ?></span>
                                <span>·</span>
                                <span><?php echo esc_html($read_time_label); ?></span>
                            </div>
                            <h3
                                class="text-base sm:text-lg sm:text-md font-700 text-foreground leading-snug group-hover:text-primary transition-colors duration-200 line-clamp-2">
                                <?php the_title(); ?>
                            </h3>
                            <p class="text-sm text-[#888888] leading-relaxed line-clamp-3">
                                <?php echo wp_strip_all_tags(get_the_excerpt()); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>"
                                class="mt-2 inline-flex items-center gap-2 text-primary text-sm font-700 hover:gap-3 transition-all duration-200">
                                <?php esc_html_e('Read Article', 'evolution-fitness'); ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php
                endwhile;
                wp_reset_postdata();

            else:
                // Hardcoded fallback data if no posts exist in WordPress
                $fallback_articles = array(
                    array(
                        'title' => esc_html__('Best Gym in Saibaba Colony, Coimbatore: Why Evolution Stands Apart', 'evolution-fitness'),
                        'excerpt' => esc_html__("Looking for a premium gym near Saibaba Colony? Here's a detailed comparison of what makes Evolutions Fitness Club the top choice for serious fitness enthusiasts in Coimbatore.", 'evolution-fitness'),
                        'image' => 'http://img.rocket.new/generatedImages/rocket_gen_img_19024ca85-1772279117972.png',
                        'alt' => esc_html__('Bright modern gym floor with premium equipment, well-lit open space, professional fitness environment', 'evolution-fitness'),
                        'category' => esc_html__('Local Guide', 'evolution-fitness'),
                        'read' => '5 min read',
                        'date' => 'June 8, 2026'
                    ),
                    array(
                        'title' => esc_html__('10 Science-Backed Weight Loss Tips That Actually Work in 2026', 'evolution-fitness'),
                        'excerpt' => esc_html__('Forget fad diets. Our certified nutritionists break down the 10 evidence-based strategies for sustainable fat loss — no starvation required.', 'evolution-fitness'),
                        'image' => 'http://img.rocket.new/generatedImages/rocket_gen_img_1be60ee83-1767672039305.png',
                        'alt' => esc_html__('Healthy meal prep with vegetables, lean protein and whole grains on bright kitchen counter', 'evolution-fitness'),
                        'category' => esc_html__('Nutrition', 'evolution-fitness'),
                        'read' => '8 min read',
                        'date' => 'June 2, 2026'
                    ),
                    array(
                        'title' => esc_html__('Yoga Benefits for Working Professionals: 30 Days, Real Results', 'evolution-fitness'),
                        'excerpt' => esc_html__("A Coimbatore software engineer documents his 30-day yoga experiment at Evolution. Reduced back pain, better sleep, and 5 kg lighter — here's what happened.", 'evolution-fitness'),
                        'image' => 'http://images.unsplash.com/photo-1608405059861-b21a68ae76a2',
                        'alt' => esc_html__('Person practicing yoga pose outdoors in bright natural light, serene setting, athletic form', 'evolution-fitness'),
                        'category' => esc_html__('Wellness', 'evolution-fitness'),
                        'read' => '6 min read',
                        'date' => 'May 28, 2026'
                    )
                );

                foreach ($fallback_articles as $index => $article):
                    ?>
                    <article
                        class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr($index + 1); ?> group cursor-pointer"
                        onclick="location.href='#blog'">

                        <!-- Image -->
                        <div class="image-zoom-wrap aspect-[16/10] relative">
                            <img src="<?php echo esc_url($article['image']); ?>"
                                alt="<?php echo esc_attr($article['alt']); ?>" class="object-cover object-top w-full h-full"
                                loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-card/60 via-transparent to-transparent"></div>
                            <span
                                class="absolute top-4 left-4 px-3 py-1 rounded-full bg-background/70 backdrop-blur-md text-[10px] font-700 text-foreground uppercase tracking-wider border border-border">
                                <?php echo esc_html($article['category']); ?>
                            </span>
                        </div>

                        <!-- Content details -->
                        <div class="p-6 flex flex-col gap-3">
                            <div class="flex items-center gap-3 text-[11px] text-[#888888]">
                                <span><?php echo esc_html($article['date']); ?></span>
                                <span>·</span>
                                <span><?php echo esc_html($article['read']); ?></span>
                            </div>
                            <h3
                                class="text-base sm:text-lg sm:text-md font-700 text-foreground leading-snug group-hover:text-primary transition-colors duration-200 line-clamp-2">
                                <?php echo esc_html($article['title']); ?>
                            </h3>
                            <p class="text-sm text-[#888888] leading-relaxed line-clamp-3">
                                <?php echo esc_html($article['excerpt']); ?></p>
                            <a href="#blog"
                                class="mt-2 inline-flex items-center gap-2 text-primary text-sm font-700 hover:gap-3 transition-all duration-200">
                                <?php esc_html_e('Read Article', 'evolution-fitness'); ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php
                endforeach;
            endif;
            ?>
        </div>

    </div>
</section>