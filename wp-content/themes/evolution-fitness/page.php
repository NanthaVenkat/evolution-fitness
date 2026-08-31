<?php get_header(); ?>
<style>
    /* h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        color: #fff;
    }

    h1 {
        font-size: 3rem;
    }

    h2 {
        font-size: 2.75rem;
    }

    h3 {
        font-size: 2.5rem;
    }

    h4 {
        font-size: 2rem;
    }

    h5 {
        font-size: 1rem;
    }

    h6 {
        font-size: 0.75rem;
    }

    article a {
        color: #f5fe0f;
        text-decoration: underline;
    }

    ul {
        padding-left: 1rem;
    }

    ul li:before {
        content: "\2713";
        color: #f5fe0f;
        font-weight: bold;
        margin-right: 8px;
        border: 1px solid #f5fe0f;
        padding: 2px;
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    } */
</style>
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

</main>
<?php get_footer(); ?>