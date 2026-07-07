<?php
/**
 * Technology Used & Testimonials
 * Fields: heading_1, choose_technology (taxonomy), heading_2, delivered_items (repeater: icon, label), enable_testimonial (boolean), testimonial (relationship)
 */
$heading_1          = get_sub_field( 'heading_1' );
$heading_2          = get_sub_field( 'heading_2' );
$choose_technology  = get_sub_field( 'choose_technology' );
$delivered_items    = get_sub_field( 'delivered_items' );
$enable_testimonial = get_sub_field( 'enable_testimonial' );
$testimonial        = get_sub_field( 'testimonial' );

if ( empty( $choose_technology ) || empty( $delivered_items ) ) {
    return;
}
?>

<section class="testimonial-slider-section mar-top-70 mar-bottom-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="testimonial-slider-wrapper case-study-2">
            <div class="owl-carousel case-study-2-testimonial-carousel">
                <!-- Slider Item 1 -->
                <div class="testimonial-item case-study-2-testimonial-item">
                    <!-- Right Visuals -->
                    <div class="testimonial-visuals">
                        <div class="testimonial-right-content-wrap">
                            <div class="testimonial-right-content-row">
                                <?php if ( $heading_1 ) : ?>
                                    <h4
                                        class="testimonial-right-content-hdng"
                                        data-aos="fade-in"
                                        data-aos-duration="1000"
                                        data-aos-delay="500"
                                    >
                                        <?php echo esc_html( $heading_1 ); ?>
                                    </h4>
                                <?php endif; ?>

                                <?php if ( $choose_technology ) : ?>
                                    <ul
                                        class="tech-icon-lists"
                                        data-aos="fade-in"
                                        data-aos-duration="1000"
                                        data-aos-delay="700"
                                    >
                                        <?php foreach ( $choose_technology as $technology ) : 
                                            $thumb_id = get_term_meta( $technology->term_id, 'service_technology_thumbnail_id', true );
                                            $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'matrix-logo' ) : '';
                                        ?>
                                            <li>
                                                <div class="tech-icon-box">
                                                    <div class="tech-icon-wrap">
                                                        <img src="<?php echo esc_url( $thumb_url ); ?>" class="tech-icon" alt="" />
                                                    </div>
                                                    <span><?php echo esc_html( $technology->name ); ?></span>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                            <div class="testimonial-right-content-row">
                                <?php if ( $heading_2 ) : ?>
                                    <h4 class="testimonial-right-content-hdng" data-aos="fade-in" data-aos-duration="1000">
                                        <?php echo esc_html( $heading_2 ); ?>
                                    </h4>
                                <?php endif; ?>

                                <?php if ( $delivered_items ) : ?>
                                    <ul class="testimonial-delivered-list" data-aos="fade-in" data-aos-duration="1000">
                                        <?php foreach ( $delivered_items as $item ) : ?>
                                            <li>
                                                <div class="testi-delvry-card">
                                                    <?php if ( ! empty( $item['icon'] ) ) :
                                                        echo wp_get_attachment_image( $item['icon'], 'full', false, array( 'class' => 'crd-icn' ) );
                                                    endif; ?>

                                                    <?php if ( ! empty( $item['label'] ) ) : ?>
                                                        <span><?php echo esc_html( $item['label'] ); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ( $enable_testimonial && $testimonial ) :
                        foreach ( $testimonial as $item ) :
                        $heading            = get_field( 'heading', $item->ID );
                        $description        = get_field( 'description', $item->ID );
                        $star_count         = get_field( 'star_count', $item->ID ) ?: 5;
                        $client_photo       = get_field( 'client_photo', $item->ID );
                        $client_name        = get_field( 'client_name', $item->ID );
                        $designation        = get_field( 'designation', $item->ID );
                        $review_on          = get_field( 'review_on', $item->ID );
                        $enable_review_link = get_field( 'enable_review_link', $item->ID ); // boolean
                        $review_link        = get_field( 'review_link', $item->ID ); 
                    ?>
                        <div class="testimonial-content" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="400">
                            <div class="rating-wrap">
                                <?php if ( $star_count ) : ?>
                                    <span class="rating-value">
                                        <?php echo esc_html( number_format( (float) $star_count, 1 ) ); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ( $star_count ) : ?>
                                    <?php 
                                        $rating = (float) $star_count;
                                        $fstar = floor( $rating );
                                        $hstar = ( $rating - $fstar ) >= 0.5;
                                    ?>
                                    <div class="stars">
                                        <?php for ( $i = 0; $i < $fstar; $i++ ) : ?>
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/star-rating-icon.svg' ); ?>" width="25px" alt="star" />
                                        <?php endfor; ?>
                                        
                                        <?php if ( $hstar ) : ?> 
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/hstar-rating-icon.svg' ); ?>" width="25px" alt="star" />
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ( $heading ) : ?>
                                <h3 class="quote">
                                    <?php echo esc_html( $heading ); ?>
                                </h3>
                            <?php endif; ?>
                            
                            <?php if ( $description ) : ?>
                                <p class="description">
                                    <?php echo esc_html( $description ); ?>
                                </p>
                            <?php endif; ?>

                            <div class="author-info">
                                <?php if ( $client_photo ) : ?>
                                    <div class="author-img">
                                        <?php echo wp_get_attachment_image( $client_photo, 'full' ); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="author-details">
                                    <?php if ( $client_name ) : ?>
                                        <h3><?php echo esc_html( $client_name ); ?></h3>
                                    <?php endif; ?>

                                    <?php if ( $designation ) : ?>
                                        <p><?php echo esc_html( $designation ); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ( $review_on ) : ?>
                                <div class="clutch-logo-wrap">
                                    <?php if ( $review_link ) : ?>
                                        <a href="<?php echo esc_url( $review_link ); ?>" target="_blank">
                                    <?php endif; ?>
                                        <?php
                                            switch ($review_on) {
                                                case 'clutch':
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/clutch-logo-tag.svg" alt="clutch" />';
                                                    break;
                                                case 'trustpilot':
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/trustpilot-logo-tag.svg" alt="trustpilot" />';
                                                    break;
                                                case 'goodfirms':
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/goodfirms-logo-tag.svg" alt="goodfirms" />';
                                                    break;
                                                case 'upwork':
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/upwork-logo-tag.svg" alt="upwork" />';
                                                    break;
                                                case 'glassdoor':
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/glassdoor-logo-tag.svg" alt="glassdoor" />';
                                                    break;
                                                case 'google':
                                                default:
                                                    echo '<img src="' . MATRIX_MEDIA_URI . '/assets/img/google-logo-tag.svg" alt="google" />';
                                                    break;
                                            }
                                        ?>
                                    <?php if ( $review_link ) : ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
