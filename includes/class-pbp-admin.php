<?php

    /**
     * Admin functionality for Plugin Boilerplace Pro
     * 
     * @package Plugin_Boilerplace_Pro
     * 
     */

    if (!defined('ABSPATH')) {
        exit;
    }

    class PBP_Admin {

        /**
         * Initialize admin hook
         */
        public function init() {
            add_action( 'admin_menu', [$this, 'add_admin_menu'] );
        }

        /**
         * Add plugin admin menu
         */
        public function add_admin_menu() {
            add_menu_page( 
                __('Pligin Boilerplate Pro', 'plugin-boilerplate-pro'),
                __('Boilerplate', 'plugin-boilerplate-pro'), 
                'manage_options',
                'plugin-boilerplate-pro',
                [$this, 'plugin_boilerplate_pro'],
                'dashicons-xing'
            );
        }

        /**
         * Display the admin menu
         */

        public function plugin_boilerplate_pro() {
            ?>
            <div class="wrap">
                <h1><?php esc_html_e( 'Plugin Boilerplate Pro', 'plugin-boilerplate-pro' ) ?></h1>
                <p><?php esc_html_e( 'This is a demo admin page. Explore the code to learn best practices for plugin development', 'plugin-boilerplate-pro' ) ?></p>
            </div>
            <?php
        }

    }

?>