<?php
/**
 * Hero Banner layout
 * Fields: title, description, rating_logos (repeater), cta_buttons (repeater)
 */
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$ratings     = get_sub_field( 'rating_logos' );
$buttons     = get_sub_field( 'cta_buttons' );

if ( empty( $title ) ) {
    return;
}
?>

<section class="hero-section">
    <div class="container">
        <div class="home-banner">
            <div class="left">
                <?php if ( $title ) : ?>
                    <h1><?php echo esc_html( $title ); ?></h1>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <?php if ( $ratings ) : ?>
                    <div class="banner-rating">
                        <?php foreach ( $ratings as $rating ) : ?>
                            <div class="rating-logo">
                                <?php if ( $rating['image'] ) : ?>
                                    <?php echo wp_get_attachment_image( $rating['image'], 'full' ); ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $buttons ) : ?>
                    <div class="banner-btn-content">
                        <?php foreach ( $buttons as $btn ) : ?>
                            <a href="<?php echo esc_url( $btn['link'] ?: '#' ); ?>" class="<?php echo esc_attr( $btn['style'] ?: 'btn' ); ?>">
                                <span><?php echo esc_html( $btn['text'] ); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="ripple-container">
                <div class="wave"></div>
                <div class="wave"></div>
                <div class="wave"></div>
                <div class="wave"></div>
                <div class="wave"></div>
                <div class="wave"></div>
            </div>
        </div>
    </div>
</section>