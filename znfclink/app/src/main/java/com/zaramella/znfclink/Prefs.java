package com.zaramella.znfclink;

import android.content.Context;
import android.content.SharedPreferences;
import java.io.File;

/**
 * Impostazioni salvate sul telefono. Nessun dato esce dal dispositivo.
 * Rif. docs/ANALISI.md, capitolo 5 (Dati trattati).
 */
final class Prefs {

    private static final String FILE = "znfclink";
    private static final String KEY_LINK = "link";
    private static final String KEY_ALWAYS_ON = "alwaysOn";
    private static final String KEY_LAST_READ = "lastRead";
    private static final String CUSTOM_QR_FILE = "qr_custom";

    private final SharedPreferences prefs;

    Prefs(Context context) {
        prefs = context.getApplicationContext().getSharedPreferences(FILE, Context.MODE_PRIVATE);
    }

    String getLink() {
        return prefs.getString(KEY_LINK, "");
    }

    void setLink(String link) {
        prefs.edit().putString(KEY_LINK, link).apply();
    }

    boolean isAlwaysOn() {
        return prefs.getBoolean(KEY_ALWAYS_ON, false);
    }

    void setAlwaysOn(boolean value) {
        prefs.edit().putBoolean(KEY_ALWAYS_ON, value).apply();
    }

    long getLastRead() {
        return prefs.getLong(KEY_LAST_READ, 0L);
    }

    void setLastRead(long millis) {
        prefs.edit().putLong(KEY_LAST_READ, millis).apply();
    }

    /** File interno con l'immagine QR scelta dall'utente (UC-005). */
    static File customQrFile(Context context) {
        return new File(context.getFilesDir(), CUSTOM_QR_FILE);
    }
}
