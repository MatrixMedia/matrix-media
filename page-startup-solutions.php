<?php
/**
 * Template Name: Startup Solutions
 * Uses ACF Flexible Content
 */
get_header();

if ( have_rows( 'page_sections' ) ) :
    while ( have_rows( 'page_sections' ) ) : the_row();
        get_template_part( 'template-parts/sections/solutions/' . get_row_layout() );
    endwhile;
endif;

get_footer();
