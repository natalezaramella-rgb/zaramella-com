# ZNfcLink — Analisi funzionale

Documento creato l'08/12/2026 alle 21:15. Ogni aggiunta successiva va marcata con data e ora.
Nel codice i commenti rimandano ai codici di questo documento (UC-nnn, RB-nn, D-nn).

## 1. Contesto

ZNfcLink è un'app Android che fa comportare il telefono come un tag NFC di sola lettura contenente un link. Chi avvicina il proprio telefono vede aprirsi il link, senza installare nulla. Quando l'NFC non è disponibile o non funziona, lo stesso link si condivide con un QR code a tutto schermo.

Stato (08/12/2026 21:15): versione 0.9.0. La logica è coperta da test automatici; il comportamento NFC su telefoni reali **non è ancora stato provato** (vedi capitolo 10).

Aggiornamento dell'08/12/2026 21:45, versione 0.10.0: l'app gestisce **più link**. Ogni link ha una scheda con nome, logo, QR code e contatti facoltativi (UC-007, UC-008, UC-009). Dove i casi d'uso qui sotto parlano «del link» si intende il link della scheda pubblicata.

## 2. Attori

- **Utente**: chi ha l'app e vuole condividere il proprio link.
- **Ricevente**: chi avvicina il proprio telefono o inquadra il QR. Non usa l'app.

## 3. Casi d'uso

### UC-001 — Trasmettere il link via NFC (priorità alta)
- **Trigger**: l'Utente apre l'app.
- **Precondizioni**: link impostato (UC-003); NFC presente e acceso.
- **Flusso principale**: 1) l'app si apre e la trasmissione si accende da sola; 2) il Ricevente appoggia il telefono; 3) il suo telefono legge il tag emulato e propone o apre il link; 4) l'app mostra che il link è stato letto e ne registra l'ora.
- **Flussi alternativi**: a) l'Utente spegne «Trasmetti ora»: finché l'app resta aperta non si trasmette nulla; b) NFC spento: l'app lo segnala e offre il pulsante per le impostazioni; c) NFC assente: l'app lo segnala e resta utilizzabile il QR (UC-004); d) link non impostato: l'app invita a impostarlo.
- **Postcondizioni**: ora dell'ultima lettura salvata sul telefono.
- **Criteri di accettazione**: a ogni apertura l'interruttore è acceso; il lettore riceve esattamente il link salvato; con l'interruttore spento il lettore non riceve nulla.
- **Test**: `Type4TagEmulatorTest`, `NdefUriTest`. Prova su telefoni reali: da fare.

### UC-002 — Sempre attivo (priorità alta)
- **Trigger**: l'Utente accende «Sempre attivo».
- **Flusso principale**: da quel momento il link viene trasmesso anche con l'app chiusa, ogni volta che lo schermo è acceso (anche bloccato).
- **Flussi alternativi**: l'Utente spegne l'opzione: con l'app chiusa non si trasmette più.
- **Criteri di accettazione**: con l'opzione spenta e l'app chiusa il lettore non riceve nulla; con l'opzione accesa sì.
- **Limite noto**: a schermo spento Android non trasmette.

### UC-003 — Impostare il link (priorità alta)
- **Flusso principale**: l'Utente scrive l'indirizzo e tocca «Salva il link»; l'app lo controlla, lo completa e lo salva.
- **Flussi alternativi**: indirizzo non valido: l'app lo segnala e non salva.
- **Test**: `LinkRulesTest`.

### UC-004 — Mostrare il QR code (priorità alta)
- **Flusso principale**: la schermata principale mostra sempre il QR; toccandolo si apre a tutto schermo, su fondo nero e con luminosità al massimo; un tocco lo chiude.
- **Note**: senza immagine propria (UC-005) il QR è generato dal link, giallo su nero. Mentre il QR è a tutto schermo la trasmissione NFC continua.

### UC-005 — Usare una propria immagine QR (priorità media)
- **Flusso principale**: l'Utente sceglie un'immagine dalle foto o dai file; l'app la copia nella propria area privata e la usa al posto del QR generato.
- **Flussi alternativi**: «Torna al QR generato» elimina l'immagine; immagine illeggibile o oltre 20 MB: rifiutata.
- **Test**: `ImageTrimTest`.

### UC-006 — Leggere la guida (priorità media)
- **Flusso principale**: da «Come funziona» si apre la guida, in italiano o inglese secondo la lingua del telefono.

### UC-007 — Gestire i link (priorità alta) — aggiunto l'08/12/2026 21:45
- **Trigger**: l'Utente apre le Impostazioni (icona in alto nella scheda o nella scelta).
- **Flusso principale**: 1) «Aggiungi un link»; 2) l'Utente scrive il link (obbligatorio) e, se vuole, il nome della scheda, un logo, una propria immagine QR e i contatti; 3) «Salva».
- **Flussi alternativi**: a) modifica di un link esistente toccandolo nell'elenco; b) eliminazione, con conferma: spariscono anche logo e immagine QR; c) link non valido: segnalato, non si salva.
- **Dati della scheda**: nome della scheda, link, logo e modo di mostrarlo (così com'è, giallo, su fondo bianco), QR sì/no e immagine QR, nome, cognome, qualifica, azienda, telefono, email, seconda email, sito web, LinkedIn, sede, partita IVA. Tutti facoltativi tranne il link.
- **Criteri di accettazione**: i link restano dopo la chiusura dell'app; chi aveva un solo link nella 0.9.0 lo ritrova come prima scheda.
- **Test**: `ProfileTest`, `LinkRulesTest`.

### UC-008 — Scegliere il link all'apertura (priorità alta) — aggiunto l'08/12/2026 21:45
- **Flusso principale**: con più link, all'apertura l'app chiede quale pubblicare; ogni voce mostra la miniatura del logo, se c'è, altrimenti l'iniziale, e il nome della scheda con il link.
- **Flussi alternativi**: a) un solo link: si apre direttamente la sua scheda; b) nessun link: si aprono le Impostazioni; c) dalla scheda, il pulsante di cambio riporta alla scelta.

### UC-009 — Mostrare la scheda (priorità alta) — aggiunto l'08/12/2026 21:45
- **Flusso principale**: la scheda mostra in testa il logo, poi nome, qualifica e azienda, i contatti compilati, il link, il riquadro NFC e il riquadro del QR code. Finché la scheda è aperta il link viene trasmesso via NFC (UC-001).
- **Flussi alternativi**: a) un tocco su un contatto lo copia; b) un tocco sul riquadro NFC mette in pausa o riprende la trasmissione, oppure apre le impostazioni se l'NFC è spento; c) un tocco sul riquadro QR lo apre a tutto schermo (UC-004); d) senza contatti la scheda mostra solo nome, link e riquadri.
- **Criteri di accettazione**: compaiono solo i campi compilati; i riquadri NFC e QR restano sempre in vista in fondo allo schermo.

## 4. Regole di business

- **RB-01** Il telefono si presenta come tag NFC Forum Tipo 4 con un solo messaggio NDEF.
- **RB-02** Il tag è di sola lettura: nessun lettore può modificare il link.
- **RB-03** Il messaggio contiene un solo record URI con il link dell'Utente.
- **RB-04** Un link senza `http://` o `https://` viene completato con `https://`.
- **RB-05** Sono accettati solo indirizzi web (http, https), senza spazi, di massimo 500 caratteri.
- **RB-06** La trasmissione si riaccende ogni volta che l'app torna in primo piano.
- **RB-07** Con l'app in primo piano decide «Trasmetti ora»; con l'app chiusa decide «Sempre attivo».
- **RB-08** Dall'immagine QR dell'Utente vengono tolti i bordi scuri, lasciando un piccolo margine.
- **RB-09** (08/12/2026 21:45) Nella scelta, una scheda si riconosce dal nome dato dall'Utente; se manca si usa nome e cognome, poi l'azienda, poi il link.
- **RB-10** (08/12/2026 21:45) La scheda pubblicata è l'ultima aperta: è quella che «Sempre attivo» trasmette ad app chiusa.
- **RB-11** (08/12/2026 21:45) Logo e immagine QR: solo immagini leggibili, di massimo 20 MB, copiate nell'area privata dell'app.

Modifiche dell'08/12/2026 21:45 a regole esistenti: **RB-06** e **RB-07** — con l'app in primo piano si trasmette solo dalla scheda di un link (o dal suo QR a tutto schermo) e solo se la trasmissione non è in pausa; nelle Impostazioni e nella scelta non si trasmette.

## 5. Dati trattati

Tutto resta sul telefono: schede (link, nome, contatti), loghi e immagini QR, scheda pubblicata, opzione «Sempre attivo», ora dell'ultima lettura. L'app non ha account, non contatta server e non chiede permessi oltre all'NFC. Il backup automatico del sistema è disattivato.

## 6. Requisiti non funzionali

- Android 8.0 o successivo (API 26); testi in italiano e inglese.
- Aspetto giallo su nero, coerente con zaramella.com.
- Nessuna dipendenza di rete; una sola libreria esterna (ZXing core, Apache 2.0) per generare il QR.
- (08/12/2026 21:45) Caratteri Space Grotesk, Inter e JetBrains Mono inclusi nell'app (licenza SIL Open Font 1.1), gli stessi del sito.

## 7. Requisiti standard non applicabili

Valutati l'08/12/2026 21:15 e non applicati perché l'app è un'utility locale, per un solo utente, senza server:
multi-tenant, profili e login; audit trail consultabile dall'amministratore; stack Docker/PostgreSQL/Casbin; ISO 27017 e 27018 (servizi cloud). Restano applicati: analisi con casi d'uso, decisioni documentate, riferimenti nel codice, test a ogni compilazione, guida nell'app.

## 8. Dipendenze

UC-001 dipende da UC-003. UC-004 dipende da UC-003 oppure UC-005. UC-002 dipende da UC-001.
(08/12/2026 21:45) UC-008 e UC-009 dipendono da UC-007; UC-001 e UC-004 partono dalla scheda (UC-009).

## 9. Decisioni

- **D-01** (08/12/2026 21:15) Si trasmette un link e non un contatto: è l'unico contenuto che anche gli iPhone leggono senza app.
- **D-02** (08/12/2026 21:15) Java senza librerie di interfaccia: APK piccolo e meno parti da mantenere.
- **D-03** (08/12/2026 21:15) Da Android 15, mentre l'app trasmette, il telefono smette di fare da lettore, così tra due Android è l'altro a leggere. Da verificare sui telefoni.
- **D-04** (08/12/2026 21:15) Il QR generato è giallo su nero, come l'immagine fornita. Alcuni lettori datati potrebbero non leggere i QR a colori invertiti.
- **D-06** (08/12/2026 21:45) La scheda e la scelta del link sono pagine locali dentro l'app (cartella `assets`), mostrate con il componente web di Android: così l'aspetto è identico a quello controllato in anteprima e allo stile del sito. Non caricano nulla da internet e non permettono navigazione.
- **D-07** (08/12/2026 21:45) I campi dei contatti sono gli stessi della pagina zaramella.com/vcard.
- **D-05** (08/12/2026 21:15) Le build di prova sono firmate con una chiave di prova; la chiave di rilascio verrà creata solo dopo conferma e non starà mai nel repository.

## 10. Punti aperti

- Prova su telefoni reali: Android → iPhone, Android → Android, schermo bloccato, «Sempre attivo».
- (08/12/2026 21:45) Le schermate di Impostazioni e modifica non sono state viste su un telefono: aspetto da verificare.
- Chiave di firma di rilascio e pubblicazione (pagina sul sito, eventuale Play Store).
- Le issue GitHub per i casi d'uso non sono state create: si creano quando viene deciso.
