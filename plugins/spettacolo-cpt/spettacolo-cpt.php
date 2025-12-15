<?php

/**
 * Spettacolo-cpt Plugin
 *
 * @wordpress-plugin
 * Plugin Name: Spettacolo custom post type
 * Plugin URI:
 * Description: Attiva il custom post type per gestire gli spettacoli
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
define( "CP_FILE", __FILE__ );
define( "CP_DIRECTORY", dirname(__FILE__) );
define( "CP_TEXT_DOMAIN", dirname(__FILE__) );
define( "CP_DIRECTORY_BASENAME", plugin_basename( CP_FILE ) );
define( "CP_DIRECTORY_PATH", plugin_dir_path( CP_FILE ) );
define( "CP_DIRECTORY_URL", plugins_url( null, CP_FILE ) );

// Require the main class file
require_once( CP_DIRECTORY . '/include/main-class.php' );
