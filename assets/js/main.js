/* ==========================================================
   Jouet&Vie · main.js
   ========================================================== */

/* Compteurs d'impact : les chiffres montent de 0 jusqu'à leur valeur
   quand la section apparaît à l'écran.
   - Le vrai chiffre est écrit dans la page (HTML) : sans JavaScript,
     ou pour un lecteur d'écran, il est lu normalement.
   - Si l'utilisatrice a demandé de réduire les animations, on ne fait rien. */
( function () {
	const nombres = document.querySelectorAll( '.eco-compteur__nombre' );
	const animationsReduites = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! nombres.length || animationsReduites || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const DUREE = 1500; // millisecondes

	function animer( element ) {
		const texte = element.textContent.trim();
		const correspondance = texte.match( /^(\d+)(.*)$/ ); // « 87 kg » → 87 et « kg »
		if ( ! correspondance ) {
			return;
		}
		const cible = parseInt( correspondance[ 1 ], 10 );
		const suite = correspondance[ 2 ];
		const debut = performance.now();

		element.setAttribute( 'aria-label', texte ); // le lecteur d'écran lit la valeur finale

		function etape( maintenant ) {
			const progression = Math.min( ( maintenant - debut ) / DUREE, 1 );
			const adouci = 1 - Math.pow( 1 - progression, 3 ); // ralentit à la fin
			element.textContent = Math.round( cible * adouci ) + suite;
			if ( progression < 1 ) {
				requestAnimationFrame( etape );
			}
		}
		requestAnimationFrame( etape );
	}

	const observateur = new IntersectionObserver( function ( entrees ) {
		entrees.forEach( function ( entree ) {
			if ( entree.isIntersecting ) {
				animer( entree.target );
				observateur.unobserve( entree.target ); // une seule fois
			}
		} );
	}, { threshold: 0.5 } );

	nombres.forEach( function ( nombre ) {
		observateur.observe( nombre );
	} );
} )();

/* Bandeau défilant : le texte saisi dans l'éditeur (mots séparés par « • »)
   est découpé en mots, avec un point orange entre chacun, puis répété
   jusqu'à couvrir deux fois la largeur de l'écran. Sinon, sur un grand
   écran, une zone vide apparaît à la fin de la boucle. Le nombre de
   répétitions reste pair pour que l'animation (décalage de 50 %) reboucle
   sans à-coup. Les copies sont masquées aux lecteurs d'écran. */
( function () {
	document.querySelectorAll( '.eco-defilement p' ).forEach( function ( texte ) {
		const mots = texte.textContent.split( '•' ).map( function ( m ) {
			return m.trim();
		} ).filter( Boolean );
		if ( ! mots.length ) {
			return;
		}
		// Les mots en double (si la phrase a été répétée dans l'éditeur) sont retirés
		const uniques = mots.filter( function ( mot, index ) {
			return mots.indexOf( mot ) === index;
		} );

		function serie( cachee ) {
			const span = document.createElement( 'span' );
			if ( cachee ) {
				span.setAttribute( 'aria-hidden', 'true' );
			}
			uniques.forEach( function ( mot ) {
				const m = document.createElement( 'span' );
				m.className = 'eco-defilement__mot';
				m.textContent = mot;
				const point = document.createElement( 'span' );
				point.className = 'eco-defilement__point';
				point.setAttribute( 'aria-hidden', 'true' );
				point.textContent = '•';
				span.append( m, point );
			} );
			return span;
		}

		texte.textContent = '';
		texte.append( serie( false ), serie( true ) );
		let repetitions = 2;
		while ( texte.scrollWidth < window.innerWidth * 2 && repetitions < 40 ) {
			texte.append( serie( true ), serie( true ) );
			repetitions += 2;
		}
	} );
} )();

/* Carrousel « Comment ça marche ? » : les colonnes qui contiennent les
   étapes (.eco-etape) deviennent un carrousel accessible, une étape à la
   fois, avec flèches et points. Pas de défilement automatique. */
( function () {
	document.querySelectorAll( '.wp-block-columns' ).forEach( function ( colonnes ) {
		if ( ! colonnes.querySelector( '.eco-etape' ) ) {
			return;
		}
		const etapes = Array.from( colonnes.children ).filter( function ( c ) {
			return c.classList.contains( 'wp-block-column' );
		} );
		if ( etapes.length < 2 ) {
			return;
		}

		const carrousel = document.createElement( 'div' );
		carrousel.className = 'eco-carrousel';
		carrousel.setAttribute( 'role', 'region' );
		carrousel.setAttribute( 'aria-roledescription', 'carrousel' );
		carrousel.setAttribute( 'aria-label', 'Les étapes' );
		colonnes.parentNode.insertBefore( carrousel, colonnes );
		carrousel.appendChild( colonnes );
		colonnes.classList.add( 'eco-carrousel__piste' );

		etapes.forEach( function ( etape, i ) {
			etape.setAttribute( 'role', 'group' );
			etape.setAttribute( 'aria-roledescription', 'diapositive' );
			etape.setAttribute( 'aria-label', ( i + 1 ) + ' sur ' + etapes.length );
		} );

		const commandes = document.createElement( 'div' );
		commandes.className = 'eco-carrousel__commandes';

		function fleche( texte, label ) {
			const b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'eco-carrousel__fleche';
			b.setAttribute( 'aria-label', label );
			b.textContent = texte;
			return b;
		}
		const precedent = fleche( '←', 'Étape précédente' );
		const suivant = fleche( '→', 'Étape suivante' );
		const points = document.createElement( 'div' );
		points.className = 'eco-carrousel__points';

		const boutonsPoints = etapes.map( function ( etape, i ) {
			const p = document.createElement( 'button' );
			p.type = 'button';
			p.className = 'eco-carrousel__point';
			p.setAttribute( 'aria-label', 'Aller à l’étape ' + ( i + 1 ) );
			p.addEventListener( 'click', function () {
				aller( i );
			} );
			points.appendChild( p );
			return p;
		} );

		commandes.append( precedent, points, suivant );
		carrousel.appendChild( commandes );

		let actuelle = 0;
		function aller( i ) {
			actuelle = Math.max( 0, Math.min( etapes.length - 1, i ) );
			colonnes.scrollTo( { left: actuelle * colonnes.clientWidth } );
			majEtat();
		}
		function majEtat() {
			boutonsPoints.forEach( function ( p, i ) {
				p.setAttribute( 'aria-current', i === actuelle ? 'true' : 'false' );
			} );
			precedent.disabled = actuelle === 0;
			suivant.disabled = actuelle === etapes.length - 1;
		}
		precedent.addEventListener( 'click', function () {
			aller( actuelle - 1 );
		} );
		suivant.addEventListener( 'click', function () {
			aller( actuelle + 1 );
		} );
		// Si on fait glisser au doigt, les points suivent
		colonnes.addEventListener( 'scroll', function () {
			const i = Math.round( colonnes.scrollLeft / colonnes.clientWidth );
			if ( i !== actuelle ) {
				actuelle = i;
				majEtat();
			}
		} );
		majEtat();
	} );
} )();
