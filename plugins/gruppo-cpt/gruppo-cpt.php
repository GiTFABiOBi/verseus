<?php

/**
 * Spettacolo-cpt Plugin
 *
 * @wordpress-plugin
 * Plugin Name: Gruppo custom post type
 * Plugin URI:
 * Description: Attiva il custom post type per gestire i gruppi
 * Version:     0.0.1
 * Author:      fabio basile
 * Text Domain: showcpt
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 *
 */

// Block direct access to file
defined( 'ABSPATH' ) or die( 'Not Authorized!' );

// Plugin Defines
define( "G_FILE", __FILE__ );
define( "G_DIRECTORY", dirname(__FILE__) );
define( "G_TEXT_DOMAIN", dirname(__FILE__) );
define( "G_DIRECTORY_BASENAME", plugin_basename( G_FILE ) );
define( "G_DIRECTORY_PATH", plugin_dir_path( G_FILE ) );
define( "G_DIRECTORY_URL", plugins_url( null, G_FILE ) );

// Require the main class file
require_once( G_DIRECTORY . '/include/main-class.php' );
