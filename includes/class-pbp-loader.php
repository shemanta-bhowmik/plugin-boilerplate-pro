<?php

    /**
     * Main loader for PBP plugin
     * 
     * @package Plugin_Boilerplace_Pro
     * 
     */

    if (!defined('ABSPATH')) {
        exit;
    }

    class PBP_Loader {

        // Run the plugin...
        public function run() {
            require_once PBP_PLUGIN_PATH . 'includes/class-pbp-admin.php';
            require_once PBP_PLUGIN_PATH . 'includes/class-pbp-public.php';

            if (is_admin()) {
                $admin = new PBP_Admin();
                $admin->init();
            } else {
                $public = new PBP_Public();
                $public->init();
            }
        }

    }

?>