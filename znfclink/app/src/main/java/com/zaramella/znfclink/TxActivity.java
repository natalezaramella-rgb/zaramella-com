package com.zaramella.znfclink;

import android.app.Activity;
import android.content.ComponentName;
import android.content.pm.PackageManager;
import android.nfc.NfcAdapter;
import android.nfc.cardemulation.CardEmulation;
import android.os.Build;
import android.os.Bundle;

/**
 * Base delle schermate: mentre una schermata e' in primo piano tiene attiva la trasmissione
 * (se l'interruttore e' acceso) e da' la precedenza a questa app sulle altre app NFC.
 * Rif. docs/ANALISI.md, UC-001, regole RB-06 e RB-07, decisione D-03.
 */
abstract class TxActivity extends Activity {

    protected NfcAdapter nfc;
    protected boolean resumed;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        nfc = NfcAdapter.getDefaultAdapter(this);
    }

    @Override
    protected void onResume() {
        super.onResume();
        resumed = true;
        TxState.appInForeground = true;
        TxState.publishing = publishes();
        applyRouting();
    }

    @Override
    protected void onPause() {
        setRouting(false);
        resumed = false;
        TxState.appInForeground = false;
        TxState.publishing = false;
        super.onPause();
    }

    protected boolean nfcAvailable() {
        return nfc != null
                && getPackageManager().hasSystemFeature(PackageManager.FEATURE_NFC_HOST_CARD_EMULATION);
    }

    protected boolean nfcEnabled() {
        try {
            return nfcAvailable() && nfc.isEnabled();
        } catch (Throwable error) {
            return false;
        }
    }

    /** Vero per le schermate che pubblicano una scheda (scheda e QR a tutto schermo). */
    protected boolean publishes() {
        return false;
    }

    protected boolean transmittingNow() {
        Profile active = new Store(this).active();
        return resumed && publishes() && TxState.txNow && nfcEnabled() && active != null && !active.link.isEmpty();
    }

    /** Allinea il telefono allo stato attuale della trasmissione. */
    protected void applyRouting() {
        setRouting(transmittingNow());
    }

    private void setRouting(boolean on) {
        if (nfc == null || !resumed) {
            return;
        }
        try {
            CardEmulation emulation = CardEmulation.getInstance(nfc);
            if (on) {
                emulation.setPreferredService(this, new ComponentName(this, NdefHceService.class));
            } else {
                emulation.unsetPreferredService(this);
            }
        } catch (Throwable ignored) {
            // Alcuni telefoni non supportano la precedenza: la trasmissione funziona comunque.
        }
        // D-03: da Android 15, mentre si trasmette, questo telefono smette di fare da lettore,
        // cosi' tra due Android e' l'altro a leggere il link.
        if (Build.VERSION.SDK_INT >= 35) {
            try {
                if (on) {
                    nfc.setDiscoveryTechnology(this, NfcAdapter.FLAG_READER_DISABLE, NfcAdapter.FLAG_LISTEN_KEEP);
                } else {
                    nfc.resetDiscoveryTechnology(this);
                }
            } catch (Throwable ignored) {
                // Funzione non disponibile su questo telefono: si resta al comportamento normale.
            }
        }
    }
}
