<?php

include get_theme_file_path('inc/helper-functions.php');

get_header();

?>

<section id="listShows-section" class="container mb-custom my-5">
  <div id="nextDates-section">
      <div class="cont-h2 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2">
		  <h2><span class="sp"><b>Appuntamenti <?= $_GET["y"] ?></b></span></h2>
      </div>
      
      <div class="d-flex flex-wrap">
          <?php
				
				/* IMPORTANTE:
				* gli spettacoli di Inizio stagione devono partire da settembre 
				* altrimenti vengono recuperati anche quelli dello
				* stesso anno ma appartenenti alla passata stagione
				*
				* @my_getPosts($dalla_data, $alla_data, $n_posts)
				*/
				$actualShows = my_getPosts($startYSeason.'-09-01', $startYSeason.'-12-31', '-1');
				$nextShows = my_getPosts($nextYSeason.'-01-01', $nextYSeason.'-12-31', '-1');


              foreach ( $_GET["y"] == $startYSeason ? $actualShows : $nextShows as $show ) :
                $sottotitolo = get_post_meta($show->ID, 'sottotitolo', true);
                $gruppo = get_post_meta($show->ID, 'nome_gruppo', true);
                $dataOra = get_post_meta($show->ID, 'dataOra_spettacolo', true);
                $attached_id = get_post_meta($show->ID, 'immagine_copertina', true);
                $dates = veu_get_date($dataOra);
                $image = '';
                $numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
                if( wp_get_attachment_image_src($attached_id) ) {
                    $image = wp_get_attachment_image_src($attached_id)[0];
                } else {
                    $image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
                }
				$_title = '';
				if($show->ID == 199) {
					$_title = '<small class="second-date__box">
								<span class="dashicons dashicons-sticky"></span>&nbsp;<span class="txt-bluChiaro fw-bold fs-5">in Scena anche Domenica 30 Marzo 2025 ore 20:45</span><br>
								</small>';
					$_title .= $show->post_title;
				} else {
					$_title = $show->post_title;
				}
           ?>
            <div class="cont-nextDates col-12 col-md-6 position-relative p-md-4 pb-5 mb-5" data-pid="<?= $show->ID; ?>">
              <div class="cont-nd-img position-relative mb-3">
				  <a href="<?= $show->guid ?>"><img src="<?= $image ?>" alt=""></a>

                <!-- info data:show <?= $actualY ?> -->
                <div class="cont-data-box position-absolute">
                  <div class="cont-data position-relative">
                    <div class="position-absolute circle-cont-date">
                      <div class="position-relative">
                        <h2><?= $dates["weekday"]; ?></h2>
                        <h2><?= $dates["day"]; ?></h2>
                        <h2><?= $dates["hours"].':'.$dates["minutes"]; ?></h2>
                        <h3 class="cont-month position-absolute"><?= $dates["month"]; ?></h3>
                        </div>
                    </div>
                  </div>
                </div><!-- END info data:show <?= $actualY ?> -->

              </div>
              <div class="cont-nd-text">
              	<div class="subcont-nd-text">
                  <a class="no-link" href="<?= $show->guid ?>"><h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><?= $_title; ?></h3></a>
                  <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
                  <?php $id_gruppo = get_post_meta($show->ID, 'id_gruppo', true); ?>
                  <h4 class="mb-3"><a class="txt-bluScuro" href="<?= $id_gruppo != '' ? get_post($id_gruppo)->guid : '#' ?>"><?= $gruppo ?? 'nome gruppo' ?></a></h4>
                </div>
                <div class="cont-sinossi d-none d-lg-block align-self-start mb-md-3 <?php $show->ID == 199 ? '' : 'pt-3'  ?>">
                  <?= truncate($show->post_content, 125); ?>
                </div>
                <div class="btn-scheda col-12 text-end">
                  <a href="<?= $show->guid ?>"><span class=""><b>SCHEDA SPETTACOLO</b> <span class="dashicons dashicons-arrow-right-alt position-relative"></span></span></a>
              </div>
              </div>
            </div>

          <?php
            endforeach;
          ?>
       </div>

  </div>
  
  <?php 
  	$appuPassati = getAppuPassati(); 
    if( count($appuPassati) > 0 ): ?>
      <div id="appu-passati" class="mb-5 pb-5">
        <div class="cont-h3 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2">
           <!--h3><span class="sp-bef">Appuntamenti passati</span></h3-->
			<h3><span class="sp"><b>Appuntamenti passati</b></span></h3>
        </div>
		<div class="d-md-flex flex-wrap">
        <?php
            foreach ( $appuPassati as $show ) :
                $gruppo = get_post_meta($show->ID, 'nome_gruppo', true);
                $dataOra = get_post_meta($show->ID, 'dataOra_spettacolo', true);
                $_dates = veu_get_date($dataOra);
		  		$attached_id = get_post_meta($show->ID, 'immagine_copertina', true);
				$image = '';
				$numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
				if( wp_get_attachment_image_src($attached_id) ) {
				  $image = wp_get_attachment_image_src($attached_id)[0];
				} else {
				  $image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
				}
				?>
				<div class="show-scheda passato d-flex mb-5 col-lg-6 col-xl-4" data-pid="<?= $show->ID; ?>">

				  <div class="cont-nd-img col-2 me-3 position-relative mb-md-3">
					  <a class="txt-bluScuro" href="<?= $show->guid ?>"><img src="<?= $image ?>"></a>
				  </div>

				  <div class="col-8 col-md-10">
					<div class="data-box position-relative">
					  <h5 class="mb-2">
						<?= $_dates["weekday"] .' '. $_dates["day"] ?>&nbsp;
						<?= $_dates["month"]; ?>&nbsp;<?= $_dates["year"]; ?>
						<span></span>
					  </h5>
					</div>
					<div class="info-box">
					  <p class="fs-6 mb-1"><a class="txt-bluScuro" href="<?= $show->guid ?>"><b><?= $show->post_title; ?></b></a></p>
					  <p class="fs-6 mb-0"><?= $gruppo ?? 'nome gruppo' ?></p>
					</div>
				  </div>
				</div>

		  
            <?php endforeach; ?>
      </div>
  <?php endif; ?>
</div>
</section>

<?php

get_footer();