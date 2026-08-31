<?php

/**
 * The main template file
 * */

get_header();

get_template_part('template-parts/section', 'hero-slider');
get_template_part('template-parts/section', 'trustbar');
get_template_part('template-parts/section', 'why-choose-us');
get_template_part('template-parts/section', 'programs');
get_template_part('template-parts/section', 'ai-assessment');
get_template_part('template-parts/section', 'transformations');
// get_template_part( 'template-parts/section', 'membership' );
get_template_part('template-parts/section', 'trainers');
get_template_part('template-parts/section', 'blog');
// get_template_part('template-parts/section', 'reviews');
get_template_part('template-parts/section', 'location');
get_template_part('template-parts/section', 'final-cta');
get_template_part('template-parts/section', 'floating');

get_footer(); ?>
