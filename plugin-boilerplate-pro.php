<?php

	/*
	* Plugin Name:       WP Plugin Boilerplate Pro
	* Plugin URI:        https://example.com/plugins/plugin-boilerplate-pro/
	* Description:       WP Plugin Boilerplate Pro is a professionally structured WordPress plugin starter template designed to help you (and others) learn and follow best practices in plugin development. It organizes code in a clear hierarchy, uses classes to separate admin and public logic, and adheres to WordPress Coding Standards.
	* Version:           1.0.0
	* Requires at least: 5.2
	* Requires PHP:      7.2
	* Author:            Shemanta Bhowmik
	* Author URI:        https://shemantabhowmik.com/
	* License:           GPL v2 or later
	* License URI:       https://www.gnu.org/licenses/gpl-2.0.html
	* Text Domain:       plugin-boilerplate-pro
	* Domain Path:       /languages
	* Requires Plugins:  wp plugin boilerplace pro, wp plugin boilerplace, boilerplace pro, plugin boilerplace, basic plugin development, develop plugin
	*/

	if (!defined('ABSPATH')) {
		exit;
	}

	define('PBP_PLUGIN_VERSION', '1.0.0');
	define('PBP_PLUGIN_PATH', plugin_dir_path( __FILE__ ));
	define('PBP_PLUGIN_URL', plugin_dir_url( __FILE__ ));

	// Autoload files.
	require_once PBP_PLUGIN_PATH . 'includes/class-pbp-loader.php';

	// Initialize the plugin.
	function pbp_run_plugin() {
		$plugin = new PBP_Loader();
		$plugin->run();
	}
	add_action( 'plugins_loaded', 'pbp_run_plugin' );

?>