<?php

// Block direct access to file
defined( 'ABSPATH' ) or die( 'Not Authorized!' );

class Spettacoli {

    public function __construct() {

        // Plugin uninstall hook
        register_uninstall_hook( CP_FILE, array('Spettacoli', 'plugin_uninstall') );

        // Plugin activation/deactivation hooks
        register_activation_hook( CP_FILE, array($this, 'plugin_activate') );
        register_deactivation_hook( CP_FILE, array($this, 'plugin_deactivate') );

        // Plugin Actions
        add_action( 'plugins_loaded', array($this, 'plugin_init') );
        add_action( 'admin_enqueue_scripts', array($this, 'plugin_enqueue_admin_scripts') );
        //add_action( 'customize_register', array($this, 'genesis_sample_theme_customize_register'),  );
        add_action('init', array($this, 'spettacoli_custom_post_type'));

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
        load_plugin_textDomain( CP_TEXT_DOMAIN, false, dirname(CP_DIRECTORY_BASENAME) . '/languages' );
    }

    

    

    /**
     * Enqueue the main Plugin admin scripts and styles
     * @method plugin_enqueue_admin_scripts
     */
    function plugin_enqueue_admin_scripts() {
        wp_register_style( 'cp-admin-style', CP_DIRECTORY_URL . '/assets/dist/css/admin-style.css', array(), null );
        wp_register_script( 'cp-admin-script', CP_DIRECTORY_URL . '/assets/dist/js/admin-script.min.js', array(), null, true );
        wp_enqueue_script('jquery');
        wp_enqueue_style('cp-admin-style');
        wp_enqueue_script('cp-admin-script');
    }

    function spettacoli_custom_post_type() {
    $labels = array(
        'name' => 'Spettacoli',
        'singular_name' => 'Spettacolo',
        'add_new' => 'Aggiungi nuovo Spettacolo',
        'all_items' => 'Tutti gli Spettacoli',
        'add_new_item' => 'Nuovo',
        'edit_item' => 'Modifica',
        'new_item' => 'Nuovo Spettacolo',
        'view_item' => 'Visualizza',
        'search_item' => 'Ricerca',
    );
	register_post_type('spettacoli',
		array(
			'labels'      => $labels,
            'public'      => true,
            'has_archive' => true,
            'supports'    => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
            'menu_icon' => 'dashicons-tickets-alt',
		)
	);
}



}

new Spettacoli;