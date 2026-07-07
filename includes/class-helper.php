<?php
/**
 * Theme_Helper: Helper functions
 */

class Theme_Helper {
    
    public function __construct() {
        add_filter( 'wpcf7_autop_or_not', '__return_false' );
        // add_filter( 'wpcf7_form_elements', array( $this, 'remove_span_wpcf7' ) );
    }

    /**
     * Remove span wpcf7-form-control-wrap
     */
    public function remove_span_wpcf7( $content ) {
        $content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*?)<\/\1>/is', '\2', $content);
        $content = str_replace('<br />', '', $content);
        return $content;
    }
}
