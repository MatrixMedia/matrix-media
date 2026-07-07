<?php
/**
 * Theme_Templates: static helpers to keep template files clean
 */

class Theme_Templates {

    public static function init() {
    }

    public static function get_social_links() {
        $links = get_field( 'social_links', 'option' );
        if ( empty( $links ) ) {
            return array();
        }
        return $links;
    }

    public static function get_accreditation_logos() {
        $logos = get_field( 'accreditation_logos', 'option' );
        if ( empty( $logos ) ) {
            return array();
        }
        return $logos;
    }

    public static function get_testimonials( $count = -1 ) {
        $args = array(
            'post_type'      => 'testimonial',
            'posts_per_page' => $count,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        return get_posts( $args );
    }

    public static function get_team_members( $count = -1 ) {
        $args = array(
            'post_type'      => 'team_member',
            'posts_per_page' => $count,
            'post_status'    => 'publish',
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        );
        return get_posts( $args );
    }

    public static function get_case_studies( $count = 6, $category = '', $stage = '' ) {
        $args = array(
            'post_type'      => 'case_study',
            'posts_per_page' => $count,
            'post_status'    => 'publish',
        );

        $tax_query = array( 'relation' => 'AND' );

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

        if ( count( $tax_query ) > 1 ) {
            $args['tax_query'] = $tax_query;
        }

        return get_posts( $args );
    }

    public static function get_paginated_case_studies( $paged = 1, $per_page = 9, $category = '', $stage = '' ) {
        $args = array(
            'post_type'      => 'case_study',
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'post_status'    => 'publish',
        );

        $tax_query = array( 'relation' => 'AND' );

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

        if ( count( $tax_query ) > 1 ) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query( $args );
        return $query;
    }

    public static function get_jobs( $department = '', $type = '', $location = '' ) {
        $args = array(
            'post_type'      => 'job',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        );

        $tax_query = array( 'relation' => 'AND' );

        if ( ! empty( $department ) ) {
            $tax_query[] = array(
                'taxonomy' => 'job_department',
                'field'    => 'slug',
                'terms'    => $department,
            );
        }
        if ( ! empty( $type ) ) {
            $tax_query[] = array(
                'taxonomy' => 'job_type',
                'field'    => 'slug',
                'terms'    => $type,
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

        return get_posts( $args );
    }

    public static function pagination( $query = null ) {
        if ( ! $query ) {
            global $wp_query;
            $query = $wp_query;
        }

        $current = max( 1, get_query_var( 'paged' ) );
        $total   = $query->max_num_pages;

        if ( $total <= 1 ) return;

        echo '<nav class="pagination">';

        // Left arrow (previous)
        if ( $current > 1 ) {
            echo '<a class="page-btn" href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '">';
            echo '<img src="' . esc_url( MATRIX_MEDIA_URI ) . '/assets/icons/pel-arrow.svg" alt="Previous">';
            echo '</a>';
        }

        // Page numbers with ellipsis
        $pages = array();
        $range = 1;

        for ( $i = 1; $i <= $total; $i++ ) {
            if ( $i === 1 || $i === $total || ( $i >= $current - $range && $i <= $current + $range ) ) {
                $pages[] = $i;
            } elseif ( end( $pages ) !== '...' ) {
                $pages[] = '...';
            }
        }

        foreach ( $pages as $page ) {
            if ( $page === '...' ) {
                echo '<div class="page-btn">...</div>';
            } else {
                $class = ( $page === $current ) ? 'page-btn active' : 'page-btn';
                echo '<a class="' . $class . '" href="' . esc_url( get_pagenum_link( $page ) ) . '">' . $page . '</a>';
            }
        }

        // Right arrow (next)
        if ( $current < $total ) {
            echo '<a class="page-btn" href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '">';
            echo '<img src="' . esc_url( MATRIX_MEDIA_URI ) . '/assets/icons/per-arrow.svg" alt="Next">';
            echo '</a>';
        }

        echo '</nav>';
    }

    public static function get_reading_time( $post_id = null ) {
        if ( ! $post_id ) {
            $post_id = get_the_ID();
        }
        $content   = get_post_field( 'post_content', $post_id );
        $word_count = str_word_count( wp_strip_all_tags( $content ) );
        $minutes    = max( 1, ceil( $word_count / 200 ) );
        return "{$minutes} min to read";
    }

    public static function generate_toc( $content ) {
        if ( empty( $content ) ) {
            return array( 'html' => '', 'generated_ids' => array() );
        }

        preg_match_all( '/<h([2-6])([^>]*)>(.*?)<\/h\1>/is', $content, $matches, PREG_SET_ORDER );

        if ( empty( $matches ) ) {
            return array( 'html' => '', 'generated_ids' => array() );
        }

        $html          = '';
        $current_level = 0;
        $first         = true;
        $generated_ids = array();

        foreach ( $matches as $match ) {
            $level = (int) $match[1];
            $attrs = $match[2];
            $text  = wp_strip_all_tags( $match[3] );

            $id = '';
            if ( preg_match( '/id=["\']([^"\']+)["\']/i', $attrs, $id_match ) ) {
                $id = $id_match[1];
            } else {
                $id = sanitize_title( $text );
                $generated_ids[] = $id;
            }
            $id = esc_attr( $id );

            if ( $current_level === 0 ) {
                $current_level = $level;
                $html .= '<ul class="toc">';
            } elseif ( $level > $current_level ) {
                while ( $level > $current_level ) {
                    $html .= '<ul class="toc-sub">';
                    $current_level++;
                }
            } else {
                while ( $level < $current_level ) {
                    $html .= '</li></ul>';
                    $current_level--;
                }
                $html .= '</li>';
            }

            $class  = $first ? ' class="active"' : '';
            $html  .= '<li><a href="#' . $id . '"' . $class . '>' . esc_html( $text ) . '</a>';
            $first  = false;
        }

        while ( $current_level >= 2 ) {
            $html .= '</li></ul>';
            $current_level--;
        }

        return array( 'html' => $html, 'generated_ids' => $generated_ids );
    }
}
