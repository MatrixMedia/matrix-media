<?php
/**
 * Career filter
 * Fields: shortcode
 */

$title     = get_sub_field( 'title' );
$shortcode = get_sub_field( 'shortcode' );

if ( empty( $shortcode ) ) {
    return;
}
?>

<section id="jobopenings" class="pad-top-50" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="case-details-area career-case-area">
            <?php if ( $title ) : ?>
                <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            
            <?php echo do_shortcode( $shortcode ); ?>
        </div>
    </div>
</section>
