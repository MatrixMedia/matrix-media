<?php
/**
 * Theme_Widgets: Custom WP_Widget classes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Matrix Media Capabilities Widget
 * Displays a list of service capability links
 */
class Matrix_Media_Capabilities_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'matrix_media_capabilities',
            'MM Capabilities',
            array( 'description' => 'A list of service capability links' )
        );
    }

    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Our Capabilities';
        $links = ! empty( $instance['links'] ) ? $instance['links'] : '';

        echo $args['before_widget'];
        echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title'];

        if ( ! empty( $links ) ) {
            $items = explode( "\n", $links );
            echo '<ul class="capabilities-list">';
            $first = true;
            foreach ( $items as $item ) {
                $item = trim( $item );
                if ( empty( $item ) ) {
                    continue;
                }
                $parts = explode( '|', $item );
                if ( count( $parts ) < 2 ) {
                    continue;
                }
                $label = trim( $parts[0] );
                $url   = trim( $parts[1] );
                if ( empty( $label ) || empty( $url ) ) {
                    continue;
                }
                $class = $first ? ' class="active"' : '';
                echo '<li><a href="' . esc_url( $url ) . '"' . $class . '>' . esc_html( $label ) . '</a></li>';
                $first = false;
            }
            echo '</ul>';
        }

        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Our Capabilities';
        $links = ! empty( $instance['links'] ) ? $instance['links'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Title:</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'links' ) ); ?>">Links (one per line: Label | URL):</label>
            <textarea class="widefat" rows="6" id="<?php echo esc_attr( $this->get_field_id( 'links' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'links' ) ); ?>"><?php echo esc_textarea( $links ); ?></textarea>
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance          = array();
        $instance['title'] = sanitize_text_field( $new_instance['title'] );
        $instance['links'] = sanitize_textarea_field( $new_instance['links'] );
        return $instance;
    }
}

/**
 * Matrix Media Popular Posts Widget
 * Displays a list of popular blog posts with thumbnails
 */
class Matrix_Media_Popular_Posts_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'matrix_media_popular_posts',
            'MM Popular Posts',
            array( 'description' => 'A list of popular blog posts with thumbnails' )
        );
    }

    public function widget( $args, $instance ) {
        $title  = ! empty( $instance['title'] ) ? $instance['title'] : 'Popular Posts';
        $number = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 3;
        $number = min( $number, 10 );

        $query = new WP_Query( array(
            'posts_per_page'      => $number,
            'ignore_sticky_posts' => 1,
            'orderby'             => 'comment_count',
            'order'               => 'DESC',
            'post_type'           => 'post',
            'post_status'         => 'publish',
        ) );

        echo $args['before_widget'];
        echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title'];

        if ( $query->have_posts() ) {
            echo '<ul class="popular-posts-list">';
            while ( $query->have_posts() ) {
                $query->the_post();
                echo '<li class="popular-post-item">';
                echo '<a href="' . esc_url( get_permalink() ) . '">';
                if ( has_post_thumbnail() ) {
                    echo '<div class="post-thumb">';
                    the_post_thumbnail( 'thumbnail' );
                    echo '</div>';
                }
                echo '<div class="post-details">';
                echo '<h4 class="post-heading">' . esc_html( get_the_title() ) . '</h4>';
                echo '</div>';
                echo '</a>';
                echo '</li>';
            }
            echo '</ul>';
            wp_reset_postdata();
        }

        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title  = ! empty( $instance['title'] ) ? $instance['title'] : 'Popular Posts';
        $number = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 3;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Title:</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>">Number of posts (max 10):</label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1" max="10" value="<?php echo esc_attr( $number ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance            = array();
        $instance['title']   = sanitize_text_field( $new_instance['title'] );
        $instance['number']  = absint( $new_instance['number'] );
        return $instance;
    }
}


/**
 * Matrix Media Category Widget
 * Displays a list of blog categories
 */
class Matrix_Media_Category_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'matrix_media_category',
            'MM Category List',
            array( 'description' => 'A list of blog categories' )
        );
    }

    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Category';

        echo $args['before_widget'];
        echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title'];

        echo '<ul class="category-list">';
        wp_list_categories( array(
            'title_li'   => '',
            'show_count' => false,
        ) );
        echo '</ul>';

        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Category';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Title:</label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance          = array();
        $instance['title'] = sanitize_text_field( $new_instance['title'] );
        return $instance;
    }
}

