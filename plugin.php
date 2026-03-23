<?php
/**
 * Plugin Name: Inmotech Addon (Project ID)
 * Plugin URI: https://innotech.com.es
 * Description: Inmotech add-on to add functionality for filteration through project_id
 * Version: 1.0
 * Author: inmotech
 * Author URI: https://innotech.com.es
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

//check inmotech main plugin is active.. 
include_once ABSPATH . 'wp-admin/includes/plugin.php';

// check for plugin using plugin name
if ( !is_plugin_active( 'inmotech/wp-inmo-management.php' ) ) {
    wp_die('Inmotech main plugin is deactivated, please activate that plugin before using this addon.');
}

if ( ! defined( 'INMO_IM__PLUGIN_URL' ) ) {
    $plugin_link = plugin_dir_url( __FILE__ );
    define( 'INMO_IM__PLUGIN_URL', $plugin_link );
}

if ( ! defined( 'INMO_IM__PLUGIN_DIR' ) ) {
    define( 'INMO_IM__PLUGIN_DIR', __DIR__ );
}

require_once(INMO_IM__PLUGIN_DIR . '/includes/inmo-im-functions.php');