<?php
include get_theme_file_path('inc/helper-functions.php');

get_header();
?>
<div class="position-relative">
<section id="page404-section" class="container mb-custom d-flex justify-content-center align-items-center">
	<img class="riflettore position-absolute" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/riflettore.png" width="200">
	<div class="text-center">
		<img class="maschera" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/maschera.png" width="250">
		<p class="display-1 txt-bluChiaro mt-3">404</p>
		<p class="display-1 txt-bluChiaro">Not Found!</p>
		<a class="txt-bluScuro" href="/">Torna alla Home</a>
	</div>
</section>
</div>
<?php
get_footer();