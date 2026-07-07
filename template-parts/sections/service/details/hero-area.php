<?php
/**
 * Hero Area
 * Fields: title, description, image, key_points (repeater: point), cta_buttons (repeater: text, link, style)
 */
$title          = get_sub_field( 'title' );
$description    = get_sub_field( 'description' );
$image          = get_sub_field( 'image' );
$key_points     = get_sub_field( 'key_points' );
$buttons        = get_sub_field( 'cta_buttons' );

if ( empty( $title ) || empty( $image ) ) {
    return;
}
?>

<section class="hero-section aiml-hero-section">
    <div class="container">
        <div class="home-banner aiml-banner mar-bottom-30">
            <div class="left">
                <?php if ( $title ) : ?>
                    <h1><?php echo esc_html( $title ); ?></h1>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <?php if ( $key_points ) : ?>
                    <ul class="home-banner-bullet-list">
                        <?php foreach ( $key_points as $key_point ) : ?>
                            <li><?php echo esc_html( $key_point['point'] ); ?></li>
                        <?php endforeach; ?>
                    </ul>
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

            <?php if ( $image ) : ?>
                <div class="right">
                    <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
