<?php
/**
 * Contact Area
 * Fields: title, branches (repeater: heading, address, phone, google_map), emails, form_heading, form_shortcode
 */
$title          = get_sub_field( 'title' );
$branches       = get_sub_field( 'branches' );
$emails         = get_sub_field( 'emails' );
$form_heading   = get_sub_field( 'form_heading' );
$form_shortcode = get_sub_field( 'form_shortcode' );

if ( empty( $branches ) || empty( $form_shortcode ) ) {
    return;
}
?>

<section class="hero-section contact-hero-section">
    <div class="container">
        <div class="home-banner contact-banner _mar-bottom-100">
            <div class="right">
                <div class="contact-banner-form" data-aos="fade-up" data-aos-duration="1000">
                    <?php if ( $form_heading ) : ?>
                        <h3><?php echo esc_html( $form_heading ); ?></h3>
                    <?php endif; ?>
                    
                    <?php echo do_shortcode( $form_shortcode ); ?>
                </div>
            </div>

            <div class="left">
                <?php if ( $title ) : ?>
                    <h1><?php echo esc_html( $title ); ?></h1>
                <?php else : ?>
                    <h1><?php echo esc_html( get_the_title() ); ?></h1>
                <?php endif; ?>

                <div class="contact-address-wrap">
                    <?php if ( is_array( $branches ) ):
                        foreach ( $branches as $branch ): ?>
                            <address class="contact-address">
                                <?php if ( $branch['heading'] ): ?>
                                    <h3 class="contact-address-title"><?php echo esc_html( $branch['heading'] ); ?></h3>
                                <?php endif; ?>

                                <ul class="address-list">
                                    <?php if ( $branch['address'] ): ?>
                                        <li><?php echo wp_kses_post( $branch['address'] ); ?></li>
                                    <?php endif; ?>

                                    <?php if ( $branch['phone'] ): ?>
                                        <li>
                                            <span>Tel:</span>
                                            <a href="tel:<?php echo esc_attr( preg_replace('/[^\d+]/', '', $branch['phone']) ); ?>">
                                                <?php echo esc_html( $branch['phone'] ); ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>

                                <?php if ( $branch['google_map'] ): ?>
                                    <a class="view-map-button" href="<?php echo esc_url( $branch['google_map'] ) ?>" target="_blank">
                                        <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/location-pin-icon.svg' ); ?>" alt="location pin" />
                                        <span>VIEW IN GOOGLE MAPS</span></a
                                    >
                                <?php endif; ?>
                            </address>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if ( $emails ) : ?>
                        <address class="contact-address">
                            <ul class="address-list">
                                <li>
                                    <span>Email:</span>
                                    <div>
                                        <?php
                                            $links = [];
                                            $email_list = array_filter( array_map( 'trim', explode( ',', $emails ) ) );
                                            foreach ( $email_list as $email ) {
                                                if ( is_email( $email ) ) {
                                                    $safe_email = antispambot( $email );

                                                    $links[] = sprintf(
                                                        '<a href="mailto:%1$s">%1$s</a>',
                                                        esc_attr( $safe_email )
                                                    );
                                                }
                                            }
                                            echo implode( ', ', $links ); 
                                        ?>
                                    </div>
                                </li>
                            </ul>
                        </address>
                    <?php endif; ?>
                </div>

                <div class="pic">
                    <img
                        src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/img/customer-support.svg' ); ?>"
                        alt="customer support"
                        data-aos="zoom-in"
                        data-aos-duration="2000"
                    />
                </div>
            </div>
        </div>
    </div>
</section>
