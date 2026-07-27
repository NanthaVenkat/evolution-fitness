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

	<style>
		/* article h1,
		article h2,
		article h3,
		article h4,
		article h5,
		article h6 {
			color: #fff;
		}

		article h1 {
			font-size: 3rem;
		}

		article h2 {
			font-size: 2.75rem;
		}

		article h3 {
			font-size: 2.5rem;
		}

		article h4 {
			font-size: 2rem;
		}

		article h5 {
			font-size: 1rem;
		}

		article h6 {
			font-size: 0.75rem;
		}

		article a {
			color: #f5fe0f;
			text-decoration: underline;
		}

		article ul {
			padding-left: 1rem;
		}

		article ul li:before {
			content: "\2713";
			color: #28a745;
			Green color
			font-weight: bold;
			margin-right: 8px;
		} */
	</style>

	<section class="pt-24 lg:pt-32 bg-secondary px-6 min-h-screen">
		<div class="max-w-[1440px] mx-auto">
			<div class="mb-8 reveal">
				<a href="<?php echo esc_url(evolution_fitness_get_posts_page_link()); ?>" class="text-sm font-700 text-primary hover:opacity-80 transition-opacity">
					<?php esc_html_e('← Back to Blog', 'evolution-fitness'); ?>
				</a>
			</div>

			<article class="glass-card rounded-3xl overflow-hidden border border-border">
				<?php if (has_post_thumbnail()) : ?>
					<div class="aspect-[16/9] overflow-hidden">
						<?php the_post_thumbnail('large', array('class' => 'w-full h-full object-cover')); ?>
					</div>
				<?php else : ?>
					<div class="aspect-[16/9] overflow-hidden bg-background/60 flex items-center justify-center">
						<img src="https://images.unsplash.com/photo-1608405059861-b21a68ae76a2" alt="" class="w-full h-full object-cover" loading="lazy" />
					</div>
				<?php endif; ?>

				<div class="p-8 md:p-10">
					<div class="flex flex-wrap items-center gap-3 text-sm text-[#888888] mb-5">
						<span><?php echo esc_html(get_the_date()); ?></span>
						<span>·</span>
						<span><?php esc_html_e('Published', 'evolution-fitness'); ?></span>
					</div>

					<h1 class="text-3xl md:text-4xl font-800 text-foreground leading-tight mb-6">
						<?php the_title(); ?>
					</h1>

					<div class="prose prose-invert max-w-none text-[#888888] leading-relaxed">
						<?php the_content(); ?>
					</div>
				</div>
			</article>

			<!-- <div class="mt-12">
				<h2 class="text-section-title font-800 text-foreground leading-tight mb-4">
					<`?php esc_html_e('Frequantly Asked ', 'evolution-fitness'); ?> <span class="text-primary"><`?php esc_html_e('Questions.', 'evolution-fitness'); ?></span>
				</h2>
				<div class="border-b border-border">
					<button onclick="toggleAccordion(1)" class="w-full flex justify-between items-center py-5 text-white">
						<span class="text-lg">What is Material Tailwind?</span>
						<span id="icon-1" class="text-white transition-transform duration-300">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#fff" class="w-4 h-4">
								<path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
							</svg>
						</span>
					</button>
					<div id="content-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
						<div class="pb-5 text-md text-slate-500">
							Material Tailwind is a framework that enhances Tailwind CSS with additional styles and components.
						</div>
					</div>
				</div>

				<div class="border-b border-border">
					<button onclick="toggleAccordion(2)" class="w-full flex justify-between items-center py-5 text-white">
						<span class="text-lg">How to use Material Tailwind?</span>
						<span id="icon-2" class="text-white transition-transform duration-300">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#fff" class="w-4 h-4">
								<path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
							</svg>
						</span>
					</button>
					<div id="content-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
						<div class="pb-5 text-md text-slate-500">
							You can use Material Tailwind by importing its components into your Tailwind CSS project.
						</div>
					</div>
				</div>
			</div> -->

		</div>
	</section>

	<?php get_template_part('template-parts/section', 'blog'); ?>

<?php
endwhile;

get_footer();
