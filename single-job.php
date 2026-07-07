<?php
/**
 * Single Job
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        get_template_part( 'template-parts/sections/career/details/job-details' );
    endwhile;
endif;

get_footer();