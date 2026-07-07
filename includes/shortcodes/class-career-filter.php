<?php
/**
 * Career filter shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Career_Filter {
    public function __construct() {
        add_shortcode( 'career_filter', array( $this, 'render' ) );
        add_action( 'wp_ajax_filter_jobs', array( $this, 'ajax_filter' ) );
        add_action( 'wp_ajax_nopriv_filter_jobs', array( $this, 'ajax_filter' ) );
    }

    public function render( $atts ) {
        $atts = shortcode_atts( array( 'per_page' => 9 ), $atts );

        $job_type      = sanitize_text_field( $_GET['job_type'] ?? '' );
        $department    = sanitize_text_field( $_GET['department'] ?? '' );
        $location      = sanitize_text_field( $_GET['location'] ?? '' );
        $wp_paged      = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
        $current_page  = max( 1, absint( $_GET['cpage'] ?? $wp_paged ) );
        $per_page      = absint( $atts['per_page'] );

        $query = $this->get_filter_query( $job_type, $department, $location, $per_page, $current_page );
        $nonce = wp_create_nonce( 'career_filter_nonce' );

        $job_type_options = array();
        $job_type_terms   = get_terms( 'job_type' );
        if ( ! is_wp_error( $job_type_terms ) ) {
            foreach ( $job_type_terms as $term ) {
                $job_type_options[] = array( 'slug' => $term->slug, 'name' => $term->name );
            }
        }

        $department_options = array();
        $department_terms   = get_terms( 'job_department' );
        if ( ! is_wp_error( $department_terms ) ) {
            foreach ( $department_terms as $term ) {
                $department_options[] = array( 'slug' => $term->slug, 'name' => $term->name );
            }
        }

        $location_options = array();
        $location_terms   = get_terms( 'job_location' );
        if ( ! is_wp_error( $location_terms ) ) {
            foreach ( $location_terms as $term ) {
                $location_options[] = array( 'slug' => $term->slug, 'name' => $term->name );
            }
        }

        $job_type_display = 'Job Type';
        if ( ! empty( $job_type ) ) {
            foreach ( $job_type_options as $opt ) {
                if ( $opt['slug'] === $job_type ) {
                    $job_type_display = $opt['name'];
                    break;
                }
            }
        }

        $department_display = 'Department';
        if ( ! empty( $department ) ) {
            foreach ( $department_options as $opt ) {
                if ( $opt['slug'] === $department ) {
                    $department_display = $opt['name'];
                    break;
                }
            }
        }

        $location_display = 'Location';
        if ( ! empty( $location ) ) {
            foreach ( $location_options as $opt ) {
                if ( $opt['slug'] === $location ) {
                    $location_display = $opt['name'];
                    break;
                }
            }
        }

        ob_start();
        ?>
        <div
            class="filter-wrapper"
            data-nonce="<?php echo esc_attr( $nonce ); ?>"
            data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
            data-per-page="<?php echo esc_attr( $per_page ); ?>"
        >
            <div class="custom-select-wrapper" data-filter="job_type" data-selected="<?php echo esc_attr( $job_type ); ?>">
                <div class="custom-select-box">
                    <div class="select-left">
                        <div class="filter-icon">
                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-3.svg" alt="" />
                        </div>
                        <span class="selected-text"><?php echo esc_html( $job_type_display ); ?></span>
                    </div>
                    <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul class="custom-options">
                    <li data-value="">All Types</li>
                    <?php foreach ( $job_type_options as $opt ) : ?>
                    <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                        <?php echo esc_html( $opt['name'] ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="custom-select-wrapper" data-filter="department" data-selected="<?php echo esc_attr( $department ); ?>">
                <div class="custom-select-box">
                    <div class="select-left">
                        <div class="filter-icon">
                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-3.svg" alt="" />
                        </div>
                        <span class="selected-text"><?php echo esc_html( $department_display ); ?></span>
                    </div>
                    <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul class="custom-options">
                    <li data-value="">All Departments</li>
                    <?php foreach ( $department_options as $opt ) : ?>
                    <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                        <?php echo esc_html( $opt['name'] ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="custom-select-wrapper" data-filter="location" data-selected="<?php echo esc_attr( $location ); ?>">
                <div class="custom-select-box">
                    <div class="select-left">
                        <div class="filter-icon">
                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-3.svg" alt="" />
                        </div>
                        <span class="selected-text"><?php echo esc_html( $location_display ); ?></span>
                    </div>
                    <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul class="custom-options">
                    <li data-value="">All Locations</li>
                    <?php foreach ( $location_options as $opt ) : ?>
                    <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                        <?php echo esc_html( $opt['name'] ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="profile-grid" id="career-grid"><?php echo $this->render_cards_html( $query ); ?></div>
        <div id="career-pagination"><?php Theme_Templates::pagination( $query ); ?></div>
        <?php
        return ob_get_clean();
    }

    public function ajax_filter() {
        check_ajax_referer( 'career_filter_nonce', 'nonce' );

        $job_type   = sanitize_text_field( $_POST['job_type'] ?? '' );
        $department = sanitize_text_field( $_POST['department'] ?? '' );
        $location   = sanitize_text_field( $_POST['location'] ?? '' );
        $page       = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
        $per_page   = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : 9;

        $query = $this->get_filter_query( $job_type, $department, $location, $per_page, $page );

        wp_send_json_success( array(
            'html'         => $this->render_cards_html( $query ),
            'current_page' => $page,
            'total_pages'  => $query->max_num_pages,
        ) );
    }

    private function get_filter_query( $job_type, $department, $location, $per_page, $page ) {
        $args = array(
            'post_type'      => 'job',
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'post_status'    => 'publish',
        );

        $tax_query = array( 'relation' => 'AND' );

        if ( ! empty( $job_type ) ) {
            $tax_query[] = array(
                'taxonomy' => 'job_type',
                'field'    => 'slug',
                'terms'    => $job_type,
            );
        }

        if ( ! empty( $department ) ) {
            $tax_query[] = array(
                'taxonomy' => 'job_department',
                'field'    => 'slug',
                'terms'    => $department,
            );
        }

        if ( ! empty( $location ) ) {
            $tax_query[] = array(
                'taxonomy' => 'job_location',
                'field'    => 'slug',
                'terms'    => $location,
            );
        }

        if ( count( $tax_query ) > 1 ) {
            $args['tax_query'] = $tax_query;
        }

        return new WP_Query( $args );
    }

    private function render_cards_html( $query ) {
        if ( ! $query->have_posts() ) {
            return '<div class="no-results"><p>No jobs found matching your criteria.</p></div>';
        }

        $html = '';
        while ( $query->have_posts() ) {
            $query->the_post();
            $html .= $this->render_card( get_the_ID() );
        }
        wp_reset_postdata();

        return $html;
    }

    private function render_card( $post_id ) {
        $title = get_the_title( $post_id );
        $permalink = get_permalink( $post_id );

        $job_types = wp_get_post_terms( $post_id, 'job_type' );
        $job_type_name = ! empty( $job_types ) && ! is_wp_error( $job_types ) ? $job_types[0]->name : '';

        $job_locations = wp_get_post_terms( $post_id, 'job_location' );
        $location_name = ! empty( $job_locations ) && ! is_wp_error( $job_locations ) ? $job_locations[0]->name : '';

        $job_departments = wp_get_post_terms( $post_id, 'job_department' );
        $department_name = ! empty( $job_departments ) && ! is_wp_error( $job_departments ) ? $job_departments[0]->name : '';

        $position = get_field( 'position', $post_id );
        $experience = get_field( 'experience', $post_id );

        $html  = '<div class="profile-card">';
        $html .= '<div class="profile-content">';
        $html .= '<div class="locate-area">';
        $html .= '<div class="tag">' . esc_html( $job_type_name ) . '</div>';
        $html .= '<div class="location-area">' . esc_html( $location_name ) . '</div>';
        $html .= '</div>';
        $html .= '<h3>' . esc_html( $title ) . '</h3>';
        $html .= '<div class="stats-area">';
        $html .= '<div class="stat-items">';
        $html .= '<h4>Job Position:</h4>';
        $html .= '<p>' . esc_html( $position ) . '</p>';
        $html .= '</div>';
        $html .= '<div class="stat-items">';
        $html .= '<h4>Industry Type / Functional Area:</h4>';
        $html .= '<p>' . esc_html( $department_name ) . '</p>';
        $html .= '</div>';
        if ( $experience ) {
            $html .= '<div class="stat-items">';
            $html .= '<h4>Experience:</h4>';
            $html .= '<p>' . esc_html( $experience ) . '</p>';
            $html .= '</div>';
        }
        $html .= '</div>';
        $html .= '<div class="btn-group mar-top-30">';
        $html .= '<a href="#" class="btn-fill"><span>Apply Now</span></a>';
        $html .= '<a href="' . esc_url( $permalink ) . '" class="btn"><span>View Details</span></a>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
