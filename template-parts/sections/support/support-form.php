<?php
/**
 * Support Form Section
 * Fields: title, description, image, form_title, short_code
 */

$title          = get_sub_field( 'title' );
$description    = get_sub_field( 'description' );
$image          = get_sub_field( 'image' );
$form_title     = get_sub_field( 'form_title' );
$form_shortcode = get_sub_field( 'form_shortcode' );

if ( empty( $form_shortcode ) ) {
    return;
}
?>

<section class="hero-section aiml-hero-section">
    <div class="container">
        <div class="home-banner customer-support-banner mar-bottom-100">
            <div class="left">
                <?php if ( $title ) : ?>
                    <h1><?php echo esc_html( $title ); ?></h1>
                <?php endif; ?>
                
                <?php if ( $description ) : ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
                
                
                <?php if ( $image ) : ?>
                    <div class="pic">
                        <img
                            src="<?php echo esc_url( $image['url'] ); ?>"
                            alt="<?php echo esc_attr( $image['alt'] ); ?>"
                            data-aos="zoom-in"
                            data-aos-duration="2000"
                        />
                    </div>
                <?php endif; ?>
            </div>
            <div class="right">
                <div class="customer-support-form" data-aos="fade-up" data-aos-duration="2000">
                    <?php if ( $form_title ) : ?>
                        <h3><?php echo esc_html( $form_title ); ?></h3>
                    <?php endif; ?>

                    <?php echo do_shortcode( $form_shortcode ); ?>
                </div>
            </div>
        </div>
    </div>
</section>

