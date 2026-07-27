<?php

/**
 * The template for displaying the blog posts index.
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
  exit;
}

get_header();
?>

<section class="py-24 lg:py-32 bg-secondary px-6 min-h-screen">
  <div class="max-w-[1200px] mx-auto">
    <div class="max-w-3xl mb-12 reveal">
      <span class="section-label block mb-3"><?php esc_html_e('Fitness Blog', 'evolution-fitness'); ?></span>
      <h1 class="text-section-title font-800 text-foreground leading-tight">
        <?php esc_html_e('Expert Insights.', 'evolution-fitness'); ?><br />
        <span class="text-primary"><?php esc_html_e('Real Knowledge.', 'evolution-fitness'); ?></span>
      </h1>
      <p class="mt-5 text-lg text-[#888888] leading-relaxed">
        <?php esc_html_e('Read practical fitness advice, nutrition guidance, and transformation stories from our team.', 'evolution-fitness'); ?>
      </p>
    </div>

    <?php if (have_posts()) : ?> <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        <?php
        $index = 0;
        while (have_posts()) : the_post();
          $index++;
          $categories = get_the_category();
          $category_name = ! empty($categories) ? $categories[0]->name : esc_html__('Fitness', 'evolution-fitness');
          $word_count = str_word_count(strip_tags(get_the_content()));
          $read_time = ceil($word_count / 200);
          $read_time_label = $read_time > 0 ? $read_time . esc_html__(' min read', 'evolution-fitness') : esc_html__('2 min read', 'evolution-fitness');
          $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
          if (! $thumb_url) {
            $thumb_url = 'https://images.unsplash.com/photo-1608405059861-b21a68ae76a2';
          }
        ?> <article class="glass-card rounded-2xl overflow-hidden border border-border card-hover reveal stagger-<?php echo esc_attr($index); ?> group cursor-pointer" onclick="location.href='<?php the_permalink(); ?>'">
            <div class="image-zoom-wrap aspect-video relative"> <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="object-cover w-full h-full" loading="lazy" />
              <div class="absolute inset-0 bg-gradient-to-t from-card/60 via-transparent to-transparent"></div> <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-background/70 backdrop-blur-md text-[10px] font-700 text-foreground uppercase tracking-wider border border-border"> <?php echo esc_html($category_name); ?> </span>
            </div>

            <div class="p-6 flex flex-col gap-3">
              <div class="flex items-center gap-3 text-[11px] text-[#888888]"> <span><?php echo esc_html(get_the_date()); ?></span> <span>·</span> <span><?php echo esc_html($read_time_label); ?></span> </div>
              <h2 class="text-base font-700 text-foreground leading-snug group-hover:text-primary transition-colors duration-200 line-clamp-2"> <?php the_title(); ?> </h2>
              <p class="text-sm text-[#888888] leading-relaxed line-clamp-3"> <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?> </p> <a href="<?php the_permalink(); ?>" class="mt-2 inline-flex items-center gap-2 text-primary text-sm font-700 hover:gap-3 transition-all duration-200"> <?php esc_html_e('Read Article', 'evolution-fitness'); ?> <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg> </a>
            </div>
          </article> <?php endwhile; ?> </div>

      <div class="mt-12 flex justify-center"> <?php the_posts_pagination(array('mid_size' => 2)); ?> </div> <?php else : ?> <p class="text-[#888888]"><?php esc_html_e('No blog posts published yet.', 'evolution-fitness'); ?></p> <?php endif; ?>
  </div>

</section>

<?php get_footer(); ?>