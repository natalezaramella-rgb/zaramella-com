"""Genera i pattern del tema e il contenuto delle nuove pagine (Home, Prodotti)."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from zb import *

ROOT = '/home/claude/zaramella-com/zaramella-base/patterns/'
OUT = '/home/claude/scratch/pages/'
os.makedirs(OUT, exist_ok=True)
os.makedirs(ROOT, exist_ok=True)

def pattern(slug, title, markup, cat='zaramella', desc='', page=False):
    head = "<?php\n/**\n * Title: %s\n * Slug: zaramella-base/%s\n * Categories: %s\n" % (title, slug, cat)
    if desc:
        head += " * Description: %s\n" % desc
    if page:
        head += " * Block Types: core/post-content\n * Post Types: page\n"
    head += " */\n?>\n"
    assert '<?' not in markup
    open(ROOT + slug + '.php', 'w').write(head + markup + '\n')

# ---------------------------------------------------------------- HOME (testi della pagina oggi online)
PHASES = [
    {'phase': 'Fase 01 · The Acoustic Phase', 'title': 'Ascolto', 'text': "Ascoltiamo le esigenze del cliente. Studiamo i processi ed estraiamo la logica dai tuoi bisogni reali, prima di scrivere una sola riga di codice.", 'tag': 'Estraiamo la logica dalle tue necessità.', 'icon': 'ear'},
    {'phase': 'Fase 02 · The Ghost Prototype', 'title': 'Modello Navigabile', 'text': "Prepariamo un modello navigabile del progetto software. Lo tocchi, lo provi, verifichi che copra le funzioni richieste — prima che esista il prodotto.", 'tag': 'Vedi prima di costruire.', 'icon': 'box'},
    {'phase': 'Fase 03 · The Value Equilibrium', 'title': 'Preventivo a Valore', 'text': "Solo se il modello risponde alle esigenze e copre le funzioni richieste, facciamo un preventivo. Prezzo basato sulla validazione, nessuna sorpresa.", 'tag': 'Validazione prima del prezzo.', 'icon': 'scale'},
    {'phase': 'Fase 04 · The Sovereign Handoff', 'title': 'Consegna & Codice', 'text': "Consegniamo il progetto ed anche il codice sorgente. Il cliente è proprietario del proprio software: proprietà intellettuale totale, senza vincoli.", 'tag': 'Il codice è tuo. IP totale.', 'icon': 'code'},
    {'phase': 'Fase 05 · The Perpetual Zero', 'title': 'Manutenzione su Richiesta', 'text': "Facciamo manutenzione su richiesta. Non ci sono costi di mantenimento, nessun canone nascosto. La manutenzione avviene alle tue condizioni.", 'tag': 'Zero canoni. Ai tuoi termini.', 'icon': 'wrench'},
]

s_hero = hero('Zaramella Consulting SRL',
              'Partiamo da ciò che serve: prototipo in giorni, <strong>proprietà per sempre.</strong>',
              "Tu ci racconti come lavori, noi capiamo cosa far fare al software. Consulenza IT che traduce le esigenze di chi lavora in requisiti che una macchina può realizzare. Il software è lo strumento.",
              [button('Scopri il Workflow', '#workflow', outline=True), button('Avvia la Fase 01', '#contatto')])

s_workflow = section([
    section_head('// Focus Principale', 'Il flusso di lavoro, <strong>trasparente.</strong>',
                 "Cinque fasi. Nessuna opacità. Dall'ascolto alla consegna del codice sorgente, ogni passo è progettato per dimostrare valore prima di chiederlo."),
    z('workflow', overview='// Overview — 5 fasi · 1 obiettivo', rail=True, phases=PHASES)], 'workflow')

s_consulenza = section([
    section_head('// Il Mestiere', 'Consulenti, prima che sviluppatori.',
                 "Veniamo dalla consulenza: IT management, evoluzione digitale, affiancamento alla direzione. Il software è arrivato dopo, come lo strumento più rapido per mettere in pratica quello che la consulenza individua."),
    cards_activities([
        ('IT Management', "Gestione strategica di server, gestionali, cloud, reti e macchinari connessi. Analizziamo le esigenze e le opportunità offerte dalle nuove tecnologie.", 'server'),
        ('Digital Evolution', "Usiamo la tecnologia per ottimizzare i processi e rendere l'azienda più competitiva, produttiva e scalabile.", 'trend'),
        ('Affiancamento Direzionale', "Affianchiamo la direzione: traduciamo visione e obiettivi aziendali in scelte tecnologiche concrete, allineando strumenti e processi al risultato.", 'users'),
        ('Cura del Progetto', "Seguiamo l'intero ciclo, dalla rilevazione delle criticità alla consegna, scegliendo i partner tecnologici più qualificati entro il budget disponibile.", 'clipboard'),
    ])], 'consulenza', [anchor_span('attivita')])

s_software = section([
    section_head('// Lo Strumento', 'Software su misura, sviluppato con AI.',
                 "Quando la soluzione è un software, lo costruiamo noi: su misura per i processi che abbiamo studiato, con l'intelligenza artificiale come moltiplicatore di qualità e velocità."),
    cards_services([
        ('PROCESS_MAPPING', 'Studio dei Processi', "Comprendiamo le necessità software analizzando i processi aziendali reali, prima di proporre qualsiasi soluzione tecnologica.", 'process-mapping'),
        ('BESPOKE_ARCHITECTURE', 'Dal Requisito al Prodotto', "Trasformiamo i requisiti raccolti in software che copre le esigenze specifiche del cliente: niente soluzioni generiche riadattate.", 'bespoke'),
        ('AI_AUGMENTED_DEV', 'Sviluppo con AI', "Sfruttiamo al massimo strumenti di sviluppo con intelligenza artificiale che migliorano il prodotto e garantiscono velocità di esecuzione.", 'ai-dev'),
        ('VELOCITY_ENGINE', 'Velocità di Esecuzione', "L'AI applicata al ciclo di sviluppo comprime i tempi senza sacrificare la qualità: prototipi navigabili in giorni, non mesi.", 'velocity'),
    ])], 'software', [anchor_span('servizi')])

s_strip = strip('// Fase 05 · The Perpetual Zero', 'Nessun costo di mantenimento.',
                "Facciamo manutenzione su richiesta, alle tue condizioni. Niente canoni mensili, niente vincoli. Stabilità senza attrito.")

s_sovranita = sovereign('Ownership Seal // IP 100%', '// The Sovereign Codebase', 'Il codice è <strong>tuo.</strong>',
    "Consegniamo il progetto ed anche il codice sorgente. Il cliente è proprietario del proprio software: nessun vincolo, nessuna scatola nera, nessuna dipendenza forzata. La proprietà intellettuale è totale e trasferita.",
    [('Codice sorgente consegnato', 'Intellectual Property totale del cliente.', 'code-delivered'),
     ('Nessun canone nascosto', 'Manutenzione su richiesta.', 'no-fees')])

s_prodotti = section([
    section_head('// Prodotti', 'I nostri <strong>prodotti.</strong>',
                 "Quello che hai letto qui sopra vale per i progetti su commessa: quel codice è tuo. Qui sotto trovi invece i prodotti che sviluppiamo e manteniamo noi."),
    z('products', featured=True, allCard=True)], 'prodotti', [anchor_span('wms-android')])

s_contatto = contact('// Direct Link', 'Avvia la <strong>Fase 01.</strong>',
                     "Descrivi il problema, non il software. Ti ascoltiamo, studiamo i processi e prepariamo un modello navigabile prima di qualsiasi preventivo.")

HOME = join([s_hero, s_workflow, s_consulenza, s_software, s_strip, s_sovranita, s_prodotti, s_contatto])
open(OUT + 'home.html', 'w').write(HOME)

# ---------------------------------------------------------------- PRODOTTI (indice)
p_hero = group([group([
    p('// Prodotti · Indice', 'eyebrow'),
    h('Tutti i nostri <strong>prodotti.</strong>', 1),
    p("App, piattaforme e plugin che sviluppiamo e manteniamo noi. Ogni scheda porta alla pagina del prodotto.", 'lede'),
    group([p('Sviluppati e mantenuti da noi')], 'prod-index__meta')], 'container')], 'prod-index__hero', 'section')
p_list = group([group([
    z('products', layout='index'),
    cta_band('// Su misura', "Ti serve qualcosa che <strong>qui non c'è?</strong>",
             "Descrivi il problema, non il software. Ti ascoltiamo, studiamo i processi e prepariamo un modello navigabile prima di qualsiasi preventivo.",
             'Avvia la Fase 01', '/#contatto')], 'container')], 'prod-index__list', 'section')
PRODOTTI = join([p_hero, p_list])
open(OUT + 'prodotti.html', 'w').write(PRODOTTI)

# ---------------------------------------------------------------- PATTERN: sezioni
T = 'Titolo della sezione, <strong>parte in evidenza.</strong>'
L = "Una o due frasi che spiegano di cosa parla la sezione."
X = "Testo della card: due righe che spiegano il punto."

pattern('testata-sezione', 'Testata di sezione (occhiello, titolo, testo)', section_head('// Occhiello', T, L),
        desc='Da mettere in cima a una sezione: occhiello giallo, titolo e testo a fianco.')
pattern('sezione-vuota', 'Sezione con testata', section([section_head('// Occhiello', T, L), p('Contenuto della sezione.')], None),
        desc='Una sezione a tutta larghezza con la sua testata: dentro ci va qualsiasi blocco.')
pattern('hero-home', 'Apertura con pannello metriche', hero('Occhiello', 'Titolo principale, <strong>parte in evidenza.</strong>', L,
        [button('Secondo invito', '#', outline=True), button('Invito principale', '#contatto')]),
        desc='Apertura della pagina con titolo grande, due pulsanti e pannello animato.')
pattern('hero-pagina', 'Apertura di pagina semplice', group([group([
        p('// Occhiello', 'eyebrow'), h('Titolo della pagina, <strong>in evidenza.</strong>', 1), p(L, 'lede')], 'container')], 'prod-index__hero', 'section'),
        desc='Apertura senza pannello, per le pagine a tutta larghezza.')
pattern('workflow', 'Workflow a fasi', section([section_head('// Occhiello', T, L),
        z('workflow', overview='// Overview', rail=True, phases=[
            {'phase': 'Fase 01', 'title': 'Prima fase', 'text': X, 'tag': 'In breve.', 'icon': 'ear'},
            {'phase': 'Fase 02', 'title': 'Seconda fase', 'text': X, 'tag': 'In breve.', 'icon': 'box'},
            {'phase': 'Fase 03', 'title': 'Terza fase', 'text': X, 'tag': 'In breve.', 'icon': 'code'}])], None),
        desc='Riga dei cerchi e timeline animata: le fasi si modificano dal pannello laterale del blocco.')
pattern('griglia-attivita', 'Griglia di card numerate con icona', section([section_head('// Occhiello', T, L),
        cards_activities([('Prima card', X, 'server'), ('Seconda card', X, 'trend'), ('Terza card', X, 'users'), ('Quarta card', X, 'clipboard')])], None),
        desc='Card affiancate con numero automatico e icona. Togli la classe cols-4 per averne tre per riga.')
pattern('griglia-servizi', 'Griglia 2x2 con illustrazione', section([section_head('// Occhiello', T, L),
        cards_services([('ETICHETTA_UNO', 'Prima card', X, 'process-mapping'), ('ETICHETTA_DUE', 'Seconda card', X, 'bespoke'),
                        ('ETICHETTA_TRE', 'Terza card', X, 'ai-dev'), ('ETICHETTA_QUATTRO', 'Quarta card', X, 'velocity')])], None),
        desc='Card grandi a due colonne con illustrazione, etichetta, titolo e testo.')
pattern('fascia', 'Fascia centrata', strip('// Occhiello', 'Una frase forte.', L), desc='Fascia a tutta larghezza con testo al centro.')
pattern('sovranita', 'Illustrazione e testo con due riquadri', sovereign('Didascalia', '// Occhiello', T, L,
        [('Primo punto', 'Una riga.', 'code-delivered'), ('Secondo punto', 'Una riga.', 'no-fees')]).replace(' id="sovranita"', ''),
        desc='Illustrazione grande a sinistra, testo e due riquadri a destra.')
pattern('sezione-prodotti', 'Sezione prodotti in evidenza', section([section_head('// Prodotti', 'I nostri <strong>prodotti.</strong>', L),
        z('products', featured=True, allCard=True)], None),
        desc='Le card dei prodotti in evidenza e il box che porta all\'indice. Si aggiorna da sola.')
pattern('sezione-contatto', 'Sezione contatto', contact('// Occhiello', 'Scrivici, <strong>ti rispondiamo.</strong>', L, None),
        desc='Dati aziendali, box WhatsApp e modulo di contatto.')
pattern('invito', 'Riquadro con invito e pulsante', group([cta_band('// Occhiello', 'Una domanda che <strong>invita a scrivere?</strong>', L, 'Avvia la Fase 01', '/#contatto')], 'container'),
        desc='Riquadro con bordo giallo, testo e pulsante a destra.')
pattern('bilingue', 'Pagina in due lingue', join([
        z('lang-switch'),
        group([h('Titolo in italiano'), p('Testo in italiano.')], None, 'div', 'it-content'),
        group([h('English title'), p('English text.')], None, 'div', 'en-content')]),
        desc='Selettore con le bandiere e i due gruppi di contenuto, italiano e inglese.')

# ---------------------------------------------------------------- PATTERN: pagina prodotto
C = 'zaramella-prodotto'
zp_h = zp_hero('// Prodotto · Categoria', 'Prima riga del titolo.<br><strong>Seconda riga in evidenza.</strong>',
               "Due o tre frasi che dicono che cos'è il prodotto e a chi serve.", ['Punto uno', 'Punto due', 'Punto tre'], 'znfclink')
zp_g = zp_sec([p('// Cosa fa', 'zp-eyebrow'), h('Titolo della sezione,<br><strong>parte in evidenza.</strong>', cls='reveal'),
               zp_grid([('Prima funzione', X, 'shield'), ('Seconda funzione', X, 'key'), ('Terza funzione', X, 'lock')])])
zp_s = zp_sec([p('// Come funziona', 'zp-eyebrow'), h('In quattro passi,<br><strong>senza sorprese.</strong>', cls='reveal'),
               zp_steps([('Primo passo', X), ('Secondo passo', X), ('Terzo passo', X), ('Quarto passo', X)])])
zp_t = zp_sec([p('// Il confronto', 'zp-eyebrow'), h('Prima<br><strong>o dopo?</strong>', cls='reveal'),
               table(['', 'Alternativa', 'Il prodotto'], [['Primo criterio', 'Come va oggi', 'Come va con il prodotto'], ['Secondo criterio', 'Come va oggi', 'Come va con il prodotto']], 'zp-tbl reveal')])
zp_p = zp_sec([zp_panel('<strong>Detto con onestà.</strong> Un paragrafo che chiarisce limiti, condizioni o stato del prodotto.')])
zp_c = zp_sec([zp_cta('// Contatto', 'Vuoi <strong>provarlo?</strong>', 'Una riga che invita a scrivere.', 'Avvia la Fase 01', '/#contatto')])
zp_f = zp_sec([wms_feat('// 01', 'Titolo del capitolo', X), wms_feat('// 02', 'Titolo del capitolo', X, rev=True)])
zp_pl = zp_sec([p('// Piani', 'zp-eyebrow'), h('Tre piani,<br><strong>una sola app.</strong>', cls='reveal'),
                wms_plans([('Base', X), ('Completo', X), ('Azienda', X)])])

pattern('prodotto-apertura', 'Prodotto: apertura con illustrazione', zp_h, C, 'Riquadro di apertura con occhiello, titolo, testo, etichette e illustrazione.')
pattern('prodotto-card', 'Prodotto: griglia di card con icona', zp_g, C, 'Tre card per riga con icona, titolo e testo. Aggiungi la classe cols-2 per due per riga.')
pattern('prodotto-passi', 'Prodotto: passi numerati', zp_s, C, 'Passi affiancati: il numero lo mette il tema.')
pattern('prodotto-confronto', 'Prodotto: tabella di confronto', zp_t, C, 'Tabella con intestazioni gialle.')
pattern('prodotto-riquadro', 'Prodotto: riquadro in evidenza', zp_p, C, 'Paragrafo con bordo giallo a sinistra.')
pattern('prodotto-invito', 'Prodotto: invito finale', zp_c, C, 'Riquadro centrato con pulsante.')
pattern('prodotto-schermate', 'Prodotto: testo e schermata del telefono', zp_f, C, 'Righe alternate di testo e schermata dentro la cornice del telefono.')
pattern('prodotto-piani', 'Prodotto: tre piani', zp_pl, C, 'Tre riquadri affiancati, quello centrale in evidenza.')

# ---------------------------------------------------------------- PATTERN: pagine intere
P = 'zaramella-pagine'
pattern('pagina-indice-prodotti', 'Pagina: indice dei prodotti', PRODOTTI, P, 'Apertura, elenco automatico dei prodotti e invito finale. Modello «Pagina libera a tutta larghezza».', page=True)
pattern('pagina-prodotto', 'Pagina: prodotto', join([zp_h, zp_g, zp_s, zp_t, zp_p, zp_c]), P, 'Scheletro di una pagina prodotto. Modello «Pagina prodotto».', page=True)
print('ok', len(os.listdir(ROOT)), 'pattern')
