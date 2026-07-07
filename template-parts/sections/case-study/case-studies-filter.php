<?php
/**
 * Case study filter
 * Fields: shortcode
 */

$shortcode = get_sub_field( 'shortcode' );

if ( empty( $shortcode ) ) {
    return;
}

echo do_shortcode( $shortcode );
