package com.zaramella.znfclink;

import android.nfc.cardemulation.HostApduService;
import android.os.Bundle;

/**
 * Servizio di emulazione carta (HCE): quando un lettore NFC si avvicina, risponde come un tag
 * che contiene il link impostato dall'utente.
 * Rif. docs/ANALISI.md, UC-001 (Trasmettere il link via NFC) e UC-002 (Sempre attivo).
 */
public class NdefHceService extends HostApduService {

    private Type4TagEmulator emulator;

    @Override
    public byte[] processCommandApdu(byte[] commandApdu, Bundle extras) {
        // Ogni lettura comincia con la selezione dell'applicazione: si riparte dalle impostazioni attuali.
        if (Type4TagEmulator.isSelectApplication(commandApdu)) {
            emulator = createEmulator();
        }
        if (emulator == null) {
            return Type4TagEmulator.SW_FILE_NOT_FOUND.clone();
        }
        byte[] response = emulator.process(commandApdu);
        if (emulator.consumeNdefRead()) {
            new Store(this).setLastRead(System.currentTimeMillis());
            TxState.notifyRead();
        }
        return response;
    }

    @Override
    public void onDeactivated(int reason) {
        emulator = null;
    }

    /** Restituisce null quando non si deve trasmettere (RB-07) o non c'e' una scheda con un link. */
    private Type4TagEmulator createEmulator() {
        Store store = new Store(this);
        Profile active = store.active(); // RB-10: la scheda pubblicata per ultima
        if (active == null || active.link.isEmpty() || !TxState.shouldTransmit(store.isAlwaysOn())) {
            return null;
        }
        return new Type4TagEmulator(NdefUri.encodeMessage(active.link));
    }
}
