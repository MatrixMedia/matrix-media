<?php
/**
 * Trusted Logos carousel layout
 * Fields: title, logos (repeater: image)
 */
$title = get_sub_field( 'title' );
$logos = get_sub_field( 'logos' );

if ( empty( $logos ) ) {
    return;
}
?>

<section class="trusted-logos-section">
    <div class="container">
        <div class="logo-scroller-wrapper">
            <?php if ( $title ) : ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <div class="logo-scroller owl-carousel">
                <?php foreach ( $logos as $logo ) : ?>
                    <div class="logo-box">
                        <?php echo wp_get_attachment_image( $logo, 'full' ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>