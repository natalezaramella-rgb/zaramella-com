import json
def J(a): return json.dumps(a, ensure_ascii=False).replace('--','\\u002d\\u002d')
def g(cls, inner, anchor=None):
    a={}
    if anchor: a['anchor']=anchor
    if cls: a['className']=cls
    attrs=(' '+J(a)) if a else ''
    idp=f' id="{anchor}"' if anchor else ''
    c='wp-block-group'+(' '+cls if cls else '')
    return f'<!-- wp:group{attrs} -->\n<div{idp} class="{c}">{inner}</div>\n<!-- /wp:group -->'
def p(t, cls=None):
    return f'<!-- wp:paragraph{(" "+J({"className":cls})) if cls else ""} -->\n<p{(" class=\"%s\""%cls) if cls else ""}>{t}</p>\n<!-- /wp:paragraph -->'
def h(t, lvl=2, cls=None):
    a={}
    if lvl!=2: a['level']=lvl
    if cls: a['className']=cls
    c='wp-block-heading'+(' '+cls if cls else '')
    return f'<!-- wp:heading{(" "+J(a)) if a else ""} -->\n<h{lvl} class="{c}">{t}</h{lvl}>\n<!-- /wp:heading -->'
def chips(items):
    li='\n\n'.join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in items)
    return f'<!-- wp:list {{"className":"zp-chips"}} -->\n<ul class="wp-block-list zp-chips">{li}</ul>\n<!-- /wp:list -->'
def img(i,src,alt):
    return f'<!-- wp:image {{"id":{i},"sizeSlug":"large","linkDestination":"none"}} -->\n<figure class="wp-block-image size-large"><img src="{src}" alt="{alt}" class="wp-image-{i}"/></figure>\n<!-- /wp:image -->'
def phone(i,src,alt): return g('wms-phone', g('wms-frame', g('wms-shot', img(i,src,alt))))
def ico(n): return f'<!-- wp:zaramella/icon {{"name":"{n}","size":22,"className":"zp-ico"}} /-->'
def card(icon,t,x): return g('zp-card reveal', ico(icon)+'\n\n'+h(t,3)+'\n\n'+p(x))
def btns(bs):
    out=[]
    for label,href,ext in bs:
        t=' target="_blank" rel="noreferrer noopener"' if ext else ''
        a={"linkTarget":"_blank","rel":"noreferrer noopener"} if ext else {}
        out.append(f'<!-- wp:button{(" "+J(a)) if a else ""} -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{href}"{t}>{label}</a></div>\n<!-- /wp:button -->')
    return '<!-- wp:buttons -->\n<div class="wp-block-buttons">'+'\n\n'.join(out)+'</div>\n<!-- /wp:buttons -->'
U='https://zaramella.com/wp-content/uploads/2026/09/'
A=["Dashboard dell app WMS-Android con articoli a catalogo, sotto scorta, prelievi aperti e occupazione ubicazioni","Elenco giacenze di magazzino in WMS-Android con codice articolo, quantita e ubicazione","Liste di prelievo in WMS-Android con stato da evadere e numerazione per dispositivo","Vista tridimensionale delle ubicazioni di magazzino in WMS-Android, colorate per contenuto","Impostazioni di sincronizzazione tra dispositivi sulla stessa rete Wi-Fi locale in WMS-Android"]
F=['image.png','image-1.png','image-2.png','image-3.png','image-4.png']
def hero(eyebrow,t1,t2,lead,ch):
    left=g('reveal', p(eyebrow,'zp-eyebrow')+'\n\n'+h(f'{t1}<br><strong>{t2}</strong>')+'\n\n'+p(lead,'zp-lead')+'\n\n'+chips(ch))
    return g('zp-hero', g('zp-hero__in', left+'\n\n'+g('zp-art reveal', phone(395,U+F[0],A[0]))))
def feat(n,t,x,k,rev):
    txt=g('', p(f'// {n}','zp-eyebrow')+'\n\n'+h(t,3)+'\n\n'+p(x))
    ph=phone(395+k,U+F[k],A[k])
    return g('wms-feat wms-feat--rev' if rev else 'wms-feat', (ph+'\n\n'+txt) if rev else (txt+'\n\n'+ph))
def sec(eyebrow,title,body): return g('zp-sec', p(eyebrow,'zp-eyebrow')+'\n\n'+h(title,2,'reveal')+'\n\n'+body)
def plans(ps): 
    return g('wms-plans', '\n\n'.join(g('wms-plan wms-plan--mid' if i==1 else 'wms-plan', h(t,4)+'\n\n'+p(x)) for i,(t,x) in enumerate(ps)))
PLAY='https://play.google.com/store/apps/details?id=com.zaramella.wms_android'
it='\n\n'.join([
 hero('// Prodotto · Android','Il magazzino sta nel telefono.','I dati restano tuoi.','WMS-Android gestisce anagrafiche, movimenti, giacenze, documenti di trasporto, liste di prelievo e ordini di produzione. Funziona interamente sul dispositivo: nessun server del produttore, nessun dato che esce dalla tua rete.',['Offline-first','Nessun server','Sync Wi-Fi locale','Free · Pro · Unlimited']),
 g('zp-sec','\n\n'.join([
  feat('01','Giacenze sotto controllo','Ogni articolo con quantità, magazzino e ubicazione, filtrabile per famiglia, gruppo e tipologia. Ricerca per codice o descrizione ed esportazione CSV quando i dati devono uscire dall’app: quando lo decidi tu.',1,False),
  feat('02','Liste di prelievo che si chiudono da sole','Prelievi generati e gestiti dal telefono, con lo stato sempre in chiaro: da evadere, in corso, completato. La numerazione porta l’identificativo del dispositivo che li ha creati, così due operatori non si sovrappongono mai.',2,True),
  feat('03','La mappa 3D delle ubicazioni','Corsie, colonne e livelli disegnati come sono davvero. A colpo d’occhio vedi cosa è vuoto, cosa contiene un solo articolo e cosa è misto. Trascini per muoverti, pizzichi per lo zoom.',3,False),
  feat('04','Sincronizzazione senza cloud','I dispositivi si trovano da soli sulla stessa rete Wi-Fi e si scambiano i dati di magazzino, manualmente o a intervalli. Nessun passaggio da internet: se la rete aziendale è isolata, l’app funziona lo stesso.',4,True)])),
 sec('// Sovranità del dato','Il codice è nostro.<br><strong>I dati sono tuoi.</strong>', p('WMS-Android non è un lavoro su commessa: è un prodotto nostro, distribuito su Google Play con una licenza d’uso. Il codice resta di Zaramella Consulting. Quello che resta interamente tuo sono i dati: l’app non ha un backend nostro e non manda i tuoi movimenti di magazzino da nessuna parte.','zp-lead')+'\n\n'+g('zp-grid','\n\n'.join([
  card('server','Nessun server','Il database vive sul dispositivo. Non esiste una copia dei tuoi dati sui nostri sistemi, perché non c’è nessun sistema nostro in mezzo.'),
  card('link','Rete locale','Lo scambio dati tra dispositivi avviene sulla stessa rete Wi-Fi, senza passare da internet.'),
  card('database','Backup nelle tue mani','Backup ed esportazione restano operazioni tue, sul tuo dispositivo e sul tuo storage.')]))),
 sec('// Piani','Tre piani,<br><strong>un solo comportamento.</strong>', p('I piani si distinguono per quanto magazzino gestiscono, non per come lo gestiscono: nessun piano manda i tuoi dati altrove. Pro e Unlimited iniziano con 14 giorni di prova gratuita. Gli abbonamenti sono gestiti da Google Play, dove restano i prezzi aggiornati.','zp-lead')+'\n\n'+plans([('Free','Gratis per sempre. Un magazzino, 50 articoli e 500 ubicazioni.'),('Pro','Un magazzino, fino a 500 articoli a catalogo e 1.000 ubicazioni gestite. <em>14 giorni di prova</em>'),('Unlimited','Nessun limite: magazzini, articoli, ubicazioni e movimenti quanti ne servono. <em>14 giorni di prova</em>')])),
 g('zp-sec', g('zp-cta reveal', p('// Google Play','zp-eyebrow')+'\n\n'+h('Vuoi <strong>provarlo?</strong>')+'\n\n'+p('<a href="/wms-android-terms/">Termini d’uso dell’app</a> · <a href="/wms-android-privacy-policy/">Informativa privacy dell’app</a>')+'\n\n'+btns([('Scarica su Google Play',PLAY,True),('Scrivici','mailto:support@zaramella.com',False)]))),
])
en='\n\n'.join([
 hero('// Product · Android','Your warehouse in your pocket.','Your data stays yours.','WMS-Android handles item records, stock movements, inventory levels, delivery notes, picking lists and production orders. It runs entirely on the device: no vendor server, no data leaving your network.',['Offline-first','No server','Local Wi-Fi sync','Free · Pro · Unlimited']),
 sec('// What it does','Four things<br><strong>it does well.</strong>', g('zp-grid','\n\n'.join([
  card('box','Inventory','Every item with quantity, warehouse and location, filtered by family, group and type. Search by code or description, CSV export when you decide the data should leave the app.'),
  card('clipboard','Picking lists','Picks created and closed from the phone, with a clear status at all times. Numbering carries the identifier of the device that created them, so two operators never collide.'),
  card('tree','3D warehouse map','Aisles, columns and levels drawn as they really are. At a glance you see what is empty, what holds a single item and what is mixed.'),
  card('link','Sync without the cloud','Devices find each other on the same Wi-Fi network and exchange warehouse data, manually or on a schedule. Nothing travels over the internet.')]))),
 sec('// Data sovereignty','The code is ours.<br><strong>The data is yours.</strong>', p('WMS-Android is not bespoke work: it is our own product, distributed on Google Play under a licence to use it. The code stays with Zaramella Consulting. What stays entirely yours is the data: the app has no backend of ours, and it does not send your stock movements anywhere.','zp-lead')+'\n\n'+g('zp-grid','\n\n'.join([
  card('server','No server','The database lives on the device. There is no copy of your data on our systems, because there is no system of ours in between.'),
  card('link','Local network','Data exchange between devices happens over the same Wi-Fi network, never over the internet.'),
  card('database','Backups in your hands','Backup and export stay your operations, on your device and your storage.')]))),
 sec('// Plans','Three plans,<br><strong>one behaviour.</strong>', p('Plans differ in how much warehouse they handle, not in how they handle it: no plan sends your data elsewhere. Pro and Unlimited start with a 14-day free trial. Subscriptions are managed through Google Play, where current pricing lives.','zp-lead')+'\n\n'+plans([('Free','Free forever. One warehouse, 50 items and 500 locations.'),('Pro','One warehouse, up to 500 catalogue items and 1,000 managed locations. <em>14-day free trial</em>'),('Unlimited','No limits: as many warehouses, items, locations and movements as you need. <em>14-day free trial</em>')])),
 g('zp-sec', g('zp-cta reveal', p('// Google Play','zp-eyebrow')+'\n\n'+h('Want to <strong>try it?</strong>')+'\n\n'+p('<a href="/wms-android-terms/">App Terms of Use</a> · <a href="/wms-android-privacy-policy/">App Privacy Policy</a>')+'\n\n'+btns([('Get it on Google Play',PLAY,True),('Get in touch','mailto:support@zaramella.com',False)]))),
])
open('wms_new.html','w').write(g('',it,'it-content')+'\n\n'+g('',en,'en-content'))
