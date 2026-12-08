<?php
/**
 * Zaramella Core — pagina /vcard (biglietto da visita digitale).
 * Pagina autonoma, non indicizzata, generata dal plugin quando viene chiesto
 * /vcard: non e' una pagina di WordPress. I dati stanno in Impostazioni >
 * Zaramella (prima erano scritti nel codice del tema).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function zc_vcard_data() {
	$tel = zc_opt( 'vc_tel' );
	return array(
		'first'          => zc_opt( 'vc_first' ),
		'last'           => zc_opt( 'vc_last' ),
		'title'          => zc_opt( 'vc_title' ),
		'org'            => zc_opt( 'company_name' ),
		'tel'            => $tel,
		'tel_label'      => '' !== zc_opt( 'vc_tel_label' ) ? zc_opt( 'vc_tel_label' ) : $tel,
		'email'          => zc_opt( 'company_email' ),
		'email_personal' => zc_opt( 'vc_email2' ),
		'vat'            => zc_opt( 'company_vat' ),
		'street'         => zc_opt( 'vc_street' ),
		'zip'            => zc_opt( 'vc_zip' ),
		'city'           => zc_opt( 'vc_city' ),
		'prov'           => zc_opt( 'vc_prov' ),
		'country'        => zc_opt( 'vc_country' ),
		'web'            => '' !== zc_opt( 'vc_web' ) ? zc_opt( 'vc_web' ) : home_url( '/' ),
		'web_label'      => '' !== zc_opt( 'vc_web_label' ) ? zc_opt( 'vc_web_label' ) : (string) wp_parse_url( home_url(), PHP_URL_HOST ),
		'linkedin'       => zc_opt( 'vc_linkedin' ),
		'linkedin_label' => zc_opt( 'vc_linkedin_label' ),
		'qr'             => zc_opt( 'vc_qr' ),
	);
}

/* Chiave del link di download: il link al file .vcf viene composto dal
 * browser al momento del clic, cosi' non resta scritto nell'HTML. */
function zc_vcard_key() {
	return substr( wp_hash( 'zc-vcard-download' ), 0, 12 );
}

/* Logo in giallo su fondo scuro (l'originale e' nero su trasparente):
 * serve come foto del contatto e come anteprima del link condiviso. */
function zc_vcard_photo_jpeg() {
	$cached = get_transient( 'zc_vcard_photo_v1' );
	if ( is_string( $cached ) && '' !== $cached ) {
		$bin = base64_decode( $cached );
		if ( $bin ) {
			return $bin;
		}
	}
	if ( ! function_exists( 'imagecreatefrompng' ) || ! function_exists( 'imagecreatetruecolor' ) ) {
		return '';
	}
	$file = get_attached_file( (int) get_option( 'site_icon' ) );
	if ( ! $file || ! is_readable( $file ) ) {
		return '';
	}
	$src = @imagecreatefrompng( $file );
	if ( ! $src ) {
		return '';
	}
	if ( function_exists( 'imagepalettetotruecolor' ) && ! imageistruecolor( $src ) ) {
		imagepalettetotruecolor( $src );
	}
	imagealphablending( $src, false );
	imagesavealpha( $src, true );
	imagefilter( $src, IMG_FILTER_COLORIZE, 255, 213, 0 );

	$size = 480;
	$pad  = 104;
	$dst  = imagecreatetruecolor( $size, $size );
	imagefill( $dst, 0, 0, imagecolorallocate( $dst, 10, 12, 16 ) );
	imagealphablending( $dst, true );
	imagecopyresampled( $dst, $src, $pad, $pad, 0, 0, $size - 2 * $pad, $size - 2 * $pad, imagesx( $src ), imagesy( $src ) );

	ob_start();
	imagejpeg( $dst, null, 88 );
	$jpeg = (string) ob_get_clean();
	imagedestroy( $src );
	imagedestroy( $dst );
	if ( '' !== $jpeg ) {
		set_transient( 'zc_vcard_photo_v1', base64_encode( $jpeg ), MONTH_IN_SECONDS );
	}
	return $jpeg;
}

function zc_vcard_escape( $value ) {
	return str_replace( array( '\\', ';', ',', "\n" ), array( '\\\\', '\;', '\,', '\n' ), (string) $value );
}

function zc_vcard_build() {
	$d     = zc_vcard_data();
	$lines = array(
		'BEGIN:VCARD',
		'VERSION:3.0',
		'PRODID:-//Zaramella Consulting//vCard//IT',
		'N:' . zc_vcard_escape( $d['last'] ) . ';' . zc_vcard_escape( $d['first'] ) . ';;;',
		'FN:' . zc_vcard_escape( $d['first'] . ' ' . $d['last'] ),
		'ORG:' . zc_vcard_escape( $d['org'] ),
		'TITLE:' . zc_vcard_escape( $d['title'] ),
		'TEL;TYPE=CELL,VOICE,PREF:' . $d['tel'],
		'EMAIL;TYPE=INTERNET,WORK,PREF:' . $d['email'],
		'EMAIL;TYPE=INTERNET,HOME:' . $d['email_personal'],
		'ADR;TYPE=WORK:;;' . zc_vcard_escape( $d['street'] ) . ';' . zc_vcard_escape( $d['city'] ) . ';' . zc_vcard_escape( $d['prov'] ) . ';' . zc_vcard_escape( $d['zip'] ) . ';' . zc_vcard_escape( $d['country'] ),
		'URL;TYPE=WORK:' . $d['web'],
		'item1.URL:' . $d['linkedin'],
		'item1.X-ABLabel:LinkedIn',
		'NOTE:' . zc_vcard_escape( 'P.IVA ' . $d['vat'] ),
	);
	$jpeg = zc_vcard_photo_jpeg();
	if ( '' !== $jpeg ) {
		// Riga lunga: va spezzata a 75 caratteri come da specifica vCard.
		$lines[] = rtrim( chunk_split( 'PHOTO;ENCODING=b;TYPE=JPEG:' . base64_encode( $jpeg ), 75, "\r\n " ), "\r\n " );
	}
	$lines[] = 'REV:' . gmdate( 'Ymd\THis\Z' );
	$lines[] = 'END:VCARD';
	return implode( "\r\n", $lines ) . "\r\n";
}

function zc_vcard_route( $wp ) {
	if ( zc_legacy_theme_active() || '1' !== zc_opt( 'vc_enabled' ) ) {
		return; // col vecchio tema la pagina la genera lui; spenta: nessuna pagina.
	}
	if ( ! is_object( $wp ) || ! isset( $wp->request ) || 'vcard' !== strtolower( trim( (string) $wp->request, '/' ) ) ) {
		return;
	}
	status_header( 200 );
	header( 'X-Robots-Tag: noindex, nofollow, noarchive' );

	if ( isset( $_GET['dl'] ) ) {
		if ( ! hash_equals( zc_vcard_key(), (string) wp_unslash( $_GET['dl'] ) ) ) {
			wp_safe_redirect( home_url( '/vcard/' ) );
			exit;
		}
		$d    = zc_vcard_data();
		$vcf  = zc_vcard_build();
		$ua   = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
		// iPhone e iPad aprono subito la scheda contatto se il file non e' "allegato".
		$mode = preg_match( '/iPhone|iPad|iPod/i', $ua ) ? 'inline' : 'attachment';
		header( 'Content-Type: text/vcard; charset=utf-8' );
		header( 'Content-Disposition: ' . $mode . '; filename="' . sanitize_title( $d['first'] . ' ' . $d['last'] ) . '.vcf"' );
		header( 'Cache-Control: no-store' );
		header( 'Content-Length: ' . strlen( $vcf ) );
		echo $vcf; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	if ( isset( $_GET['img'] ) ) {
		$jpeg = zc_vcard_photo_jpeg();
		if ( '' === $jpeg ) {
			wp_safe_redirect( get_site_icon_url( 512 ) );
			exit;
		}
		header( 'Content-Type: image/jpeg' );
		header( 'Cache-Control: public, max-age=604800' );
		header( 'Content-Length: ' . strlen( $jpeg ) );
		echo $jpeg; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
	zc_vcard_render_page();
	exit;
}
add_action( 'parse_request', 'zc_vcard_route', 1 );

function zc_vcard_render_page() {
	$d       = zc_vcard_data();
	$name    = $d['first'] . ' ' . $d['last'];
	$address = $d['street'] . ', ' . $d['zip'] . ' ' . $d['city'] . ' ' . $d['prov'];
	$maps    = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
	$logo    = get_site_icon_url( 512 );
	// Telefono ed email non sono scritti in chiaro nell'HTML (anti-harvesting).
	$payload = base64_encode(
		wp_json_encode(
			array(
				't'  => $d['tel'],
				'tl' => $d['tel_label'],
				'e1' => $d['email'],
				'e2' => $d['email_personal'],
				'd'  => home_url( '/vcard/?dl=' . zc_vcard_key() ),
			)
		)
	);
	$arrow = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 16l8-8M9 8h7v7"/></svg>';
	// QR code del biglietto (08/12/2026 21:10, v1.3.3): immagine in assets/img/vcard-qr.png.
	// Se il file manca, il box "QR" non compare e i box restano tre.
	$qr = $d['qr'];
	?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="theme-color" content="#0a0c10">
<meta name="format-detection" content="telephone=no">
<title><?php echo esc_html( $name . ' · ' . $d['org'] ); ?></title>
<meta property="og:type" content="profile">
<meta property="og:title" content="<?php echo esc_attr( $name . ' · ' . $d['org'] ); ?>">
<meta property="og:description" content="Contatti e biglietto da visita da salvare in rubrica.">
<meta property="og:image" content="<?php echo esc_url( home_url( '/vcard/?img=1' ) ); ?>">
<meta property="og:url" content="<?php echo esc_url( home_url( '/vcard/' ) ); ?>">
<?php if ( $logo ) : ?>
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 32 ) ); ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&amp;family=Inter:wght@400;500;600&amp;family=JetBrains+Mono:wght@400;500;700&amp;display=swap">
<style>
:root{--bg:#0a0c10;--bg-soft:#0d1016;--card:#0f1218;--border:#1e2939;--border-soft:#161b26;--fg:#e1e7ef;--muted:#8fa2bc;--muted-2:#5c6b82;--accent:#ffd500;--accent-glow:rgba(255,213,0,.35);--wa:#25d366;--font-head:"Space Grotesk",ui-sans-serif,system-ui,sans-serif;--font-body:"Inter",ui-sans-serif,system-ui,sans-serif;--font-mono:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,monospace}
*,*::before,*::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{margin:0;background:var(--bg);color:var(--fg);font-family:var(--font-body);font-size:16px;line-height:1.35;-webkit-font-smoothing:antialiased}
body::before{content:"";position:fixed;inset:0;pointer-events:none;background:radial-gradient(60% 40% at 85% 0%,rgba(255,213,0,.09),transparent 70%),linear-gradient(var(--border-soft) 1px,transparent 1px) 0 0/100% 44px,linear-gradient(90deg,var(--border-soft) 1px,transparent 1px) 0 0/44px 100%;opacity:.55}
::selection{background:var(--accent);color:var(--bg)}
a{color:inherit;text-decoration:none}
.vc{position:relative;min-height:100vh;min-height:100svh;display:flex;flex-direction:column;padding:12px;padding:max(12px,env(safe-area-inset-top)) max(12px,env(safe-area-inset-right)) max(12px,env(safe-area-inset-bottom)) max(12px,env(safe-area-inset-left))}
.vc-win{flex:1;display:flex;flex-direction:column;width:100%;margin:0 auto;border:1px solid var(--border);background:var(--card);border-radius:2px;box-shadow:0 24px 60px rgba(0,0,0,.45)}
.vc-body{flex:1;display:flex;flex-direction:column;padding:16px 16px 14px}
.vc-id{display:flex;align-items:center;gap:14px}
.vc-logo-wrap{flex:none;width:58px;height:58px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);background:var(--bg);filter:drop-shadow(0 0 10px rgba(255,213,0,.18))}
.vc-logo{display:block;width:68%;height:68%;background:var(--accent);-webkit-mask:var(--logo) center/contain no-repeat;mask:var(--logo) center/contain no-repeat}
.vc-eyebrow{display:block;font-family:var(--font-mono);font-size:11.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:4px}
.vc h1{margin:0;font-family:var(--font-head);font-weight:600;font-size:clamp(27px,8vw,34px);line-height:1.05;letter-spacing:-.01em}
.vc h1 span{color:var(--accent);text-shadow:0 0 24px var(--accent-glow)}
.vc-role{margin:5px 0 0;font-size:14.5px;color:var(--muted)}
.vc-role b{color:var(--fg);font-weight:600}
.vc-list{flex:1 1 auto;display:flex;flex-direction:column;list-style:none;margin:clamp(10px,2svh,22px) 0 0;padding:0;border-top:1px solid var(--border-soft)}
.vc-list li{flex:1 1 auto;display:flex;max-height:74px;border-bottom:1px solid var(--border-soft)}
.vc-row{display:flex;align-items:center;gap:10px;width:100%;padding:clamp(7px,1.45svh,14px) 2px;background:none;border:0;color:inherit;font:inherit;text-align:left;cursor:pointer;-webkit-tap-highlight-color:transparent;transition:background .15s ease}
.vc-row:hover,.vc-row:focus-visible{background:rgba(255,213,0,.05);outline:none}
.vc-row:focus-visible{box-shadow:inset 0 0 0 1px var(--accent)}
.vc-row .k{flex:none;width:84px;font-family:var(--font-mono);font-size:11.5px;color:var(--muted-2);white-space:nowrap}
.vc-row .k::before{content:"";display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--accent);box-shadow:0 0 6px var(--accent-glow);margin-right:8px;vertical-align:middle;position:relative;top:-1px}
.vc-row .v{flex:1;min-width:0;font-size:15.5px;color:var(--fg);overflow-wrap:anywhere}
.vc-row .ic{flex:none;width:16px;height:16px;fill:none;stroke:var(--muted-2);stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;transition:stroke .15s ease}
.vc-row:hover .ic,.vc-row:focus-visible .ic{stroke:var(--accent)}
.vc-row .ic.wa{stroke:var(--wa)}
.vc-row .tag{flex:none;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);display:none}
.vc-row.is-copied .tag{display:inline}
.vc-row.is-copied .ic{display:none}
.vc-actions{margin-top:auto;padding-top:14px;display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.vc-actions--4{grid-template-columns:repeat(4,1fr)}
.vc-btn{display:flex;align-items:center;justify-content:center;gap:9px;min-height:44px;padding:10px 12px;border:1px solid var(--border);border-radius:2px;font-family:var(--font-mono);font-size:13px;letter-spacing:.13em;text-transform:uppercase;color:var(--fg);white-space:nowrap;transition:border-color .2s ease,color .2s ease,box-shadow .2s ease,transform .2s ease;-webkit-tap-highlight-color:transparent}
.vc-btn svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.vc-btn:hover,.vc-btn:focus-visible{border-color:var(--accent);color:var(--accent);outline:none}
.vc-btn--primary{grid-column:1/-1;min-height:50px;background:var(--accent);border-color:var(--accent);color:var(--bg);font-weight:700;font-size:14px}
.vc-btn--primary:hover,.vc-btn--primary:focus-visible{color:var(--bg);box-shadow:0 0 0 3px var(--accent-glow);transform:translateY(-1px)}
.vc-btn--wa svg{stroke:var(--wa)}
.vc-btn--wa:hover,.vc-btn--wa:focus-visible{border-color:var(--wa);color:var(--wa)}
/* 08/12/2026 19:55 (v1.3.1): box in riga (Chiama, WhatsApp, WWW).
   08/12/2026 21:10 (v1.3.3): quarto box "QR"; icona sopra l'etichetta a tutte le larghezze. */
button.vc-btn{background:none;cursor:pointer}
.vc-btn:not(.vc-btn--primary){flex-direction:column;gap:4px;padding:6px 4px;font-size:11.5px;letter-spacing:.08em}
@media (max-width:389px){.vc-btn:not(.vc-btn--primary){font-size:10.5px;letter-spacing:.05em}}
@media (min-width:560px){.vc-btn:not(.vc-btn--primary){font-size:12px;padding:8px 4px}}
/* QR a tutto schermo, sopra la pagina: fondo nero, immagine grande quanto il lato corto. */
.vc-qr{position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:#000;cursor:zoom-out}
.vc-qr[hidden]{display:none}
.vc-qr img{display:block;width:min(100vw,100vh);width:min(100vw,100svh);height:auto;max-height:100vh;max-height:100svh;object-fit:contain}
.vc-qr-x{position:absolute;top:max(10px,env(safe-area-inset-top));right:max(10px,env(safe-area-inset-right));width:44px;height:44px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:2px;background:rgba(0,0,0,.7);color:var(--accent);font-family:var(--font-mono);font-size:22px;line-height:1;cursor:pointer}
.vc-noscript{margin:10px 0 0;font-family:var(--font-mono);font-size:11px;color:var(--muted)}
@media (max-width:389px){.vc-row{gap:8px}.vc-row .k{width:80px;font-size:11px}.vc-row .v{font-size:14.5px}}
@media (max-width:350px){.vc-row{gap:8px}.vc-row .k{width:70px;font-size:10px}.vc-row .k::before{margin-right:5px}.vc-row .v{font-size:13px}.vc-row .ic{width:14px;height:14px}.vc-body{padding:14px 12px 12px}.vc-btn{letter-spacing:.08em;font-size:12px}.vc-btn:not(.vc-btn--primary){font-size:9.5px;letter-spacing:.02em}.vc-role{font-size:13.5px}}
@media (min-width:390px) and (max-width:559px){.vc-row .v{font-size:15.5px}}
@media (min-width:410px) and (max-width:559px){.vc-row .v{font-size:16px}}
@media (min-height:720px) and (max-width:559px){.vc-body{padding-top:22px}.vc-logo-wrap{width:66px;height:66px}.vc-list{margin-top:22px}.vc-actions{padding-top:18px}.vc-btn{min-height:48px}.vc-btn--primary{min-height:54px}}
@media (max-height:610px){.vc-logo-wrap{width:50px;height:50px}.vc-body{padding-top:14px}.vc-btn{min-height:42px}.vc-btn--primary{min-height:46px}}
/* 08/12/2026 20:00 (v1.3.2): su telefoni bassi le righe si compattano, cosi' i caratteri piu' grandi restano in una schermata. */
@media (max-height:610px) and (max-width:559px){.vc-row{padding-top:clamp(3px,.75svh,14px);padding-bottom:clamp(3px,.75svh,14px)}.vc-list{margin-top:8px}.vc-actions{padding-top:10px}}
@media (min-width:560px){.vc{align-items:center;justify-content:center;padding:28px}.vc-win{flex:none;max-width:480px}.vc-body{padding:26px 26px 24px}.vc-row{padding:13px 2px}.vc-row .v{font-size:16px}.vc-list{margin-top:22px}.vc-actions{padding-top:22px}}
@media (min-width:920px){.vc-win{max-width:940px}.vc-body{display:grid;grid-template-columns:.9fr 1.1fr;grid-template-rows:auto 1fr;column-gap:48px;padding:40px}.vc-id{grid-column:1;grid-row:1;flex-direction:column;align-items:flex-start;gap:22px}.vc-logo-wrap{width:92px;height:92px}.vc h1{font-size:46px}.vc-eyebrow{font-size:12.5px;margin-bottom:10px}.vc-role{font-size:17px;margin-top:12px}.vc-list{grid-column:2;grid-row:1/3;margin-top:0;align-self:center}.vc-row{padding:15px 4px}.vc-row .k{width:112px;font-size:13px}.vc-row .v{font-size:16.5px}.vc-actions{grid-column:1;grid-row:2;align-self:end;margin-top:0;padding-top:34px}.vc-btn{min-height:48px}.vc-btn--primary{min-height:54px}}
@media (prefers-reduced-motion:no-preference){.vc-win{animation:vcIn .5s ease both}.vc-list li{animation:vcIn .45s ease both;animation-delay:calc(var(--i)*45ms + 120ms)}@keyframes vcIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}}
</style>
</head>
<body>
<main class="vc" id="vc" data-p="<?php echo esc_attr( $payload ); ?>">
	<div class="vc-win">
		<div class="vc-body">
			<header class="vc-id">
				<?php if ( $logo ) : ?>
				<div class="vc-logo-wrap"><span class="vc-logo" role="img" aria-label="<?php echo esc_attr( 'Logo ' . $d['org'] ); ?>" style="--logo:url('<?php echo esc_url( $logo ); ?>')"></span></div>
				<?php endif; ?>
				<div>
					<span class="vc-eyebrow">// vCard</span>
					<h1><?php echo esc_html( $d['first'] ); ?> <span><?php echo esc_html( $d['last'] ); ?>.</span></h1>
					<p class="vc-role"><b><?php echo esc_html( $d['title'] ); ?></b> · <?php echo esc_html( $d['org'] ); ?></p>
				</div>
			</header>
			<ul class="vc-list">
				<li style="--i:0"><a class="vc-row" href="#" data-h="wa" target="_blank" rel="noopener noreferrer" aria-label="Scrivi su WhatsApp"><span class="k">tel:</span><span class="v" data-t="tl">+39 &middot;&middot;&middot; &middot;&middot;&middot; &middot;&middot;&middot;&middot;</span><svg class="ic wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.400-4.200A8 8 0 1 1 8.300 18.800z"/><path d="M9 10.500h6M9 13.500h3.500"/></svg></a></li>
				<li style="--i:1"><a class="vc-row" href="#" data-h="e1"><span class="k">email:</span><span class="v" data-t="e1"><?php echo esc_html( str_replace( '@', ' [at] ', $d['email'] ) ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:2"><a class="vc-row" href="#" data-h="e2"><span class="k">personale:</span><span class="v" data-t="e2"><?php echo esc_html( str_replace( '@', ' [at] ', $d['email_personal'] ) ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:3"><a class="vc-row" href="<?php echo esc_url( $d['web'] ); ?>"><span class="k">web:</span><span class="v"><?php echo esc_html( $d['web_label'] ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:4"><a class="vc-row" href="<?php echo esc_url( $d['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer"><span class="k">linkedin:</span><span class="v"><?php echo esc_html( $d['linkedin_label'] ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:5"><a class="vc-row" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Apri l'indirizzo sulla mappa"><span class="k">sede:</span><span class="v"><?php echo esc_html( $address ); ?></span><?php echo $arrow; // phpcs:ignore ?></a></li>
				<li style="--i:6"><button type="button" class="vc-row" data-copy="<?php echo esc_attr( $d['vat'] ); ?>" aria-label="Copia la partita IVA"><span class="k">p.iva:</span><span class="v"><?php echo esc_html( $d['vat'] ); ?></span><span class="tag" aria-live="polite">copiata</span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="1"/><path d="M5 15V5a1 1 0 0 1 1-1h10"/></svg></button></li>
			</ul>
			<noscript><p class="vc-noscript">// attiva JavaScript per vedere telefono ed email</p></noscript>
			<div class="vc-actions<?php echo $qr ? ' vc-actions--4' : ''; ?>">
				<a class="vc-btn vc-btn--primary" href="#" data-h="d"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="8" r="3.5"/><path d="M3.500 20c.6-3.500 3.200-5.500 6.500-5.500 1.300 0 2.500.3 3.500.9M18 14v6M15 17h6"/></svg>Salva in rubrica</a>
				<a class="vc-btn" href="#" data-h="tel"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.500 3.500h3l1.500 4-2 1.500a11 11 0 0 0 6 6l1.500-2 4 1.500v3a1.500 1.500 0 0 1-1.600 1.500C10.500 18.300 5.700 13.500 5 5.100a1.500 1.500 0 0 1 1.500-1.600z"/></svg>Chiama</a>
				<a class="vc-btn vc-btn--wa" href="#" data-h="wa" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.400-4.200A8 8 0 1 1 8.300 18.800z"/><path d="M9 10.500h6M9 13.500h3.500"/></svg>WhatsApp</a>
				<a class="vc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Vai al sito"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.500"/><path d="M3.500 12h17M12 3.500c2.600 2.400 3.900 5.200 3.900 8.500s-1.300 6.100-3.900 8.500c-2.600-2.400-3.900-5.200-3.900-8.500s1.300-6.100 3.900-8.500z"/></svg>WWW</a>
				<?php if ( $qr ) : ?>
				<button type="button" class="vc-btn" id="vc-qr-open" aria-haspopup="dialog" aria-controls="vc-qr"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h2.500v2.500H14zM20 14v6h-6M17.500 17.500h.01"/></svg>QR</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php if ( $qr ) : ?>
	<div class="vc-qr" id="vc-qr" role="dialog" aria-modal="true" aria-label="QR code del biglietto da visita" hidden>
		<img src="<?php echo esc_url( $qr ); ?>" alt="QR code del biglietto da visita" decoding="async">
		<button type="button" class="vc-qr-x" id="vc-qr-close" aria-label="Chiudi il QR code">&times;</button>
	</div>
	<?php endif; ?>
</main>
<script>
(function(){
	var el=document.getElementById('vc'),D;
	try{D=JSON.parse(atob(el.getAttribute('data-p')));}catch(e){return;}
	var H={wa:'https://wa.me/'+D.t.replace(/\D/g,''),tel:'tel:'+D.t,e1:'mailto:'+D.e1,e2:'mailto:'+D.e2,d:D.d};
	var T={tl:D.tl,e1:D.e1,e2:D.e2};
	document.querySelectorAll('[data-h]').forEach(function(a){var k=a.getAttribute('data-h');if(H[k]){a.setAttribute('href',H[k]);}});
	document.querySelectorAll('[data-t]').forEach(function(s){var k=s.getAttribute('data-t');if(T[k]){s.textContent=T[k];}});
	var Q=document.getElementById('vc-qr'),QO=document.getElementById('vc-qr-open');
	if(Q&&QO){
		var qClose=function(){Q.hidden=true;QO.focus();};
		QO.addEventListener('click',function(){Q.hidden=false;document.getElementById('vc-qr-close').focus();});
		Q.addEventListener('click',qClose);
		document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!Q.hidden){qClose();}});
	}
	document.querySelectorAll('[data-copy]').forEach(function(b){
		b.addEventListener('click',function(){
			var v=b.getAttribute('data-copy');
			function done(){b.classList.add('is-copied');setTimeout(function(){b.classList.remove('is-copied');},1600);}
			if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(v).then(done,function(){});}
		});
	});
})();
</script>
</body>
</html>
	<?php
}
