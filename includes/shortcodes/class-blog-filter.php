<?php
/**
 * Blog filter shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Blog_Filter {
    public function __construct() {
        add_action( 'wp_ajax_filter_blog_posts', array( $this, 'ajax_filter' ) );
        add_action( 'wp_ajax_nopriv_filter_blog_posts', array( $this, 'ajax_filter' ) );
    }

    public function render( $args = array() ) {
        $args = wp_parse_args( $args, array(
            'show_filter' => true,
            'per_page'    => get_option( 'posts_per_page', 9 ),
            'category'    => '',
        ) );

        $show_filter  = (bool) $args['show_filter'];
        $per_page     = absint( $args['per_page'] );
        $category     = sanitize_text_field( $args['category'] );
        $wp_paged     = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
        $current_page = max( 1, absint( $_GET['bpage'] ?? $wp_paged ) );

        $query = $this->get_filter_query( $category, $current_page, $per_page );
        $nonce = wp_create_nonce( 'blog_filter_nonce' );

        $categories = get_categories( array( 'hide_empty' => true ) );
        $current_category_slug = $category;
        $display_text   = 'Filter by Category';
        if ( ! empty( $category ) ) {
            foreach ( $categories as $cat ) {
                if ( $cat->slug === $category ) {
                    $display_text = $cat->name;
                    break;
                }
            }
        }

        ob_start();
        ?>
        <div class="filter-wrapper filter-wrapper-blog"
             data-nonce="<?php echo esc_attr( $nonce ); ?>"
             data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
             data-per-page="<?php echo esc_attr( $per_page ); ?>"
             data-category="<?php echo esc_attr( $current_category_slug ); ?>">
            <?php if ( $show_filter ) : ?>
            <div class="custom-select-wrapper" data-filter="category" data-selected="<?php echo esc_attr( $current_category_slug ); ?>">
                <div class="custom-select-box">
                    <div class="select-left">
                        <div class="filter-icon">
                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/case-icon-3.svg" alt="" />
                        </div>
                        <span class="selected-text"><?php echo esc_html( $display_text ); ?></span>
                    </div>
                    <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul class="custom-options">
                    <li data-value="">All</li>
                    <?php foreach ( $categories as $cat ) : ?>
                    <li data-value="<?php echo esc_attr( $cat->slug ); ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <div class="blog-listing" id="blog-grid"><?php echo $this->render_cards_html( $query ); ?></div>
        <div id="blog-pagination"><?php Theme_Templates::pagination( $query ); ?></div>
        <?php
        return ob_get_clean();
    }

    public function ajax_filter() {
        check_ajax_referer( 'blog_filter_nonce', 'nonce' );

        $category = sanitize_text_field( $_POST['category'] ?? '' );
        $page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
        $per_page = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : absint( get_option( 'posts_per_page', 9 ) );

        $query = $this->get_filter_query( $category, $page, $per_page );

        wp_send_json_success( array(
            'html'         => $this->render_cards_html( $query ),
            'current_page' => $page,
            'total_pages'  => $query->max_num_pages,
        ) );
    }

    private function get_filter_query( $category_slug, $paged, $per_page ) {
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'post_status'    => 'publish',
        );
        if ( ! empty( $category_slug ) ) {
            $args['category_name'] = $category_slug;
        }
        return new WP_Query( $args );
    }

    private function render_cards_html( $query ) {
        if ( ! $query->have_posts() ) {
            return '<div class="no-results"><p>No posts found.</p></div>';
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
        $title     = get_the_title( $post_id );
        $permalink = get_permalink( $post_id );
        $date      = get_the_date( 'M j, Y', $post_id );
        $reading_time = Theme_Templates::get_reading_time( $post_id );

        $html  = '<div class="blog-box">';

        if ( has_post_thumbnail( $post_id ) ) {
            $html .= '<div class="pic">';
            $html .= '<a href="' . esc_url( $permalink ) . '">';
            ob_start();
            the_post_thumbnail( 'matrix-card' );
            $html .= ob_get_clean();
            $html .= '</a>';
            $html .= '</div>';
        }

        $html .= '<div class="blog-title">';
        $html .= '<a href="' . esc_url( $permalink ) . '">' . esc_html( $title ) . '</a>';
        $html .= '</div>';
        $html .= '<div class="date-time">';
        $html .= '<div class="date">' . esc_html( $date ) . '</div>';
        $html .= '<div class="time">' . esc_html( $reading_time ) . '</div>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
