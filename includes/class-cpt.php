<?php
/**
 * Theme_CPT: Register custom post types and taxonomies
 */

class Theme_CPT {

    public function __construct() {
        add_action( 'init', array( $this, 'register_post_types' ) );
        add_action( 'init', array( $this, 'register_taxonomies' ) );
    }

    public function register_post_types() {
        register_post_type( 'service', array(
            'labels' => array(
                'name'               => __( 'Services', 'matrix-media' ),
                'singular_name'      => __( 'Service', 'matrix-media' ),
                'all_items'          => __( 'All Services', 'matrix-media' ),
                'add_new_item'       => __( 'Add Service', 'matrix-media' ),
                'edit_item'          => __( 'Edit Service', 'matrix-media' ),
                'not_found'          => __( 'No services found', 'matrix-media' ),
            ),
            'public'            => true,
            'has_archive'       => false,
            'show_in_rest'      => true,
            'menu_icon'         => 'dashicons-admin-generic',
            'supports'          => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'           => array( 'slug' => 'services' ),
        ) );

        register_post_type( 'case_study', array(
            'labels' => array(
                'name'               => __( 'Case Studies', 'matrix-media' ),
                'singular_name'      => __( 'Case Study', 'matrix-media' ),
                'all_items'          => __( 'All Case Studies', 'matrix-media' ),
                'add_new_item'       => __( 'Add Case Study', 'matrix-media' ),
                'edit_item'          => __( 'Edit Case Study', 'matrix-media' ),
                'not_found'          => __( 'No case studies found', 'matrix-media' ),
            ),
            'public'            => true,
            'has_archive'       => false,
            'show_in_rest'      => true,
            'menu_icon'         => 'dashicons-portfolio',
            'supports'          => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'           => array( 'slug' => 'case-studies' ),
        ) );

        register_post_type( 'job', array(
            'labels' => array(
                'name'               => __( 'Jobs', 'matrix-media' ),
                'singular_name'      => __( 'Job', 'matrix-media' ),
                'all_items'          => __( 'All Jobs', 'matrix-media' ),
                'add_new_item'       => __( 'Add Job', 'matrix-media' ),
                'edit_item'          => __( 'Edit Job', 'matrix-media' ),
                'not_found'          => __( 'No jobs found', 'matrix-media' ),
            ),
            'public'            => true,
            'has_archive'       => true,
            'show_in_rest'      => true,
            'menu_icon'         => 'dashicons-businessman',
            'supports'          => array( 'title', 'editor', 'thumbnail' ),
            'rewrite'           => array( 'slug' => 'careers' ),
        ) );

        register_post_type( 'testimonial', array(
            'labels' => array(
                'name'               => __( 'Testimonials', 'matrix-media' ),
                'singular_name'      => __( 'Testimonial', 'matrix-media' ),
                'all_items'          => __( 'All Testimonials', 'matrix-media' ),
                'add_new_item'       => __( 'Add Testimonial', 'matrix-media' ),
                'edit_item'          => __( 'Edit Testimonial', 'matrix-media' ),
                'not_found'          => __( 'No testimonials found', 'matrix-media' ),
            ),
            'public'            => false,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'menu_icon'         => 'dashicons-format-quote',
            'supports'          => array( 'title', 'thumbnail' ),
        ) );

        register_post_type( 'sector', array(
            'labels' => array(
                'name'               => __( 'Sectors', 'matrix-media' ),
                'singular_name'      => __( 'Sector', 'matrix-media' ),
                'all_items'          => __( 'All Sectors', 'matrix-media' ),
                'add_new_item'       => __( 'Add Sector', 'matrix-media' ),
                'edit_item'          => __( 'Edit Sector', 'matrix-media' ),
                'not_found'          => __( 'No sectors found', 'matrix-media' ),
            ),
            'public'            => false,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'menu_icon'         => 'dashicons-vault',
            'supports'          => array( 'title', 'thumbnail' ),
        ) );
    }

    public function register_taxonomies() {
        register_taxonomy( 'case_study_category', 'case_study', array(
            'labels' => array(
                'name'          => __( 'Categories', 'matrix-media' ),
                'singular_name' => __( 'Category', 'matrix-media' ),
            ),
            'public'             => true,
            'show_in_rest'       => true,
            'publicly_queryable' => false,
            'hierarchical'       => true,
            'rewrite'            => false,
        ) );

        register_taxonomy( 'case_study_stage', 'case_study', array(
            'labels' => array(
                'name'          => __( 'Stage', 'matrix-media' ),
                'singular_name' => __( 'Stage', 'matrix-media' ),
            ),
            'public'             => true,
            'show_in_rest'       => true,
            'publicly_queryable' => false,
            'hierarchical'       => true,
            'rewrite'            => false,
        ) );

        register_taxonomy( 'case_study_tag', 'case_study', array(
            'labels' => array(
                'name'          => __( 'Tags', 'matrix-media' ),
                'singular_name' => __( 'Tag', 'matrix-media' ),
            ),
            'public'             => false,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'show_in_rest'       => true,
            'publicly_queryable' => false,
            'hierarchical'       => false,
            'rewrite'            => false,
        ) );

        register_taxonomy( 'service_technology', 'service', array(
            'labels' => array(
                'name'          => __( 'Technologies', 'matrix-media' ),
                'singular_name' => __( 'Technology', 'matrix-media' ),
            ),
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'service-technology' ),
        ) );

        register_taxonomy( 'job_department', 'job', array(
            'labels' => array(
                'name'          => __( 'Departments', 'matrix-media' ),
                'singular_name' => __( 'Department', 'matrix-media' ),
            ),
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'department' ),
        ) );

        register_taxonomy( 'job_type', 'job', array(
            'labels' => array(
                'name'          => __( 'Job Types', 'matrix-media' ),
                'singular_name' => __( 'Job Type', 'matrix-media' ),
            ),
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'job-type' ),
        ) );

        register_taxonomy( 'job_location', 'job', array(
            'labels' => array(
                'name'          => __( 'Locations', 'matrix-media' ),
                'singular_name' => __( 'Location', 'matrix-media' ),
            ),
            'public'            => true,
            'show_in_rest'      => true,
            'hierarchical'      => true,
            'rewrite'           => array( 'slug' => 'location' ),
        ) );
    }
}
