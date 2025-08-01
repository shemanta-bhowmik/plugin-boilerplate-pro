<?php

    /**
     * Public functionality for Plugin Boilerplate Pro
     * 
     * @package Plugin_Boilerplate_Pro
     * 
     */

    if (!defined('ABSPATH')) {
        exit;
    }

    class PBP_Class {
        
        /**
         * Initializing public hooks
         */
        public function init() {
            add_shortcode( 'pbp_greetings', [$this, 'pbp_greetings_sc'] );
        }

        /**
         * Greetings Shortcode
         * 
         * @return string
         * 
         */

        public function pbp_greetings_sc() {
            return '<div class="wlp-greeting">' . esc_html__( 'Hello, this is a sample shortcode from WP Learn Plugin!', 'wp-learn-plugin' ) . '</div>';
        }
    }

?>