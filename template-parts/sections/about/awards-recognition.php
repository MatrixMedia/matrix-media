<?php
/**
 * Awards & Recognition Section
 * Fields: title, description, awards (gallery)
 */

$title       = get_sub_field('title');
$description = get_sub_field('description');
$awards      = get_sub_field('awards');

if ( empty( $awards ) ) {
    return;
}
?>

<section class="awardsSection pad-top-70 pad-bottom-70" data-aos="fade-up" data-aos-duration="1000">
    <div class="container">
        <div class="text-center">
            <?php if ( $title ) : ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>

            <?php if ( $description ) : ?>
                <p><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
        </div>
        <div class="awardsScroller owl-carousel">
            <?php foreach ( $awards as $award ) : ?>
                <div class="awardsItem">
                    <?php echo wp_get_attachment_image( $award, 'full' ); ?>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- <div class="text-center action-row-with-knob mar-top-30">
            <div class="switch">
                <div class="knob"></div>
            </div>
        </div> -->
    </div>
</section>
