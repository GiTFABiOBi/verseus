<?php

include get_theme_file_path('inc/helper-functions.php');

/**
 *
 * Template Name: Rassegna/Teatro Template
 *
 */

add_filter( 'body_class', 'veu_rassegna_body_class' );
function veu_rassegna_body_class( $classes ) {
	$classes[] = get_the_ID() == 76 ? 'rassegna' : 'teatro';
	return $classes;
}

get_header();

$breadPage = '';
if ( get_the_ID() == 76 ) {
$breadPage = 'la Rassegna';
?>
<section id="rassegna-section">
	<div class="container py-5">
      <div class="cont-h2 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2">
          <!--h2><span class="sp-bef">La Rassegna&nbsp;</span><br class="d-block d-sm-none"><span class="sp-bef">Vers e Ùs</span></h2-->
		  <h2><span class="sp"><b>La Rassegna Vers e Ùs</b></span></h2>
      </div>
        <!-- BLOCCO 1 -->
        <div class="block__1">
          <!--div class="block__title-mobile d-block d-md-none w-75 ms-auto fw-bold">La Storia</div-->
          <div class="d-md-flex justify-content-between">
            <div class="block__media w-75">
              <img decoding="async" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/storia.jpg" alt="Teatro Greco">
            </div>
            <div class="block__text ps-2 ps-md-4 pt-3 pt-md-0 w-75 ms-auto">
            	<!--div class="block__title-desk d-none d-md-block fw-bold">La Storia</div-->
                <p class="has-text-color">
                    L’arte non è solo quella maestosa, che si apprezza nell’opera dei grandi maestri. Essa è una vocazione diffusa che trova i propri canali espressivi attraverso i piccoli e grandi talenti che, da sempre, fioriscono nella nostra Comunità.<br><b>La rassegna Vers e Ùs</b> affonda le proprie radici in quello che, a partire dall'anno 1999, è stato e continua a essere un ambizioso progetto di riscoperta e valorizzazione di questa nobile vocazione. Con il titolo di Vers e Ùs furono banditi proprio in quell'anno i primi concorsi di poesia dialettale (lumezzanese e bresciana) promossi dall'Amministrazione comunale e, anche in ossequio alla grande risposta riservata all'iniziativa, l'idea dell'Assessorato alla Cultura fu subito quella di allargare questo contenitore di arte, tradizione e cultura anche al teatro e alla musica, inaugurando una rassegna di eventi che ponessero in risalto quella che è, a tutti gli effetti, una tipicità locale.
                </p>
            </div>
          </div>
        </div>
        <!-- BLOCCO 2 -->
        <div class="block__2">
          <!--div class="block__title-mobile d-block d-md-none w-75 me-auto fw-bold">Evoluzione e crescita</div-->
          <div class="d-md-flex justify-content-between">
          	<div class="block__text h-100">
            	<!--div class="block__title-desk d-none d-md-block fw-bold">Evoluzione e crescita</div-->
                <p class="has-text-color fs-5 fw-bold">
                    Moltissimi lumezzanesi provarono allora, con risultati apprezzabilissimi, a tradurre in versi, nel nostro dialetto le proprie emozioni. Ma altrettanti coltivavano in quel momento, e da tempo, la propria grande passione per la recitazione, il canto e la musica, portando avanti una tradizione che a Lumezzane è davvero antica quanto il Paese e anche di più. Basti pensare che le Bande di San Sebastiano e di Sant'Apollonio furono fondate ben prima della nascita del Comune unico e già fra la fine dell'Ottocento e l'inizio del Novecento ebbero i natali in Valgobbia il grande tenore Giacinto Prandelli e i compositori Pietro e Marsilio Codini, tre grandi eccellenze della lirica e della musica nazionali e internazionali. Le compagnie teatrali non tardarono a formarsi fra gli anni Sessanta e Settanta del secolo scorso (nacquero allora il Gruppo Artistico Lumezzanese, fondato da Cesare Zanetti e la Filodrammatica Dedalo), conoscendo poi una vera e propria epoca d'oro nel decennio 2010-2020, con 7 compagnie teatrali per anni contemporaneamente attive sul territorio. Considerevole poi, per qualità e densità, la proposta didattica e culturale che viene offerta, anche qui ormai da decenni, dalle scuole di musica e di danza del Paese (ALL’UNISONO, Quelli della Piazza, Coro Voci InCanto e Centro Danza Davoli formano giovani appassionati da almeno 30 anni). Tutto ciò a testimonianza di un contesto dove la teatralità del gesto e la musicalità dell’espressione sembrano essere caratteristiche vere e proprie delle persone.<br><br class="only-mobile">
					Che questa <b>Rassegna</b> di eventi dedicati alle realtà locali prendesse sempre più piede fino ad arrivare alle edizioni degli ultimi anni, con oltre 20 spettacoli in cartellone, è pertanto la conseguenza logica di consuetudini e inclinazioni tanto radicate e sentite nella popolazione da generare una varietà di gusti e sapori che possono soddisfare davvero tutti i palati, anche quelli più esigenti.<br>
L'augurio è ovviamente quello che tale ricchezza non debba mai andare perduta, ma anzi possa fare sempre più da collettore alla proverbiale voglia di fare dei lumezzanesi, con uno sguardo romantico alla storia che ci contraddistingue e uno slancio aperto e ambizioso al futuro e alla Città di domani.
                </p>
            </div>
            <!--div class="block__media w-75 ms-auto">
              <img decoding="async" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/evoluzione.jpg" alt="Primo piano di terreno secco e spaccato.">
            </div-->
          </div>
        </div>
        <!-- BLOCCO 3 -->
        <div class="block__3">
          <!--div class="block__title-desk fw-bold">La Rassegna oggi</div-->
          <p class="has-text-color">
            <em>“La bellezza salverà il mondo” scriveva Dostoevskij ne L’idiota, capolavoro della letteratura mondiale; e lo strumento attraverso cui l’essere umano si fa capace di produrre qualcosa di sorprendente e meraviglioso, qualcosa di bello per l’appunto, è l’arte. L’arte è comprensibile a tutti perché parla un linguaggio universale che genera ponti fra civiltà e generazioni. In questo senso ritengo non sia eccessivo pensare che solo attraverso la ricerca della bellezza, solo attraverso l’esercizio e la conoscenza dell’arte e della cultura la nostra Città possa imboccare un percorso virtuoso di crescita e ritornare a essere fortemente attrattiva anche per le giovani generazioni.</em>
			  <br>
			<span class="d-block text-end"><em>L'Assessore alla Cultura del Comune di Lumezzane<br>Lucio Facchinetti</em></span>
          </p>
          <div class="block__media">
            <img decoding="async" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/oggi.jpg" alt="Primo piano di terreno secco e spaccato.">
          </div>
        </div>
    </div>
</section>

<?php } elseif( get_the_ID() == 102 ) { $breadPage = 'il Teatro'; ?>

<section id="teatro-section">
	<div class="container py-5">
      <div class="cont-h2 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2">
      	<!--h2><span class="sp-bef">Il Teatro Odeon&nbsp;</span><br class="d-block d-sm-none"><span class="sp-bef">"Giacinto Prandelli"</span></h2-->
		  <h2><span class="sp"><b>Il Teatro Odeon "Giacinto Prandelli"</b></span></h2>
      </div>
        <!-- BLOCCO 1 -->
        <div class="block__1">
          <div class="block__title-mobile d-block d-md-none w-75 ms-auto fw-bold">Il Teatro ieri</div>
          <div class="d-md-flex justify-content-between">
            <div class="block__media col-md-4">
              <img decoding="async" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/odeon-ieri.jpg" alt="Teatro Odeon Ieri">
            </div>
            <div class="block__text ps-md-4 pt-3 pt-md-0 ms-auto col-md-8">
            	<div class="block__title-desk d-none d-md-block fw-bold">Il Teatro ieri</div>
                <p class="has-text-color">
                    Inaugurato il 6 giugno del 1998 dopo un intervento di recupero e valorizzazione della struttura precedentemente denominata Cinema Teatro Comunale Odeon, è il luogo della cultura più importante della Città di Lumezzane. Dal 1998 ai giorni nostri venticinque sono state le stagioni di prosa organizzate e innumerevoli gli eventi promossi sul palcoscenico del Teatro da numerosissime realtà professionistiche e amatoriali. Il pubblico del Teatro Odeon ha potuto applaudire davvero moltissimi degli astri più luminosi del panorama artistico nazionale e anche internazionale, a cominciare da Katia Ricciarelli che si esibì in occasione delle celebrazioni inaugurali, passando per Stefano Accorsi e Teresa Mannino, Silvio Orlando e Sergio Castellitto, Elio de Le Storie Tese e Alice, fino ad arrivare ad Alessio Boni, Luca Zingaretti e tanti, tanti altri.
                </p>
            </div>
          </div>
        </div>
        <!-- BLOCCO 2 -->
        <div class="block__2">
          <div class="block__title-mobile fw-bold">Il Teatro oggi</div>
          <div class="d-md-flex flex-wrap justify-content-between">
          	<div class="block__text pe-md-4 h-100 col-md-8">
            	<!--div class="block__title-desk d-none d-md-block fw-bold">Il Teatro oggi</div-->
                <p class="has-text-color">
                    Il Teatro Odeon è stato da pochi mesi dedicato a Giacinto Prandelli, indimenticato tenore lumezzanese di cui nel 2024 si sono ricordati i 110 anni dalla nascita. Ottanta anni fa, era il 1944, debuttò alla Scala apparendovi poi regolarmente per oltre un ventennio e calcando altri prestigiosi palcoscenici internazionali tra cui, nel 1951, il Metropolitan di New York. La nostra Città gli deve molto sia per il riconoscimento di una attenzione appassionata al “bel canto” di cui è custode illustrissimo, sia perché Giacinto Prandelli rappresenta due caratteri imprescindibili dell’identità valgobbina: il legame con la propria terra e, nello stesso tempo, lo sguardo aperto e ambizioso verso il mondo. Elementi questi che vogliono ispirare anche il resto della programmazione dell’Odeon in una linea che, ogni anno, aggiunge nuovi spunti di interesse. Un programma che di serata in serata ci consentirà di tornare a casa a volte con l’animo più lieve, ogni tanto con qualche dubbio in più, spesso con la sorpresa di un pensiero nuovo e persino con la gioia di aver trovato una chiave diversa per interpretare anche solo una piccola parte del nostro universo.<p>
			  </div>
			  <div class="block__media col-md-4 my-4 my-md-0 mb-lg-3">
              <img decoding="async" src="<?= WP_CONTENT_URL ?>/uploads/2024/10/odeon-oggi.jpg" alt="Teatro Odeon oggi">
            </div>
			  <div class="block__text h-100">
<p class="has-text-color">In questa ricerca di equilibrio si distribuiscono gli appuntamenti con un’attrice di grande carattere come <strong>Lucrezia Lante Della Rovere</strong> in un testo dalla divertita amarezza, <em>Non si fa così</em>; un interprete del talento di <strong>Mario Perrotta</strong> nel suo omaggio a Calvino, <em>Come una specie di vertigine</em>; due giovani registi, <strong>Leonardo</strong> Lidi per <em>Il giardino dei ciliegi</em> e <strong>Giovanni Ortoleva</strong> per <em>La signora delle camelie</em>, tra i pochi della loro generazione a saper trattare testi classici, teatrali o letterari che siano, scoprendo tracce di contemporaneità non banali; <strong>Ale e Franz</strong>, di casa all’Odeon, che chiuderanno l’anno accompagnati ne <em>Il nuovo spettacolo di Natale 2024</em> da una band di valentissimi musicisti. Il 2025 si aprirà con il ritorno di <strong>Antonio Latella</strong> in <em>Wonder Woman</em>, insieme una riflessione e un grido che coinvolge anche il senso di giustizia, di fronte a un caso di violenza verso una donna; del percorso virtuoso di una donna, bambina strana prima e stralunata adolescente poi, parla invece, in una sorta di confessione personale e artistica, <strong>Chiara Francini</strong> nell’autobiografico <em>Forte e Chiara</em>; della potenza che può generare l’amore in famiglia di fronte all’aspettativa dell’ignoto racconta invece il nuovo spettacolo del duo <strong>Mariano Dammacco-Serena Balivo</strong>; un ritorno atteso vent’anni è quello di <strong>Neri Marcorè</strong> che continua la sua ricerca, anche musicale, nel mondo dei più grandi cantautori italiani riportando in scena l’indimenticabile <em>La Buona Novella</em> di De Andrè; a chiudere due appuntamenti di rara intelligenza scenica come <em>Il fuoco era la cura e Graces</em> che, allargando gli orizzonti del teatro ai linguaggi della letteratura e della danza, trovano nuove possibilità di <em>traduzione</em>, proposti rispettivamente da <strong>Sotterraneo</strong> (che la scorsa stagione ci stupì con <em>Overload</em>) e da <strong>Silvia Gribaudi</strong>, “autrice del corpo”.<p>
			  </div>
			  <div class="block__text h-100">
<p class="has-text-color">A completare il progetto 24-25 sono la quarta edizione di <em>Schegge di Cinema e di Montagna</em> che rinnova la prestigiosa collaborazione con il <em>Trento Film Festival 365</em> e il <em>CAI di Lumezzane</em>; la sezione invernale di <em>Schegge di Cinema</em> che procede nell’approfondire il rapporto tra la settima arte e la letteratura; il rapporto con la <em>Cooperativa La nuvola nel sacco</em>, partner della promozione e della formazione, che qualifica la proposta di <em>Bimbi all’Odeon e Vers e Ùs</em>, che oltre a rendere merito alla grande vitalità culturale lumezzanese, allarga da qualche tempo l’ospitalità a soggetti di altri territori, in qualche modo legati alla nostra Città.</p>
            </div>
            
          </div>
        </div>
        <!-- MAPS -->
        <div class="block__3">
          <div class="block__title-desk fw-bold">Come arrivare in Teatro</div>
			<p class="alert-maps d-none">Se non visualizzi la mappa è perché non hai accettato i cookie "Esperienza".
				<br>
				<b><small>Torna nelle impostazioni dei cookies (icona verde in basso a destra) e fai click sul pulsante di fianco ad "Esperienza", salva e poi aggiorna la pagina per visualizzare la mappa.</small></b></p>
          <div class="block__maps">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2789.042838076834!2d10.259394376880312!3d45.64996147107758!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x478178eacea9283d%3A0xa6d7d27f6f675d85!2sTeatro%20Odeon%20%E2%80%9CGiacinto%20Prandelli%E2%80%9D!5e0!3m2!1sit!2sit!4v1729014874369!5m2!1sit!2sit" width="800" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
    </div>
</section>
<?php } ?>


<section id="shows-section" class="mb-5 pb-5">
	<div class="d-md-flex justify-content-between container">
		
		
		<?php if( count(my_getPosts($today, $endActualY, '3')) > 0 ): ?>
    	<!-- spettacoli <?= $actualY ?> -->
    	<div class="show-<?= $actualY ?> col-12 col-md-6 pe-0 pe-md-3">
          <h3 class="pb-2 mb-5">Appuntamenti <?= $actualY ?></h3>
          <?php
          //var_dump($actualShows);die;
          $actualShows = my_getPosts($today, $endActualY, '3');
          foreach ( $actualShows as $show ) :
              $sottotitolo = get_post_meta($show->ID, 'sottotitolo', true);
              $gruppo = get_post_meta($show->ID, 'nome_gruppo', true);
              $dataOra = get_post_meta($show->ID, 'dataOra_spettacolo', true);
              $attached_id = get_post_meta($show->ID, 'immagine_copertina', true);
              $dates = veu_get_date($dataOra);
              $image = '';
              $numb = array_rand(array('DEFAULT1','DEFAULT2','DEFAULT3','DEFAULT4'), 1);
              if( wp_get_attachment_image_src($attached_id) ) {
                  $image = wp_get_attachment_image_src($attached_id);
              } else {
                  $image = WP_CONTENT_URL.'/uploads/2024/08/DEFAULT'.($numb + 1).'.jpg';
              } ?>


              <div class="show-scheda d-lg-flex justify-content-between mb-5 pb-5" data-pid="<?= $show->ID; ?>">
                <div class="data-box position-relative col-lg-3">
                  <h5 class="mb-0">
                    <?= $dates["weekday"] .' '. $dates["day"] ?>&nbsp;<br class="d-none d-lg-block">
                    <?= $dates["month"]; ?>&nbsp;<br class="d-none d-lg-block">
                    ore&nbsp;<?= $dates["hours"].':'.$dates["minutes"]; ?>
                    <span></span>
                  </h5>
                </div>
                <div class="info-box col-lg-9">
                  <div class="info-sub-box">
                    <a href="<?= $show->guid ?>" style="text-decoration-color:var(--bluChiaro)"><h3 class="mb-1 txt-bluChiaro"><b><?= $show->post_title; ?></b></h3></a>
                    <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
                    <?php $id_gruppo = get_post_meta($show->ID, 'id_gruppo', true); ?>
                    <h4 class="mb-0"><a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid ?>"><?= $gruppo ?? 'nome gruppo' ?></a></h4>
                  </div>
                </div>
            </div>
          <?php endforeach; ?>
			
          <!-- link vedi tutti-->
          <a href="<?= get_home_url(); ?>/spettacoli/?y=<?= $actualY ?>" class="shows-all d-flex align-items-center justify-content-center">
			  <span>TUTTI GLI APPUNTAMENTI <b><?= $actualY ?></b></span>
			  &nbsp;
			  <span class="dashicons dashicons-arrow-right-alt"></span>
			</a>
        </div>
        <?php endif; ?>
		
		
		<?php if( count(my_getPosts($start_nextY, $end_nextY, '3')) > 0 ): ?>
        <!-- spettacoli <?= $nextY ?> -->
    	<div class="show-<?= $nextY ?> col-12 col-md-6 ps-0 ps-md-3">
          <h3 class="pb-2 mb-5">Appuntamenti <?= $nextY ?></h3>
          <?php
          //var_dump($actualShows);die;
          $nextShows = my_getPosts($start_nextY, $end_nextY, '3');
          foreach ( $nextShows as $show ) :
              $sottotitolo = get_post_meta($show->ID, 'sottotitolo', true);
              $gruppo = get_post_meta($show->ID, 'nome_gruppo', true);
              $_dataOra = get_post_meta($show->ID, 'dataOra_spettacolo', true);
              $_dates = veu_get_date($_dataOra); ?>


              <div class="show-scheda d-lg-flex justify-content-between mb-5 pb-5" data-pid="<?= $show->ID; ?>">
                <div class="data-box position-relative col-lg-3">
                  <h5 class="mb-0">
                    <?= $_dates["weekday"] .' '. $_dates["day"] ?>&nbsp;<br class="d-none d-lg-block">
                    <?= $_dates["month"]; ?>&nbsp;<br class="d-none d-lg-block">
                    ore&nbsp;<?= $_dates["hours"].':'.$_dates["minutes"]; ?>
                    <span></span>
                  </h5>
                </div>
                <div class="info-box col-lg-9">
                  <div class="info-sub-box">
                    <a href="<?= $show->guid ?>" style="text-decoration-color:var(--bluChiaro)"><h3 class="mb-1 txt-bluChiaro"><b><?= $show->post_title; ?></b></h3></a>
                    <p class="mb-2"><?= $sottotitolo ?? 'sottotitolo' ?></p>
                    <?php $id_gruppo = get_post_meta($show->ID, 'id_gruppo', true); ?>
                    <h4 class="mb-0"><a class="txt-bluScuro" href="<?= get_post($id_gruppo)->guid ?>"><?= $gruppo ?? 'nome gruppo' ?></a></h4>
                  </div>
                </div>
            </div>
          <?php endforeach; ?>
          <!-- link vedi tutti-->
          <a href="<?= get_home_url(); ?>/spettacoli/?y=<?= $nextY ?>" class="shows-all d-flex align-items-center justify-content-center">
			  <span>TUTTI GLI APPUNTAMENTI <b><?= $nextY ?></b></span>
			  &nbsp;
			  <span class="dashicons dashicons-arrow-right-alt"></span>
			</a>
        </div>
        <?php endif; ?>
        
    </div>
</section>

<?php if ( get_the_ID() == 76 ): //SOLO PAGINA la Rassegna

/*
* NB: CARICARE I FILES PDF DI LOCANDINA & PIEGHEVOLE NELLA CARTELLA /wp-content/uploads/seasons
*/
$oldSeasons = [
	'2005 - 2006',
	'2008 - 2009',
	'2009 - 2010',
	'2010 - 2011',
	'2011 - 2012',
	'2012 - 2013',
	'2013 - 2014',
	'2014 - 2015',
	'2015 - 2016',
	'2016 - 2017',
	'2017 - 2018',
	'2018 - 2019',
	'2019 - 2020',
	'2021 - 2022',
	'2022 - 2023',
	'2023 - 2024',
	'2024 - 2025'
];

?>
<section id="oldseason-section" class="mb-5 pb-5">
	<div class="container">
    	<div class="cont-h3 py-md-4 pb-3 pb-md-5 mb-5 mb-md-2">
           <h3><span>Stagioni passate</span></h3>
        </div>
		
		<div class="d-flex flex-wrap">
			<?php foreach($oldSeasons as $season): 
			
			$class = str_replace('-20', '-', str_replace(' ', '', $season));
			$pdf = str_replace(' ', '', $season);
			
			?>
				<div class="card-oldseason d-flex flex-column align-items-center col-6 col-lg-4 mb-5">
					<h4 class="_<?= $class ?> fw-bold">
						STAGIONE 
						<br class="d-block d-md-none">
						<?= $season ?>
					</h4>
					<div class="d-sm-flex flex-wrap justify-content-between">
						<div class="card-oldseason">
							<a class="_<?= $class ?> fw-bold d-flex" target="_blank" href="https://verseus.it/wp-content/uploads/seasons/locandina-Vers-e-Us-<?= $pdf ?>.pdf">
								<span>Locandina</span>
								<span class="d-none d-md-block">&nbsp;Vers e Us <?= $season ?></span>
							</a>
							<a class="_<?= $class ?> fw-bold d-flex" target="_blank" href="https://verseus.it/wp-content/uploads/seasons/pieghevole-Vers-e-Us-<?= $pdf ?>.pdf">
								<span>Pieghevole</span>
								<span class="d-none d-md-block">&nbsp;Vers e Us <?= $season ?></span>
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		
    </div>
</section>

<?php endif; 


get_footer();