<?php
/**
 * Theme_ACF: Local JSON sync paths and Options Pages
 */

class Theme_ACF {

    public function __construct() {
        add_action( 'init', array( $this, 'init' ) );
        add_action( 'acf/init', array( $this, 'option_pages' ) );
    }

    public function init() {
        $acf_json_dir = MATRIX_MEDIA_DIR . '/acf-json';

        if ( ! file_exists( $acf_json_dir ) ) {
            wp_mkdir_p( $acf_json_dir );
        }
        
        acf_update_setting( 'save_json', $acf_json_dir );
        acf_update_setting( 'load_json', array( $acf_json_dir ) );
    }

    public function option_pages() {
        if ( ! function_exists( 'acf_add_options_page' ) ) {
            return;
        }

        acf_add_options_page( array(
            'page_title' => __( 'Theme Settings', 'matrix-media' ),
            'menu_title' => __( 'TH Settings', 'matrix-media' ),
            'menu_slug'  => 'theme-settings',
            'capability' => 'manage_options',
            'redirect'   => true,
            'icon_url'   => 'dashicons-art',
        ) );

        acf_add_options_sub_page( array(
            'page_title'  => __( 'Header Settings', 'matrix-media' ),
            'menu_title'  => __( 'Header', 'matrix-media' ),
            'parent_slug' => 'theme-settings',
            'menu_slug'   => 'header-settings',
            'capability'  => 'manage_options',
        ) );

        acf_add_options_sub_page( array(
            'page_title'  => __( 'Footer Settings', 'matrix-media' ),
            'menu_title'  => __( 'Footer', 'matrix-media' ),
            'parent_slug' => 'theme-settings',
            'menu_slug'   => 'footer-settings',
            'capability'  => 'manage_options',
        ) );
    }
}
