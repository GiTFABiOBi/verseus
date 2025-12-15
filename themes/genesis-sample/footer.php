<?php

$links = wp_get_nav_menu_items('mainThememenu');
    $_link = '';
    $uploaddir = wp_get_upload_dir();
    if($links) {
      foreach ($links as $link) {
        $_link .= '<li class="nav-item">
          <a class="nav-link text-white p-0 pb-3 pb-lg-0" aria-current="page" href="'.$link->url.'">'.$link->title.'</a>
          </li>';
      }
    }
	$attribution = '';
	if(is_404()) {
		$attribution = '| <a href="http://www.freepik.com/"><small>vectors by freepik</small></a>';
	}
?>

<footer>
  <div class="menu-footer">
	  
	  <div class="d-flex flex-wrap">
        <div class="mf-cont col-md-4">
          <ul class="mb-0 ps-0">
            <h3 clasS="mb-2">Men&ugrave;</h3>
            <?= $_link ?>
            </ul>
        </div>
        <div class="mf-cont col-md-4">
          <ul class="mb-0 ps-0">
            <h3 clasS="mb-2">Links</h3>
            <div class="d-flex align-items-end mb-3">
                <img src="http://fabiobasile.altervista.org/versEus/wp-content/uploads/2024/10/logoComuneLume.png" width="30">
                <a class="ps-2 text-white" href="https://www.comune.lumezzane.bs.it/it/vivere/teatro-odeon-giacinto-prandelli?#article-general" target="_blank">Comune di Lumezzane</a>
            </div>
            <!--div class="d-flex align-items-end">
                <img src="http://fabiobasile.altervista.org/versEus/wp-content/uploads/2024/10/odeon.png" width="30">
                <a class="ps-2 text-white" href="https://www.teatro-odeon.it/">Teatro Odeon "Giacinto Prandelli"</a>
            </div-->
            </ul>
        </div>
     </div>

    <div class="mf-copy text-center pb-2 text-white">
      &copy; 2024 - <?= date('Y') ?> <br class="d-block d-md-none">
      <span class="d-none d-md-inline">|</span> Rassegna <em>Vers e Us</em> <br class="d-block d-md-none">
      <span class="d-none d-md-inline">|</span> <a href="https://www.iubenda.com/privacy-policy/25358691/legal" class="text-decoration-none">Privacy Policy</a> | <a href="https://www.iubenda.com/privacy-policy/25358691/cookie-policy" class="text-decoration-none">Cookie Policy</a><?= $attribution ?>
  	</div>
	  
	  <small class="d-block text-center pb-2 text-white" style="font-size:13px;line-height:1;"><span style="margin-left:1em;">Questo sito è protetto da Google reCAPTCHA v3, <a class="text-white" href="https://policies.google.com/privacy" rel="nofollow" target="_blank">Privacy Policy</a> e <a class="text-white" href="https://policies.google.com/terms" rel="nofollow" target="_blank">Terms of Service di Google.</a></span></small>
	  
 </div>
            
<?php wp_footer(); ?>

</footer>