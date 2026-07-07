<?php
/**
 * 404 Template
 */

get_header(); ?>

<section class="section error-section mar-top-70 mar-bottom-70">
    <div class="container">
        <div class="error-content">
            <h1 class="error-title"><?php esc_html_e( '404', 'matrix-media' ); ?></h1>
            <h2><?php esc_html_e( 'Page Not Found', 'matrix-media' ); ?></h2>
            <p><?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'matrix-media' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
                <span><?php esc_html_e( 'Back to Home', 'matrix-media' ); ?></span>
            </a>
        </div>  
    </div>
</section>

<?php get_footer(); ?>