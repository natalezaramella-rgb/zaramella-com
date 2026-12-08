(function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {

		/* ---------- WhatsApp: ricostruisce l'href reale dal valore offuscato ---------- */
		// Un bot che legge solo l'HTML statico vede href="#" e un attributo
		// data-wa in base64: il link vero esiste solo dopo che questo script
		// gira nel browser di un visitatore reale.
		document.querySelectorAll( '[data-wa]' ).forEach( function ( el ) {
			try {
				el.setAttribute( 'href', atob( el.getAttribute( 'data-wa' ) ) );
			} catch ( e ) { /* valore non decodificabile: il link resta inattivo */ }
		} );

		/* ---------- Reveal on scroll ---------- */
		var revealEls = document.querySelectorAll( '.reveal' );
		if ( 'IntersectionObserver' in window ) {
			var io = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			}, { threshold: 0.15 } );
			revealEls.forEach( function ( el ) { io.observe( el ); } );
		} else {
			revealEls.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
		}

		/* ---------- Overview workflow: reveal sequenziale sinistra→destra ---------- */
		var rail = document.getElementById( 'zs-overview-rail' );
		if ( rail && 'IntersectionObserver' in window ) {
			var railFill = document.getElementById( 'zs-rail-fill' );
			var railDot = document.getElementById( 'zs-rail-dot' );
			var railSteps = Array.prototype.slice.call( rail.querySelectorAll( '.overview-step' ) );

			// Durata totale dell'intera animazione (barra + pallino + testi), in ms.
			var RAIL_TOTAL_DURATION = 3000;
			var stepDuration = RAIL_TOTAL_DURATION / railSteps.length; // tempo fra uno step e il successivo, ed è anche la durata della transizione di ciascuno step: l'ultimo step parte a (n-1)*stepDuration e finisce esattamente a RAIL_TOTAL_DURATION.
			rail.style.setProperty( '--step-duration', ( stepDuration / 1000 ) + 's' );

			function positionRailAt( index ) {
				var railRect = rail.getBoundingClientRect();
				var targetX;

				if ( index === railSteps.length - 1 ) {
					// Ultimo step: il pallino/barra non si ferma al centro
					// dell'ultimo cerchio, ma prosegue fino alla fine reale
					// del filetto grigio (il suo bordo destro effettivo).
					var lineBg = rail.querySelector( '.rail-line-bg' );
					var lineBgRect = lineBg ? lineBg.getBoundingClientRect() : railRect;
					targetX = lineBgRect.right - railRect.left;
				} else {
					var circle = railSteps[ index ].querySelector( '.num-circle' );
					var circRect = circle.getBoundingClientRect();
					targetX = circRect.left + circRect.width / 2 - railRect.left;
				}

				if ( railFill ) { railFill.style.width = targetX + 'px'; }
				if ( railDot ) {
					railDot.style.left = targetX + 'px';
					railDot.style.opacity = '1';
				}
			}

			function playRailSequence() {
				railSteps.forEach( function ( step, i ) {
					setTimeout( function () {
						step.classList.add( 'is-active' );
						positionRailAt( i );
					}, i * stepDuration );
				} );
			}

			var railIo = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						playRailSequence();
						railIo.unobserve( entry.target );
					}
				} );
			}, { threshold: 0.4 } );
			railIo.observe( rail );
		} else if ( rail ) {
			// Fallback senza IntersectionObserver: mostra tutto subito
			rail.querySelectorAll( '.overview-step' ).forEach( function ( s ) { s.classList.add( 'is-active' ); } );
		}

		/* ---------- Timeline verticale: pallino che segue lo scroll, fasi accese in modo permanente ---------- */
		var timeline = document.getElementById( 'zs-timeline' );
		if ( timeline ) {
			var timelineFill = document.getElementById( 'zs-timeline-fill' );
			var timelineDot = document.getElementById( 'zs-timeline-dot' );
			var timelineItems = Array.prototype.slice.call( timeline.querySelectorAll( '.timeline-item' ) );

			// Punto di riferimento nel viewport in cui consideriamo che il pallino
			// "raggiunga" una fase (35% dall'alto dello schermo).
			var TRIGGER_FRACTION = 0.35;
			var ticking = false;

			function updateTimeline() {
				ticking = false;

				var timelineRect = timeline.getBoundingClientRect();
				var timelineHeight = timelineRect.height;
				if ( timelineHeight <= 0 ) { return; }

				// Posizione del "traguardo" nel viewport, convertita in coordinate
				// relative alla timeline (può uscire da 0..timelineHeight: va bene,
				// la clampiamo per la barra/pallino ma il confronto con i marker
				// resta corretto anche oltre i limiti).
				var triggerY = window.innerHeight * TRIGGER_FRACTION;
				var relY = triggerY - timelineRect.top;
				var clampedY = Math.max( 0, Math.min( timelineHeight, relY ) );

				// La sezione è "in gioco" quando il traguardo cade dentro la timeline
				// (con un piccolo margine), altrimenti pallino e barra restano nascosti.
				var inRange = ( timelineRect.top < triggerY ) && ( timelineRect.bottom > 0 );

				if ( timelineFill ) { timelineFill.style.height = clampedY + 'px'; }
				if ( timelineDot ) {
					timelineDot.style.top = clampedY + 'px';
					timelineDot.style.opacity = inRange ? '1' : '0';
				}

				// Accende ogni fase il cui marker è stato raggiunto o superato dal
				// pallino, e la spegne se il pallino torna indietro sopra di essa:
				// lo stato segue sempre la posizione attuale dello scroll, in
				// entrambe le direzioni.
				timelineItems.forEach( function ( item ) {
					var itemRect = item.getBoundingClientRect();
					var markerY = itemRect.top - timelineRect.top + 6; // 6px = offset del marker (::before) dall'inizio dell'item
					item.classList.toggle( 'is-active', relY >= markerY );
				} );
			}

			function requestTimelineUpdate() {
				if ( ! ticking ) {
					ticking = true;
					window.requestAnimationFrame( updateTimeline );
				}
			}

			window.addEventListener( 'scroll', requestTimelineUpdate, { passive: true } );
			window.addEventListener( 'resize', requestTimelineUpdate );
			updateTimeline();
		}

		/* ---------- Menu mobile ---------- */
		var toggle = document.getElementById( 'zs-menu-toggle' );
		var nav = document.getElementById( 'zs-main-nav' );
		if ( toggle && nav ) {
			toggle.addEventListener( 'click', function () {
				var open = nav.classList.toggle( 'is-open' );
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
			nav.querySelectorAll( 'a' ).forEach( function ( a ) {
				a.addEventListener( 'click', function () {
					nav.classList.remove( 'is-open' );
					toggle.setAttribute( 'aria-expanded', 'false' );
				} );
			} );
		}

		/* ---------- Barra mobile: evidenzia la sezione al centro dello schermo (08/12/2026 19:45) ---------- */
		var bar = document.getElementById( 'zs-mobile-bar' );
		if ( bar && 'IntersectionObserver' in window ) {
			var barLinks = {};
			bar.querySelectorAll( 'a[data-section]' ).forEach( function ( a ) {
				barLinks[ a.getAttribute( 'data-section' ) ] = a;
			} );
			var barIo = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					var link = barLinks[ entry.target.id ];
					if ( link ) {
						link.classList.toggle( 'is-active', entry.isIntersecting );
					}
				} );
			}, { rootMargin: '-45% 0px -45% 0px', threshold: 0 } );
			Object.keys( barLinks ).forEach( function ( id ) {
				var section = document.querySelector( 'section#' + id );
				if ( section ) {
					barIo.observe( section );
				}
			} );
		}

		/* ---------- Pannello AI: orario lavorativo, LIVE, percentuale, linee generate ---------- */

		// Lun-Ven, 8:30-17:30 (ora locale del visitatore): fuori da questa fascia
		// "lo sviluppatore è offline" e gli indicatori non si muovono.
		function isWorkingHours( date ) {
			var day = date.getDay(); // 0 = domenica, 6 = sabato
			if ( day === 0 || day === 6 ) { return false; }
			var minutes = date.getHours() * 60 + date.getMinutes();
			return minutes >= ( 8 * 60 + 30 ) && minutes < ( 17 * 60 + 30 );
		}

		// ---- Cursore LIVE: lampeggio irregolare (acceso, a volte spento) ----
		var blipEl = document.querySelector( '.ai-panel .live .blip' );
		if ( blipEl ) {
			( function blipCycle() {
				if ( ! isWorkingHours( new Date() ) ) {
					blipEl.style.opacity = '0.25'; // fermo e spento: fuori orario
					setTimeout( blipCycle, 60000 ); // ricontrolla ogni minuto se siamo entrati in orario
					return;
				}
				var isOn = Math.random() > 0.25; // per lo più acceso, ogni tanto spento
				blipEl.style.opacity = isOn ? '1' : '0.15';
				setTimeout( blipCycle, 300 + Math.random() * 900 ); // ritmo irregolare, non un metronomo
			} )();
		}

		// ---- Metrica 1: percentuale codice AI, si aggiorna ogni 3 minuti in orario lavorativo ----
		var percentEl = document.getElementById( 'zs-ai-percent' );
		if ( percentEl ) {
			var AI_PERCENT_MIN = 89;
			var AI_PERCENT_MAX = 97;
			var currentPercent = Math.round( AI_PERCENT_MIN + Math.random() * ( AI_PERCENT_MAX - AI_PERCENT_MIN ) );
			percentEl.textContent = currentPercent;

			function stepToPercent( target ) {
				var stepId = setInterval( function () {
					if ( currentPercent === target ) { clearInterval( stepId ); return; }
					currentPercent += ( target > currentPercent ) ? 1 : -1;
					percentEl.textContent = currentPercent;
				}, 90 );
			}

			setInterval( function () {
				if ( ! isWorkingHours( new Date() ) ) { return; } // fuori orario: nessun aggiornamento
				var next = Math.round( AI_PERCENT_MIN + Math.random() * ( AI_PERCENT_MAX - AI_PERCENT_MIN ) );
				stepToPercent( next );
			}, 3 * 60 * 1000 );
		}

		// ---- Metrica 2: linee generate quest'anno, calcolate sulle ore lavorative trascorse ----
		var counterEl = document.getElementById( 'zs-counter' );
		if ( counterEl ) {
			var YEAR_CAP_MIN = 1999000;
			var YEAR_CAP_MAX = 2100000;
			var STORAGE_KEY = 'zsYearCap';
			var currentYear = new Date().getFullYear();
			var yearCap = null;

			try {
				var stored = JSON.parse( window.localStorage.getItem( STORAGE_KEY ) || 'null' );
				if ( stored && stored.year === currentYear && stored.cap ) {
					yearCap = stored.cap;
				}
			} catch ( e ) { /* localStorage non disponibile: si procede senza persistenza */ }

			if ( ! yearCap ) {
				yearCap = Math.round( YEAR_CAP_MIN + Math.random() * ( YEAR_CAP_MAX - YEAR_CAP_MIN ) );
				try {
					window.localStorage.setItem( STORAGE_KEY, JSON.stringify( { year: currentYear, cap: yearCap } ) );
				} catch ( e ) { /* ignorato: il tetto verrà semplicemente riscelto al prossimo refresh */ }
			}

			var WORK_START_MIN = 8 * 60 + 30;
			var WORK_END_MIN = 17 * 60 + 30;
			var WORK_HOURS_PER_DAY = ( WORK_END_MIN - WORK_START_MIN ) / 60; // 9

			// Conta i giorni feriali (Lun-Ven) fra due date, escludendo l'estremo finale.
			function countWeekdays( fromMidnight, toMidnightExclusive ) {
				var count = 0;
				var d = new Date( fromMidnight );
				while ( d < toMidnightExclusive ) {
					var day = d.getDay();
					if ( day !== 0 && day !== 6 ) { count++; }
					d.setDate( d.getDate() + 1 );
				}
				return count;
			}

			// Ore lavorative trascorse dal 1° gennaio ad ora: giorni feriali interi
			// già passati per intero, più la quota di oggi (0 se weekend, piena
			// giornata se dopo le 17:30, proporzionale se dentro l'orario).
			function elapsedWorkingHours( now ) {
				var yearStart = new Date( now.getFullYear(), 0, 1 );
				var todayMidnight = new Date( now.getFullYear(), now.getMonth(), now.getDate() );
				var hours = countWeekdays( yearStart, todayMidnight ) * WORK_HOURS_PER_DAY;

				var day = now.getDay();
				if ( day !== 0 && day !== 6 ) {
					var minutesNow = now.getHours() * 60 + now.getMinutes();
					var clamped = Math.max( WORK_START_MIN, Math.min( WORK_END_MIN, minutesNow ) );
					hours += Math.max( 0, ( clamped - WORK_START_MIN ) / 60 );
				}
				return hours;
			}

			function totalWorkingHoursInYear( now ) {
				var yearStart = new Date( now.getFullYear(), 0, 1 );
				var yearEnd = new Date( now.getFullYear() + 1, 0, 1 );
				return countWeekdays( yearStart, yearEnd ) * WORK_HOURS_PER_DAY;
			}

			function computeTarget() {
				var now = new Date();
				var fraction = elapsedWorkingHours( now ) / totalWorkingHoursInYear( now );
				fraction = Math.max( 0, Math.min( 1, fraction ) );
				return Math.round( fraction * yearCap );
			}

			var lastDisplayed = 0;
			function animateCounterTo( target ) {
				var start = lastDisplayed;
				var diff = target - start;
				if ( diff <= 0 ) {
					counterEl.textContent = target.toLocaleString( 'it-IT' );
					lastDisplayed = target;
					return;
				}
				var duration = 900;
				var stepTime = 20;
				var steps = Math.max( 1, Math.round( duration / stepTime ) );
				var count = 0;
				var countId = setInterval( function () {
					count++;
					var val = Math.min( target, Math.round( start + ( diff * count / steps ) ) );
					counterEl.textContent = val.toLocaleString( 'it-IT' );
					lastDisplayed = val;
					if ( val >= target ) { clearInterval( countId ); }
				}, stepTime );
			}

			// Primo caricamento: conteggio animato da 0 al valore attuale.
			animateCounterTo( computeTarget() );

			// Ricalcolo ogni 30 secondi: il valore aumenta solo se, nel frattempo,
			// sono trascorsi minuti lavorativi (quindi resta fermo fuori orario e
			// nei weekend, senza bisogno di un controllo esplicito qui).
			setInterval( function () {
				animateCounterTo( computeTarget() );
			}, 30000 );
		}

		/* ---------- Orologio + uptime nel footer ---------- */
		var clockEl = document.getElementById( 'zs-clock' );
		var uptimeEl = document.getElementById( 'zs-uptime' );
		var startTime = Date.now();
		function tick() {
			var now = new Date();
			if ( clockEl ) {
				clockEl.textContent = now.toLocaleTimeString( 'it-IT' );
			}
			if ( uptimeEl ) {
				var secs = Math.floor( ( Date.now() - startTime ) / 1000 );
				uptimeEl.textContent = secs + 's';
			}
		}
		tick();
		setInterval( tick, 1000 );

		/* ---------- Form di contatto via AJAX ---------- */
		var form = document.getElementById( 'zs-contact-form' );
		if ( form && window.ZS_DATA ) {
			var btn = document.getElementById( 'zs-submit-btn' );
			var msg = document.getElementById( 'zs-form-msg' );

			// Trappola temporale anti-bot: timestamp del momento in cui la
			// pagina è stata caricata nel browser (verificato server-side).
			var formTsEl = document.getElementById( 'zs-form-ts' );
			if ( formTsEl ) {
				formTsEl.value = Math.floor( Date.now() / 1000 );
			}

			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
				msg.className = 'form-msg';
				msg.textContent = '';
				btn.disabled = true;
				var originalText = btn.textContent;
				btn.textContent = 'Invio in corso...';

				var data = new FormData( form );
				data.append( 'action', 'zs_contact_form' );
				data.append( 'nonce', ZS_DATA.nonce );

				fetch( ZS_DATA.ajax_url, { method: 'POST', body: data, credentials: 'same-origin' } )
					.then( function ( r ) { return r.json(); } )
					.then( function ( res ) {
						if ( res.success ) {
							msg.classList.add( 'ok' );
							msg.textContent = res.data.message;
							form.reset();
						} else {
							msg.classList.add( 'err' );
							msg.textContent = res.data && res.data.message ? res.data.message : 'Errore nell\'invio.';
						}
					} )
					.catch( function () {
						msg.classList.add( 'err' );
						msg.textContent = 'Errore di connessione. Riprova più tardi.';
					} )
					.finally( function () {
						btn.disabled = false;
						btn.textContent = originalText;
					} );
			} );
		}

	} );
})();


/* ============================================================
   WMS-Android — spotlight: illumina il capitolo al centro
   ============================================================ */
(function () {
	var feats = document.querySelectorAll('.wms-feat');
	if ( ! feats.length ) { return; }

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if ( ! ('IntersectionObserver' in window) || reduce ) { return; }

	document.documentElement.classList.add('wms-lit-ready');

	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			entry.target.classList.toggle( 'is-lit', entry.isIntersecting );
		} );
	}, { rootMargin: '-42% 0px -42% 0px', threshold: 0 } );

	Array.prototype.forEach.call( feats, function ( el ) { io.observe( el ); } );
})();


/* ============================================================
   Pagine prodotto (.zp) — comparsa allo scorrimento
   Aggiunto l'08/12/2026 23:05 (v1.4.0): e' lo stesso script che le
   pagine prodotto pubblicate fino alla 1.3.3 hanno al proprio interno.
   Stili in style.css (.zp-js .zp-rv).
   ============================================================ */
(function () {
	var roots = document.querySelectorAll('.zp');
	if ( ! roots.length || ! ('IntersectionObserver' in window) ) { return; }

	Array.prototype.forEach.call( roots, function ( el ) { el.classList.add('zp-js'); } );

	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add('is-in');
				io.unobserve( entry.target );
			}
		} );
	}, { threshold: 0.12 } );

	Array.prototype.forEach.call( document.querySelectorAll('.zp-rv'), function ( el ) { io.observe( el ); } );
})();
