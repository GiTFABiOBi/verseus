jQuery(document).ready(function($) {

	var ajaxurl = my_script_vars.url;
	// Input search
	$("#searchModal .my-search-icon").on("click", function(e) {
		if($("#searchModal input").val() != '') {
			e.preventDefault();
			$(".results-search").html('');
			let _input = $(this).siblings("[name=s]");
			let chars = _input.val();
			console.log("client: "+chars);
			$.ajax({
				url: ajaxurl,
				type: 'post',
				data: {
					_ajax_nonce: my_script_vars.nonce_s,
					action: 's_shows',
					s_val: chars,
				},
				success: function(res) {
					var my_Obj = JSON.parse(res),
						_html = '<div class="d-inline-block">';
					console.log(my_Obj);
					if(my_Obj.success) {
						$.each(my_Obj.data, function(key,val){
							_html += '<div class= mb-1"><a href="'+val.link+'"><span class="fs-search-box">'+val.post_title+'</a> '+val.sottotitolo+'</span><br>'+
								'<span class="text-white fs-search-box">'+val.nome_gruppo+'</span><br>'+
								'<small class="text-white"><span class="dataOra-search">'+val.data_spettacolo+' ore '+val.ora_spettacolo+'</span> - <i>info</i>: '+val.info_extra+'</small></div><br>';
						});
						_html += '</div>';
						$(".results-search").html(_html);
					} else {
						$(".results-search").html("Nessun risultato con la ricerca...");
					}
				} 
			});
		} else {
			$(".results-search").html('');
			alert("Inserisci un valore di ricerca nel campo!");
		}
	});
  
	
	// Input search GRUPPI: filtra ricerca con il valore inserito nell'input
	$("#gruppi-section [name=search_gruppi]").on("keyup", function(e) {
		let _this = $(this),
			input = _this.val(),
			_html = '';
		
		if(input != '') {
			e.preventDefault();
			
			$.ajax({
				url: ajaxurl,
				type: 'post',
				data: {
					_ajax_nonce: my_script_vars.s_gruppi,
					action: 's_gruppi',
					s_val: input,
				},
				success: function(res) {
					var my_Obj = JSON.parse(res);
					//console.log(my_Obj);
					if(my_Obj.success) {
						$.each(my_Obj.data, function(key,val) {
							_html += '<div class="cont-gruppo col-6 col-lg-4 position-relative py-4 px-2 mb-5 mb-md-0" data-pid="'+val.id+'">'+
								'<div class="cont-gruppi-img d-flex align-items-end pe-2 py-2">'+

								'<a href="/'+val.link+'"><img src="'+val.logo+'" alt=""></a>'+
								'</div>'+
								'<div class="cont-nome_bio">'+
								'<h3 class="mt-0 mt-md-2 mb-1 txt-bluChiaro"><b>'+val.titolo+'</b></h3>'+
								'<div class="cont-sinossi align-self-start mb-md-3 fw-bold d-none d-sm-block">';
							
									if (val.contenuto.length > 125) {
										_html += val.contenuto.slice(0, 125) + '...';
									}
									
								_html += '</div>'+
								'</div>'+	
								'<div class="btn-scheda col-12">'+
									'<a href="'+val.link+'" class="d-flex justify-content-sm-end">'+
										'<span class="d-flex justify-content-between align-items-center">'+
											'<b class="f-ss">SCHEDA GRUPPO</b>'+
											'<span class="dashicons dashicons-arrow-right-alt position-relative ms-2"></span>'+
										'</span>'+
									'</a>'+
								'</div>'+
								'</div>';
						});
						
						$("#gruppi-section .cont-gruppi").html(_html);
					} else {
						$(".results-search").html("Nessun risultato con la ricerca...");
					}
				}
			});
			
		}
	});
	
	
	// Attiva tasto enter per invio input search
	$('input[name=s]').on('keydown',function(e) {
		if(e.which == '13'){
			$(this).siblings(".my-search-icon").trigger("click");
		} 
	});
	
	// Ripulisce input e risultati ricerca quando si chiude la modale
	var myModalEl = document.getElementById('searchModal');
	myModalEl.addEventListener('hidden.bs.modal', function (event) {
		$("[name=s]").val('');
		$(".results-search").html('');
	})
	
	//hamburger
	$(".hamburger").on("click", function() {
		$(this).toggleClass("is-active")
		$(".my-nav-mobile").toggleClass("is-visible");

		let hbH = $(".header-before").height();
		let shH = $(".site-header").height();
		console.log(hbH, shH);
		if($(".my-header .my-nav-mobile").hasClass("is-visible")){
			$(".my-header .my-nav-mobile").css("top", shH);
		} else {
			$(".my-header .my-nav-mobile").css("top", "-800px");
		}
	});

	
	
  	// classe "active" voci Menù
	
		///recupera gli anni(int) stagione in corso
		var currentY,
			nextY;
		$.ajax({
			url: ajaxurl,
			type: 'get',
			async: false,
			data: {
				_ajax_nonce: my_script_vars.nonce_get_season,
				action: 'get_season',
			},
			success: function(res) {
				var my_Obj = JSON.parse(res);
				console.log(my_Obj);
				currentY = my_Obj.currentYear;
				nextY = my_Obj.nextYear;
			} 
		});
	
	//console.log(currentY, nextY);
	
  	let _pathname = window.location.pathname;
  	var urlParams = new URLSearchParams(window.location.search),
  	pathShows =  _pathname.match(new RegExp('.+')),
	arrPS = pathShows[0].split("/"),
	pathGroups =  _pathname.match(new RegExp('.+')),
	arrPG = pathGroups[0].split("/");

	switch (_pathname) {
		case '/':
			$(".menu-desktop ul li:nth-child(1) a, .menu-mobile li:nth-child(1) a").addClass("active");
			break;
		case '/teatro-odeon/':
			$(".menu-desktop ul li:nth-child(2) a, .menu-mobile li:nth-child(2) a").addClass("active");
			break;
		case '/la-rassegna/':
			$(".menu-desktop ul li:nth-child(3) a, .menu-mobile li:nth-child(3) a").addClass("active");
			break;
		case '/gruppi/':
		case '/gruppi/'+arrPG[2]+'/':
			$(".menu-desktop ul li:nth-child(4) a, .menu-mobile li:nth-child(4) a").addClass("active");
			break;
		case '/spettacoli/':
		case '/spettacoli/'+arrPS[2]+'/':
			let _works = $(".linkBottom").prop("href");
			let firstArr, _y;
			if(typeof _works !== 'undefined') {
				firstArr = _works.split("?");
				_y = firstArr[1].split("=");
			}
			
			//INIZIO STAGIONE
			if(urlParams.get('y') == currentY || ( typeof _y !== 'undefined' && _y[1] == currentY) ) {
				$(".menu-desktop ul li:nth-child(5) a, .menu-mobile li:nth-child(5) a").addClass("active");
				/*if(_arr[3] != '') {
			  $(".menu-desktop ul li:nth-child(5) a, .menu-mobile li:nth-child(5) a").addClass("active");
			}*/
			}
			//ANNO SUCCESSIVO STAGIONE
			if(urlParams.get('y') == nextY || ( typeof _y !== 'undefined' && _y[1] == nextY) ) {
				$(".menu-desktop ul li:nth-child(6) a, .menu-mobile li:nth-child(6) a").addClass("active");
				/*if(_arr[3] != '') {
			  $(".menu-desktop ul li:nth-child(6) a, .menu-mobile li:nth-child(6) a").addClass("active");
			}*/
			}
			break;
	}
	
	
    // Toggles testo nella pagina singola gruppo (pulsante leggi+ & leggi-)
    var origTxt = $("#singleGruppo-section .block__title-desk").siblings("p"),//testo originale
    _txt = $("#singleGruppo-section .block__title-desk").siblings("p").text(),
    _text = origTxt.text().substring(0, 501).split(" ").slice(0, -1).join(" ") + "...";//testo ridotto
	
    if(origTxt.text().length > 300) {
      var link = '&nbsp;<a class="btn-readMore fw-bold txt-bluScuro d-inline" style="cursor:pointer;">[leggi tutto]</a>';
      origTxt.text(_text);
      $("#singleGruppo-section .block__title-desk").siblings("p").after(link);
    }
	//
    $(".btn-readMore").on("click", function() {
    	if( $(this).hasClass("btn-readLess") ) {
            origTxt.text(_text);
            $(this).text("[leggi tutto]").removeClass("btn-readLess");
        } else {
        	origTxt.text(_txt);
            $(this).text("[riduci]").addClass("btn-readLess");
        }
    });
	
	
	//gestisce msg alert mappa google
	function getCookie(name) {
		var dc = document.cookie;
		var prefix = name + "=";
		var begin = dc.indexOf("; " + prefix);
		if (begin == -1) {
			begin = dc.indexOf(prefix);
			if (begin != 0) return null;
		}
		else
		{
			begin += 2;
			var end = document.cookie.indexOf(";", begin);
			if (end == -1) {
			end = dc.length;
			}
		}
		// because unescape has been deprecated, replaced with decodeURI
		//return unescape(dc.substring(begin + prefix.length, end));
		return decodeURI(dc.substring(begin + prefix.length, end));
	} 
	
	var myCookie = getCookie('_iub_cs-s3809207');
	var resC = document.cookie.split('; ').reduce((prev, myCookie) => {
		const [name, ...value] = myCookie.split('=');
		prev[name] = value.join('=');
		return prev;
	}, {});
	
	
	
	if(resC["_iub_cs-s3809207"] !== null) {
		var _falsy = resC["_iub_cs-s3809207"].indexOf('false');
		if (_falsy == 136) {
			$(".alert-maps").removeClass("d-none");
		}
		else {
			$(".alert-maps").addClass("d-none");
		}
	}
	

	



    var wW = $(window).width();
    /*if(wW > 768) {
        if( $(".subcont-nd-text p").text().trim().length > 97 &&  $(".subcont-nd-text h4").text().trim().length > 50) {
            $(".subcont-nd-text").css({
              "min-height": "120px",
              "height": "180px",
            });

        } else if( $(".subcont-nd-text p").text().trim().length > 47 ) {
			$(".subcont-nd-text").css({
              "min-height": "120px",
              "height": "140px",
            });
        } else if( $(".subcont-nd-text h4").text().trim().length > 50 ) {
			$(".subcont-nd-text").css({
              "min-height": "120px",
              "height": "120px",
            });
        }
    }*/
    
    
 });