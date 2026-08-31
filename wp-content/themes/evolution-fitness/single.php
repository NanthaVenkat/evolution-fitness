<?php

/**
 * The template for displaying all single posts.
 *
 * @package Evolution_Fitness
 */

if (! defined('ABSPATH')) {
	exit;
}

get_header();

while (have_posts()) : the_post();
?>

	<section class="pt-24 bg-secondary min-h-screen">
		<div class="max-w-[1440px] mx-auto">

			<article class='max-w-3xl mx-auto px-4 md:px-8 py-8'>

				<!-- Bread Crumbs -->
				<div class="mb-8 reveal flex gap-4 items-center">
					<a href="<?php echo esc_url(evolution_fitness_get_posts_page_link()); ?>" class="text-sm font-700 text-primary hover:opacity-80 transition-opacity">
						<?php esc_html_e('Blog', 'evolution-fitness'); ?>
					</a> <span class="text-[#888]">/</span>
					<p class="m-0 text-[#888]"><?php echo esc_html(get_the_title()); ?></p>
				</div>

				<?php if (has_post_thumbnail()) : ?>
					<div class="mb-8 overflow-hidden rounded-2xl">
						<?php the_post_thumbnail('evolution-fitness-single', array(
							'class' => 'w-full h-auto object-cover rounded-2xl',
							'loading' => 'lazy',
							'alt' => get_the_title(),
						)); ?>
					</div>
				<?php endif; ?>
					
					<!-- Brudcrumbs -->
					<div class="flex flex-wrap items-center gap-3 text-sm text-[#888888] mb-5">
						<span><?php echo esc_html(get_the_date()); ?></span>
						<span class="text-2xl">·</span>
						<span><?php esc_html_e('Published', 'evolution-fitness'); ?></span>
						<span class="text-2xl">·</span>
						<span>By <b class="text-white"><?php echo esc_html(get_the_author()); ?></b></span>
					</div>

					<!-- title -->
					<h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight tracking-tight mb-6">
						<?php the_title(); ?>
					</h1>

					<!-- Content -->
					<div class="prose prose-invert max-w-none text-[#888888] leading-relaxed">
						<?php the_content(); ?>
					</div>

			</article>

		</div>
	</section>

	<?php get_template_part('template-parts/section', 'blog'); ?>

<?php
endwhile;

get_footer();
