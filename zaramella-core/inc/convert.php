<?php
/**
 * Conversione delle vecchie pagine prodotto (HTML con classi .zp dentro un
 * blocco «HTML personalizzato») nei blocchi standard con le stesse classi.
 *
 * Serve una volta sola, al passaggio al tema a blocchi: la richiama
 * inc/migrate.php. Ogni pagina convertita conserva la revisione precedente.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZC_ZP_Converter {

	/** @var string[] SVG originali, tolti dal testo prima dell'analisi. */
	private $svgs = array();
	/** @var string[] Cose non convertite. */
	public $warnings = array();
	/** @var array<string,string> Disegno dell'icona (senza spazi) => nome. */
	private $icon_index = array();

	public function __construct() {
		foreach ( zc_icons( true ) as $name => $inner ) {
			if ( '' === $inner ) {
				continue; // Disegno della libreria media: non ha un tracciato nel plugin.
			}
			$this->icon_index[ $this->squash( $inner ) ] = $name;
		}
	}

	private function squash( $s ) {
		return preg_replace( '/\s+/', '', str_replace( array( ' />', '"/>' ), array( '/>', '"/>' ), (string) $s ) );
	}

	/** JSON degli attributi di un blocco, come lo scrive l'editor. */
	private function attrs( $a ) {
		if ( ! $a ) {
			return '';
		}
		$json = wp_json_encode( $a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		return ' ' . str_replace( array( '--', '<', '>', '&' ), array( '\\u002d\\u002d', '\\u003c', '\\u003e', '\\u0026' ), $json );
	}

	private function join( $blocks ) {
		return implode( "\n\n", array_filter( $blocks, 'strlen' ) );
	}

	private function group( $inner, $cls = '', $id = '' ) {
		$a = $cls ? array( 'className' => $cls ) : array();
		return '<!-- wp:group' . $this->attrs( $a ) . " -->\n<div" . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' class="wp-block-group' . ( $cls ? ' ' . $cls : '' ) . '">'
			. ( is_array( $inner ) ? $this->join( $inner ) : $inner ) . "</div>\n<!-- /wp:group -->";
	}

	private function p( $html, $cls = '' ) {
		$a = $cls ? array( 'className' => $cls ) : array();
		return '<!-- wp:paragraph' . $this->attrs( $a ) . " -->\n<p" . ( $cls ? ' class="' . $cls . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
	}

	private function h( $html, $level, $cls = '' ) {
		$a = array();
		if ( 2 !== $level ) {
			$a['level'] = $level;
		}
		if ( $cls ) {
			$a['className'] = $cls;
		}
		return '<!-- wp:heading' . $this->attrs( $a ) . " -->\n<h" . $level . ' class="wp-block-heading' . ( $cls ? ' ' . $cls : '' ) . '">' . $html . '</h' . $level . ">\n<!-- /wp:heading -->";
	}

	private function ul( $items, $cls = '' ) {
		$a   = $cls ? array( 'className' => $cls ) : array();
		$lis = array();
		foreach ( $items as $i ) {
			$lis[] = "<!-- wp:list-item -->\n<li>" . $i . "</li>\n<!-- /wp:list-item -->";
		}
		return '<!-- wp:list' . $this->attrs( $a ) . " -->\n<ul class=\"wp-block-list" . ( $cls ? ' ' . $cls : '' ) . '">' . implode( "\n\n", $lis ) . "</ul>\n<!-- /wp:list -->";
	}

	private function button( $text, $href ) {
		return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_attr( $href ) . '">' . $text . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	}

	private function html_block( $code ) {
		return "<!-- wp:html -->\n" . $code . "\n<!-- /wp:html -->";
	}

	private function classes( $el ) {
		return preg_split( '/\s+/', trim( (string) $el->getAttribute( 'class' ) ), -1, PREG_SPLIT_NO_EMPTY );
	}

	/** Classi da tenere: via zp-wide (il modello e' gia' largo), zp-rv diventa reveal. */
	private function keep( $el ) {
		$cl  = $this->classes( $el );
		$out = array_values( array_diff( $cl, array( 'zp-wide', 'zp-rv' ) ) );
		if ( in_array( 'zp-rv', $cl, true ) ) {
			$out[] = 'reveal';
		}
		return implode( ' ', $out );
	}

	private function text( $s ) {
		return htmlspecialchars( (string) $s, ENT_NOQUOTES, 'UTF-8' );
	}

	/** Contenuto in linea: nei titoli <span> diventa <strong> (parte gialla). */
	private function inline( $el ) {
		$out = '';
		foreach ( $el->childNodes as $c ) {
			if ( XML_TEXT_NODE === $c->nodeType ) {
				$out .= $this->text( $c->nodeValue );
				continue;
			}
			if ( XML_ELEMENT_NODE !== $c->nodeType ) {
				continue;
			}
			$n = strtolower( $c->nodeName );
			if ( 'br' === $n ) {
				$out .= '<br>';
			} elseif ( 'span' === $n && in_array( strtolower( $el->nodeName ), array( 'h1', 'h2' ), true ) ) {
				$out .= '<strong>' . $this->inline( $c ) . '</strong>';
			} elseif ( in_array( $n, array( 'strong', 'b', 'em', 'i', 'code' ), true ) ) {
				$t    = 'b' === $n ? 'strong' : ( 'i' === $n ? 'em' : $n );
				$out .= '<' . $t . '>' . $this->inline( $c ) . '</' . $t . '>';
			} elseif ( 'a' === $n ) {
				$extra = '';
				foreach ( array( 'target', 'rel' ) as $k ) {
					if ( $c->hasAttribute( $k ) ) {
						$extra .= ' ' . $k . '="' . esc_attr( $c->getAttribute( $k ) ) . '"';
					}
				}
				$out .= '<a href="' . esc_attr( $c->getAttribute( 'href' ) ) . '"' . $extra . '>' . $this->inline( $c ) . '</a>';
			} elseif ( 'span' === $n ) {
				$out .= $this->inline( $c );
			} else {
				$this->warnings[] = 'elemento in linea <' . $n . '> semplificato';
				$out             .= $this->inline( $c );
			}
		}
		return trim( $out );
	}

	private function shortcode( $text ) {
		return preg_match( '/\[(zs_ico|zs_art)\s+([a-z0-9-]+)\]/', $text, $m ) ? array( $m[1], $m[2] ) : null;
	}

	private function first_svg( $el ) {
		$list = $el->getElementsByTagName( 'zcsvg' );
		return $list->length ? $this->svgs[ (int) $list->item( 0 )->getAttribute( 'data-i' ) ] : '';
	}

	private function icon_block( $el ) {
		$sc = $this->shortcode( $el->textContent );
		if ( $sc ) {
			return '<!-- wp:zaramella/icon' . $this->attrs( array( 'name' => $sc[1], 'size' => 22, 'className' => 'zp-ico' ) ) . ' /-->';
		}
		$svg = $this->first_svg( $el );
		if ( '' === $svg ) {
			return '';
		}
		$inner = preg_replace( '/^<svg[^>]*>|<\/svg>$/', '', trim( $svg ) );
		$key   = $this->squash( $inner );
		if ( isset( $this->icon_index[ $key ] ) ) {
			return '<!-- wp:zaramella/icon' . $this->attrs( array( 'name' => $this->icon_index[ $key ], 'size' => 22, 'className' => 'zp-ico' ) ) . ' /-->';
		}
		return $this->html_block( '<span class="zp-ico">' . $svg . '</span>' );
	}

	private function table( $t, $cls ) {
		$head = '';
		$body = '';
		foreach ( $t->getElementsByTagName( 'tr' ) as $tr ) {
			$cells   = '';
			$is_head = 'thead' === strtolower( $tr->parentNode->nodeName );
			foreach ( $tr->childNodes as $td ) {
				if ( XML_ELEMENT_NODE === $td->nodeType ) {
					$tag    = $is_head ? 'th' : 'td';
					$cells .= '<' . $tag . '>' . $this->inline( $td ) . '</' . $tag . '>';
				}
			}
			if ( $is_head ) {
				$head .= '<tr>' . $cells . '</tr>';
			} else {
				$body .= '<tr>' . $cells . '</tr>';
			}
		}
		return '<!-- wp:table' . $this->attrs( array( 'className' => $cls ) ) . " -->\n<figure class=\"wp-block-table " . $cls . '"><table class="has-fixed-layout">'
			. ( $head ? '<thead>' . $head . '</thead>' : '' ) . '<tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
	}

	private function children( $el ) {
		$out = array();
		foreach ( $el->childNodes as $c ) {
			if ( XML_TEXT_NODE === $c->nodeType ) {
				$t = trim( $c->nodeValue );
				if ( '' !== $t ) {
					$sc = $this->shortcode( $t );
					if ( $sc && 'zs_art' === $sc[0] ) {
						$out[] = '<!-- wp:zaramella/art' . $this->attrs( array( 'name' => $sc[1] ) ) . ' /-->';
					} elseif ( $sc ) {
						$out[] = '<!-- wp:zaramella/icon' . $this->attrs( array( 'name' => $sc[1], 'size' => 22 ) ) . ' /-->';
					} else {
						$out[] = $this->p( $this->text( $t ) );
					}
				}
			} elseif ( XML_ELEMENT_NODE === $c->nodeType ) {
				$b = $this->node( $c );
				if ( '' !== $b ) {
					$out[] = $b;
				}
			}
		}
		return $out;
	}

	private function node( $el ) {
		$n  = strtolower( $el->nodeName );
		$cl = $this->classes( $el );
		if ( preg_match( '/^h([1-5])$/', $n, $m ) ) {
			return $this->h( $this->inline( $el ), (int) $m[1], $this->keep( $el ) );
		}
		if ( 'p' === $n ) {
			return $this->p( $this->inline( $el ), $this->keep( $el ) );
		}
		if ( 'zcsvg' === $n ) {
			return $this->html_block( $this->svgs[ (int) $el->getAttribute( 'data-i' ) ] );
		}
		if ( 'span' === $n ) {
			if ( in_array( 'zp-num', $cl, true ) ) {
				return ''; // Il numero lo mette il CSS del tema.
			}
			if ( in_array( 'zp-ico', $cl, true ) ) {
				return $this->icon_block( $el );
			}
			$t = $this->inline( $el );
			return '' !== $t ? $this->p( $t, $this->keep( $el ) ) : '';
		}
		if ( 'a' === $n ) {
			if ( in_array( 'zp-btn', $cl, true ) ) {
				return $this->button( $this->text( trim( $el->textContent ) ), $el->getAttribute( 'href' ) );
			}
			return $this->p( '<a href="' . esc_attr( $el->getAttribute( 'href' ) ) . '">' . $this->inline( $el ) . '</a>' );
		}
		if ( 'ul' === $n || 'ol' === $n ) {
			$items = array();
			foreach ( $el->childNodes as $li ) {
				if ( XML_ELEMENT_NODE === $li->nodeType ) {
					$items[] = $this->inline( $li );
				}
			}
			return $this->ul( $items, $this->keep( $el ) );
		}
		if ( 'table' === $n ) {
			return $this->table( $el, 'zp-tbl' );
		}
		if ( 'div' === $n ) {
			if ( in_array( 'zp-chips', $cl, true ) ) {
				$items = array();
				foreach ( $el->childNodes as $s ) {
					if ( XML_ELEMENT_NODE === $s->nodeType ) {
						$items[] = $this->text( trim( $s->textContent ) );
					}
				}
				return $this->ul( $items, 'zp-chips' );
			}
			if ( in_array( 'zp-tbl', $cl, true ) ) {
				$t = $el->getElementsByTagName( 'table' );
				return $t->length ? $this->table( $t->item( 0 ), 'zp-tbl' . ( in_array( 'zp-rv', $cl, true ) ? ' reveal' : '' ) ) : '';
			}
			if ( in_array( 'zp-art', $cl, true ) ) {
				$sc = $this->shortcode( $el->textContent );
				if ( $sc ) {
					return $this->group( '<!-- wp:zaramella/art' . $this->attrs( array( 'name' => $sc[1] ) ) . ' /-->', $this->keep( $el ) );
				}
				$svg = $this->first_svg( $el );
				return $this->group( '' !== $svg ? $this->html_block( $svg ) : '', $this->keep( $el ) );
			}
			return $this->group( $this->children( $el ), $this->keep( $el ), $el->getAttribute( 'id' ) );
		}
		$this->warnings[] = 'elemento <' . $n . '> non gestito';
		return '';
	}

	/**
	 * @param string $content Contenuto della pagina.
	 * @return string|null Blocchi, oppure null se la pagina non e' nel vecchio formato.
	 */
	public function convert( $content ) {
		$this->svgs     = array();
		$this->warnings = array();
		if ( false === strpos( $content, '<!-- wp:html -->' ) || ! preg_match( '/<div class="zp[" ]/', $content ) ) {
			return null;
		}
		$html = preg_replace( '/<!--\s*\/?wp:html\s*-->/', '', $content );
		$html = preg_replace( '#<(style|script)\b[^>]*>.*?</\1>#is', '', $html );
		if ( false !== strpos( $html, '<!-- wp:' ) ) {
			return null; // Pagina mista: meglio non toccarla.
		}
		$html = preg_replace_callback( '#<svg\b.*?</svg>#is', function ( $m ) {
			$this->svgs[] = $m[0];
			return '<zcsvg data-i="' . ( count( $this->svgs ) - 1 ) . '"></zcsvg>';
		}, $html );

		$doc  = new DOMDocument();
		$prev = libxml_use_internal_errors( true );
		$doc->loadHTML( '<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>' );
		libxml_clear_errors();
		libxml_use_internal_errors( $prev );

		$root = null;
		foreach ( $doc->getElementsByTagName( 'div' ) as $div ) {
			if ( in_array( 'zp', $this->classes( $div ), true ) ) {
				$root = $div;
				break;
			}
		}
		if ( ! $root ) {
			return null;
		}
		$out = $this->join( $this->children( $root ) );
		return '' !== trim( $out ) ? $out : null;
	}
}

/** Salva un contenuto senza il filtro HTML (servono gli SVG in linea), tenendo la revisione. */
function zc_save_page_content( $post_id, $content, $template = null ) {
	$had = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $had ) {
		kses_remove_filters();
	}
	// page_template va passato sempre: wp_update_post altrimenti rilegge quello
	// vecchio e, se il tema attivo non lo ha, rifiuta l'aggiornamento a meta'.
	$args = array( 'ID' => $post_id, 'post_content' => $content, 'page_template' => (string) $template );
	if ( null === $template ) {
		$current = (string) get_post_meta( $post_id, '_wp_page_template', true );
		$valid   = wp_get_theme()->get_page_templates( get_post( $post_id ) );
		$args['page_template'] = isset( $valid[ $current ] ) ? $current : '';
	}
	$r = wp_update_post( wp_slash( $args ), true );
	if ( $had ) {
		kses_init_filters();
	}
	if ( is_wp_error( $r ) ) {
		return false;
	}
	if ( null !== $template ) {
		if ( '' === $template ) {
			delete_post_meta( $post_id, '_wp_page_template' );
		} else {
			update_post_meta( $post_id, '_wp_page_template', $template );
		}
	}
	return true;
}
