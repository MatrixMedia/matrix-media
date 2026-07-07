<?php
/**
 * Matrix Media Theme Functions
 * 
 * @package Matrix_Media
 */

// Set to true for development, false for production
if ( ! defined( 'SCRIPT_DEBUG' ) ) {
    define( 'SCRIPT_DEBUG', true ); 
}

define( 'MATRIX_MEDIA_VERSION', '1.0.0' );
define( 'MATRIX_MEDIA_DIR', get_template_directory() );
define( 'MATRIX_MEDIA_URI', get_template_directory_uri() );

$included_files = array(
    'class-setup.php',
    'class-enqueues.php',
    'class-acf.php',
    'class-cpt.php',
    'class-templates.php',
    'class-helper.php',
    'class-taxonomy-thumb.php',
    'shortcodes/class-case-study-filter.php',
    'shortcodes/class-blog-filter.php',
    'shortcodes/class-career-filter.php',
    'class-widgets.php',
);

foreach ( $included_files as $file ) {
    require_once MATRIX_MEDIA_DIR . '/includes/' . $file;
}

new Theme_Setup();
new Theme_Enqueues();
new Theme_ACF();
new Theme_CPT();
new Theme_Helper();
new Theme_Taxonomy_Thumb();

Theme_Templates::init();
new Case_Study_Shortcode();
new Blog_Filter();
new Career_Filter();

