<?php
/**
 * Contact Form WPCF7
 * Fields: title, description, form_shortcode
 */
$title          = get_sub_field( 'title' );
$description    = get_sub_field( 'description' );
$form_shortcode = get_sub_field( 'form_shortcode' );

if ( empty( $form_shortcode ) ) {
    return;
}
?>

<section class="form-section pad-top-70 pad-bottom-70" data-aos="fade-up" data-aos-duration="1500">
    <div class="container">
        <div class="form-content">
            <div class="left">
                <div class="txt">
                    <?php if ( $title ) : ?>
                        <h2><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <p><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="right">
                <?php echo do_shortcode( $form_shortcode ); ?>
            </div>
        </div>
    </div>
</section>
