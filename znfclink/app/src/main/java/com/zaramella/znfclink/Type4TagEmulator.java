package com.zaramella.znfclink;

import java.util.Arrays;

/**
 * Emula un tag NFC Forum Tipo 4 di sola lettura che contiene un messaggio NDEF.
 * Riceve i comandi APDU del lettore e restituisce le risposte; non usa classi Android.
 * Rif. docs/ANALISI.md, UC-001 (Trasmettere il link via NFC), regole RB-01 e RB-02.
 */
final class Type4TagEmulator {

    /** Identificativo dell'applicazione NDEF dei tag Tipo 4 (versione 2.0). */
    static final byte[] NDEF_AID = {(byte) 0xD2, 0x76, 0x00, 0x00, (byte) 0x85, 0x01, 0x01};

    static final byte[] SW_OK = {(byte) 0x90, 0x00};
    static final byte[] SW_FILE_NOT_FOUND = {0x6A, (byte) 0x82};
    static final byte[] SW_WRONG_LENGTH = {0x67, 0x00};
    static final byte[] SW_WRONG_OFFSET = {0x6B, 0x00};
    static final byte[] SW_NOT_ALLOWED = {0x69, (byte) 0x86};
    static final byte[] SW_READ_ONLY = {0x69, (byte) 0x82};
    static final byte[] SW_INS_NOT_SUPPORTED = {0x6D, 0x00};

    private static final int FILE_CC = 0xE103;
    private static final int FILE_NDEF = 0xE104;

    private final byte[] ccFile;
    private final byte[] ndefFile;

    private boolean applicationSelected;
    private byte[] selectedFile;
    private boolean ndefRead;

    Type4TagEmulator(byte[] ndefMessage) {
        // File NDEF: due byte di lunghezza (NLEN) seguiti dal messaggio.
        ndefFile = new byte[ndefMessage.length + 2];
        ndefFile[0] = (byte) ((ndefMessage.length >>> 8) & 0xFF);
        ndefFile[1] = (byte) (ndefMessage.length & 0xFF);
        System.arraycopy(ndefMessage, 0, ndefFile, 2, ndefMessage.length);

        int maxSize = Math.max(ndefFile.length, 0x00FF);
        // Capability Container: versione 2.0, lettura a blocchi di 59 byte, file NDEF E104,
        // lettura libera (00), scrittura negata (FF).
        ccFile = new byte[]{
                0x00, 0x0F, 0x20, 0x00, 0x3B, 0x00, 0x34,
                0x04, 0x06, (byte) 0xE1, 0x04,
                (byte) ((maxSize >>> 8) & 0xFF), (byte) (maxSize & 0xFF),
                0x00, (byte) 0xFF
        };
    }

    /** Vero se il comando e' la selezione di un'applicazione per nome (inizio di una lettura). */
    static boolean isSelectApplication(byte[] apdu) {
        return apdu != null && apdu.length >= 5
                && (apdu[1] & 0xFF) == 0xA4 && (apdu[2] & 0xFF) == 0x04;
    }

    /** Elabora un comando del lettore e restituisce la risposta, parola di stato compresa. */
    byte[] process(byte[] apdu) {
        if (apdu == null || apdu.length < 4) {
            return SW_WRONG_LENGTH.clone();
        }
        int ins = apdu[1] & 0xFF;
        switch (ins) {
            case 0xA4:
                return select(apdu);
            case 0xB0:
                return readBinary(apdu);
            case 0xD6:
                // RB-02: il tag e' di sola lettura, nessuno puo' riscrivere il link.
                return SW_READ_ONLY.clone();
            default:
                return SW_INS_NOT_SUPPORTED.clone();
        }
    }

    /** Vero una sola volta dopo che il lettore ha letto tutto il messaggio NDEF. */
    boolean consumeNdefRead() {
        boolean value = ndefRead;
        ndefRead = false;
        return value;
    }

    private byte[] select(byte[] apdu) {
        if (apdu.length < 5) {
            return SW_WRONG_LENGTH.clone();
        }
        int p1 = apdu[2] & 0xFF;
        int lc = apdu[4] & 0xFF;
        if (apdu.length < 5 + lc) {
            return SW_WRONG_LENGTH.clone();
        }
        byte[] data = Arrays.copyOfRange(apdu, 5, 5 + lc);
        if (p1 == 0x04) {
            applicationSelected = Arrays.equals(data, NDEF_AID);
            selectedFile = null;
            return applicationSelected ? SW_OK.clone() : SW_FILE_NOT_FOUND.clone();
        }
        if (p1 == 0x00 && lc == 2 && applicationSelected) {
            int fileId = ((data[0] & 0xFF) << 8) | (data[1] & 0xFF);
            if (fileId == FILE_CC) {
                selectedFile = ccFile;
                return SW_OK.clone();
            }
            if (fileId == FILE_NDEF) {
                selectedFile = ndefFile;
                return SW_OK.clone();
            }
        }
        return SW_FILE_NOT_FOUND.clone();
    }

    private byte[] readBinary(byte[] apdu) {
        if (selectedFile == null) {
            return SW_NOT_ALLOWED.clone();
        }
        if (apdu.length < 5) {
            return SW_WRONG_LENGTH.clone();
        }
        int p1 = apdu[2] & 0xFF;
        if ((p1 & 0x80) != 0) {
            return SW_WRONG_OFFSET.clone();
        }
        int offset = (p1 << 8) | (apdu[3] & 0xFF);
        int le = apdu[4] & 0xFF;
        if (le == 0) {
            le = 256;
        }
        if (offset >= selectedFile.length) {
            return SW_WRONG_OFFSET.clone();
        }
        int length = Math.min(le, selectedFile.length - offset);
        byte[] response = new byte[length + 2];
        System.arraycopy(selectedFile, offset, response, 0, length);
        response[length] = (byte) 0x90;
        response[length + 1] = 0x00;
        if (selectedFile == ndefFile && offset + length >= ndefFile.length && offset + length > 2) {
            ndefRead = true;
        }
        return response;
    }
}
