package com.zaramella.znfclink;

/**
 * Un link con la sua scheda: nome, link, QR, logo e contatti facoltativi.
 * Rif. docs/ANALISI.md, UC-007 (Gestire i link) e capitolo 5 (Dati trattati).
 */
final class Profile {

    /** Stili del logo: originale, colorato di giallo, su fondo chiaro. */
    static final int LOGO_ORIGINAL = 0;
    static final int LOGO_YELLOW = 1;
    static final int LOGO_PLATE = 2;

    String id = "";
    /** Nome che l'utente da' alla scheda: serve a riconoscerla nella scelta iniziale. */
    String label = "";
    String link = "";
    boolean showQr = true;
    int logoStyle = LOGO_ORIGINAL;

    // Contatti, tutti facoltativi: gli stessi campi della pagina zaramella.com/vcard.
    String firstName = "";
    String lastName = "";
    String title = "";
    String org = "";
    String phone = "";
    String email = "";
    String email2 = "";
    String web = "";
    String linkedin = "";
    String address = "";
    String vat = "";

    /** Nome da mostrare nella scelta: quello dato dall'utente, altrimenti persona, azienda o link (RB-09). */
    String displayLabel() {
        if (!label.trim().isEmpty()) {
            return label.trim();
        }
        String person = (firstName.trim() + " " + lastName.trim()).trim();
        if (!person.isEmpty()) {
            return person;
        }
        if (!org.trim().isEmpty()) {
            return org.trim();
        }
        return LinkRules.shortLabel(link);
    }
}
