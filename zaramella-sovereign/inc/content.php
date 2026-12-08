<?php
/**
 * Zaramella Sovereign — content.php
 *
 * Permette di rendere editabili dall'editor a blocchi di WordPress i testi
 * della homepage "Sovereign", pur mantenendo fissa (nel tema) la struttura
 * HTML necessaria alle animazioni.
 *
 * CONVENZIONE per chi edita la pagina:
 * Ogni sezione/voce è un blocco "Gruppo" a cui è stata assegnata un'Ancora
 * HTML (pannello laterale del blocco > Avanzate > Ancora HTML), con dentro,
 * nell'ordine, i blocchi Titolo e Paragrafo previsti per quella voce.
 * Per evidenziare una parola in giallo dentro un titolo, selezionala e usa
 * il Grassetto: il tema la converte automaticamente nel colore di accento.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Restituisce i blocchi Gutenberg della pagina corrente, analizzati una sola
 * volta per richiesta.
 */
function zs_page_blocks() {
	static $blocks = null;
	if ( $blocks === null ) {
		global $post;
		$blocks = ( $post && ! empty( $post->post_content ) ) ? parse_blocks( $post->post_content ) : array();
	}
	return $blocks;
}

/**
 * Cerca ricorsivamente, fra i blocchi passati, quello con l'ancora HTML indicata.
 */
function zs_find_block_by_anchor( $blocks, $anchor ) {
	foreach ( $blocks as $block ) {
		if ( ! empty( $block['attrs']['anchor'] ) && $block['attrs']['anchor'] === $anchor ) {
			return $block;
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$found = zs_find_block_by_anchor( $block['innerBlocks'], $anchor );
			if ( $found ) {
				return $found;
			}
		}
	}
	return null;
}

/**
 * Estrae il testo interno di un blocco Titolo/Paragrafo.
 * Se $allow_accent è true, converte il grassetto (<strong>) nello span
 * di accento colorato (usato per evidenziare parole chiave nei titoli).
 */
function zs_block_text( $block, $allow_accent = false ) {
	if ( ! $block ) {
		return null;
	}
	$html = render_block( $block );
	if ( ! preg_match( '/<(h[1-6]|p)[^>]*>(.*)<\/\1>/is', $html, $m ) ) {
		return trim( wp_strip_all_tags( $html ) );
	}
	$inner = wp_kses( $m[2], array(
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
	) );
	if ( $allow_accent ) {
		$inner = str_replace( array( '<strong>', '</strong>' ), array( '<span class="accent">', '</span>' ), $inner );
	} else {
		$inner = wp_strip_all_tags( $inner );
	}
	return trim( $inner );
}

/**
 * Dato l'ancora di un blocco "Gruppo", restituisce i testi dei blocchi
 * Titolo e Paragrafo al suo interno, nell'ordine in cui compaiono.
 * Ritorna array( 'headings' => [...], 'paragraphs' => [...] ).
 */
function zs_group_fields( $anchor, $accent_on_heading = false ) {
	$block = zs_find_block_by_anchor( zs_page_blocks(), $anchor );
	$out   = array( 'headings' => array(), 'paragraphs' => array() );
	if ( ! $block || empty( $block['innerBlocks'] ) ) {
		return $out;
	}
	foreach ( $block['innerBlocks'] as $inner ) {
		if ( 'core/heading' === $inner['blockName'] ) {
			$out['headings'][] = zs_block_text( $inner, $accent_on_heading );
		} elseif ( 'core/paragraph' === $inner['blockName'] ) {
			$out['paragraphs'][] = zs_block_text( $inner, false );
		}
	}
	return $out;
}

/**
 * Scorciatoia: restituisce un singolo testo (titolo o paragrafo per indice),
 * con fallback al testo di default se il blocco/campo non esiste ancora.
 */
function zs_text( $anchor, $type, $index, $default, $accent_on_heading = false ) {
	$fields = zs_group_fields( $anchor, $accent_on_heading );
	$list   = 'heading' === $type ? $fields['headings'] : $fields['paragraphs'];
	return isset( $list[ $index ] ) && '' !== $list[ $index ] ? $list[ $index ] : $default;
}
