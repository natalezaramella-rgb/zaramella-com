=== Zaramella Base ===
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Version: 0.1.0

Tema a blocchi di base per Zaramella Consulting.

Nel tema c'e' solo l'aspetto: stili (style.css, theme.json), modelli
(templates/), testata e piede (parts/) e componenti riusabili (patterns/).
I contenuti stanno nelle pagine di WordPress. Le funzioni del sito (blocchi
dinamici, menu, modulo di contatto, vCard, SEO, anti-spam) stanno nel plugin
Zaramella Core, che va tenuto attivo.

Modelli di pagina:
- Predefinito: pagina di testo stretta, con titolo e data di aggiornamento.
- Pagina libera a tutta larghezza: nessun titolo, le sezioni si compongono
  liberamente (home, indice prodotti).
- Pagina prodotto: pagina larga con i componenti "Zaramella: pagina prodotto".

I componenti si inseriscono dall'editor: "+" > Pattern > Zaramella.
Le classi storiche (section, container, zp-card, ...) restano valide e si
mettono nel campo "Classi CSS aggiuntive" dei blocchi.
