<?php
/**
 * Theme_Enqueues: CSS/JS, localize ACF data for frontend
 */

class Theme_Enqueues {

    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'wp_default_scripts', array( $this, 'remove_jquery_migrate' ) );
    }

    /**
     * Remove jQuery Migrate — not needed, matches HTML design.
     */
    public function remove_jquery_migrate( $scripts ) {
        if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
            $script = $scripts->registered['jquery'];
            if ( $script->deps ) {
                $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
            }
        }
    }

    public function enqueue_scripts() {
        $css_dir  = MATRIX_MEDIA_URI . '/assets/css/';
        $js_dir   = MATRIX_MEDIA_URI . '/assets/js/';
        $plug_dir = MATRIX_MEDIA_URI . '/assets/plugins/';

        $dev     = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG;
        $css_ext = $dev ? '.css' : '.min.css';
        $js_ext  = $dev ? '.js'  : '.min.js';

        // Custom asset paths — switch between source and minified
        $css = $dev ? $css_dir : $css_dir . 'min/';
        $js  = $dev ? $js_dir  : $js_dir . 'min/';

        // ── Global CSS (every page) ──────────────────────────
        wp_enqueue_style( 'matrix-media-fonts',      $css_dir . 'fonts.css', array(), '1.0.0' );
        wp_enqueue_style( 'matrix-media-animate',    $css_dir . 'vendor/animate.min.css', array(), '4.1.1' );
        wp_enqueue_style( 'owl-carousel',            $plug_dir . 'owl-carousel/owl.carousel.min.css', array(), '2.3.4' );
        wp_enqueue_style( 'owl-theme',               $plug_dir . 'owl-carousel/owl.theme.default.min.css', array( 'owl-carousel' ), '2.3.4' );
        wp_enqueue_style( 'aos',                     $plug_dir . 'aos-master/aos.css', array(), '2.3.4' );
        wp_enqueue_style( 'matrix-media-custom',     $css . 'custom' . $css_ext, array(), MATRIX_MEDIA_VERSION );
        wp_enqueue_style( 'matrix-media-megamenu',   $css . 'mega-menu' . $css_ext, array(), MATRIX_MEDIA_VERSION );

        // ── Global JS (every page) ───────────────────────────
        wp_enqueue_script( 'matrix-media-modernizr', $js_dir . 'vendor/modernizr.min.js', array(), '2.6.2', true );
        wp_enqueue_script( 'owl-carousel',           $plug_dir . 'owl-carousel/owl.carousel.min.js', array( 'jquery' ), '2.3.4', true );
        wp_enqueue_script( 'aos',                    $plug_dir . 'aos-master/aos.js', array(), '2.3.4', true );
        wp_enqueue_script( 'matrix-media-custom',    $js . 'custom' . $js_ext, array( 'jquery' ), MATRIX_MEDIA_VERSION, true );
        wp_enqueue_script( 'cf7-spinner',            $js . 'cf7-spinner' . $js_ext, array( 'jquery' ), MATRIX_MEDIA_VERSION, true );

        // ── Page-specific CSS ────────────────────────────────

        // Front page
        if ( is_front_page() ) {
            wp_enqueue_style( 'matrix-media-case-study', $css . 'case-study-details' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // About & Audience Startup
        if ( is_page_template( 'page-about.php' ) || is_page_template( 'page-audience-startup.php' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Team
        if ( is_page_template( 'page-team.php' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-career',  $css . 'career' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Customer Support
        if ( is_page_template( 'page-customer-support.php' ) ) {
            wp_enqueue_style( 'matrix-media-service',          $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-career',           $css . 'career' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-customer-support', $css . 'customer-support' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Customer Feedback
        if ( is_page_template( 'page-customer-feedback.php' ) ) {
            wp_enqueue_style( 'matrix-media-service',           $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-customer-feedback', $css . 'customer-feedback' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'jquery-ui',                      $plug_dir . 'jquery-ui/jquery-ui.min.css', array(), '1.13.2' );
            wp_enqueue_style( 'jquery-ui-structure',            $plug_dir . 'jquery-ui/jquery-ui.structure.min.css', array( 'jquery-ui' ), '1.13.2' );
            wp_enqueue_style( 'jquery-ui-theme',                $plug_dir . 'jquery-ui/jquery-ui.theme.min.css', array( 'jquery-ui' ), '1.13.2' );
        }

        // Contact
        if ( is_page_template( 'page-contact.php' ) ) {
            wp_enqueue_style( 'matrix-media-contact', $css . 'contact-us' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Solutions Landing
        if ( 
            is_page_template( 'page-startup-solutions.php' ) ||
            is_page_template( 'page-sme-solutions.php' ) ||
            is_page_template( 'page-enterprise-solutions.php' )
        ) {
            wp_enqueue_style( 'matrix-media-solutions-landing', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Case Study archive
        if ( is_post_type_archive( 'case_study' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Case Study filter page
        if ( is_page_template( 'page-case-studies.php' ) ) {
            wp_enqueue_script( 'case-study-filter', $js_dir . 'case-study-filter.js', array( 'jquery' ), MATRIX_MEDIA_VERSION, true );
        }

        // Case Study single
        if ( is_singular( 'case_study' ) ) {
            wp_enqueue_style( 'matrix-media-case-study', $css . 'case-study-details' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Service Single
        if ( is_singular( 'service' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Job archive & single
        if ( is_post_type_archive( 'job' ) || is_singular( 'job' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-career',  $css . 'career' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Career filter page
        if ( is_page_template( 'page-career.php' ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-career', $css . 'career' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_script( 'career-filter', $js_dir . 'career-filter.js', array( 'jquery' ), MATRIX_MEDIA_VERSION, true );
        }

        // Blog archive (home, category, tag, date, author, and native post type archives)
        if ( is_home() || is_category() || is_tag() || is_date() || is_author() || ( is_post_type_archive() && ! is_post_type_archive( array( 'case_study', 'job' ) ) ) ) {
            wp_enqueue_style( 'matrix-media-service', $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-blog',    $css . 'blog' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Blog filter JS
        if ( is_home() || is_category() ) {
            wp_enqueue_script( 'blog-filter', $js_dir . 'blog-filter.js', array( 'jquery' ), MATRIX_MEDIA_VERSION, true );
        }

        // Blog single
        if ( is_singular( 'post' ) ) {
            wp_enqueue_style( 'matrix-media-service',      $css . 'service' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-blog',         $css . 'blog' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
            wp_enqueue_style( 'matrix-media-blog-details', $css . 'blog-details' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );
        }

        // Load the responsive css at the last
        wp_enqueue_style( 'matrix-media-responsive', $css . 'responsive' . $css_ext, array( 'matrix-media-custom' ), MATRIX_MEDIA_VERSION );

        // ── Page-specific JS ─────────────────────────────────

        // Customer Feedback — jQuery UI datepicker
        if ( is_page_template( 'page-customer-feedback.php' ) ) {
            wp_enqueue_script( 'jquery-ui-core', $plug_dir . 'jquery-ui/jquery-ui.min.js', array( 'jquery' ), '1.13.2', true );
            wp_add_inline_script( 'jquery-ui-core', '
                jQuery(document).ready(function($) {
                    if ($("#datepicker").length) {
                        $("#datepicker").datepicker({
                            dateFormat: "mm/dd/yy",
                            showAnim: "fadeIn"
                        });
                    }
                });
            ' );
        }

        // ── Comment reply ────────────────────────────────────
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }

        // ── Localize ─────────────────────────────────────────
        $localized = array(
            'ajax_url'  => admin_url( 'admin-ajax.php' ),
            'theme_uri' => MATRIX_MEDIA_URI,
        );

        if ( function_exists( 'get_field' ) ) {
            $localized['theme_settings'] = array(
                'phone'  => get_field( 'contact_phone', 'option' ),
                'email'  => get_field( 'contact_email', 'option' ),
                'social' => get_field( 'social_links', 'option' ),
            );
        }

        wp_localize_script( 'matrix-media-custom', 'matrixMediaData', $localized );
    }
}
