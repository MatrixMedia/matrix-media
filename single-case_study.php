<?php
/**
 * Single Case Study
 */

get_header();

if ( have_rows( 'page_sections' ) ) :
    while ( have_rows( 'page_sections' ) ) : the_row();
        get_template_part( 'template-parts/sections/case-study/details/' . get_row_layout() );
    endwhile;
endif;

get_footer();