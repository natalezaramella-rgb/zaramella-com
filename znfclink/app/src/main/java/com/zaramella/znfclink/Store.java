package com.zaramella.znfclink;

import android.content.Context;
import android.content.SharedPreferences;
import java.io.File;
import java.util.List;
import java.util.UUID;

/**
 * Tutto cio' che l'app salva sul telefono: schede, scheda pubblicata, opzioni.
 * Nessun dato esce dal dispositivo. Rif. docs/ANALISI.md, capitolo 5 (Dati trattati).
 */
final class Store {

    private static final String FILE = "znfclink";
    private static final String KEY_PROFILES = "profiles";
    private static final String KEY_ACTIVE = "activeId";
    private static final String KEY_ALWAYS_ON = "alwaysOn";
    private static final String KEY_LAST_READ = "lastRead";
    /** Chiavi della versione 0.9.0, che aveva un solo link. */
    private static final String LEGACY_LINK = "link";
    private static final String LEGACY_QR_FILE = "qr_custom";

    private final Context context;
    private final SharedPreferences prefs;

    Store(Context context) {
        this.context = context.getApplicationContext();
        this.prefs = this.context.getSharedPreferences(FILE, Context.MODE_PRIVATE);
    }

    static String newId() {
        return UUID.randomUUID().toString().replace("-", "");
    }

    List<Profile> load() {
        migrateLegacy();
        return ProfileJson.listFromString(prefs.getString(KEY_PROFILES, ""));
    }

    private void save(List<Profile> list) {
        prefs.edit().putString(KEY_PROFILES, ProfileJson.listToString(list)).apply();
    }

    Profile find(String id) {
        if (id == null) {
            return null;
        }
        for (Profile p : load()) {
            if (p.id.equals(id)) {
                return p;
            }
        }
        return null;
    }

    /** Aggiunge la scheda o sostituisce quella con lo stesso identificativo. */
    void upsert(Profile profile) {
        List<Profile> list = load();
        boolean replaced = false;
        for (int i = 0; i < list.size(); i++) {
            if (list.get(i).id.equals(profile.id)) {
                list.set(i, profile);
                replaced = true;
            }
        }
        if (!replaced) {
            list.add(profile);
        }
        save(list);
    }

    void delete(String id) {
        List<Profile> list = load();
        for (int i = list.size() - 1; i >= 0; i--) {
            if (list.get(i).id.equals(id)) {
                list.remove(i);
            }
        }
        save(list);
        logoFile(context, id).delete();
        qrFile(context, id).delete();
        if (id.equals(prefs.getString(KEY_ACTIVE, ""))) {
            prefs.edit().remove(KEY_ACTIVE).apply();
        }
    }

    /** Scheda pubblicata per ultima: e' quella trasmessa con "Sempre attivo" (RB-10). */
    Profile active() {
        List<Profile> list = load();
        String id = prefs.getString(KEY_ACTIVE, "");
        for (Profile p : list) {
            if (p.id.equals(id)) {
                return p;
            }
        }
        return list.isEmpty() ? null : list.get(0);
    }

    void setActive(String id) {
        prefs.edit().putString(KEY_ACTIVE, id).apply();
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

    static File logoFile(Context context, String id) {
        return new File(context.getFilesDir(), "logo_" + id);
    }

    static File qrFile(Context context, String id) {
        return new File(context.getFilesDir(), "qr_" + id);
    }

    /** Elimina le immagini rimaste da schede mai salvate o cancellate. */
    void cleanOrphans() {
        List<Profile> list = load();
        File[] files = context.getFilesDir().listFiles();
        if (files == null) {
            return;
        }
        for (File file : files) {
            String name = file.getName();
            String id = null;
            if (name.startsWith("logo_")) {
                id = name.substring(5);
            } else if (name.startsWith("qr_") && !name.equals(LEGACY_QR_FILE)) {
                id = name.substring(3);
            }
            if (id == null) {
                continue;
            }
            boolean known = false;
            for (Profile p : list) {
                if (p.id.equals(id)) {
                    known = true;
                }
            }
            if (!known) {
                file.delete();
            }
        }
    }

    /** Porta il link unico della versione 0.9.0 nella prima scheda. */
    private void migrateLegacy() {
        String legacy = prefs.getString(LEGACY_LINK, "");
        if (legacy == null || legacy.isEmpty()) {
            return;
        }
        SharedPreferences.Editor editor = prefs.edit().remove(LEGACY_LINK);
        if (!prefs.contains(KEY_PROFILES)) {
            Profile p = new Profile();
            p.id = newId();
            p.link = legacy;
            File oldQr = new File(context.getFilesDir(), LEGACY_QR_FILE);
            if (oldQr.exists()) {
                oldQr.renameTo(qrFile(context, p.id));
            }
            List<Profile> list = new java.util.ArrayList<>();
            list.add(p);
            editor.putString(KEY_PROFILES, ProfileJson.listToString(list)).putString(KEY_ACTIVE, p.id);
        }
        editor.commit();
    }
}
