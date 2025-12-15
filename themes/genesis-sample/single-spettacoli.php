<?php

include get_theme_file_path('inc/helper-functions.php');

/**
 * Template Name: Single Spettacolo
 */

get_header();



    $post = get_post(get_the_ID());
    $sottotitolo = get_post_meta($post->ID, 'sottotitolo', true);
    $gruppo = get_post_meta($post->ID, 'nome_gruppo', true);
    $dataOra = get_post_meta($post->ID, 'dataOra_spettacolo', true);
    $info = get_post_meta($post->ID, 'info_extra', true);
    $showY = explode("-", $dataOra)[0];
    $dates = veu_get_date($dataOra);

    $imgID = get_post_meta($post->ID, 'immagine_copertina', true);
    $image = get_post_meta($imgID, '_wp_attached_file', true);
    $altImg = array_pop(explode("/", $image));
    $altImg = array_shift(explode(".", $altImg));
    $imgSrc = WP_CONTENT_URL . '/uploads/' . $image;
	$_image = '';
	$numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
	if( $image != '' ) {
		$_image = $imgSrc;
	} else {
		$_image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
	}

	$attached_id = get_post_meta($show->ID, 'immagine_copertina', true);


    ///*PDF LOCANDINA
	$url_locandina = '';
    $pdf_locandina = '';
    if(get_post_meta($post->ID, 'pdf_locandina', true) != '') {
		
		$src = WP_CONTENT_URL . get_post_meta($post->ID, 'url_locandina', true);
    	$url_locandina .= '<div class="position-relative img-locandina">
								<img class="d-block" src="'.$src.'" alt="locandina spettacolo">
								<div class="overlay-text">
    								visualizza PDF
  								</div>
  							</div>';
		
    	$href = WP_CONTENT_URL . get_post_meta($post->ID, 'pdf_locandina', true);
    	$pdf_locandina .= '<a class="d-block pdf-locandina col-md-4 mb-5 pb-5 order-1 order-md-0" href="'.$href.'" target="_blank">';
		
        $pdf_locandina .= $url_locandina;
        $pdf_locandina .= '</a>';
    } else {
		
		$src = WP_CONTENT_URL . '/uploads/2024/10/locandina-default.jpg';
        $url_locandina .= '<div class="position-relative img-locandina">
								<img class="d-block rounded position-relative img-locandina" src="'.$src.'" alt="locandina spettacolo">
								<div class="overlay-text">
    								visualizza PDF
  								</div>
  							</div>';
		
    	$pdf_locandina .= '<div class="pdf-locandina col-md-4 mb-5 pb-5 order-1 order-md-0">';
        $pdf_locandina .= $url_locandina;
        $pdf_locandina .= '</div>';
    }

    
    $title = explode(" ", $post->post_title);
	$count = strlen($post->post_title);
    //echo "<pre>";var_dump( $count );echo "</pre>";
    $_h2Title = '<h2>';
    foreach($title as $k => $v) {
    	//$_class = count($title) - 2 == $k ? "d-md-none" : ( count($title) - 1 == $k ? "" :  "d-lg-none" );
    	$_h2Title .= '<span class="sp-bef">' . $v;

        if( $count > 18 && $k == 1 ) {
        	$_h2Title .= '&nbsp;<br class="d-inline-block '. ($count > 15 ? "d-xl-none" : "d-sm-none") .'"></span>';
        } else {
        	$_h2Title .= '&nbsp;</span>';
        }
    }
    $_h2Title .= '</h2>';
?>
<section id="singleShow-section" class="container mb-custom my-5 pt-3">
	<small class="mb-5 d-block">
    	<a class="txt-bluScuro" href="<?= get_home_url() ?>">Home</a>&nbsp;/&nbsp;<a class="txt-bluScuro" href="<?= get_home_url() ?>/spettacoli/?y=<?= $dates["year"] ?>">Appuntamenti <?= $dates["year"] ?></a>&nbsp;/&nbsp;<span class="txt-bluScuro"><b><?= $post->post_title ?></b></span>
    </small>
    <div id="nextDates-section">
        <div class="txt-bluChiaro mb-3 data-box position-relative">
            <?= $dates["weekday"] ?>
            <?= $dates["day"] ?>
            <?= $dates["month"]; ?>
            <?= $dates["year"]; ?>
            ore <?= $dates["hours"].':'.$dates["minutes"]; ?>
			
            <span></span>
			
			<?php
				//croce bianca STAGIONE 2024/25
				if($post->ID == 199) {
					echo '<div class="second-date__box d-inline">
						<p class="txt-bluChiaro data-box d-inline">e Domenica 30 Marzo 2025 ore 20:45</p><br>
						</div>';
				}
				//croce bianca STAGIONE 2025/26
				if($post->ID == 427) {
					echo '<div class="second-date__box d-inline">
						<small class="txt-bluChiaro d-inline">e Domenica 15 Febbraio 2026 ore 20:45</small><br>
						</div>';
				}
			?>
        </div>
		<?php $id_gruppo = get_post_meta($post->ID, 'id_gruppo', true); ?>
        <p class="nome-gruppo mb-3 mb-lg-4"><a class="txt-bluChiaro" href="<?= get_post($id_gruppo)->guid ?>"><?= $gruppo ? $gruppo . ($post->ID == 371 ? '&nbsp;e il gruppo teatrale 1diNoi' : '') : 'nome gruppo' ?></a></p>
        <div class="position-relative d-flex flex-column flex-md-row mb-4 mb-md-5 pb-md-5">
        
            <?= $pdf_locandina ?>
            
            <div class="cont-h2 mb-md-5 ms-md-5 col-12 col-md-8 order-0 order-md-1">
            	<h2><span><?= $_h2Title ?></span></h2>
                <div class="content-box pb-5 fs-5">
                    <p class="mb-3 txt-bluChiaro"><?= $sottotitolo ?? 'sottotitolo' ?></p>
					<?php if($post->ID == 371): ?>
					  <small style="font-size:16px;"><b>ATTENZIONE: Il Musical andrà in scena al Teatro Astra di S.Apollonio (Via Largo della Vittoria, 4)</b></small>
            		<?php endif; ?>
                    <img src="<?= $_image ?>" class="d-block image-spettacoli">
                    <p class="mt-1 mb-4"><?= $post->post_content; ?></p>
                    <p class="mb-2 text-end">
                    <?php if(get_the_ID() == 92): ?>
                    <small><i>Biglietti disponibili sul sito&nbsp;<a class="txt-bluChiaro" target="_blank" href="https://dreamusical.it/"><?= $info; ?></a></i></small>
                    <?php else: ?>
                    <small><i><?= $info; ?></i></small>
                    <?php endif; ?>
                    </p>
                </div>
            </div>
            
        </div>
        
        <!-- torna pagina appuntamenti -->
     	<a href="<?= get_home_url() ?>/spettacoli/?y=<?= $dates["year"] ?>" class="txt-bluChiaro linkBottom">Torna agli appuntamenti <?= $dates["year"] ?></a>
    </div>
</section>

<?php

get_footer();