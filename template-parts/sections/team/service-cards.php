<?php
/**
 * Service Cards layout
 * Fields: title, service_cards (repeater)
 * Repeater fields: heading, description, image, tech_logos (service_technology taxonomy), cta_text, cta_link
 */
$title         = get_sub_field( 'title' );
$service_cards = get_sub_field( 'service_cards' );

if ( ! $service_cards ) {
    return;
}
?>

<section class="services-section home-page team mar-top-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
    </div>
    <div class="container">
        <!-- LEFT -->
        <div class="left-side">
            <div class="tabs-wrapper">
                <?php foreach ( $service_cards as $index => $card ) : ?>
                    <div class="tab-item <?php echo $index === 0 ? 'active' : ''; ?>" data-tab="tab<?php echo esc_attr( $index + 1 ); ?>">
                        <div class="tab-title">
                            <?php if ( $card['heading'] ) : ?>
                                <h3><?php echo esc_html( $card['heading'] ); ?></h3>
                            <?php endif; ?>
                        </div>
                        <div class="accordion-content">
                            <?php if ( $card['description'] ) : ?>
                                <p><?php echo esc_html( $card['description'] ); ?></p>
                            <?php endif; ?>

                            <?php if ( $card['image'] ) :
                                echo wp_get_attachment_image( $card['image'], 'full' );
                            endif; ?>

                            <?php if ( $card['cta_text'] ) : ?>
                                <a href="<?php echo esc_url( $card['cta_link'] ); ?>" class="btn-fill">
                                    <span><?php echo esc_html( $card['cta_text'] ); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- RIGHT -->
        <div class="right-side">
            <?php foreach ( $service_cards as $index => $card ) : ?>
                <div class="tab-content" id="tab<?php echo esc_attr( $index + 1 ); ?>">
                    <div class="tech-slider-wrapper">
                        <?php if ( $card['image'] ) :
                            echo wp_get_attachment_image( $card['image'], 'full' );
                        endif; ?>
                    </div>

                    <?php if ( $card['tech_logos'] ) : ?>
                        <ul class="tech-slider owl-carousel">
                            <?php foreach ( $card['tech_logos'] as $logo ) :
                                $thumb_id = get_term_meta( $logo->term_id, 'service_technology_thumbnail_id', true );
                                $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'matrix-logo' ) : '';
                            ?>
                                <li>
                                    <?php if ( $thumb_url ) : ?>
                                        <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $logo->name ); ?>" />
                                    <?php endif; ?>
                                    <h4><?php echo esc_html( $logo->name ); ?></h4>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <div class="tech-accro-btn-row home-page">
                        <?php if ( $card['cta_text'] ) : ?>
                            <a href="<?php echo esc_url( $card['cta_link'] ); ?>" class="btn">
                                <span><?php echo esc_html( $card['cta_text'] ); ?></span>
                            </a>
                        <?php endif; ?>

                        <div class="switch">
                            <div class="knob"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
