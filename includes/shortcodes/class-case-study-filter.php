<?php
/**
 * Case study filter shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Case_Study_Shortcode {
    public function __construct() {
        add_shortcode( 'case_study_filter', array( $this, 'render' ) );
        add_action( 'wp_ajax_filter_case_studies', array( $this, 'ajax_filter' ) );
        add_action( 'wp_ajax_nopriv_filter_case_studies', array( $this, 'ajax_filter' ) );
    }

    public function render( $atts ) {
        $atts = shortcode_atts( array( 'per_page' => 9 ), $atts );

        $category      = sanitize_text_field( $_GET['category'] ?? '' );
        $industry      = sanitize_text_field( $_GET['industry'] ?? '' );
        $stage         = sanitize_text_field( $_GET['stage'] ?? '' );
        $wp_paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
        $current_page = max( 1, absint( $_GET['cs_page'] ?? $wp_paged ) );
        $per_page      = absint( $atts['per_page'] );

        $query = $this->get_filter_query( $category, $industry, $stage, $per_page, $current_page );
        $nonce = wp_create_nonce( 'case_study_filter_nonce' );

        // Build filter option arrays.
        $category_options = array();
        $category_terms   = get_terms( 'case_study_category' );
        if ( ! is_wp_error( $category_terms ) ) {
            foreach ( $category_terms as $term ) {
                $category_options[] = array( 'slug' => $term->slug, 'name' => $term->name );
            }
        }

        $industry_options = array();
        $sector_posts     = get_posts( array(
            'post_type'   => 'sector',
            'numberposts' => -1,
            'post_status' => 'publish',
        ) );
        foreach ( $sector_posts as $post ) {
            $industry_options[] = array( 'slug' => $post->post_name, 'name' => $post->post_title );
        }

        $stage_options = array();
        $stage_terms   = get_terms( 'case_study_stage' );
        if ( ! is_wp_error( $stage_terms ) ) {
            foreach ( $stage_terms as $term ) {
                $stage_options[] = array( 'slug' => $term->slug, 'name' => $term->name );
            }
        }

        // Determine display text for each dropdown.
        $category_display = 'Filter by Category';
        if ( ! empty( $category ) ) {
            foreach ( $category_options as $opt ) {
                if ( $opt['slug'] === $category ) {
                    $category_display = $opt['name'];
                    break;
                }
            }
        }

        $industry_display = 'Filter by Industry';
        if ( ! empty( $industry ) ) {
            foreach ( $industry_options as $opt ) {
                if ( $opt['slug'] === $industry ) {
                    $industry_display = $opt['name'];
                    break;
                }
            }
        }

        $stage_display = 'Choose Your Business Stage';
        if ( ! empty( $stage ) ) {
            foreach ( $stage_options as $opt ) {
                if ( $opt['slug'] === $stage ) {
                    $stage_display = $opt['name'];
                    break;
                }
            }
        }

        ob_start();
        ?>
        <section class="pad-top-70 pad-bottom-70" data-aos="fade-up" data-aos-duration="2000">
            <div class="container">
                <div class="case-details-area">
                    <h2 class="center-title">Case Studies</h2>

                    <div
                        class="filter-wrapper"
                        data-per-page="<?php echo esc_attr( $per_page ); ?>"
                        data-nonce="<?php echo esc_attr( $nonce ); ?>"
                        data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
                    >
                        <div
                            class="custom-select-wrapper"
                            data-filter="category"
                            data-selected="<?php echo esc_attr( $category ); ?>"
                        >
                            <div class="custom-select-box">
                                <div class="select-left">
                                    <div class="filter-icon">
                                        <img
                                            src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-1.svg"
                                            alt=""
                                        />
                                    </div>
                                    <span class="selected-text"><?php echo esc_html( $category_display ); ?></span>
                                </div>
                                <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <ul class="custom-options">
                                <li data-value="">All Categories</li>
                                <?php foreach ( $category_options as $opt ) : ?>
                                <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                                    <?php echo esc_html( $opt['name'] ); ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div
                            class="custom-select-wrapper"
                            data-filter="industry"
                            data-selected="<?php echo esc_attr( $industry ); ?>"
                        >
                            <div class="custom-select-box">
                                <div class="select-left">
                                    <div class="filter-icon">
                                        <img
                                            src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-2.svg"
                                            alt=""
                                        />
                                    </div>
                                    <span class="selected-text"><?php echo esc_html( $industry_display ); ?></span>
                                </div>
                                <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <ul class="custom-options">
                                <li data-value="">All Industries</li>
                                <?php foreach ( $industry_options as $opt ) : ?>
                                <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                                    <?php echo esc_html( $opt['name'] ); ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div
                            class="custom-select-wrapper"
                            data-filter="stage"
                            data-selected="<?php echo esc_attr( $stage ); ?>"
                        >
                            <div class="custom-select-box">
                                <div class="select-left">
                                    <div class="filter-icon">
                                        <img
                                            src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-3.svg"
                                            alt=""
                                        />
                                    </div>
                                    <span class="selected-text"><?php echo esc_html( $stage_display ); ?></span>
                                </div>
                                <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <ul class="custom-options">
                                <li data-value="">All Stages</li>
                                <?php foreach ( $stage_options as $opt ) : ?>
                                <li data-value="<?php echo esc_attr( $opt['slug'] ); ?>">
                                    <?php echo esc_html( $opt['name'] ); ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="profile-grid" id="case-study-grid"><?php echo $this->render_cards_html( $query ); ?></div>
                    <div id="case-study-pagination"><?php Theme_Templates::pagination( $query ); ?></div>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    public function ajax_filter() {
        check_ajax_referer( 'case_study_filter_nonce', 'nonce' );

        $category = sanitize_text_field( $_POST['category'] ?? '' );
        $industry = sanitize_text_field( $_POST['industry'] ?? '' );
        $stage    = sanitize_text_field( $_POST['stage'] ?? '' );
        $page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
        $per_page = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : 9;

        $query = $this->get_filter_query( $category, $industry, $stage, $per_page, $page );

        $cards_html = $this->render_cards_html( $query );

        wp_send_json_success( array(
            'html'         => $cards_html,
            'current_page' => $page,
            'total_pages'  => $query->max_num_pages,
        ) );
    }

    private function get_filter_query( $category, $industry, $stage, $per_page, $page ) {
        $args = array(
            'post_type'      => 'case_study',
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'post_status'    => 'publish',
        );

        $tax_query = array( 'relation' => 'AND' );
        $meta_query = array( 'relation' => 'AND' );

        if ( ! empty( $category ) ) {
            $tax_query[] = array(
                'taxonomy' => 'case_study_category',
                'field'    => 'slug',
                'terms'    => $category,
            );
        }

        if ( ! empty( $stage ) ) {
            $tax_query[] = array(
                'taxonomy' => 'case_study_stage',
                'field'    => 'slug',
                'terms'    => $stage,
            );
        }

        if ( ! empty( $industry ) ) {
            $sector_posts = get_posts( array(
                'post_type'   => 'sector',
                'name'        => $industry,
                'fields'      => 'ids',
                'numberposts' => 1,
            ) );
            if ( ! empty( $sector_posts ) ) {
                $meta_query[] = array(
                    'key'     => 'sectors',
                    'value'   => $sector_posts[0],
                    'compare' => '=',
                );
            }
        }

        if ( count( $tax_query ) > 1 ) {
            $args['tax_query'] = $tax_query;
        }
        if ( count( $meta_query ) > 1 ) {
            $args['meta_query'] = $meta_query;
        }

        return new WP_Query( $args );
    }

    private function render_cards_html( $query ) {
        if ( ! $query->have_posts() ) {
            return '<div class="no-results"><p>No case studies found matching your criteria.</p></div>';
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
        $thumbnail  = get_the_post_thumbnail_url( $post_id, 'medium_large' );
        $sector     = get_field( 'sectors', $post_id );
        $tag        = $sector ? $sector->post_title : '';
        $title      = get_the_title( $post_id );
        $excerpt    = get_field( 'excerpt', $post_id );
        $highlights = get_field( 'highlights', $post_id );
        $permalink  = get_permalink( $post_id );

        $html  = '<div class="profile-card">';
        $html .= '<div class="profile-image">';
        $html .= '<img src="' . esc_url( $thumbnail ) . '" alt="' . esc_attr( $title ) . '" />';
        $html .= '</div>';
        $html .= '<div class="profile-content">';
        $html .= '<div class="tag">' . esc_html( $tag ) . '</div>';
        $html .= '<h3>' . esc_html( $title ) . '</h3>';

        if ( $excerpt ) {
            $html .= '<p>' . esc_html( $excerpt ) . '</p>';
        }

        if ( $highlights && is_array( $highlights ) ) {
            $html .= '<div class="stats">';
            foreach ( array_slice( $highlights, 0, 4 ) as $highlight ) {
                $html .= '<div class="stat-item">';
                $html .= '<h4>' . esc_html( $highlight['label'] ?? '' ) . '</h4>';
                $html .= '<p>' . esc_html( $highlight['value'] ?? '' ) . '</p>';
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        $html .= '<a href="' . esc_url( $permalink ) . '" class="btn"><span>Read Case Study</span></a>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
