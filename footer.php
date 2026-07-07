<?php
/**
 * Footer template
 */
?>

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-top-inner">
                <?php $footer_logo = get_field( 'footer_logo', 'option' ); ?>
                <?php if ( $footer_logo ) : ?>
                    <div class="matrix-logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php echo wp_get_attachment_image( $footer_logo, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) ); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php $footer_tagline = get_field( 'footer_tagline', 'option' ); ?>
                <?php $cta_text       = get_field( 'cta_text', 'option' ); ?>
                <?php $cta_link       = get_field( 'cta_link', 'option' ); ?>
                <div class="demo-booking">
                    <?php if ( $footer_tagline ) : ?>
                        <p><?php echo esc_html( $footer_tagline ); ?></p>
                    <?php endif; ?>
                    <?php if ( $cta_text ) : ?>
                        <a href="<?php echo esc_url( $cta_link ?: '#' ); ?>" class="btn">
                            <span><?php echo esc_html( $cta_text ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <?php $accreditations = get_field( 'accreditations', 'option' ); ?>
                <?php if ( ! empty( $accreditations ) ) : ?>
                    <div class="certificate-icons">
                        <ul>
                            <?php foreach ( $accreditations as $accred ) : ?>
                                <?php if ( ! empty( $accred['image'] ) ) : ?>
                                    <li>
                                        <?php if ( ! empty( $accred['enable_link'] ) && ! empty( $accred['link'] ) ) : ?>
                                            <a href="<?php echo esc_url( $accred['link'] ); ?>">
                                                <?php echo wp_get_attachment_image( $accred['image'], 'full', false, array( 'alt' => '' ) ); ?>
                                            </a>
                                        <?php else : ?>
                                            <span><?php echo wp_get_attachment_image( $accred['image'], 'full', false, array( 'alt' => '' ) ); ?></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-middle">
            <div class="footer-middle-inner">
                <div class="footer-wrapper">
                    <?php $footer_address = get_field( 'footer_address', 'option' ); ?>
                    <?php $contact_email  = get_field( 'contact_email', 'option' ); ?>
                    <div class="footer-col address-col">
                        <?php if ( $footer_address ) : ?>
                            <div class="contact-box addre-col">
                                <h3><?php esc_html_e( 'Address', 'matrix-media' ); ?></h3>
                                <p><?php echo wp_kses_post( $footer_address ); ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if ( $contact_email ) : ?>
                            <div class="contact-box email-col">
                                <?php $antispam_email = antispambot( $contact_email ); ?>
                                <h3><?php esc_html_e( 'Email', 'matrix-media' ); ?></h3>
                                <a href="mailto:<?php echo esc_attr( $antispam_email ); ?>">
                                    <?php echo esc_html( $antispam_email ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <?php $social_links = get_field( 'social_links', 'option' ); ?>
                        <?php if ( ! empty( $social_links ) ) : ?>
                            <div class="address-mail">
                                <div class="social-icons">
                                    <ul>
                                        <?php foreach ( $social_links as $social ) : ?>
                                            <?php if ( ! empty( $social['link'] ) ) : ?>
                                                <li>
                                                    <a href="<?php echo esc_url( $social['link'] ); ?>" target="_blank" rel="noopener noreferrer">
                                                        <?php if ( ! empty( $social['icon'] ) ) : ?>
                                                            <img src="<?php echo esc_url( $social['icon'] ); ?>" alt="<?php echo esc_attr( $social['link'] ); ?>">
                                                        <?php endif; ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php $menu_heading_1 = get_field( 'menu_heading_1', 'option' ); ?>
                    <?php $menu_items_1   = get_field( 'menu_items_1', 'option' ); ?>
                    <div class="footer-col">
                        <div class="footer-accordion-menu">
                            <?php if ( $menu_heading_1 ) : ?>
                                <div class="footer-title quick-links accordion-buuton-footer">
                                    <h3><?php echo esc_html( $menu_heading_1 ); ?></h3>
                                </div>
                            <?php endif; ?>
                            <?php if ( ! empty( $menu_items_1 ) ) : ?>
                                <div class="footer-links footer-accordion-menu-list">
                                    <ul>
                                        <?php foreach ( $menu_items_1 as $item ) : ?>
                                            <?php if ( ! empty( $item['label'] ) ) : ?>
                                                <li><a href="<?php echo esc_url( $item['link'] ?: '#' ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php $menu_heading_2 = get_field( 'menu_heading_2', 'option' ); ?>
                    <?php $menu_items_2   = get_field( 'menu_items_2', 'option' ); ?>
                    <div class="footer-col">
                        <div class="footer-accordion-menu">
                            <?php if ( $menu_heading_2 ) : ?>
                                <div class="footer-title our-services-footer-title accordion-buuton-footer">
                                    <h3><?php echo esc_html( $menu_heading_2 ); ?></h3>
                                </div>
                            <?php endif; ?>
                            <?php if ( ! empty( $menu_items_2 ) ) : ?>
                                <div class="footer-links footer-accordion-menu-list">
                                    <ul>
                                        <?php foreach ( $menu_items_2 as $item ) : ?>
                                            <?php if ( ! empty( $item['label'] ) ) : ?>
                                                <li><a href="<?php echo esc_url( $item['link'] ?: '#' ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php $newsletter_heading     = get_field( 'newsletter_heading', 'option' ); ?>
                    <?php $newsletter_description = get_field( 'newsletter_description', 'option' ); ?>
                    <?php $newsletter_shortcode   = get_field( 'newsletter_shortcode', 'option' ); ?>

                    <div class="newsletter-col">
                        <?php if ( $newsletter_heading ) : ?>
                            <h4 class="newsletter-heading"><?php echo esc_html( $newsletter_heading ); ?></h4>
                        <?php endif; ?>
                        <?php if ( $newsletter_description ) : ?>
                            <p class="newsletter-text"><?php echo esc_html( $newsletter_description ); ?></p>
                        <?php endif; ?>
                        <?php if ( $newsletter_shortcode ) : ?>
                            <?php echo do_shortcode( $newsletter_shortcode ); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <?php $copyright_text = get_field( 'copyright_text', 'option' ); ?>
                <div class="copy-right">
                    <p><?php echo wp_kses_post( $copyright_text ? date_i18n( 'Y' ) . ' ' . $copyright_text : '&copy; ' . date_i18n( 'Y' ) . ' ' . __( 'Matrix Media Solutions (P) Ltd. All Rights Reserved.', 'matrix-media' ) ); ?></p>
                </div>

                <?php $legal_links = get_field( 'legal_links', 'option' ); ?>
                <?php if ( ! empty( $legal_links ) ) : ?>
                    <div class="policy-link">
                        <ul>
                            <?php foreach ( $legal_links as $link ) : ?>
                                <?php if ( ! empty( $link['label'] ) ) : ?>
                                    <li><a href="<?php echo esc_url( $link['link'] ?: '#' ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php $footer_socials = get_field( 'social_links', 'option' ); ?>
                <?php if ( ! empty( $footer_socials ) ) : ?>
                    <div class="social-icons">
                        <ul>
                            <?php foreach ( $footer_socials as $social ) : ?>
                                <?php if ( ! empty( $social['link'] ) ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( $social['link'] ); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php if ( ! empty( $social['icon'] ) ) : ?>
                                                <img src="<?php echo esc_url( $social['icon'] ); ?>" alt="<?php echo esc_attr( $social['link'] ); ?>">
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
