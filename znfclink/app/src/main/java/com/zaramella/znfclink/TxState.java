package com.zaramella.znfclink;

/**
 * Stato della trasmissione condiviso tra le schermate e il servizio NFC (stesso processo).
 * Rif. docs/ANALISI.md, UC-001 e UC-002, regole RB-06 e RB-07.
 */
final class TxState {

    /** Chi vuole sapere quando un altro telefono ha letto il link. */
    interface Listener {
        void onLinkRead();
    }

    /** Interruttore "Trasmetti ora": torna acceso ogni volta che l'app viene aperta (RB-06). */
    static volatile boolean txNow = true;
    /** Vero mentre una schermata dell'app e' in primo piano. */
    static volatile boolean appInForeground;
    static volatile Listener listener;

    private TxState() {
    }

    /**
     * RB-07: con l'app in primo piano decide l'interruttore "Trasmetti ora";
     * con l'app chiusa o in secondo piano decide l'opzione "Sempre attivo".
     */
    static boolean shouldTransmit(boolean alwaysOn) {
        return appInForeground ? txNow : alwaysOn;
    }

    static void notifyRead() {
        Listener l = listener;
        if (l != null) {
            l.onLinkRead();
        }
    }
}
