<?php
include get_theme_file_path('inc/helper-functions.php');

$dateParam = $inScena_pm['dataOra_spettacolo'][0] ?? $today;
$date = veu_get_date($dateParam);

//STAGIONE IN CORSO(ID tabella posts)
$startYSeason = startSeason();//get_post_meta(412, 'inizio_stagione', true);
$nextYSeason = continueSeason();//get_post_meta(412, 'proseguimento_stagione', true);

get_header();
?>

<?php ///-> SPETTACOLO IN SCENA ?>
<section id="hero-section" class="mb-custom">
  <div class="hero-on-stage position-relative">
	  
	
	<?php if( count($inScena_pm) > 0 ): ?>
		<div class="bg-sOns">
			<span>
			  <span class="inScena mb-1">IN SCENA</span>
				<?php ///-> NOME GRUPPO ?>
			  <small class="inS_gruppo"><?= $inScena_pm['nome_gruppo'][0] ?? 'nome gruppo'; ?></small>
			</span>
		</div>

		<img src="<?= WP_CONTENT_URL.'/uploads/'.$imgFile; ?>" alt="" width="100%"><?php ///-> IMMAGINE ?>

		<div class="cont-info position-relative">
		  <p class="inScena mb-0 d-inline-block">IN SCENA</p>

		  <div class="subcont-info d-flex align-items-center flex-wrap ps-3 ps-sm-0 mb-5 mb-lg-0">
			<div class="d-lg-flex">
			  <div class="cont-text col-12 col-md-9 col-lg-5 mt-md-0 mb-1 align-self-start">
				<p class="titleSpett mb-1"><?= $inScena->post_title  ?></p><?php ///-> TITOLO SPETTACOLO IN SCENA ?>
				<p class="mb-2 mb-md-4"><?= $inScena_pm['sottotitolo'][0] ?? 'sottotitolo' ?></p><?php ///-> SOTTOTITOLO SPETTACOLO IN SCENA ?>

				<?php $id_gruppo = get_post_meta($inScena->ID, 'id_gruppo', true); ?>
				<h2 class="mb-0">
				  <?php if($id_gruppo != ''): ?>
					<?php ///-> NOME GRUPPO ?>
					<a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid  ?>"><?= $inScena_pm['nome_gruppo'][0] . ($inScena->ID == 371 ? '&nbsp;e gruppo teatrale 1diNoi' : '') ?></a>
				  <?php else: ?>
					<?= $gruppo; ?>
				  <?php endif; ?>
				</h2>

				<?php if($inScena->ID == 371): ?>
				  <br>
				  <small><b>ATTENZIONE: Il Musical andrà in scena al Teatro Astra di S.Apollonio (Via Largo della Vittoria, 4)</b></small>
				<?php endif; ?>

			  </div>
			  <div class="col-12 col-lg-6 my-3 ps-lg-2 my-lg-0 align-self-start">
				<div class="cont-sinossi text-justify mb-3 <?= $show->ID == 199 ? '' : 'pt-3'  ?>">
					<?php ///-> SINOSSI ?>
				  <?= $inScena->post_content; ?>
				</div>
				<div class="btn-scheda inscena text-end">
					<?php ///-> LINK ALLO SPETTACOLO ?>
				  <a class="txt-bluScuro d-flex justify-content-end" href="<?= $inScena->guid ?>">
					<span class="d-flex justify-content-between align-items-center">
						<b>SCHEDA SPETTACOLO</b>
						<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
					</span>
				  </a>
				</div>
			  </div>
			</div>






			<?php
				//var_dump($date);

				/*
				risultato var_dump $date qui sopra:
					array(6) { [
						"weekday" => string(8) "Domenica",
						"day" => int(25) ["hours"]=> int(17),
						"minutes" => string(2) "00",
						"month" => string(6) "Maggio",
						"year" => int(2025)
					] }
					PS:
					• weekend->giorno della settimana
					• day->giorno del mese
				*/

				//TRICK DOPPIA DATA:
				//Qui il giorno arriva come giorno precedente
				//(perché in inc/helper-functions.php deve pescare ancora lo stesso spettacolo).
				//
				//Sarà quindi necessario ripristinare giorno attuale per info nuova data e ora spettacolo!
				//*croce bianca STAGIONE 2024/25
				if($today == '2025-03-29 00:00:00') {
					$today = '2025-03-30';
					$date = veu_get_date($today);
				}
				//*croce bianca STAGIONE 2025/26
				if($today == '2026-02-14 00:00:00') {
					$today = '2026-02-15';
					$date = veu_get_date($today);
				}
				//*Unisono STAGIONE 2025/26
				if($today == '2025-05-25 00:00:00') {
					$today = '2025-05-26';
					$date = veu_get_date($today);
				}
			?>



			<!-- info data:last show -->
			<div class="cont-data-box position-absolute">
			  <div class="cont-data position-relative">
				<div class="position-absolute circle-cont-date">
				  <div class="position-relative">

					<h2><?= $date["weekday"]; ?></h2>
					<h2><?= $date["day"]; ?></h2>

					<?php if($today == '2025-05-26'): ?>
						<h2>20:30</h2>
					<?php else: ?>
						<h2><?= $date["hours"].':'.$date["minutes"]; ?></h2>
					<?php endif; ?>


					<h3 class="cont-month position-absolute"><?= $date["month"]; ?></h3>
					</div>
				</div>
			  </div>
			</div><!-- END info data:last show -->

		  </div>
		</div>
	  
	  
	  
	<?php else: // IMMAGINE STAGIONE CONCLUSA! ?>
	 
	  <img src="<?= WP_CONTENT_URL.'/uploads/2025/06/copertina_fineStagione.jpg' ?>" alt="" width="100%">
	  
	  
	<?php endif; ?>
	  
  </div>
</section><?php ///-> end SPETTACOLO IN SCENA ?>








<?php
///-> SEZIONE PROSSIMI APPUNTAMENTI
$_5Shows = my_getPosts($today, $endActualY, '5');
array_shift($_5Shows);//esclude il primo item dall'array $_5Shows

if(date('Y') == $startYSeason):
	if(count($_5Shows) > 0): ?>
	<section id="nextDates-section" class="container mb-custom">
		<div class="cont-h2 pb-5 mb-5">
			<h2><span class="sp"><b>Prossimi Appuntamenti</b></span></h2>
		</div>
		<div class="d-flex flex-wrap">
			<?php foreach ( $_5Shows as $show ) :

				$id_gruppo = get_post_meta($show->ID, 'id_gruppo', true);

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
			 ?>
			 <div class="cont-nextDates col-12 col-md-6 position-relative p-md-4 pb-5 mb-5" data-pid="<?= $show->ID; ?>">
				<div class="cont-nd-img position-relative mb-md-3">
					<a href="<?= $show->guid ?>"><img src="<?= $image ?>" alt=""></a>

				  <?php /*-> CERCHIO DATA/ORA SPETTACOLO stagione*/ $startYSeason ?>
				  <!-- info data:show <?= $startYSeason ?> -->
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
				  </div><!-- END info data:show <?= $startYSeason ?> -->

				</div>
				<div class="cont-nd-text">
					<div class="subcont-nd-text">
					  <a class="no-link" href="<?= $show->guid ?>"><h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><?= $show->post_title; ?></h3></a>
					  <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
					  <h4 class="mb-3">
						<?php if($id_gruppo != ''): ?>
							<a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid  ?>"><?= $gruppo; ?></a>
						<?php else: ?>
							<?= $gruppo; ?>
						<?php endif; ?>
					  </h4>
					</div>
					<div class="cont-sinossi d-none d-lg-block align-self-start mb-md-3">
					  <?= truncate($show->post_content, 125); ?>
					</div>
					
					<?php ///-> LINK ALLO SPETTACOLO ?>
					<div class="btn-scheda col-12 text-end">
						<a href="<?= $show->guid ?>" class="d-flex justify-content-end">
							<span class="d-flex justify-content-between align-items-center">
								<b class="f-ss">SCHEDA SPETTACOLO</b> 
								<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
							</span>
						</a>
					</div>
					
				</div>
			</div>

			<?php
			  endforeach;
			?>
		 </div>
		 <!-- link all shows -->
		 <a href="<?= get_home_url() ?>/spettacoli/?y=<?= $startYSeason ?>" class="shows-all d-flex align-items-center justify-content-evenly">
			 <span>TUTTI GLI APPUNTAMENTI <b><?= date('Y') ?></b></span>
			 <span class="dashicons dashicons-arrow-right-alt"></span>
		</a>
		
		<div class="cont-h2 pb-5 mb-5">
			<h2>
				<span class="sp"><b>Appuntamenti <?= date('Y', strtotime('+1 year')) ?></b></span>
			</h2>
		</div>
		<div class="d-flex flex-wrap">   
			<?php
	$_4NextShows = my_getPosts($start_nextY, $end_nextY, '4');
			foreach ( $_4NextShows as $_show ) :

			$id_gruppo = get_post_meta($_show->ID, 'id_gruppo', true);

			$sottotitolo = get_post_meta($_show->ID, 'sottotitolo', true);
			$gruppo = get_post_meta($_show->ID, 'nome_gruppo', true);
			$dataOra = get_post_meta($_show->ID, 'dataOra_spettacolo', true);
			$attached_id = get_post_meta($_show->ID, 'immagine_copertina', true);
			$dates = veu_get_date($dataOra);
			$image = '';
			$numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
			if( wp_get_attachment_image_src($attached_id) ) {
				$image = wp_get_attachment_image_src($attached_id)[0];
			} else {
				$image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
			}
			$_title = '';
			if($_show->ID == 199) {
				$_title = '<small class="second-date__box">
									<span class="dashicons dashicons-sticky"></span>
									&nbsp;<span class="txt-bluChiaro fw-bold fs-5">in Scena anche Domenica 30 Marzo 2025 ore 20:45</span>
									<br>
							   </small>';
				$_title .= $_show->post_title;
			} elseif($_show->ID == 147) {
				$_title = '<small class="second-date__box">
									<span class="dashicons dashicons-sticky"></span>
									&nbsp;<span class="txt-bluChiaro fw-bold fs-5">in Scena anche Lunedi 26 Maggio 2025 ore 20:30</span>
									<br>
							   </small>';
				$_title .= $_show->post_title;
			} else {
				$_title = $_show->post_title;
			}
			?>
			<div class="cont-nextDates col-12 col-md-6 position-relative p-md-4 pb-5 mb-4" data-pid="<?= $_show->ID; ?>">
				<div class="cont-nd-img position-relative mb-md-3">
					<a href="<?= $_show->guid ?>"><img src="<?= $image ?>" alt=""></a>

					<!-- info data:show <?= $nextYSeason ?> -->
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
					</div><!-- END info data:show <?= $nextYSeason ?> -->

				</div>
				<div class="cont-nd-text">
					<div class="subcont-nd-text">
						<a class="no-link" href="<?= $_show->guid ?>"><h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><?= $_title ?></h3></a>
						<p class="mb-2"><?= $sottotitolo; ?></p>
						<h4 class="mb-3">
							<?php if($id_gruppo != ''): ?>
							<a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid  ?>"><?= $gruppo; ?></a>
							<?php else: ?>
							<?= $gruppo; ?>
							<?php endif; ?>
						</h4>
					</div>
					<div class="cont-sinossi d-none d-lg-block align-self-start mb-md-3">
						<?= truncate($_show->post_content, 125); ?>
					</div>

					<?php ///-> LINK ALLO SPETTACOLO ?>
					<div class="btn-scheda col-12 text-end">
						<a href="<?= $_show->guid ?>" class="d-flex justify-content-end">
							<span class="d-flex justify-content-between align-items-center">
								<b class="f-ss">SCHEDA SPETTACOLO</b> 
								<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
							</span>
						</a>
					</div>

				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<!-- link all shows -->
		<a href="<?= get_home_url() ?>/spettacoli/?y=<?= $nextYSeason ?>" class="shows-all d-flex align-items-center justify-content-evenly">
			<span>TUTTI GLI APPUNTAMENTI <b><?= date('Y', strtotime('+1 year')) ?></b></span>
			<span class="dashicons dashicons-arrow-right-alt"></span>
		</a>
	</section>


	<?php else: //DICEMBRE, INIZIO STAGIONE, ULTIMO SPETTACOLO IN SCENA MA VISUALIZZA ANCORA APPUNTAMENTI ANNO SUCCESSIVO! ?>


	<section id="nextDates-section" class="container mb-custom">
		<div class="cont-h2 pb-5 mb-5">
			<h2>
				<span class="sp"><b>Appuntamenti <?= date('Y', strtotime('+1 year')) ?></b></span>
			</h2>
		</div>
		<div class="d-flex flex-wrap">   
			<?php
		$_4NextShows = my_getPosts($start_nextY, $end_nextY, '4');
					foreach ( $_4NextShows as $_show ) :

					$id_gruppo = get_post_meta($_show->ID, 'id_gruppo', true);

					$sottotitolo = get_post_meta($_show->ID, 'sottotitolo', true);
					$gruppo = get_post_meta($_show->ID, 'nome_gruppo', true);
					$dataOra = get_post_meta($_show->ID, 'dataOra_spettacolo', true);
					$attached_id = get_post_meta($_show->ID, 'immagine_copertina', true);
					$dates = veu_get_date($dataOra);
					$image = '';
					$numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
					if( wp_get_attachment_image_src($attached_id) ) {
						$image = wp_get_attachment_image_src($attached_id)[0];
					} else {
						$image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
					}
					$_title = '';
					if($_show->ID == 199) {
						$_title = '<small class="second-date__box">
											<span class="dashicons dashicons-sticky"></span>
											&nbsp;<span class="txt-bluChiaro fw-bold fs-5">in Scena anche Domenica 30 Marzo 2025 ore 20:45</span>
											<br>
									   </small>';
						$_title .= $_show->post_title;
					} elseif($_show->ID == 147) {
						$_title = '<small class="second-date__box">
											<span class="dashicons dashicons-sticky"></span>
											&nbsp;<span class="txt-bluChiaro fw-bold fs-5">in Scena anche Lunedi 26 Maggio 2025 ore 20:30</span>
											<br>
									   </small>';
						$_title .= $_show->post_title;
					} else {
						$_title = $_show->post_title;
					}
			?>
			<div class="cont-nextDates col-12 col-md-6 position-relative p-md-4 pb-5 mb-4" data-pid="<?= $_show->ID; ?>">
				<div class="cont-nd-img position-relative mb-md-3">
					<a href="<?= $_show->guid ?>"><img src="<?= $image ?>" alt=""></a>

					<!-- info data:show <?= $nextYSeason ?> -->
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
					</div><!-- END info data:show <?= $nextYSeason ?> -->

				</div>
				<div class="cont-nd-text">
					<div class="subcont-nd-text">
						<a class="no-link" href="<?= $_show->guid ?>"><h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><?= $_title ?></h3></a>
						<p class="mb-2"><?= $sottotitolo; ?></p>
						<h4 class="mb-3">
							<?php if($id_gruppo != ''): ?>
							<a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid  ?>"><?= $gruppo; ?></a>
							<?php else: ?>
							<?= $gruppo; ?>
							<?php endif; ?>
						</h4>
					</div>
					<div class="cont-sinossi d-none d-lg-block align-self-start mb-md-3">
						<?= truncate($_show->post_content, 125); ?>
					</div>

					<?php ///-> LINK ALLO SPETTACOLO ?>
					<div class="btn-scheda col-12 text-end">
						<a href="<?= $_show->guid ?>" class="d-flex justify-content-end">
							<span class="d-flex justify-content-between align-items-center">
								<b class="f-ss">SCHEDA SPETTACOLO</b> 
								<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
							</span>
						</a>
					</div>

				</div>
			</div>
			<?php endforeach; ?>
		</div>
	
		<!-- link all shows -->
		<a href="<?= get_home_url() ?>/spettacoli/?y=<?= $nextYSeason ?>" class="shows-all d-flex align-items-center justify-content-evenly">
			<span>TUTTI GLI APPUNTAMENTI <b><?= date('Y', strtotime('+1 year')) ?></b></span>
			<span class="dashicons dashicons-arrow-right-alt"></span>
		</a>
	</section>

	<?php endif ?><?php ///-> END IF count($_5Shows) > 0 ?>


<?php else: //ANNO SUCCESSIVO A INIZIO STAGIONE ?>


	<?php if( count(getNextSpettacoliFromNow()) > 0 || count($inScena_pm) > 0 ): ?>
		<?php if( count(getNextSpettacoliFromNow()) > 0 ): //Visualizza SE ci sono Prossimi Spettacoli?>
		<section id="nextDates-section" class="container mb-custom">
			
			
		<div class="cont-h2 pb-5 mb-5">
			<h2><span class="sp"><b>Prossimi Appuntamenti</b></span></h2>
		</div>
			
			
		  <div class="d-flex flex-wrap">
			<?php foreach ( getNextSpettacoliFromNow() as $show ) :

					$id_gruppo = get_post_meta($show->ID, 'id_gruppo', true);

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
				 ?>
				 <div class="cont-nextDates col-12 col-md-6 position-relative p-md-4 pb-5 mb-5" data-pid="<?= $show->ID; ?>">
					<div class="cont-nd-img position-relative mb-md-3">
						<a href="<?= $show->guid ?>"><img src="<?= $image ?>" alt=""></a>

					  <!-- info data:show <?= $nextYSeason ?> -->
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
					  </div><!-- END info data:show <?= $nextYSeason ?> -->

					</div>
					<div class="cont-nd-text">
						<div class="subcont-nd-text">
						  <a class="no-link" href="<?= $show->guid ?>"><h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><?= $show->post_title; ?></h3></a>
						  <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
						  <h4 class="mb-3">
							<?php if($id_gruppo != ''): ?>
								<a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid  ?>"><?= $gruppo; ?></a>
							<?php else: ?>
								<?= $gruppo; ?>
							<?php endif; ?>
						  </h4>
						</div>
						<div class="cont-sinossi d-none d-lg-block align-self-start mb-md-3">
						  <?= truncate($show->post_content, 125); ?>
						</div>
						
						
						<?php ///-> LINK ALLO SPETTACOLO ?>
						<div class="btn-scheda col-12 text-end">
							<a href="<?= $show->guid ?>" class="d-flex justify-content-end">
								<span class="d-flex justify-content-between align-items-center">
									<b class="f-ss">SCHEDA SPETTACOLO</b> 
									<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
								</span>
							</a>
						</div>
						
						
					</div>
				</div>

			<?php endforeach; ?>
		  </div>
		  <!-- link all shows -->
		  <a href="<?= get_home_url() ?>/spettacoli/?y=<?= $nextYSeason ?>" class="shows-all d-flex align-items-center justify-content-evenly">
			  <span>TUTTI GLI APPUNTAMENTI <b><?= date('Y', strtotime('+1 year')) ?></b></span>
			  <span class="dashicons dashicons-arrow-right-alt"></span>
			</a>
		</section>
		<?php endif; ?>


	<?php else: 

		$season2024_25 = getAppuPassati();

    	if( count($season2024_25) > 0 ): ?>

			<section id="appu-passati" class="container mb-5 pb-5">
				<div class="cont-h3 pt-4 pb-3 mb-4">
					<!--h3><span class="sp-bef">Appuntamenti</span><br class="d-block d-md-none"><span class="sp-bef">&nbsp;stagione</span><br class="d-block d-md-none"><span class="sp-bef">&nbsp;2024/25</span></h3-->
					<h3><span class="sp">Appuntamenti stagione 2024/25</span></h3>
				</div>
				<div class="d-md-flex flex-wrap">
					<?php foreach ( $season2024_25 as $aP_key => $show ) :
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
							<img src="<?= $image ?>">
						</div>

						<div class="col-8 col-md-9">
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
			</section>
		<?php endif ?>
	<?php endif ///-> END IF count(getNextSpettacoliFromNow() > 0 ?>

<?php endif; ///-> END IF (date('Y') == $startYSeason) ?>





<?php ///-> SEZIONE APPUNTAMENTI PASSATI
  	$appuPassati = getAppuPassati();

	//dd($appuPassati);

    if( count($appuPassati) > 0 && count($inScena_pm) > 0):
?>
	<section id="appu-passati" class="container mb-5 pb-5">
		<div class="cont-h3 pt-4 pb-3 mb-4">
			<!--h3><span class="sp-bef">Appuntamenti</span><br class="d-block d-md-none"><span class="sp-bef">&nbsp;passati</span></h3-->
			<h3><span class="sp"><b>Appuntamenti passati</b></span></h3>
		</div>
		<div class="d-md-flex flex-wrap">
			<?php foreach ( $appuPassati as $aP_key => $show ) :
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
					<img src="<?= $image ?>">
				</div>

				<div class="col-8 col-md-9">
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
	</section>
<?php endif; ?>





<?php ///-> SEZIONE FORM CONTATTI ?>
<section id="form-contatti" class="container d-flex flex-column align-items-center mb-5 pb-5">
	<div class="cont-h2 pt-md-4 pb-3 pb-md-0 mb-md-2">
      <!--h2><span class="sp-bef">Restiamo&nbsp;</span><br class="d-block d-xl-none"><span class="sp-bef">in contatto</span></h2-->
		<h2><span class="sp"><b>Restiamo in contatto</b></span></h2>
    </div>
    <div class="pt-md-4 pb-md-0"><small>I campi con <sup>*</sup> sono obbligatori</small></div>
	<?= apply_shortcodes('[contact-form-7 id="47699e1" title="Contatti"]'); ?>
</section>


<?php

//var_dump(count($inScena_pm) > 0);

get_footer();