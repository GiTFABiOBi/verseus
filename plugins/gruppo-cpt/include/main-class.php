<?php

// Block direct access to file
defined( 'ABSPATH' ) or die( 'Not Authorized!' );

class Gruppi {

    public function __construct() {

        // Plugin uninstall hook
        register_uninstall_hook( G_FILE, array('Gruppi', 'plugin_uninstall') );

        // Plugin activation/deactivation hooks
        register_activation_hook( G_FILE, array($this, 'plugin_activate') );
        register_deactivation_hook( G_FILE, array($this, 'plugin_deactivate') );

        // Plugin Actions
        add_action( 'plugins_loaded', array($this, 'plugin_init') );
        add_action( 'admin_enqueue_scripts', array($this, 'plugin_enqueue_admin_scripts') );
        add_action('init', array($this, 'gruppi_custom_post_type'));

    }

    public static function plugin_uninstall() { }

    /**
     * Plugin activation function
     * called when the plugin is activated
     * @method plugin_activate
     */
    public function plugin_activate() { }

    /**
     * Plugin deactivate function
     * is called during plugin deactivation
     * @method plugin_deactivate
     */
    public function plugin_deactivate() { }

    /**
     * Plugin init function
     * init the polugin textDomain
     * @method plugin_init
     */
    function plugin_init() {
        // before all load plugin text domain
        load_plugin_textDomain( G_TEXT_DOMAIN, false, dirname(G_DIRECTORY_BASENAME) . '/languages' );
    }


    /**
     * Enqueue the main Plugin admin scripts and styles
     * @method plugin_enqueue_admin_scripts
     */
    function plugin_enqueue_admin_scripts() {
        wp_register_style( 'cp-admin-style', G_DIRECTORY_URL . '/assets/dist/css/admin-style.css', array(), null );
        wp_register_script( 'cp-admin-script', G_DIRECTORY_URL . '/assets/dist/js/admin-script.min.js', array(), null, true );
        wp_enqueue_script('jquery');
        wp_enqueue_style('cp-admin-style');
        wp_enqueue_script('cp-admin-script');
    }

    function gruppi_custom_post_type() {
      $labels = array(
          'name' => 'Gruppi',
          'singular_name' => 'Gruppo',
          'add_new' => 'Aggiungi nuovo Gruppo',
          'all_items' => 'Tutti i Gruppi',
          'add_new_item' => 'Nuovo',
          'edit_item' => 'Modifica',
          'new_item' => 'Nuovo Gruppo',
          'view_item' => 'Visualizza',
          'search_item' => 'Ricerca',
      );
      register_post_type('gruppi',
          array(
              'labels'      => $labels,
              'public'      => true,
              'has_archive' => true,
              'supports'    => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
              'menu_icon' => 'dashicons-groups',
          )
      );
      //flush_rewrite_rules( false );
	}

}

new Gruppi;