<?php

$today = date('Y-m-d h:i:s', time());
$actualY = date("Y");//anno corrente
$nextY = date("Y") + 1;//anno successivo all'anno corrente
$nextY = (string)$nextY;//anno successivo all'anno corrente (cast to string)
$endActualY = date($actualY.'-12-31 23:59:59');//fine anno corrente
$start_nextY = date($nextY.'-01-01 00:00:00');//inizio anno successivo all'anno corrente
$end_nextY = date($nextY.'-12-31 23:59:59');//fine anno successivo all'anno corrente

//$actualShows = my_getPosts($today, $endActualY, '-1');//tutti gli spettacoli di inizio stagione(fino a fine anno)

$_aYSeason = getStartSeason($actualY);
$startYSeason = get_field('inizio_stagione', $_aYSeason[0]->ID);
$_nYSeason = getEndSeason($nextY);
$nextYSeason = get_field('proseguimento_stagione', $_nYSeason[0]->ID);

//PERMETTE allo spettacolo Croce Bianca di rimanere IN SCENA anche il 30 Marzo STAGIONE 2024/25 (TRICK doppia data)
if(date_format(date_create($today), 'Y-m-d') == '2025-03-30') {
	$today = '2025-03-29 00:00:00';
}
//PERMETTE allo spettacolo Croce Bianca di rimanere IN SCENA anche il 30 Marzo STAGIONE 2025/26 (TRICK doppia data)
if(date_format(date_create($today), 'Y-m-d') == '2026-02-15') {
	$today = '2026-02-14 00:00:00';
}
//PERMETTE allo spettacolo Unisono(Una svitata in convento) di rimanere IN SCENA anche lunedì 26 Maggio (TRICK doppia data)
if(date_format(date_create($today), 'Y-m-d') == '2025-05-26') {
	$today = '2025-05-25 00:00:00';
}


$actualShows = my_getPosts($today, $end_nextY, '-1');//tutti gli spettacoli di stagione (da inizio anno della stagione fino a fine anno successivo - fine stagione)
$arr_pop = array_reverse($actualShows);//inverte ID array
$inScena = array_pop($arr_pop);//recupera ultimo ID array - spettacolo in Scena

$inScena_pm = null !== $inScena ? get_post_meta($inScena->ID) : [];//spettacolo in Scena - dati ACF
$imgID = array_key_exists('immagine_copertina', $inScena_pm) ? (integer)$inScena_pm['immagine_copertina'][0] : 0;//ID img in Scena
$imgFile = get_post_meta($imgID, '_wp_attached_file', true);//Img in Scena



//
//NB IP ADDRESS VH 86.105.14.20
//
function dd($var) {
	$_IPs = [
		'79.17.101.63',//OLD
		'79.44.230.242'
	];
	
	if( in_array($_SERVER["REMOTE_ADDR"],$_IPs) ):
		echo '<pre>';var_dump($var);echo '</pre>';
		die;
	endif; 
}

						
//*******//
/*
 * @parametri:
 * $s = data di partenza
 * $e = data di fine
 * $ppp = posts per pagina
 */
function my_getPosts($s, $e, $ppp) {
	$_args = array(
      'post_type' => array("spettacoli"),
      'meta_query' => array(
        'relation' => 'AND',
        array(
            "key" => "dataOra_spettacolo",
            "value" => $s,
            "compare" => '>'
        ),
        array(
            "key" => "dataOra_spettacolo",
            "value" => $e,
            "compare" => '<'
        )
      ),
      'posts_per_page' => $ppp,
      'order' => 'ASC',
      'orderby' => 'meta_value'
  );
  $_posts = get_posts($_args);
  return $_posts;
}

//*******//
/*
* USATA IN single-gruppi.php
*/
function getSpettacoloByGroupName($gruppo) {
	$_args = array(
		'post_type' => array("spettacoli"),
		'meta_query' => array(
			'relation' => 'AND',
			array(
				"key" => "nome_gruppo",
				"value" => $gruppo,
				"compare" => 'LIKE'
			),
			array(
				"key" => "dataOra_spettacolo",
				"value" => date("Y-m-d"),
				"type" => "DATE",
				"compare" => ">="
			)
		),
		'order' => 'ASC'
	);
	$_posts = get_posts($_args);
	return $_posts;
}

//*******//

function getGruppiCPT() {
  $_args = array(
    'post_type' => array("gruppi"),
    'order' => 'ASC',
    'orderby' => 'post_title',
    'posts_per_page' => -1,
  );
  $_posts = get_posts($_args);
  return $_posts;
}
function veu_getLogoGruppo($idGruppo) {
	$IDlogo = get_post_meta($idGruppo, 'logo_gruppo', true);
	$logo = get_post($IDlogo)->guid;
	$end = explode("/", $logo);
	$altLogo = array_pop($end);
	$start = explode(".", $altLogo);
	$altLogo = array_shift($start);
	$logoSrc = $logo;
	
	return $logoSrc;
}

//*******//

function getImgCopertina($id) {
	$_args = array(
		'post_type' => array("spettacoli"),
		'meta_query' => array(
			array(
				"key" => "immagine_copertina",
				"value" => $id,
				"compare" => '='
			)
		)
	);
	$_img = get_post($_args);
	return $_img;
}

//*******//

function getStartSeason($val) {
	$_args = array(
		'post_type' => array("stagione"),
		'post_status' => 'private',
		'meta_query' => array(
			array(
				"key" => "inizio_stagione",
				"value" => $val,
				"compare" => "="
			)
		)
	);
	
	$_y = get_posts($_args);
	return $_y;
}

function getEndSeason($val) {
	$_args = array(
		'post_type' => array("stagione"),
		'post_status' => 'private',
		'meta_query' => array(
			array(
				"key" => "proseguimento_stagione",
				"value" => $val,
				"compare" => "="
			)
		)
	);
	
	$_y = get_posts($_args);
	return $_y;
}

//*******//

function getNextSpettacoliFromNow() {
	$today = date('Y-m-d h:i:s', time());
	$_args = array(
      'post_type' => array("spettacoli"),
      'meta_query' => array(
        'relation' => 'AND',
        array(
            "key" => "dataOra_spettacolo",
            "value" => $today,
            "compare" => '>'
        )
      ),
      'posts_per_page' => 7,
      'order' => 'ASC',
      'orderby' => 'meta_value'
  );
  $_posts = get_posts($_args);
  array_shift($_posts);
  return $_posts;
}

//*******//

function getAppuPassati() {
	$today = date('Y-m-d h:i:s', time());
	$actualY = date("Y");
	$fromSept = date($actualY.'-09-01 00:00:00', time());
	$_args = array(
		'numberposts' => -1,
		'post_type'   => array("spettacoli"),
		'meta_query'  => array(
			'relation'  => 'AND',
			array(
				"key"     => "dataOra_spettacolo",
				"value"   => $fromSept,
				"compare" => '>'
			),
			array(
				"key"     => "dataOra_spettacolo",
				"value"   => $today,
				"compare" => '<'
			)
		),
		'order'   => 'ASC',
		'orderby' => 'meta_value'
	);
	$_aP = get_posts($_args);
	return $_aP;
}

//*******//

function veu_getOldSeason() {
	global $wpdb;
    
	$_args = array(
      'post_type' => "attachment",
      'post_status' => ['publish', 'inherit'],
      'post_mime_type' => 'application/pdf',
      'posts_per_page' => -1,
    );
	
    $wild = '%';
    $like1 = $wild . $wpdb->esc_like( 'locandina Vers e Us' ) . $wild;
    $like2 = $wild . $wpdb->esc_like( 'pieghevole Vers e Us' ) . $wild;
    
    $q = "SELECT guid, post_title FROM veu_posts 
          WHERE post_type = 'attachment' AND
          post_status IN ('publish', 'inherit') AND
          post_mime_type = 'application/pdf' AND
          post_title LIKE %s OR post_title LIKE %s";

    $query = "SELECT guid, post_title FROM {$wpdb->prefix}posts WHERE post_title LIKE %s OR post_title LIKE %s)";
    $res = $wpdb->get_results( $wpdb->prepare($q, [$like1, $like2]) );
//var_dump($res);
	$arrRes = [];
	$i = 0;
	foreach($res as $k => $v) {
			if($k > 1){$i++;}
			$arrRes[$k]["locandina"] = $res[$i]->guid;
			$arrRes[$k]["pieghevole"] = $res[$i+1]->guid;

	}
//echo "<pre>";var_dump($arrRes);echo "</pre>";
    //echo "<pre>";var_dump($arrRes);echo "</pre>";
    //$_posts = get_posts($_args);
    //var_dump("SELECT guid FROM {$wpdb->prefix}posts WHERE post_title = 'pieghevole Vers e Us'");
    //return $wpdb->get_results("SELECT guid FROM {$wpdb->prefix}posts WHERE post_title = 'pieghevole Vers e Us'");
    return $arrRes;
}


//*******//

function veu_get_date($dataSpettacolo) {
  $res = array();
  $data = strtotime($dataSpettacolo);
  $evento = getDate($data);
  $weeksName = [
  "Monday" => "Lunedì",
  "Tuesday" => "Martedì",
  "Wendsday" => "Mercoledì",
  "Thursday" => "Giovedì",
  "Friday" => "Venerdì",
  "Saturday" => "Sabato",
  "Sunday" => "Domenica",
  ];
  $monthsName = [
  "January" => "Gennaio",
  "February" => "Febbraio",
  "March" => "Marzo",
  "April" => "Aprile",
  "May" => "Maggio",
  "June" => "Giugno",
  "July" => "Luglio",
  "August" => "Agosto",
  "September" => "Settembre",
  "October" => "Ottobre",
  "November" => "Novembre",
  "December" => "Dicembre",
  ];

  $weekday = '';
  if(array_key_exists($evento["weekday"], $weeksName)) {
    $weekday = $weeksName[$evento["weekday"]];
  }
  $res["weekday"] = $weekday;
  $res["day"] = intval($evento["mday"])<=9?'0'.$evento["mday"]:$evento["mday"];
  $res["hours"] = $evento["hours"];
  $res["minutes"] = $evento["minutes"]=='0'?$evento["minutes"].'0':$evento["minutes"];
  $month = '';
  if(array_key_exists($evento["month"], $monthsName)) {
    $month = $monthsName[$evento["month"]];
  }
  $res["month"] = $month;
  $res["year"] = $evento["year"];

  return $res;
}

//*******//

function truncate($text, $chars = 125) {
    if (strlen($text) <= $chars) {
        return $text;
    }
    $text = $text." ";
    $text = substr($text,0,$chars);
    $text = substr($text,0,strrpos($text,' '));
    $text = $text."...";
    return $text;
}