<?php
/**
 * Header template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
    <div class="container">
        <div class="header-wrapper">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <?php
                $logo = get_field( 'site_logo', 'option' );
                if ( $logo ) :
                    echo wp_get_attachment_image( $logo, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
                endif;
                ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logoSmall">
                <?php
                $logo_small = get_field( 'site_logo_small', 'option' );
                if ( $logo_small ) :
                    echo wp_get_attachment_image( $logo_small, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
                endif;
                ?>
            </a>

            <nav class="nav-menu">
                <div class="mobmenu-topstip-upper">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                        <?php
                        if ( $logo ) :
                            echo wp_get_attachment_image( $logo, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
                        endif;
                        ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logoSmall">
                        <?php
                        if ( $logo_small ) :
                            echo wp_get_attachment_image( $logo_small, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
                        endif;
                        ?>
                    </a>
                    <button class="mobile-close" aria-label="Close menu">
                        <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/menu-close.svg' ); ?>" alt="Close" />
                    </button>
                </div>

                <ul>
                    <?php
                    $menu_items = get_field( 'menu_items', 'option' );
                    if ( ! empty( $menu_items ) ) :
                        // Load mega-footer fields once (shared across all mega menus)
                        $left_cta_heading   = get_field( 'left_cta_heading', 'option' );
                        $left_cta_btn1_text = get_field( 'left_cta_button_1_text', 'option' );
                        $left_cta_btn1_link = get_field( 'left_cta_button_1_link', 'option' );
                        $left_cta_btn2_text = get_field( 'left_cta_button_2_text', 'option' );
                        $left_cta_btn2_link = get_field( 'left_cta_button_2_link', 'option' );
                        $right_cta_heading  = get_field( 'right_cta_heading', 'option' );
                        $right_cta_btn1_text = get_field( 'right_cta_button_1_text', 'option' );
                        $right_cta_btn1_link = get_field( 'right_cta_button_1_link', 'option' );

                        foreach ( $menu_items as $item ) :
                            $has_mega = ! empty( $item['enable_mega_menu'] );
                            ?>
                            <li class="<?php echo $has_mega ? 'has-mega-menu' : ''; ?>">
                                <a href="<?php echo esc_url( $item['menu_link'] ?: '#' ); ?>">
                                    <?php echo esc_html( $item['menu_label'] ); ?>
                                    <?php if ( $has_mega ) : ?>
                                        <span class="arrow"><img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/menu-arrow.svg' ); ?>" alt="Arrow" /></span>
                                    <?php endif; ?>
                                </a>

                                <?php if ( $has_mega && ! empty( $item['menu_items'] ) ) : ?>
                                <div class="mega-menu">
                                    <div class="mega-container">
                                        <?php foreach ( $item['menu_items'] as $card ) : ?>
                                            <a href="<?php echo esc_url( $card['link'] ?: '#' ); ?>" class="menu-item-card">
                                                <?php if ( $card['icon'] ) : ?>
                                                    <img src="<?php echo esc_url( $card['icon'] ); ?>" alt="<?php echo esc_attr( $card['label'] ); ?>" class="default-icon" />
                                                    <img src="<?php echo esc_url( $card['icon'] ); ?>" alt="<?php echo esc_attr( $card['label'] ); ?>" class="hover-icon" />
                                                <?php endif; ?>
                                                <div>
                                                    <h5><?php echo esc_html( $card['label'] ); ?></h5>
                                                    <p><?php echo esc_html( $card['description'] ); ?></p>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if ( $left_cta_heading || $right_cta_heading ) : ?>
                                    <div class="mega-footer">
                                        <?php if ( $left_cta_heading ) : ?>
                                        <div class="footer-left">
                                            <h3><?php echo esc_html( $left_cta_heading ); ?></h3>
                                            <div class="footer-buttons">
                                                <?php if ( $left_cta_btn1_text ) : ?>
                                                    <a href="<?php echo esc_url( $left_cta_btn1_link ?: '#' ); ?>" class="btn-fill"><?php echo esc_html( $left_cta_btn1_text ); ?></a>
                                                <?php endif; ?>
                                                <?php if ( $left_cta_btn2_text ) : ?>
                                                    <a href="<?php echo esc_url( $left_cta_btn2_link ?: '#' ); ?>" class="btn"><?php echo esc_html( $left_cta_btn2_text ); ?></a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <?php if ( $right_cta_heading ) : ?>
                                        <div class="footer-right">
                                            <h3><?php echo esc_html( $right_cta_heading ); ?></h3>
                                            <?php if ( $right_cta_btn1_text ) : ?>
                                                <a href="<?php echo esc_url( $right_cta_btn1_link ?: '#' ); ?>" class="btn"><?php echo esc_html( $right_cta_btn1_text ); ?></a>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>

                <div class="mobmenu-topstip-lower">
                    <?php $phone = get_field( 'contact_phone', 'option' ); ?>
                    <?php if ( $phone ) : ?>
                        <div class="call-button">
                            <a href="tel:<?php echo esc_attr( preg_replace('/[^\d+]/', '', $phone) ); ?>" class="whatsapp-header">
                                <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/phone-icon.svg' ); ?>" alt="Phone Number" />
                            </a>
                            <div class="phone-tooltip"><?php echo esc_html( $phone ); ?></div>
                        </div>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( get_field( 'header_cta_link', 'option' ) ?: '#' ); ?>" class="btn-fill"><span><?php echo esc_html( get_field( 'header_cta_text', 'option' ) ?: __( 'Get Free Audit', 'matrix-media' ) ); ?></span></a>
                </div>
            </nav>

            <div class="header-right">
                <?php if ( $phone ) : ?>
                <div class="call-button">
                    <a href="tel:<?php echo esc_attr( preg_replace('/[^\d+]/', '', $phone) ); ?>" class="whatsapp-header">
                        <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/phone-icon.svg' ); ?>" alt="Phone Number" />
                    </a>
                    <div class="phone-tooltip"><?php echo esc_html( $phone ); ?></div>
                </div>
                <?php endif; ?>
                <a href="<?php echo esc_url( get_field( 'header_cta_link', 'option' ) ?: '#' ); ?>" class="btn-fill"><span><?php echo esc_html( get_field( 'header_cta_text', 'option' ) ?: __( 'Get Free Audit', 'matrix-media' ) ); ?></span></a>
            </div>

            <div class="mobile-toggle">
                <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/menu-icon.svg' ); ?>" alt="Menu" />
            </div>
        </div>
    </div>
</header>
