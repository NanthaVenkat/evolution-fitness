<?php get_header(); ?>

<main class="container mx-auto mt-[120px] px-4 py-12 max-w-[1440px]">
    <?php while (have_posts()):
        the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php body_class(); ?>>
            <!-- <h1 class="hero-badge-tag inline-flex items-center gap-2 px-4 py-2 rounded-full border border-primary/30 bg-primary/5 w-fit mb-8">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse-glow"></span>
                <span class="section-label text-primary" style="font-size: 0.65rem;">
                    <`?php the_title(); ?>   
                </span>
            </h1> -->
            <?php if (has_post_thumbnail()): ?>
                <div class="rounded-xl overflow-hidden mb-10 shadow-lg">
                    <?php the_post_thumbnail('full', ['class' => 'w-full h-auto']); ?>
                </div>
            <?php endif; ?>
            <div class="prose prose-lg max-w-none prose-slate prose-headings:text-gray-900">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>

</main>
<?php get_footer(); ?>