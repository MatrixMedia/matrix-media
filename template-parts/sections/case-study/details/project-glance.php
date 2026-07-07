<?php
/**
 * The Project at a Glance
 * Fields: title, gallery, key_points (repeater)
 */
$title          = get_sub_field( 'title' );
$gallery        = get_sub_field( 'gallery' );
$key_points     = get_sub_field( 'key_points' );

if ( empty ( $title ) || empty ( $gallery ) || empty( $key_points ) ) {
    return;
}
?>

<section
    class="project-glance-sctn mar-top-70 mar-bottom-70"
    data-aos="fade-in"
    data-aos-duration="1000"
    data-aos-delay="600"
>
    <div class="container">
        <!-- card 1 -->
        <div class="project-glance-card" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="200">
            <div class="left-glance-col">
                <div class="project-glance-card-slider-area">
                    <div class="owl-carousel casestudy-project-glance-slider">
                        <?php foreach ( $gallery as $image ) : ?>
                        <div class="item">
                            <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="right-glance-col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                <?php if ( $title ) : ?>
                    <h2 class="glance-card-hdng mar-bottom-50"><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>

                <?php if ( $key_points ) : ?>
                    <ul class="project-glance-list">
                        <?php foreach ( $key_points as $point ) : ?>
                            <li>
                                <div class="glance-left-col">
                                    <div class="glance-title-with-icon">
                                        <?php if ( $point['icon'] ) : ?>
                                            <div class="glance-icon">
                                                <img src="<?php echo esc_url( $point['icon'] ); ?>" alt="icon" />
                                            </div>
                                        <?php endif; ?>

                                        <?php if ( $point['label'] ) : ?>
                                            <div class="glance-title"><?php echo esc_html( $point['label'] ); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="glance-right-col">
                                    <?php if ( $point['value'] ) : ?>
                                        <?php echo esc_html( $point['value'] ); ?>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
