<?php

include get_theme_file_path('inc/helper-functions.php');

get_header();


?>

<section id="gruppi-section">
  <div class="container py-5">
      <div class="cont-h2 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2 d-md-flex justify-content-between">
		  <h2><span class="sp"><b>I Gruppi della Rassegna</b></span></h2>
		  <div class="position-relative">
			  <input type="text" name="search_gruppi" class="form-control align-self-end" placeholder="Cerca un gruppo...">
			  <span class="dashicons dashicons-filter position-absolute z-1"></span>
		  </div>
      </div>
      
      <div class="cont-gruppi d-flex flex-wrap">
          <?php
 
                
        foreach ( getGruppiCPT() as $group ) :
		  
          $logoSrc = veu_getLogoGruppo($group->ID);

          $gruppo = get_post_meta($group->ID, 'nome_gruppo', true);
          
          $bio = $group->post_content;
          $guid = $group->guid;
                

           ?>
            <!--div class="cont-gruppo col-6 col-lg-4 position-relative py-4 px-2 mb-5 mb-md-0" data-pid=""-->
            <div class="cont-gruppo col-6 col-lg-4 position-relative p-4 p-md-5 mb-5" data-pid="<?= $group->ID; ?>">
              <div class="cont-gruppi-img d-flex align-items-end pe-2 py-2">
				  <a href="<?= $group->guid ?>"><img src="<?= $logoSrc ?>" alt="<?= !str_contains($altLogo, '?') ? $altLogo : '' ?>"></a>
              </div>
              <div class="cont-nome_bio mb-2">
                <h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><b><?= $group->post_title; ?></b></h3>
                <div class="cont-sinossi align-self-start mb-md-3 fw-bold d-none d-sm-block">
                  <?= truncate($group->post_content, 125) ?>
                </div>
              </div>
				
              <div class="btn-scheda col-12">
				  <a href="<?= $group->guid ?>" class="d-flex justify-content-sm-end">
					  <span class="d-flex justify-content-between align-items-center">
						  <b class="f-ss">SCHEDA GRUPPO</b> 
						  <span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>
					  </span>
				  </a>
              </div>
				
            </div>

          <?php
            endforeach;
          ?>
       </div>

  </div>
  
</section>

<?php

get_footer();