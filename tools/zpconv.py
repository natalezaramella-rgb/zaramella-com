"""Converte l'HTML delle vecchie pagine prodotto (.zp) in blocchi."""
import re, sys
from bs4 import BeautifulSoup, NavigableString, Tag
import zb

warnings = []

def inner_html(el):
    """HTML in linea di un elemento: <span> dentro i titoli diventa <strong>."""
    out = ''
    for c in el.children:
        if isinstance(c, NavigableString):
            out += zb.esc(str(c))
        elif c.name == 'br':
            out += '<br>'
        elif c.name == 'span' and el.name in ('h1', 'h2'):
            out += '<strong>%s</strong>' % inner_html(c)
        elif c.name in ('strong', 'b', 'em', 'i', 'code'):
            n = {'b': 'strong', 'i': 'em'}.get(c.name, c.name)
            out += '<%s>%s</%s>' % (n, inner_html(c), n)
        elif c.name == 'a':
            href = c.get('href', '#')
            extra = ''.join(' %s="%s"' % (k, c[k] if isinstance(c[k], str) else ' '.join(c[k])) for k in ('target', 'rel') if c.get(k))
            out += '<a href="%s"%s>%s</a>' % (zb.html.escape(href), extra, inner_html(c))
        elif c.name == 'span':
            out += inner_html(c)
        else:
            warnings.append('inline <%s> ignorato' % c.name)
            out += inner_html(c)
    return out.strip()

def classes(el):
    return el.get('class') or []

def rv(el, base):
    """Classi finali: toglie zp-wide, traduce zp-rv in reveal."""
    cl = [c for c in classes(el) if c not in ('zp-wide', 'zp-rv')]
    if 'zp-rv' in classes(el):
        cl.append('reveal')
    return ' '.join(cl) if cl else None

def shortcode(text):
    m = re.search(r'\[(zs_ico|zs_art)\s+([a-z0-9-]+)\]', text)
    return (m.group(1), m.group(2)) if m else None

def conv_children(el):
    out = []
    for c in el.children:
        if isinstance(c, NavigableString):
            t = str(c).strip()
            if t:
                sc = shortcode(t)
                if sc and sc[0] == 'zs_art':
                    out.append(zb.art(sc[1]))
                elif sc:
                    out.append(zb.icon(sc[1], 22))
                else:
                    out.append(zb.p(t))
            continue
        b = conv(c)
        if b:
            out.append(b)
    return out

def conv(el):
    cl = classes(el)
    n = el.name
    if n in ('style', 'script'):
        return None
    if n in ('h1', 'h2', 'h3', 'h4', 'h5'):
        cls = rv(el, None)
        return zb.h(inner_html(el), int(n[1]), cls)
    if n == 'p':
        return zb.p(inner_html(el), rv(el, None), raw=True)
    if n == 'span':
        if 'zp-eyebrow' in cl or 'zp-tag' in cl or 'wms-eyebrow' in cl:
            return zb.p(inner_html(el), rv(el, None), raw=True)
        if 'zp-num' in cl:
            return None  # il numero lo mette il CSS
        if 'zp-ico' in cl:
            sc = shortcode(el.get_text())
            if sc:
                return zb.icon(sc[1], 22, 'zp-ico')
            warnings.append('icona in linea non convertita')
            return None
        t = inner_html(el)
        return zb.p(t, rv(el, None), raw=True) if t else None
    if n == 'a':
        if 'zp-btn' in cl or 'wms-btn' in cl:
            return zb.buttons([zb.button(el.get_text().strip(), el.get('href', '#'), outline=('wms-btn' in cl and 'wms-btn--primary' not in cl))])
        return zb.p(inner_html(BeautifulSoup('<p>%s</p>' % str(el), 'html.parser').p), raw=True)
    if n in ('ul', 'ol'):
        return zb.ul([inner_html(li) for li in el.find_all('li', recursive=False)], rv(el, None), raw=True)
    if n == 'table':
        return conv_table(el)
    if n == 'svg':
        warnings.append('SVG in linea non convertito')
        return None
    if n == 'div':
        if 'zp-chips' in cl:
            return zb.ul([s.get_text().strip() for s in el.find_all('span', recursive=False)], 'zp-chips')
        if 'zp-tbl' in cl:
            t = el.find('table')
            return conv_table(t, 'zp-tbl' + (' reveal' if 'zp-rv' in cl else ''))
        if 'zp-art' in cl:
            sc = shortcode(el.get_text())
            if sc:
                return zb.group([zb.art(sc[1])], rv(el, None))
            warnings.append('illustrazione in linea non convertita')
            return zb.group([], rv(el, None))
        kids = conv_children(el)
        # pulsanti vicini: un solo blocco «Pulsanti»
        merged = []
        for k in kids:
            if merged and k.startswith('<!-- wp:buttons') and merged[-1].startswith('<!-- wp:buttons'):
                a = merged[-1]
                inner_new = k[k.index('">') + 2:k.rindex('</div>\n<!-- /wp:buttons')]
                merged[-1] = a[:a.rindex('</div>\n<!-- /wp:buttons')] + '\n\n' + inner_new + '</div>\n<!-- /wp:buttons -->'
            else:
                merged.append(k)
        return zb.group(merged, rv(el, None), anchor=el.get('id'))
    if n == 'figure' or n == 'img':
        warnings.append('immagine non convertita')
        return None
    warnings.append('<%s> non gestito' % n)
    return None

def conv_table(t, cls='zp-tbl'):
    head = [inner_html(th) for th in t.select('thead th')]
    rows = [[inner_html(td) for td in tr.find_all(['td', 'th'])] for tr in t.select('tbody tr')]
    return zb.table(head, rows, cls, raw=True)

def convert(content):
    """content: il contenuto della pagina (blocco HTML con dentro <div class="zp">)."""
    del warnings[:]
    content = re.sub(r'<!--\s*/?wp:html\s*-->', '', content)
    soup = BeautifulSoup(content, 'html.parser')
    root = soup.find('div', class_='zp')
    if root is None:
        raise ValueError('nessun contenitore .zp')
    return zb.join(conv_children(root)), list(warnings)

if __name__ == '__main__':
    out, w = convert(open(sys.argv[1]).read())
    print(out)
    print('\n'.join('ATTENZIONE: ' + x for x in w), file=sys.stderr)
