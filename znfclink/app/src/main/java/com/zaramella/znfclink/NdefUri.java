package com.zaramella.znfclink;

import java.io.ByteArrayOutputStream;
import java.nio.charset.StandardCharsets;

/**
 * Costruisce il messaggio NDEF con un solo record URI (NFC Forum "URI Record Type Definition").
 * Java puro, senza classi Android, cosi' e' coperto dai test a ogni compilazione.
 * Rif. docs/ANALISI.md, UC-001 (Trasmettere il link via NFC), regola RB-03.
 */
final class NdefUri {

    /** Prefissi abbreviati previsti dallo standard: il codice e' l'indice nell'elenco. */
    private static final String[] PREFIXES = {
            "", "http://www.", "https://www.", "http://", "https://"
    };

    private NdefUri() {
    }

    /** Restituisce il messaggio NDEF (un record URI) per il link indicato. */
    static byte[] encodeMessage(String url) {
        int code = 0;
        String rest = url;
        // Si sceglie il prefisso piu' lungo che combacia: "https://www." prima di "https://".
        for (int i = 1; i < PREFIXES.length; i++) {
            if (url.startsWith(PREFIXES[i]) && PREFIXES[i].length() > PREFIXES[code].length()) {
                code = i;
                rest = url.substring(PREFIXES[i].length());
            }
        }
        byte[] tail = rest.getBytes(StandardCharsets.UTF_8);
        int payloadLength = tail.length + 1;

        ByteArrayOutputStream out = new ByteArrayOutputStream();
        boolean shortRecord = payloadLength <= 255;
        // MB=1, ME=1, SR secondo la lunghezza, TNF=0x01 (tipo "well known").
        out.write(shortRecord ? 0xD1 : 0xC1);
        out.write(0x01); // lunghezza del tipo
        if (shortRecord) {
            out.write(payloadLength);
        } else {
            out.write((payloadLength >>> 24) & 0xFF);
            out.write((payloadLength >>> 16) & 0xFF);
            out.write((payloadLength >>> 8) & 0xFF);
            out.write(payloadLength & 0xFF);
        }
        out.write(0x55); // tipo 'U'
        out.write(code);
        out.write(tail, 0, tail.length);
        return out.toByteArray();
    }
}
