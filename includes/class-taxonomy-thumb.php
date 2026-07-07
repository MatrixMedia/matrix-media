<?php
/**
 * Theme_Taxonomy_Thumb: Adds thumbnail upload field to taxonomy terms
 */

class Theme_Taxonomy_Thumb {

    private $taxonomy = 'service_technology';

    public function __construct() {
        add_action( "{$this->taxonomy}_add_form_fields", array( $this, 'add_thumbnail_field' ) );
        add_action( "{$this->taxonomy}_edit_form_fields", array( $this, 'edit_thumbnail_field' ) );
        add_action( "created_{$this->taxonomy}", array( $this, 'save_thumbnail' ) );
        add_action( "edited_{$this->taxonomy}", array( $this, 'save_thumbnail' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_media_scripts' ) );
        add_filter( "manage_edit-{$this->taxonomy}_columns", array( $this, 'add_thumbnail_column' ) );
        add_filter( "manage_{$this->taxonomy}_custom_column", array( $this, 'render_thumbnail_column' ), 10, 3 );
    }

    public function add_thumbnail_field() {
        $placeholder = $this->get_placeholder_url();
        ?>
        <div class="form-field term-thumbnail-wrap">
            <label><?php esc_html_e( 'Thumbnail', 'matrix-media' ); ?></label>
            <div id="service_technology_thumbnail" style="float: left; margin-right: 10px;">
                <img src="<?php echo esc_url( $placeholder ); ?>" width="60" height="60">
            </div>
            <div style="line-height: 60px;">
                <input type="hidden" id="service_technology_thumbnail_id" name="service_technology_thumbnail_id" value="">
                <button type="button" class="upload_image_button button"><?php esc_html_e( 'Upload/Add image', 'matrix-media' ); ?></button>
                <button type="button" class="remove_image_button button" style="display: none;"><?php esc_html_e( 'Remove image', 'matrix-media' ); ?></button>
            </div>
            <div class="clear"></div>
        </div>
        <?php
    }

    public function edit_thumbnail_field( $term ) {
        $thumbnail_id = get_term_meta( $term->term_id, 'service_technology_thumbnail_id', true );
        $placeholder  = $this->get_placeholder_url();
        $image_src     = $placeholder;

        if ( $thumbnail_id ) {
            $image_src = wp_get_attachment_image_url( $thumbnail_id, 'thumbnail' );
            if ( ! $image_src ) {
                $image_src = $placeholder;
            }
        }
        ?>
        <tr class="form-field term-thumbnail-wrap">
            <th scope="row"><label><?php esc_html_e( 'Thumbnail', 'matrix-media' ); ?></label></th>
            <td>
                <div id="service_technology_thumbnail" style="float: left; margin-right: 10px;">
                    <img src="<?php echo esc_url( $image_src ); ?>" width="60" height="60">
                </div>
                <div style="line-height: 60px;">
                    <input type="hidden" id="service_technology_thumbnail_id" name="service_technology_thumbnail_id" value="<?php echo esc_attr( $thumbnail_id ); ?>">
                    <button type="button" class="upload_image_button button"><?php esc_html_e( 'Upload/Add image', 'matrix-media' ); ?></button>
                    <button type="button" class="remove_image_button button" <?php echo $thumbnail_id ? '' : 'style="display: none;"'; ?>><?php esc_html_e( 'Remove image', 'matrix-media' ); ?></button>
                </div>
                <div class="clear"></div>
            </td>
        </tr>
        <?php
    }

    public function save_thumbnail( $term_id ) {
        if ( ! isset( $_POST['service_technology_thumbnail_id'] ) ) {
            return;
        }

        $thumbnail_id = absint( $_POST['service_technology_thumbnail_id'] );

        if ( $thumbnail_id ) {
            update_term_meta( $term_id, 'service_technology_thumbnail_id', $thumbnail_id );
        } else {
            delete_term_meta( $term_id, 'service_technology_thumbnail_id' );
        }
    }

    public function enqueue_media_scripts( $hook ) {
        $screen = get_current_screen();
        if ( ! $screen || $screen->taxonomy !== $this->taxonomy ) {
            return;
        }

        $dev    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG;
        $js_dir = MATRIX_MEDIA_URI . '/assets/js/';
        $js_ext = $dev ? '.js' : '.min.js';
        $js     = $dev ? $js_dir : $js_dir . 'min/';

        wp_enqueue_media();
        wp_enqueue_script( 'theme-taxonomy-thumbnail', $js . 'admin-taxonomy' . $js_ext, array( 'jquery' ), MATRIX_MEDIA_VERSION, true );
        wp_localize_script( 'theme-taxonomy-thumbnail', 'themeTaxonomyThumbnail', array(
            'placeholder' => $this->get_placeholder_url(),
            'taxonomy'    => $this->taxonomy,
            'frameTitle'  => __( 'Choose an image', 'matrix-media' ),
            'frameButton' => __( 'Use image', 'matrix-media' ),
        ) );
    }

    private function get_placeholder_url() {
        return MATRIX_MEDIA_URI . '/assets/img/placeholder.png';
    }

    public function add_thumbnail_column( $columns ) {
        $new_columns = array();
        foreach ( $columns as $key => $value ) {
            if ( 'cb' === $key ) {
                $new_columns['cb']        = $value;
                $new_columns['thumbnail'] = __( 'Thumbnail', 'matrix-media' );
            } else {
                $new_columns[ $key ] = $value;
            }
        }
        return $new_columns;
    }

    public function render_thumbnail_column( $content, $column_name, $term_id ) {
        if ( 'thumbnail' !== $column_name ) {
            return $content;
        }
        $thumbnail_id = get_term_meta( $term_id, "{$this->taxonomy}_thumbnail_id", true );
        if ( $thumbnail_id ) {
            $image_src = wp_get_attachment_image_url( $thumbnail_id, 'thumbnail' );
            if ( $image_src ) {
                $content .= '<img src="' . esc_url( $image_src ) . '" width="50" height="50" />';
            } else {
                $content .= '<img src="' . esc_url( $this->get_placeholder_url() ) . '" width="50" height="50" />';
            }
        } else {
            $content .= '<img src="' . esc_url( $this->get_placeholder_url() ) . '" width="50" height="50" />';
        }
        return $content;
    }
}
