"""Generatore di markup a blocchi per il tema Zaramella Base."""
import json, html

def esc(t):
    return html.escape(t, quote=False)

def attrs(d):
    if not d:
        return ''
    s = json.dumps(d, ensure_ascii=False, separators=(',', ':'))
    s = s.replace('--', '\\u002d\\u002d').replace('<', '\\u003c').replace('>', '\\u003e').replace('&', '\\u0026')
    return ' ' + s

def join(blocks):
    return '\n\n'.join(b for b in blocks if b)

def group(inner, cls=None, tag='div', anchor=None):
    a = {}
    if tag != 'div':
        a['tagName'] = tag
    if cls:
        a['className'] = cls
    idattr = ' id="%s"' % anchor if anchor else ''
    c = 'wp-block-group' + (' ' + cls if cls else '')
    if isinstance(inner, (list, tuple)):
        inner = join(inner)
    return '<!-- wp:group%s -->\n<%s%s class="%s">%s</%s>\n<!-- /wp:group -->' % (attrs(a), tag, idattr, c, inner, tag)

def p(text, cls=None, raw=False):
    a = {'className': cls} if cls else {}
    c = ' class="%s"' % cls if cls else ''
    return '<!-- wp:paragraph%s -->\n<p%s>%s</p>\n<!-- /wp:paragraph -->' % (attrs(a), c, text if raw else esc(text))

def h(text, level=2, cls=None, raw=True):
    a = {}
    if level != 2:
        a['level'] = level
    if cls:
        a['className'] = cls
    c = 'wp-block-heading' + (' ' + cls if cls else '')
    return '<!-- wp:heading%s -->\n<h%d class="%s">%s</h%d>\n<!-- /wp:heading -->' % (attrs(a), level, c, text if raw else esc(text), level)

def ul(items, cls=None, raw=False):
    a = {'className': cls} if cls else {}
    c = 'wp-block-list' + (' ' + cls if cls else '')
    lis = '\n\n'.join('<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->' % (i if raw else esc(i)) for i in items)
    return '<!-- wp:list%s -->\n<ul class="%s">%s</ul>\n<!-- /wp:list -->' % (attrs(a), c, lis)

def button(text, href, outline=False):
    a = {'className': 'is-style-outline'} if outline else {}
    c = 'wp-block-button' + (' is-style-outline' if outline else '')
    return '<!-- wp:button%s -->\n<div class="%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>\n<!-- /wp:button -->' % (attrs(a), c, html.escape(href), esc(text))

def buttons(btns, cls=None):
    a = {'className': cls} if cls else {}
    c = 'wp-block-buttons' + (' ' + cls if cls else '')
    return '<!-- wp:buttons%s -->\n<div class="%s">%s</div>\n<!-- /wp:buttons -->' % (attrs(a), c, join(btns))

def table(head, rows, cls='zp-tbl', raw=False):
    f = (lambda x: x) if raw else esc
    th = '<thead><tr>%s</tr></thead>' % ''.join('<th>%s</th>' % f(x) for x in head) if head else ''
    tb = '<tbody>%s</tbody>' % ''.join('<tr>%s</tr>' % ''.join('<td>%s</td>' % f(x) for x in r) for r in rows)
    return '<!-- wp:table%s -->\n<figure class="wp-block-table %s"><table class="has-fixed-layout">%s%s</table></figure>\n<!-- /wp:table -->' % (attrs({'className': cls}), cls, th, tb)

def image_placeholder():
    return '<!-- wp:image -->\n<figure class="wp-block-image"><img alt=""/></figure>\n<!-- /wp:image -->'

def html_block(code):
    return '<!-- wp:html -->\n%s\n<!-- /wp:html -->' % code

def anchor_span(name):
    return html_block('<span id="%s" class="zb-anchor" aria-hidden="true"></span>' % name)

def z(_block, **a):
    return "<!-- wp:zaramella/%s%s /-->" % (_block, attrs(a))

def icon(name, size=24, cls=None):
    a = {'name': name, 'size': size}
    if cls:
        a['className'] = cls
    return z('icon', **a)

def art(name, size=0):
    a = {'name': name}
    if size:
        a['size'] = size
    return z('art', **a)

# ---------------------------------------------------------------- sezioni
def section_head(eyebrow, title, lede):
    return group([group([p(eyebrow, 'eyebrow'), h(title)]), p(lede, 'lede')], 'section-grid-head reveal')

def section(inner, anchor=None, extra=None):
    blocks = list(extra or []) + [group(inner, 'container')]
    return group(blocks, 'section', 'section', anchor)

def hero(eyebrow, title, lede, btns, side=None):
    left = group([p(eyebrow, 'eyebrow has-dot'), h(title, 1), p(lede, 'lede'), buttons(btns)])
    return group([group([left, side or z('ai-panel')], 'container hero-grid')], 'hero', 'section')

def cards_activities(cards, cols4=True):
    return group([group([icon(i, 26), h(esc(t), 4), p(x)], 'activity-card') for (t, x, i) in cards],
                 'activities-grid reveal' + (' cols-4' if cols4 else ''))

def cards_services(cards):
    return group([group([art(a, 56), p(l, 'label'), h(esc(t), 3), p(x)], 'service-card') for (l, t, x, a) in cards], 'services-grid reveal')

def strip(eyebrow, title, text):
    return group([group([p(eyebrow, 'eyebrow'), h(esc(title), 3), p(text)], 'container')], 'strip reveal')

def sovereign(caption, eyebrow, title, text, feats):
    left = group([art('ownership', 200), p(caption, 'caption')], 'sovereign-art reveal')
    right = group([p(eyebrow, 'eyebrow'), h(title), p(text),
                   group([group([art(a, 44), h(esc(t), 4), p(x)], 'sovereign-feat') for (t, x, a) in feats], 'sovereign-feats')], 'reveal')
    return group([group([left, right], 'container sovereign-grid')], 'section', 'section', 'sovranita')

def contact(eyebrow, title, lede, anchor='contatto'):
    grid = group([group([z('company'), z('whatsapp')]), z('contact-form')], 'contact-grid reveal')
    return section([section_head(eyebrow, title, lede), grid], anchor)

def cta_band(eyebrow, title, text, btn, href):
    return group([group([p(eyebrow, 'eyebrow'), h(title), p(text)]), buttons([button(btn, href)])], 'prod-index__cta reveal')

# ---------------------------------------------------------------- pagina prodotto (.zp)
def zp_hero(eyebrow, title, lead, chips, art_name=None):
    left = group([p(eyebrow, 'zp-eyebrow'), h(title), p(lead, 'zp-lead')] + ([ul(chips, 'zp-chips')] if chips else []), 'reveal')
    cols = [left]
    if art_name:
        cols.append(group([art(art_name)], 'zp-art reveal'))
    return group([group(cols, 'zp-hero__in')], 'zp-hero')

def zp_card(title, text, ico=None, tag=None):
    b = []
    if tag:
        b.append(p(tag, 'zp-tag'))
    if ico:
        b.append(icon(ico, 22, 'zp-ico'))
    b += [h(esc(title), 3), p(text)]
    return group(b, 'zp-card reveal')

def zp_sec(blocks):
    return group(blocks, 'zp-sec')

def zp_grid(cards, cols=3):
    return group([zp_card(*c) for c in cards], 'zp-grid' + (' cols-2' if cols == 2 else ''))

def zp_steps(steps):
    return group([group([h(esc(t), 3), p(x)], 'zp-step reveal') for (t, x) in steps], 'zp-steps' + (' cols-3' if len(steps) == 3 else ''))

def zp_panel(text_html):
    return group([p(text_html, raw=True)], 'zp-panel reveal')

def zp_cta(eyebrow, title, text, btn, href):
    return group([p(eyebrow, 'zp-eyebrow'), h(title), p(text), buttons([button(btn, href)])], 'zp-cta reveal')

def wms_feat(eyebrow, title, text, rev=False):
    txt = group([p(eyebrow, 'zp-eyebrow'), h(esc(title), 3), p(text)])
    phone = group([group([group([image_placeholder()], 'wms-shot')], 'wms-frame')], 'wms-phone')
    return group([phone, txt] if rev else [txt, phone], 'wms-feat' + (' wms-feat--rev' if rev else ''))

def wms_plans(plans):
    out = []
    for i, (t, x) in enumerate(plans):
        out.append(group([h(esc(t), 4), p(x)], 'wms-plan' + (' wms-plan--mid' if i == 1 and len(plans) == 3 else '')))
    return group(out, 'wms-plans')
