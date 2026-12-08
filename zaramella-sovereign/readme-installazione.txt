ZARAMELLA SOVEREIGN — Tema WordPress custom
=============================================

COS'È
-----
Tema WordPress scritto su misura per replicare il design del sito
https://sovereign-code-craft.base44.app/ (Zaramella Consulting SRL).
Nessun page builder, nessuna dipendenza esterna a parte i Google Fonts
(Space Grotesk, Inter, JetBrains Mono).

COME INSTALLARE UN AGGIORNAMENTO
----------------------------------
1. Backup del sito prima di procedere.
2. Aspetto > Temi > Aggiungi nuovo > Carica tema > carica questo zip.
3. WordPress chiederà se sostituire il tema attivo: conferma.

============================================================
NOVITÀ v1.1.0 — HOMEPAGE MODIFICABILE CON L'EDITOR STANDARD
============================================================

Prima di questa versione, tutti i testi della homepage erano scritti
nel codice del tema (front-page.php), che veniva usato SEMPRE per la
home, ignorando le Impostazioni > Lettura di WordPress. Questo rendeva
impossibile modificare i testi con l'editor normale.

Da questa versione:
- front-page.php non esiste più: il tema rispetta pienamente le
  Impostazioni > Lettura, come qualsiasi tema WordPress normale.
- Puoi creare nuove pagine normalmente da Pagine > Aggiungi nuova:
  useranno il modello semplice di default.
- La homepage "ricca" (con workflow, servizi, timeline animata ecc.)
  è ora un MODELLO DI PAGINA chiamato "Homepage Sovereign",
  selezionabile per qualsiasi pagina dal pannello laterale
  "Attributi pagina" > Modello.
- I testi di quella pagina (titoli e paragrafi) sono scritti con
  l'editor a blocchi standard di WordPress, dentro blocchi "Gruppo"
  con una Ancora HTML specifica (vedi convenzione sotto). Se un
  blocco non è presente, il tema mostra automaticamente il testo
  originale di default: il sito non si rompe mai.

CONFIGURAZIONE INIZIALE (da fare una sola volta)
---------------------------------------------------
1. Pagine > Aggiungi nuova. Titolo, ad es. "Home".
2. Pannello laterale destro > Attributi pagina > Modello >
   seleziona "Homepage Sovereign".
3. Costruisci il contenuto seguendo la convenzione qui sotto (o,
   più semplice: pubblica la pagina anche vuota — il sito mostrerà
   comunque tutti i testi originali come default, poi torni a
   modificarli con calma blocco per blocco).
4. Pubblica la pagina.
5. Impostazioni > Lettura > "La tua homepage mostra" > Una pagina
   statica > Pagina principale = la pagina appena creata > Salva.

CONVENZIONE PER MODIFICARE I TESTI
--------------------------------------
Ogni testo modificabile vive dentro un blocco "Gruppo" a cui è stata
assegnata un'Ancora HTML (nel pannello del blocco: icona ingranaggio
> Avanzate > "Ancora HTML"). Dentro il Gruppo, nell'ordine indicato,
ci sono blocchi Titolo e Paragrafo.

Per evidenziare una parola in giallo dentro un titolo (come "su
misura" o "tuo" nell'originale): selezionala nell'editor e premi
Grassetto (Ctrl/Cmd+B). Il tema la converte automaticamente nel
colore di accento — non serve altro.

Elenco delle ancore disponibili e cosa contengono:

  hero                    -> Titolo (H1) + Paragrafo
  workflow-intro          -> Titolo (H2) + Paragrafo
  workflow-phase-1 .. 5   -> Paragrafo (etichetta fase, es. "Fase 01
                             The Acoustic Phase") + Titolo (nome
                             fase) + Paragrafo (descrizione) +
                             Paragrafo (frase breve/tag)
  services-intro          -> Titolo (H2) + Paragrafo
  service-1 .. 4          -> Paragrafo (etichetta tipo
                             "AI_AUGMENTED_DEV") + Titolo + Paragrafo
                             (descrizione)
  perpetual-zero          -> Titolo (H3) + Paragrafo
  sovranita               -> Titolo (H2) + Paragrafo
  sovranita-feat-1 / 2    -> Titolo (H4) + Paragrafo
  contatto-intro          -> Titolo (H2) + Paragrafo
  activities-intro        -> Titolo (H2) + Paragrafo
  activity-1 .. 4         -> Titolo (H4) + Paragrafo

COSA NON È MODIFICABILE DALL'EDITOR (per scelta, non per limite)
---------------------------------------------------------------------
Le piccole etichette tecniche in stile terminale (es. "// Focus
Principale", "AI-ENGINE", "// Velocità di esecuzione", i dati di
contatto ragione sociale/email/p.iva, le icone di ogni voce)
restano fisse nel tema: sono legate a ID/animazioni JS specifiche
o sono elementi di design system, non testo editoriale. Se vuoi
cambiarle, chiedimelo e aggiorno il file
page-templates/homepage-sovereign.php.
Non puoi aggiungere una 6a fase del workflow o una 5a card servizi
dall'editor: il numero di voci è fisso nel layout. Se ti serve
aggiungerne, chiedimelo.

IL FORM DI CONTATTO
--------------------
Il form invia le richieste via wp_mail() all'indirizzo email
amministratore del sito (Impostazioni > Generali > Indirizzo email
amministrazione). Su hosting condiviso, per affidabilità, installa
il plugin gratuito "WP Mail SMTP" collegato a una vera casella email.

CRONOLOGIA VERSIONI PRECEDENTI (riassunto)
----------------------------------------------
- v1.0.1: fix titolo pagina / meta description mancanti.
- v1.0.2: creazione automatica del menu di navigazione corretto.
- v1.0.3: animazione sequenziale della riga dei 5 cerchi (Workflow).
- v1.0.4: durata dell'animazione dei 5 cerchi sincronizzata a 3s totali.
- v1.0.5: timeline verticale legata in continuo allo scroll (pallino
  che segue lo scroll, fix bug di accensione).
- v1.0.6: la timeline verticale si spegne di nuovo risalendo con lo scroll.
- v1.0.7: pannello hero con due metriche vere (percentuale AI + linee
  generate quest'anno).
- v1.0.8: il contatore delle linee generate non può più diminuire
  ricaricando la pagina (tetto annuo salvato una sola volta).
- v1.0.9: LIVE, percentuale e contatore attivi solo Lun-Ven 8:30-17:30.
- v1.1.0: homepage modificabile con l'editor standard.
- v1.1.1: nuova illustrazione (certificato di proprietà del codice)
  al posto del vecchio sigillo astratto nella sezione Sovranità.
- v1.1.2: 4 nuove illustrazioni contestualizzate per i box della
  sezione Servizi (chip AI, flowchart+lente, blueprint, razzo),
  al posto delle 4 icone lineari generiche.
- v1.1.3: collegamento diretto a WhatsApp — pulsante flottante su
  tutte le pagine + box dedicato nella sezione Contatto. Numero e
  messaggio precompilato sono in cima a functions.php
  (ZS_WHATSAPP_NUMBER e ZS_WHATSAPP_TEXT).
- v1.1.4: protezione anti-bot. Form di contatto: honeypot (già
  presente) + trappola temporale (min. 3s fra caricamento e invio)
  + verifica matematica + limite di 6 invii/ora per indirizzo IP.
  WhatsApp: link offuscato in base64 nel codice sorgente, ricostruito
  solo via JavaScript nel browser di un visitatore reale.
- v1.1.5: 2 nuove illustrazioni contestualizzate per i box sotto
  "Il codice è tuo" (file di codice con freccia in uscita; simbolo
  di rinnovo sbarrato per "nessun canone"), in stile coerente con
  le illustrazioni servizi/certificato già aggiornate.
- v1.1.6: nella riga dei 5 cerchi (Workflow), il pallino/barra ora
  prosegue fino alla fine reale del filetto invece di fermarsi al
  centro del cerchio 05, sempre entro i 3 secondi totali già
  sincronizzati (il cerchio 05 si accende comunque al momento
  giusto, solo il tratto finale di percorso arriva più in fondo).
- v1.1.7: nuovo claim hero — "Prototipo in giorni. Proprietà per
  sempre." al posto del precedente ("costruito con intelligenza
  artificiale") diventato scontato. Aggiornato il testo di
  fallback nel tema; il testo effettivo mostrato dipende comunque
  da cosa c'è scritto nel blocco "hero" della pagina Home.
- v1.1.8: stile dedicato per le pagine generiche (page.php) — usato
  per l'Informativa Privacy: titoli, liste e link dentro il
  contenuto ora seguono la palette e i font del sito, con data di
  ultimo aggiornamento automatica. Aggiunto link "Informativa
  Privacy" nel footer.
- v1.1.9: supporto pagine bilingue (usato per l'Informativa
  Privacy). Se una pagina contiene due blocchi "Gruppo" con ancora
  "it-content" e "en-content", in cima compaiono due bandierine
  IT/EN che scorrono alla rispettiva sezione della stessa pagina.

- 25/11/2026 09:44 (v1.2.0, modifica fatta dall'editor del tema): nuovo
  posizionamento "consulenti, prima che sviluppatori". Title della
  home invertito (consulenza prima di software su misura). La
  sezione Attività diventa "Il mestiere", sale subito dopo il
  Workflow e passa da 6 a 4 card (ancore activity-1 .. 4). La
  sezione Servizi diventa "Lo strumento", con le card riordinate
  (Studio dei Processi per prima).

- 25/11/2026 10:10: nuovo claim hero "Partiamo da ciò che serve: prototipo in
  giorni, proprietà per sempre." e sottotitolo aggiornato (blocco
  "hero" della pagina Home). Meta description e descrizione social
  della home riscritte, frase del blocco contatti aggiornata, voci
  di menu "Attività" e "Servizi" rinominate in "Consulenza" e
  "Software" e invertite di ordine.

- 25/11/2026 10:41: ancore delle sezioni rinominate, #attivita diventa
  #consulenza e #servizi diventa #software (sezioni della home, menu,
  footer, regole del plugin Redirection). Le vecchie ancore restano
  come segnaposto nascosti, così i link già in giro funzionano.
  Su mobile ridotto lo spazio sopra il claim.

- 08/12/2026 19:45 (v1.3.0): in home restano quattro box prodotto
  (WMS-Android, ZPlanner, Zequa, AgenziaRete) piu' il box "Tutti i
  prodotti" che porta alla nuova pagina indice /prodotti/ (modello di
  pagina "Prodotti — indice", page-templates/prodotti.php). L'elenco
  resta unico in zs_products() di functions.php: 'home' => true decide
  quali prodotti compaiono in home; aggiunto il prodotto WP MCP.
  Su mobile nuova barra fissa in fondo pagina con le icone di
  Consulenza, Software, Sovranita', Prodotti (pagina indice), Contatto
  e vCard (/vcard/); il pulsante WhatsApp sale sopra la barra.
  Corretto il menu mobile: il pannello restava alto 72px e le voci
  uscivano senza sfondo sopra il testo della pagina.
  Da questa versione i sorgenti stanno su GitHub
  (natalezaramella-rgb/zaramella-com, ramo theme) e lo ZIP da
  installare nell'archivio wp-plugins-repo, cartella themes/.

- 08/12/2026 19:55 (v1.3.1): nella pagina /vcard, accanto a "Chiama" e
  "WhatsApp", nuovo box "WWW" che porta alla home del sito.

- 08/12/2026 20:00 (v1.3.2): pagina /vcard con caratteri un po' piu'
  grandi, sempre in una sola schermata; tolta la riga in alto in stile
  terminale (pallino giallo e "natale@zaramella:~$ ./vcard"); davanti
  alle etichette delle righe un pallino giallo al posto del "$".

- 08/12/2026 21:10 (v1.3.3): nella pagina /vcard quarto box "QR" dopo
  "WWW": apre il QR code a tutto schermo su fondo nero, sopra la pagina,
  per farlo inquadrare o fotografare. L'immagine e' in
  assets/img/vcard-qr.png (ritagliata dai bordi neri); per cambiarla
  basta sostituire quel file.

- 08/12/2026 23:05 (v1.4.0): nuovo prodotto ZNfcLink nell'elenco
  (zs_products), quindi nella pagina /prodotti/, nel footer e nei dati
  strutturati. Le pagine prodotto si possono ora scrivere anche via WP
  MCP: gli stili .zp-* stanno in style.css, l'animazione di comparsa in
  main.js, icone e illustrazioni si richiamano con gli shortcode
  [zs_ico nome] e [zs_art nome] (elenchi in inc/prodotti.php). Le
  pagine prodotto gia' pubblicate non cambiano. Se il campo
  zs_seo_description e' vuoto, la meta description e' il Riassunto
  della pagina.

- 08/12/2026 (v1.5.0): nuovo prodotto Kiosk Launcher nell'elenco
  (zs_products), quindi nella pagina /prodotti/, nel footer e nei dati
  strutturati; la sua pagina ha slug kiosk-launcher. Nuove icone per le
  pagine prodotto (apps, eye, restart, tablet, hint, switch) e nuova
  illustrazione [zs_art kiosk].

NOTE SULLA PROTEZIONE ANTI-BOT (v1.1.4)
--------------------------------------------
- Se in futuro installi un plugin di cache a pagina intera (es. WP
  Rocket, LiteSpeed Cache), la pagina "Home" con il form va esclusa
  dalla cache, altrimenti numeri della verifica matematica e nonce
  diventerebbero statici per tutti i visitatori (problema comune a
  qualsiasi form dinamico, non specifico di questa protezione).
- Il limite di 6 invii/ora per IP è pensato per un piccolo sito
  aziendale; se in futuro ricevi molte richieste legittime in poco
  tempo (es. campagna pubblicitaria) e qualcuno resta bloccato,
  dimmelo e alzo la soglia.

NOTE
----
- Il tema non include uno "screenshot.png" per l'anteprima nella
  lista Temi: e puramente estetico, non blocca l'installazione.
- Il grafico "Ownership Seal" nella sezione Sovranità e
  un'interpretazione stilizzata (SVG), non un asset scaricato dal
  sito originale (che e protetto da copyright del builder Base44).
- Tutte le icone sono SVG inline scritte da zero (inc/icons.php),
  nessuna libreria icone esterna caricata.
