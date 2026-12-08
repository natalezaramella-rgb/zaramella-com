package com.zaramella.znfclink;

import java.net.URI;
import java.net.URISyntaxException;

/**
 * Regole sul link che l'utente imposta.
 * Rif. docs/ANALISI.md, UC-003 (Impostare il link), regole RB-04 e RB-05.
 */
final class LinkRules {

    /** Lunghezza massima accettata: resta ben dentro la capienza del tag emulato. */
    static final int MAX_LENGTH = 500;

    private LinkRules() {
    }

    /** Link senza "https://" e senza barra finale, come lo si legge sulla scheda. */
    static String shortLabel(String link) {
        if (link == null) {
            return "";
        }
        String text = link.trim();
        int scheme = text.indexOf("://");
        if (scheme >= 0) {
            text = text.substring(scheme + 3);
        }
        if (text.startsWith("www.")) {
            text = text.substring(4);
        }
        while (text.endsWith("/")) {
            text = text.substring(0, text.length() - 1);
        }
        return text;
    }

    /**
     * Ripulisce il testo scritto dall'utente e lo restituisce come link completo,
     * oppure null se non e' un indirizzo web valido.
     */
    static String normalize(String input) {
        if (input == null) {
            return null;
        }
        String text = input.trim();
        if (text.isEmpty() || text.length() > MAX_LENGTH) {
            return null;
        }
        for (int i = 0; i < text.length(); i++) {
            if (Character.isWhitespace(text.charAt(i))) {
                return null;
            }
        }
        // RB-04: senza "http://" o "https://" si assume https.
        if (!text.contains("://")) {
            text = "https://" + text;
        }
        URI uri;
        try {
            uri = new URI(text);
        } catch (URISyntaxException e) {
            return null;
        }
        String scheme = uri.getScheme();
        if (scheme == null) {
            return null;
        }
        scheme = scheme.toLowerCase(java.util.Locale.ROOT);
        // RB-05: solo indirizzi web; altri schemi (tel:, file:, intent: ...) sono rifiutati.
        if (!scheme.equals("http") && !scheme.equals("https")) {
            return null;
        }
        String host = uri.getHost();
        if (host == null || host.isEmpty() || !host.contains(".") || host.startsWith(".") || host.endsWith(".")) {
            return null;
        }
        if (text.length() > MAX_LENGTH) {
            return null;
        }
        return scheme + text.substring(scheme.length());
    }
}
