<?php
/**
 * Genesis Sample.
 *
 * This file adds functions to the Genesis Sample Theme.
 *
 * @package Genesis Sample
 * @author  StudioPress
 * @license GPL-2.0-or-later
 * @link    https://www.studiopress.com/
 */

// Starts the engine.
require_once get_template_directory() . '/lib/init.php';

// Sets up the Theme.
require_once get_stylesheet_directory() . '/lib/theme-defaults.php';

add_action( 'after_setup_theme', 'genesis_sample_localization_setup' );
/**
 * Sets localization (do not remove).
 *
 * @since 1.0.0
 */
function genesis_sample_localization_setup() {

	load_child_theme_textdomain( genesis_get_theme_handle(), get_stylesheet_directory() . '/languages' );

}

// Adds helper functions.
require_once get_stylesheet_directory() . '/lib/helper-functions.php';

// Adds image upload and color select to Customizer.
require_once get_stylesheet_directory() . '/lib/customize.php';

// Includes Customizer CSS.
require_once get_stylesheet_directory() . '/lib/output.php';


/*
// Adds WooCommerce support.
require_once get_stylesheet_directory() . '/lib/woocommerce/woocommerce-setup.php';

// Adds the required WooCommerce styles and Customizer CSS.
require_once get_stylesheet_directory() . '/lib/woocommerce/woocommerce-output.php';

// Adds the Genesis Connect WooCommerce notice.
require_once get_stylesheet_directory() . '/lib/woocommerce/woocommerce-notice.php';
*/


add_action( 'after_setup_theme', 'genesis_child_gutenberg_support' );
/**
 * Adds Gutenberg opt-in features and styling.
 *
 * @since 2.7.0
 */
function genesis_child_gutenberg_support() { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- using same in all child themes to allow action to be unhooked.
	require_once get_stylesheet_directory() . '/lib/gutenberg/init.php';
}

// Registers the responsive menus.
if ( function_exists( 'genesis_register_responsive_menus' ) ) {
	genesis_register_responsive_menus( genesis_get_config( 'responsive-menus' ) );
}

add_action( 'wp_enqueue_scripts', 'genesis_sample_enqueue_scripts_styles' );
/**
 * Enqueues scripts and styles.
 *
 * @since 1.0.0
 */
function genesis_sample_enqueue_scripts_styles() {

	$appearance = genesis_get_config( 'appearance' );

	wp_enqueue_style( // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- see https://core.trac.wordpress.org/ticket/49742
		genesis_get_theme_handle() . '-fonts',
		$appearance['fonts-url'],
		[],
		null
	);

	wp_enqueue_style( 'dashicons' );

	if ( genesis_is_amp() ) {
		wp_enqueue_style(
			genesis_get_theme_handle() . '-amp',
			get_stylesheet_directory_uri() . '/lib/amp/amp.css',
			[ genesis_get_theme_handle() ],
			genesis_get_theme_version()
		);
	}

	/** FABiO'scripts */
	wp_enqueue_script('splidejs', '//cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js');
	wp_enqueue_script('veu-bsjs', '//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js', array('jquery'), '', true);
    wp_enqueue_style('veu-bs', '//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css');
    
	wp_enqueue_style('nunitoFont', 'https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap');
    
    wp_enqueue_style('splide', '//cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css');
    
	
	wp_enqueue_style(
		'veu-hamburgers',
		get_home_url().'/wp-content/themes/genesis-sample/dist/hamburgers.min.css',
		[],
		null
	);
	/** END FABiO'scripts */
	
}

add_filter( 'body_class', 'genesis_sample_body_classes' );
/**
 * Add additional classes to the body element.
 *
 * @since 3.4.1
 *
 * @param array $classes Classes array.
 * @return array $classes Updated class array.
 */
function genesis_sample_body_classes( $classes ) {

	if ( ! genesis_is_amp() ) {
		// Add 'no-js' class to the body class values.
		$classes[] = 'no-js';
	}
	return $classes;
}

add_action( 'genesis_before', 'genesis_sample_js_nojs_script', 1 );
/**
 * Echo the script that changes 'no-js' class to 'js'.
 *
 * @since 3.4.1
 */
function genesis_sample_js_nojs_script() {

	if ( genesis_is_amp() ) {
		return;
	}

	?>
	<script>
	//<![CDATA[
	(function(){
		var c = document.body.classList;
		c.remove( 'no-js' );
		c.add( 'js' );
	})();
	//]]>
	</script>
	<?php
}

add_filter( 'wp_resource_hints', 'genesis_sample_resource_hints', 10, 2 );
/**
 * Add preconnect for Google Fonts.
 *
 * @since 3.4.1
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed.
 * @return array URLs to print for resource hints.
 */
function genesis_sample_resource_hints( $urls, $relation_type ) {

	if ( wp_style_is( genesis_get_theme_handle() . '-fonts', 'queue' ) && 'preconnect' === $relation_type ) {
		$urls[] = [
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		];
	}

	return $urls;
}

add_action( 'after_setup_theme', 'genesis_sample_theme_support', 9 );
/**
 * Add desired theme supports.
 *
 * See config file at `config/theme-supports.php`.
 *
 * @since 3.0.0
 */
function genesis_sample_theme_support() {

	$theme_supports = genesis_get_config( 'theme-supports' );

	foreach ( $theme_supports as $feature => $args ) {
		add_theme_support( $feature, $args );
	}

}

add_action( 'after_setup_theme', 'genesis_sample_post_type_support', 9 );
/**
 * Add desired post type supports.
 *
 * See config file at `config/post-type-supports.php`.
 *
 * @since 3.0.0
 */
function genesis_sample_post_type_support() {

	$post_type_supports = genesis_get_config( 'post-type-supports' );

	foreach ( $post_type_supports as $post_type => $args ) {
		add_post_type_support( $post_type, $args );
	}

}

// Adds image sizes.
add_image_size( 'sidebar-featured', 75, 75, true );
add_image_size( 'genesis-singular-images', 702, 526, true );

// Removes header right widget area.
unregister_sidebar( 'header-right' );

// Removes secondary sidebar.
unregister_sidebar( 'sidebar-alt' );

// Removes site layouts.
genesis_unregister_layout( 'content-sidebar-sidebar' );
genesis_unregister_layout( 'sidebar-content-sidebar' );
genesis_unregister_layout( 'sidebar-sidebar-content' );

// Repositions primary navigation menu.
remove_action( 'genesis_after_header', 'genesis_do_nav' );
add_action( 'genesis_header', 'genesis_do_nav', 12 );

// Repositions the secondary navigation menu.
remove_action( 'genesis_after_header', 'genesis_do_subnav' );
add_action( 'genesis_footer', 'genesis_do_subnav', 10 );

add_filter( 'wp_nav_menu_args', 'genesis_sample_secondary_menu_args' );
/**
 * Reduces secondary navigation menu to one level depth.
 *
 * @since 2.2.3
 *
 * @param array $args Original menu options.
 * @return array Menu options with depth set to 1.
 */
function genesis_sample_secondary_menu_args( $args ) {

	if ( 'secondary' === $args['theme_location'] ) {
		$args['depth'] = 1;
	}

	return $args;

}

add_filter( 'genesis_author_box_gravatar_size', 'genesis_sample_author_box_gravatar' );
/**
 * Modifies size of the Gravatar in the author box.
 *
 * @since 2.2.3
 *
 * @param int $size Original icon size.
 * @return int Modified icon size.
 */
function genesis_sample_author_box_gravatar( $size ) {

	return 90;

}

add_filter( 'genesis_comment_list_args', 'genesis_sample_comments_gravatar' );
/**
 * Modifies size of the Gravatar in the entry comments.
 *
 * @since 2.2.3
 *
 * @param array $args Gravatar settings.
 * @return array Gravatar settings with modified size.
 */
function genesis_sample_comments_gravatar( $args ) {

	$args['avatar_size'] = 60;
	return $args;

}



/**
 * FABiO
 */

//Anno inizio stagione
function startSeason() {
	global $wpdb;
	$query = "SELECT meta_value FROM {$wpdb->prefix}postmeta WHERE meta_key = %s";
	$res = $wpdb->get_results( $wpdb->prepare($query, ['inizio_stagione']) );
	$_season = end($res);
	$_aYSeason = $_season->meta_value;
	
	return $_aYSeason;
}
//Anno continuazione stagione
function continueSeason() {
	global $wpdb;
	$query = "SELECT meta_value FROM {$wpdb->prefix}postmeta WHERE meta_key = %s";
	$res = $wpdb->get_results( $wpdb->prepare($query, ['proseguimento_stagione']) );
	$_season = end($res);
	$_aYSeason = $_season->meta_value;
	
	return $_aYSeason;
}



add_action('genesis_before_header', 'veu_theatre_header_data');
function veu_theatre_header_data() {
	
	//STAGIONE IN CORSO(ID tabella posts)
	$startYSeason = startSeason();//get_post_meta(412, 'inizio_stagione', true);
	$nextYSeason = continueSeason();//get_post_meta(412, 'proseguimento_stagione', true);
	
	$thisY = date('Y');	
    $nextY = $thisY + 1;
	$html = '
    <div class="header-before">
    	<span>Teatro Odeon <i>Giacinto Prandelli</i> Lumezzane
		
		<!-- <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" style="vertical-align: sub;"><path d="M24 12l-8.991 6.228v-2.722c2.54-1.757 5.053-3.506 5.053-3.506s-2.513-1.718-5.053-3.474v-2.722l8.991 6.196zm-6.96 0l-9.04-6.118v3.118h-8v6h8v3.118l9.04-6.118z"/></svg> -->
		
		<!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M16 2v17.582l-4-3.512-4 3.512v-17.582h8zm2-2h-12v24l6-5.269 6 5.269v-24zm-4.146 12.849l-1.854-.991-1.854.991.37-2.069-1.516-1.457 2.083-.288.917-1.891.917 1.892 2.083.287-1.516 1.457.37 2.069z"/></svg> -->
		
		<svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" style="vertical-align: sub;transform: scale(.9);fill: rgba(68, 62, 70, .9);"><path d="M24 24h-24v-2h24v2zm-1-3h-22v-1h22v1zm-17-1.999h-4v-6.001c-.552 0-1-.448-1-1s.448-1 1-1h4c.552 0 1 .448 1 1s-.448 1-1 1v6.001zm8 0h-4v-6.001c-.552 0-1-.448-1-1s.448-1 1-1h4c.552 0 1 .448 1 1s-.448 1-1 1v6.001zm8 0h-4v-6.001c-.552 0-1-.448-1-1s.448-1 1-1h4c.552 0 1 .448 1 1s-.448 1-1 1v6.001zm2.001-9.001h-24.001l12-10 12.001 10zm-18.477-2h12.953l-6.477-5.397-6.476 5.397zm6.471-4c.966 0 1.75.784 1.75 1.75s-.784 1.75-1.75 1.75-1.75-.784-1.75-1.75.784-1.75 1.75-1.75z"/></svg>
		
		<b>Rassegna <i>Vers e Us</i> '.$startYSeason.'/'.$nextYSeason.'</b></span>
    </div>
    <div class="header-before-after"></div>';
    
    echo $html;
}

remove_action('genesis_header','genesis_do_header');
add_action('genesis_header', 'veu_do_header');

function veu_do_header() {

	global $post;
	$links = wp_get_nav_menu_items('mainThememenu');
    $_linkMob = '';
    $_linkDesk = '';
    $ind = 1;
    $uploaddir = wp_get_upload_dir();

    if($links) {
      foreach ($links as $link) {
          $_linkMob .= '<li class="nav-item bdr-y"><a class="nav-link text-white p-0 py-3 ps-3" aria-current="page" href="'.$link->url.'">'.$link->title.'</a></li>';
          $_linkDesk .= '<li class="nav-item '.($ind<count($links)?"me-3":"").'"><a class="nav-link text-white" aria-current="page" href="'.$link->url.'">'.$link->title.'</a></li>';
          $ind++;
        }
      }
      $html = '<div class="my-header d-flex align-items-center justify-content-between">
	  			<div class="logo col-6 col-md-2 ps-2 ps-xl-3 pt-xl-2 col-lg-2">
                   <a href="'.get_home_url().'"><img src="'.get_home_url().'/wp-content/uploads/2024/10/logoRassegna2.png" width="150"></a>
                </div>
    			<!-- MOBILE -->
                <div class="menu-mobile d-flex d-xl-none justify-content-end text-white col-6">
                  <button class="hamburger hamburger--emphatic-r pe-0" type="button">
                    <span class="hamburger-box">
                      <span class="hamburger-inner">
                      	<span></span>
                      </span>
                    </span>
                  </button>
                  <div class="my-nav-mobile pt-5">
                  	<div class="links-m-box">'
                    	.$_linkMob.
                    '</div>
                    
                    <!-- button active search -->
                    <div class="my-extra mob position-relative p-0 py-3 ps-3 bdr-y">
                        <div class="open-search d-inline" data-bs-toggle="modal" data-bs-target="#searchModal">
                        	<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" fill="#fff" clip-rule="evenodd"><path d="M15.853 16.56c-1.683 1.517-3.911 2.44-6.353 2.44-5.243 0-9.5-4.257-9.5-9.5s4.257-9.5 9.5-9.5 9.5 4.257 9.5 9.5c0 2.442-.923 4.67-2.44 6.353l7.44 7.44-.707.707-7.44-7.44zm-6.353-15.56c4.691 0 8.5 3.809 8.5 8.5s-3.809 8.5-8.5 8.5-8.5-3.809-8.5-8.5 3.809-8.5 8.5-8.5z"/></svg>
                    		<span>Cerca</span>
                        </div>
                    </div>
                    
                  </div>
                </div>
                
    			<!-- DESKTOP -->
                <div class="menu-desktop d-none d-xl-flex col-10 col-lg-11 col-xl-10">
                  <div class="my-nav col-10 col-lg-10">
                      <ul class="mb-0">'.
                          $_linkDesk
                      .'</ul>
                  </div>
                  
                  <!-- button active search -->
                  <div class="my-extra desk position-relative col-1">
                      <div class="open-search d-inline-block ms-auto" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" fill="#fff" clip-rule="evenodd"><path d="M15.853 16.56c-1.683 1.517-3.911 2.44-6.353 2.44-5.243 0-9.5-4.257-9.5-9.5s4.257-9.5 9.5-9.5 9.5 4.257 9.5 9.5c0 2.442-.923 4.67-2.44 6.353l7.44 7.44-.707.707-7.44-7.44zm-6.353-15.56c4.691 0 8.5 3.809 8.5 8.5s-3.809 8.5-8.5 8.5-8.5-3.809-8.5-8.5 3.809-8.5 8.5-8.5z"/></svg>
                   	  	<span>Cerca</span>
                      </div>
                  </div>
                    
                </div>
                
                <!-- modale search -->
                <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
                   <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content position-relative position-relative">
                       <div class="dismiss-icon text-end mb-5" data-bs-dismiss="modal">
                       	<svg clip-rule="evenodd" fill="#fff" width="30" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12 10.93 5.719-5.72c.146-.146.339-.219.531-.219.404 0 .75.324.75.749 0 .193-.073.385-.219.532l-5.72 5.719 5.719 5.719c.147.147.22.339.22.531 0 .427-.349.75-.75.75-.192 0-.385-.073-.531-.219l-5.719-5.719-5.719 5.719c-.146.146-.339.219-.531.219-.401 0-.75-.323-.75-.75 0-.192.073-.384.22-.531l5.719-5.719-5.72-5.719c-.146-.147-.219-.339-.219-.532 0-.425.346-.749.75-.749.192 0 .385.073.531.219z"/></svg>
                       </div>
                       <input type="text" placeholder="cerca..." name="s">
                       <span class="my-search-icon">
                       	<svg width="24" height="24" fill="#fff" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd"><path d="M15.853 16.56c-1.683 1.517-3.911 2.44-6.353 2.44-5.243 0-9.5-4.257-9.5-9.5s4.257-9.5 9.5-9.5 9.5 4.257 9.5 9.5c0 2.442-.923 4.67-2.44 6.353l7.44 7.44-.707.707-7.44-7.44zm-6.353-15.56c4.691 0 8.5 3.809 8.5 8.5s-3.809 8.5-8.5 8.5-8.5-3.809-8.5-8.5 3.809-8.5 8.5-8.5z"/></svg>
                       </span>
                       <!-- results -->
                       <div class="results-search pt-4 px-1 d-flex justify-content-center"></div>
                     </div>
                   </div>
                   
                </div>
    		</div>';
            
    echo $html;
}


// collega js e passa percorso del file php(che gestisce chiamate ajax) al js
$ajaxurl = admin_url("admin-ajax.php");
wp_enqueue_script('my-script', get_stylesheet_directory_uri() . '/js/my_scripts.js', array( 'jquery' ));
wp_localize_script('my-script', 'my_script_vars', array(
	'url'    => $ajaxurl,
	'nonce_s'  => wp_create_nonce( 'search_shows' ),
	'nonce_get_season'  => wp_create_nonce( 'get_season' ),
	's_gruppi'  => wp_create_nonce( 's_gruppi' )
));


//recupera anni(int) della stagione in corso
add_action('wp_ajax_get_season' , 'get_season');
add_action('wp_ajax_nopriv_get_season','get_season');
function get_season(){

	//STAGIONE IN CORSO(ID tabella posts)
	$startYSeason = get_post_meta(412, 'inizio_stagione', true);
	$nextYSeason = get_post_meta(412, 'proseguimento_stagione', true);
	
	$_json["success"] = true;
	$_json["currentYear"] = $startYSeason;
	$_json["nextYear"] = $nextYSeason;

    echo json_encode($_json);
    die;
}


//filtro ricerca Homegae
add_action('wp_ajax_s_shows' , 's_shows');
add_action('wp_ajax_nopriv_s_shows','s_shows');
function s_shows(){
    $inputs = $_POST["s_val"];
    //var_dump($inputs);
	$data = [];
	$_json = [];
    global $wpdb;
    $like = '%'.$wpdb->esc_like( $_POST["s_val"] ).'%';
    
    

    $queryA = "SELECT DISTINCT(vp.post_title) titolo, vp.guid link, vpm.meta_value valore, vpm.meta_key chiave, vpm.post_id
              FROM {$wpdb->prefix}postmeta vpm
              RIGHT JOIN {$wpdb->prefix}posts vp ON vp.ID = vpm.post_id
              WHERE vpm.post_id IN ( SELECT post_id FROM {$wpdb->prefix}postmeta WHERE meta_value LIKE %s
              AND meta_key IN ('nome_gruppo', 'sottotitolo', 'dataOra_spettacolo', 'info_extra') ) 
              AND vp.post_type = 'spettacoli' 
              AND vp.post_status = 'publish'
              group by vp.post_title";   
	$resultsA = $wpdb->get_results($wpdb->prepare($queryA , $like), ARRAY_A);
    $arrRes = [];
    
    if(count($resultsA) > 0) {
    	foreach($resultsA as $key => $res) {
          $arrRes[$key]["nome_gruppo"] = get_post_meta($res["post_id"], 'nome_gruppo', true);
          $arrRes[$key]["sottotitolo"] = get_post_meta($res["post_id"], 'sottotitolo', true);
          $arrRes[$key]["info_extra"] = get_post_meta($res["post_id"], 'info_extra', true);
          $ITformatDate = date("d-m-Y", strtotime(get_post_meta($res["post_id"], 'dataOra_spettacolo', true)));
          $arrRes[$key]["data_spettacolo"] = $ITformatDate;
          $ITformatTime = date("H:i", strtotime(get_post_meta($res["post_id"], 'dataOra_spettacolo', true)));
          $arrRes[$key]["ora_spettacolo"] = $ITformatTime;

          $_post = get_post($res["post_id"]);
          $arrRes[$key]["post_title"] = $_post->post_title;
          $arrRes[$key]["link"] = $_post->guid;
      	}
    } else {
    
        $queryB = "SELECT vp.ID, vp.post_title titolo, vp.guid link, vpm.meta_value valore, vpm.meta_key chiave, vpm.meta_id
                    FROM {$wpdb->prefix}postmeta vpm
                    INNER JOIN {$wpdb->prefix}posts vp ON vp.ID = vpm.post_id
                    WHERE vp.post_title LIKE %s
                    AND vpm.meta_key IN ('nome_gruppo', 'sottotitolo', 'dataOra_spettacolo', 'info_extra') 
                    AND vp.post_type = 'spettacoli' 
                    AND vp.post_status = 'publish'"; 
        $resultsB = $wpdb->get_results($wpdb->prepare($queryB , $like), ARRAY_A);
        
        $arrID = [];
        foreach($resultsB as $resID) {
        	$arrID[] = $resID["ID"];
        }
        $arrID = array_unique($arrID);
    	foreach($arrID as $key => $_res) {
          $arrRes[$key]["nome_gruppo"] = get_post_meta($_res, 'nome_gruppo', true);
          $arrRes[$key]["sottotitolo"] = get_post_meta($_res, 'sottotitolo', true);
          $arrRes[$key]["info_extra"] = get_post_meta($_res, 'info_extra', true);
          $ITformatDate = date("d-m-Y", strtotime(get_post_meta($_res, 'dataOra_spettacolo', true)));
          $arrRes[$key]["data_spettacolo"] = $ITformatDate;
          $ITformatTime = date("H:i", strtotime(get_post_meta($_res, 'dataOra_spettacolo', true)));
          $arrRes[$key]["ora_spettacolo"] = $ITformatTime;

          $_post = get_post($_res);
          $arrRes[$key]["post_title"] = $_post->post_title;
          $arrRes[$key]["link"] = $_post->guid;
      	}
    }

	if($arrRes) {
    	$_json["success"] = true;
        $_json["data"] = $arrRes;
    } else {
    	$wpdb->show_errors();
    	$_json["success"] = false;
    }
    echo json_encode($_json);
    die;
}



///-> search GRUPPI
add_action('wp_ajax_s_gruppi' , 's_gruppi');
add_action('wp_ajax_nopriv_s_gruppi','s_gruppi');
function s_gruppi(){
    $inputs = $_POST["s_val"];
	
    
	$data = [];
	$_json = [];
    global $wpdb;
    $like = '%'.$wpdb->esc_like( $_POST["s_val"] ).'%';

	$query = "SELECT vp.id id, vp.post_title titolo, vp.guid link, vp.post_content contenuto
              FROM {$wpdb->prefix}posts vp
			  WHERE post_title LIKE %s
              AND vp.post_type = 'gruppi' 
              AND vp.post_status = 'publish'
              group by vp.post_title";
	
	$res = $wpdb->get_results($wpdb->prepare($query , $like), ARRAY_A);

	
	foreach($res as $k => $v) {
		
		$IDlogo = get_post_meta($v['id'], 'logo_gruppo', true);
		$logo = get_post($IDlogo)->guid;
		$end = explode("/", $logo);
		$altLogo = array_pop($end);
		$start = explode(".", $altLogo);
		$altLogo = array_shift($start);
		$logoSrc = $logo;
		
		$res[$k]['logo'] = $logoSrc;//aggiunge url Logo del Gruppo all'array finale
	}

	
	
	if(count($res) > 0) {
    	$_json["success"] = true;
        $_json["data"] = $res;
    } else {
    	$wpdb->show_errors();
    	$_json["success"] = false;
    }
    echo json_encode($_json);
    die;
}


//aggiunge metatag a front-page
add_action( 'wp_head', 'veu_add_meta_tags', 1);
function veu_add_meta_tags()
{
	if ( is_front_page() ) :
		echo '<meta name="description" content="La Rassegna Vers e Us 2024/2025 racchiude gli eventi amatoriali più importanti riguardanti i cittadini lumezzanesi e non solo." />' . "\n" .
			 '<meta name="keywords" content="vers e us,rassegna,rassegna vers e us,rassegna lumezzane,rassegna 2024/2025" />'. "\n";
	endif;
	if ( is_post_type_archive( 'gruppi' ) ) :
		echo '<meta name="description" content="I Gruppi sono il cuore pulsante della Rassegna Vers e Us, coloro che animano il palcoscenico con la loro arte e la loro passione." />' . "\n" .
			 '<meta name="keywords" content="gruppi, teatro, danza, musica, associazioni, vers e us,rassegna,rassegna vers e us,rassegna lumezzane,rassegna 2024/2025" />'. "\n";
	endif;
}


//AGGIUNGE logo a pagina wp-admin
function my_login_styles() { ?>
	<style type="text/css">
		#login h1 a, .login h1 a {
			background-image: url(<?= get_home_url() ?>/wp-content/uploads/2024/10/logoRassegna2.png);
			width: 250px;
			height: 75px;
			background-size: 235px;
		}
	</style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_styles' );



remove_filter( 'the_content', 'wpautop' );
remove_filter( 'the_excerpt', 'wpautop' );