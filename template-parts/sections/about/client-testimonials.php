<?php
/**
 * Testimonials Slider layout
 * Fields: title, select_testimonials(Post Object) 
 */
$title        = get_sub_field( 'title' );
$testimonials = get_sub_field( 'select_testimonials' );

if ( empty( $testimonials ) ) {
    return;
}
?>

<section class="testimonial-slider-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="section-title mar-bottom-50 text-center">
                <?php echo esc_html( $title ); ?>
            </h2>
        <?php endif; ?>

        <div class="testimonial-slider-wrapper">
            <div class="owl-carousel testimonial-carousel">
                <?php foreach ( $testimonials as $index => $testimonial ) : ?>
                    <?php
                        $heading            = get_field( 'heading', $testimonial->ID );
                        $description        = get_field( 'description', $testimonial->ID );
                        $star_count         = get_field( 'star_count', $testimonial->ID ) ?: 5;
                        $client_photo       = get_field( 'client_photo', $testimonial->ID );
                        $client_name        = get_field( 'client_name', $testimonial->ID );
                        $designation        = get_field( 'designation', $testimonial->ID );
                        $project_banner     = get_field( 'project_banner', $testimonial->ID );
                        $review_on          = get_field( 'review_on', $testimonial->ID );
                        $enable_review_link = get_field( 'enable_review_link', $testimonial->ID ); // boolean
                        $review_link        = get_field( 'review_link', $testimonial->ID );
                    ?>
                    <div class="testimonial-item">
                        <!-- Left Content -->
                        <div class="testimonial-content">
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
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/star-rating-icon.svg' ); ?>" width="25" alt="star" />
                                        <?php endfor; ?>
                                        
                                        <?php if ( $hstar ) : ?> 
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/hstar-rating-icon.svg' ); ?>" width="25" alt="star" />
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

                        <!-- Right Visuals -->
                        <div class="testimonial-visuals">
                            <div class="visual-mockups">
                                <?php if ( $project_banner ) : ?>
                                    <div class="mockup-img _mockup-left">
                                        <?php echo wp_get_attachment_image( $project_banner, 'full' ); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="action-row-with-knob">
                <div class="switch">
                    <div class="knob"></div>
                </div>
            </div>
        </div>
    </div>
</section>
