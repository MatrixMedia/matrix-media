<?php
/**
 * Culture Cards
 * Fields: gallery (gallery), description
 */
$gallery     = get_sub_field( 'gallery' );
$description = get_sub_field( 'description' );

if ( empty( $gallery ) || empty( $description ) ) {
    return;
}
?>

<section class="culture-section">
    <div class="container">
        <div class="culture-wrapper">
            <div class="culture-image">
                <div class="owl-carousel culture-slider">
                    <?php foreach ( $gallery as $item ): ?>
                        <div class="item">
                            <?php echo wp_get_attachment_image( $item, 'full' ); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ( $description ): ?>
                <div class="culture-content">
                    <?php echo wp_kses_post( $description ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>