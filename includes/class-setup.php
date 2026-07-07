<?php
/**
 * Theme_Setup: theme supports, menus, image sizes, textdomain
 */

class Theme_Setup {

    public function __construct() {
        add_action( 'after_setup_theme', array( $this, 'setup' ) );
        add_action( 'init', array( $this, 'register_menus' ) );
        add_action( 'widgets_init', array( $this, 'register_widget_areas' ) );
    }

    public function setup() {
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
        add_theme_support( 'custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ) );
        add_theme_support( 'align-wide' );
        add_theme_support( 'responsive-embeds' );

        load_theme_textdomain( 'matrix-media', MATRIX_MEDIA_DIR . '/languages' );

        add_image_size( 'matrix-hero', 1920, 800, true );
        add_image_size( 'matrix-card', 600, 450, true );
        add_image_size( 'matrix-team', 400, 500, true );
        add_image_size( 'matrix-logo', 200, 80, false );
    }

    public function register_menus() {
        register_nav_menus( array(
            'primary' => esc_html__( 'Primary Menu', 'matrix-media' ),
        ) );
    }

    public function register_widget_areas() {
        register_sidebar( array(
            'id'            => 'blog-capabilities-desktop',
            'name'          => esc_html__( 'Capabilities - Desktop', 'matrix-media' ),
            'before_widget' => '<div id="%1$s" class="%2$s sidebar-widget capabilities-widget for-desktop">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
            'description'   => esc_html__( 'Widgets for the service capabilities section - Desktop', 'matrix-media' ),
        ) );

        register_sidebar( array(
            'id'            => 'blog-capabilities-mobile',
            'name'          => esc_html__( 'Capabilities - Mobile', 'matrix-media' ),
            'before_widget' => '<div id="%1$s" class="%2$s sidebar-widget capabilities-widget for-mobile">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
            'description'   => esc_html__( 'Widgets for the service capabilities section - Mobile', 'matrix-media' ),
        ) );

        register_sidebar( array(
            'id'            => 'blog-popular-posts',
            'name'          => esc_html__( 'Popular Posts', 'matrix-media' ),
            'before_widget' => '<div id="%1$s" class="%2$s sidebar-widget popular-posts-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
            'description'   => esc_html__( 'Widgets for the blog popular posts section', 'matrix-media' ),
        ) );

        register_sidebar( array(
            'id'            => 'blog-category',
            'name'          => esc_html__( 'Post Categories', 'matrix-media' ),
            'before_widget' => '<div id="%1$s" class="%2$s sidebar-widget category-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
            'description'   => esc_html__( 'Widgets for the blog category section', 'matrix-media' ),
        ) );

        register_widget( 'Matrix_Media_Capabilities_Widget' );
        register_widget( 'Matrix_Media_Popular_Posts_Widget' );
        register_widget( 'Matrix_Media_Category_Widget' );
    }
}
