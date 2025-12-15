<?php

include get_theme_file_path('inc/helper-functions.php');

/**
 * Template Name: Single Gruppo
 */

get_header();


    $post = get_post(get_the_ID());
    $nome_gruppo = $post->post_title;
    $nome_gruppo_extra = get_post_meta($post->ID, 'nome_gruppo_extra', true);
    $bio_gruppo = $post->post_content;

    $IDlogo = get_post_meta($post->ID, 'logo_gruppo', true);
    $logo = get_post($IDlogo)->guid;
    $altLogo = array_pop(explode("/", $logo));
    $altLogo = array_shift(explode(".", $altLogo));
    $logoSrc = $logo;
    
    $img_rep = get_post_meta($post->ID, 'img_repertorio', true) != '' ? get_post(get_post_meta($post->ID, 'img_repertorio', true))->guid : '';
    $img_rep2 = get_post_meta($post->ID, 'img_repertorio_2', true) != '' ? get_post(get_post_meta($post->ID, 'img_repertorio_2', true))->guid : '';
    $img_rep3 = get_post_meta($post->ID, 'img_repertorio_3', true) != '' ? get_post(get_post_meta($post->ID, 'img_repertorio_3', true))->guid : '';
    $img_rep4 = get_post_meta($post->ID, 'img_repertorio_4', true) != '' ? get_post(get_post_meta($post->ID, 'img_repertorio_4', true))->guid : '';
    $arrImgs = [];
    $arrImgs = [$img_rep, $img_rep2, $img_rep3, $img_rep4];
    
    $sitoweb = get_post_meta($post->ID, 'sito_web', true);
    $nome_sitoweb = get_post_meta($post->ID, 'nome_sitoweb', true);
    $FB = get_post_meta($post->ID, 'account_facebook', true);
    $IG = get_post_meta($post->ID, 'account_instagram', true);
    $email = get_post_meta($post->ID, 'contatto_email', true);

//var_dump($nome_gruppo);
    
    $spettacolo = getSpettacoloByGroupName($nome_gruppo);
    

?>

<section id="singleGruppo-section">
    <div id="nextDates-section" class="container mb-custom my-5 pt-3">
    	<small class="mb-3 pb-3 d-block">
        	<a class="txt-bluScuro" href="<?= get_home_url() ?>">Home</a>&nbsp;/&nbsp;<a class="txt-bluScuro" href="<?= get_home_url() ?>/gruppi">i Gruppi</a>&nbsp;/&nbsp;<span class="txt-bluScuro"><b><?= $nome_gruppo ?></b></span>
        </small>
		<!-- logo + nome -->
        <div class="cont-h2 mb-md-5 d-md-flex justify-content-between">
        	<div class="d-block col-6 col-md-3 mx-auto order-md-1 position-relative logo-cont">
            	<img style="" src="<?= $logoSrc; ?>" alt="<?= $altLogo ?>">
            </div>
            <div class="txt-bluScuro mt-3 align-self-xl-end mt-md-0 my-md-0 col-md-9">
              <h2 class="text-center text-md-start txt-bluChiaro"><?= $nome_gruppo ?></h2>
              <h2 class="text-center text-md-start txt-bluChiaro"><?= $nome_gruppo_extra ?></h2>
            </div>
        </div>
        <!-- img repert. + bio -->
        <div class="d-lg-flex flex-wrap position-relative">
          <div class="position-relative col-lg-6 pe-md-5">
          

            <?php if($arrImgs[0] != ''): ?>
            
            <div id="main-carousel" class="splide mb-2" role="group" aria-label="Splide GroupIMGS">
              <div class="splide__track">
                    <ul class="splide__list">
                    	<?php foreach($arrImgs as $url): 
                        	if($url != ''): ?>
                            	<li class="splide__slide"><img class="d-block rounded" src="<?= $url ?>" alt=""></li>
                            <?php else: 
                                continue;
                            endif;
                        endforeach; ?>
                    </ul>
              </div>
            </div>
            

            <section
              id="thumbnail-carousel"
              class="splide"
              aria-label="The carousel with thumbnails. Selecting a thumbnail will change the Beautiful Gallery carousel."
            >
              <div class="splide__track">
                    <ul class="splide__list">
                    	<?php foreach($arrImgs as $url): 
                        	if($url != ''): ?>
                            	<li class="splide__slide"><img class="d-block rounded" src="<?= $url ?>" alt=""></li>
                            <?php else: 
                                continue;
                            endif;
                        endforeach; ?>
                    </ul>
              </div>
            </section>
            <script>
            	document.addEventListener( 'DOMContentLoaded', function () {
                  var main = new Splide( '#main-carousel', {
                    type      : 'fade',
                    rewind    : true,
                    pagination: false,
                    arrows    : false,
                  } );

                  var thumbnails = new Splide( '#thumbnail-carousel', {
                    fixedWidth  : 100,
                    //fixedHeight : 60,
                    gap         : 10,
                    rewind      : true,
                    arrows    : false,
                    pagination  : false,
                    isNavigation: true,
                    breakpoints : {
                      600: {
                        fixedWidth : 60,
                        //fixedHeight: 44,
                      },
                    },
                  } );

                  main.sync( thumbnails );
                  main.mount();
                  thumbnails.mount();
                } );
            </script>

            	
            <?php endif; ?>
          </div>
          <div class="content-box pb-5 fs-5 col-lg-6 ps-md-1">
          	<div class="block__title-desk mt-4 mt-md-0"><b>Biografia</b></div>
            <p class=""><?= $bio_gruppo; ?> 
			</p>
			
          </div>
        </div>
        <!-- Social + appuntamento rassegna -->
        <div class="d-md-flex my-5 py-5">
          <div class="position-relative col-md-6 mb-5 pb-2">
              <div class="block__title-desk mb-3"><b>Resta in contatto con noi</b></div>
              <?php if($sitoweb != ''): ?><div class="txt-bluScuro d-flex align-items-center"><span class="dashicons dashicons-admin-site-alt3"></span><a href="<?= $sitoweb ?>" target="_blank" class="sitoweb txt-bluScuro ms-2 fs-4">&nbsp;<?= $nome_sitoweb ?></a></div><?php endif; ?>
              <?php if($FB != ''): ?><div class="my-3 txt-bluScuro d-flex align-items-center"><span class="dashicons dashicons-facebook"></span><a href="<?= $FB ?>" target="_blank" class="fb txt-bluScuro ms-2 fs-4">&nbsp;pagina facebook</a></div><?php endif; ?>
              <?php if($IG != ''): ?><div class="mb-3 txt-bluScuro d-flex align-items-center"><span class="dashicons dashicons-instagram"></span><a href="<?= $IG ?>" target="_blank" class="ig txt-bluScuro ms-2 fs-4">&nbsp;pagina instagram</a></div><?php endif; ?>
              <?php if($email != ''): ?><div class="txt-bluScuro d-flex align-items-center"><span class="dashicons dashicons-email-alt"></span><a href="mailto:<?= $email ?>" class="ig txt-bluScuro ms-2 fs-4"><?= $email ?></a></div><?php endif; ?>
          </div>
          <div class="position-relative col-md-6">
              <div class="block__title-desk mb-4"><b><svg xmlns="http://www.w3.org/2000/svg" fill="#443E46" width="24" height="26" viewBox="0 0 24 27"><path d="M14 13h-4v-4h4v4zm6-4h-4v4h4v-4zm-12 6h-4v4h4v-4zm6 0h-4v4h4v-4zm-6-6h-4v4h4v-4zm16-8v13.386c0 2.391-6.648 9.614-9.811 9.614h-14.189v-23h24zm-2 6h-20v15h11.362c4.156 0 2.638-6 2.638-6s6 1.65 6-2.457v-6.543z"/></svg>&nbsp;Appuntamento in Rassegna</b></div>
			  
			  
              <div>
				  <?php //var_dump($nome_gruppo); ?>
					  <?php //if($_SERVER["REMOTE_ADDR"] == '79.17.101.63'):  
						//var_dump($nome_gruppo, $spettacolo);
					   //endif; ?>
              	<?php foreach($spettacolo as $data): 
				  
                  $gruppo = get_post_meta($data->ID, 'nome_gruppo', true);
                  $sottotitolo = get_post_meta($data->ID, 'sottotitolo', true);
                  $_dataOra = get_post_meta($data->ID, 'dataOra_spettacolo', true);
                  $_dates = veu_get_date($_dataOra); ?>

                	<div class="show-scheda d-lg-flex justify-content-between mb-5" data-pid="<?= $data->ID; ?>">
                      <div class="data-box position-relative col-lg-3">
                        <h5 class="mb-0">
							<b><?= $_dates["weekday"] .' '. $_dates["day"] ?>&nbsp;<br class="d-none d-lg-block">
								<?= $_dates["month"]; ?>&nbsp;<br class="d-none d-lg-block">
								<?= $_dates["year"]; ?>
								ore&nbsp;<?= $_dates["hours"].':'.$_dates["minutes"]; ?>
							</b>
							
							<?php if($data->ID == 199): ?>
							<br><small style="font-size: clamp(1rem, 1.0296rem + -0.1481vw, 0.9rem);font-weight: bold;">e Domenica 30 Marzo 2025 ore 20:45</small>
							<?php endif; ?>
							
							<?php //croce bianca STAGIONE 2025/26
							if($data->ID == 427): ?>
							<br><small style="font-size: clamp(1rem, 1.0296rem + -0.1481vw, 0.9rem);font-weight: bold;">e Domenica 15 Febbraio 2026 <br>ore 20:45</small>
							<?php endif; ?>
							
							<?php if($data->ID == 371): ?>
							<br><small style="font-size: clamp(1rem, 1.0296rem + -0.1481vw, 0.9rem);font-weight: bold;">Il Musical andrà in scena al Teatro Astra di S.Apollonio (Via Largo della Vittoria, 4)</small>
							<?php endif; ?>
							
                          <span></span>
                        </h5>
                      </div>
                      <div class="info-box col-lg-9">
                        <a class="no-link" href="<?= $data->guid ?>"><h3 class="mb-1 txt-bluChiaro"><b><?= $data->post_title; ?></b></h3></a>
                        <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
                        <h4 class="mb-3"><?= $gruppo ?? 'nome gruppo' ?></h4>
                        <div class="btn-scheda text-end">
                          <a href="<?= $data->guid ?>"><span class=""><b>SCHEDA SPETTACOLO</b> <span class="dashicons dashicons-arrow-right-alt position-relative"></span></span></a>
                        </div>
                      </div>
                  </div>
                <?php endforeach; ?>
              </div>
          </div>
        </div>
        <!-- torna pagina gruppi -->
     	<a href="<?= get_home_url() ?>/gruppi" class="linkBottom">Torna ai Gruppi</a>
    </div>
</section>

<?php

get_footer();