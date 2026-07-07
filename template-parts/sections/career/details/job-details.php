<?php
/**
 * Job Details Section with Form
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>

<section class="career-section">
    <div class="career-left career-form-inner" data-aos="fade-up" data-aos-duration="2000">
        <?php echo do_shortcode('[contact-form-7 id="af3b55d"]'); ?>
    </div>

    <div class="career-right">
        <div class="career-progress-vertical">
            <div class="progress-track-vertical">
                <span class="progress-fill-vertical"></span>
            </div>
        </div>

        <div class="job-content career-case-area" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="500">
            <div class="profile-content">
                <div class="locate-area">
                    <?php 
                        $job_type = get_the_terms( get_the_ID(), 'job_type' );
                        if ( $job_type && ! is_wp_error( $job_type ) ) {
                            foreach ( $job_type as $term ) {
                                echo '<div class="tag">' . esc_html( $term->name ) . '</div>';
                            }
                        }
                    ?>

                    <div class="location-area">
                        <?php 
                            $location = get_the_terms( get_the_ID(), 'job_location' );
                            if ( $location && ! is_wp_error( $location ) ) {
                                foreach ( $location as $term ) {
                                    echo esc_html( $term->name );
                                }
                            } 
                        ?>
                    </div>
                </div>

                <h2><?php the_title(); ?></h2>
                <div class="stats-area">
                    <div class="stat-items">
                        <h4>Company:</h4>
                        <p>Matrix Media Solution</p>
                    </div>

                    <div class="stat-items">
                        <h4>Work Days:</h4>
                        <p>Monday – Friday</p>
                    </div>

                    <?php if ( get_field( 'experience' ) ): ?>
                        <div class="stat-items">
                            <h4>Experience:</h4>
                            <p><?php the_field( 'experience' ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( get_field( 'communication' ) ): ?>
                        <div class="stat-items">
                            <h4>Communication:</h4>
                            <p><?php the_field( 'communication' ); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="job-description">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
