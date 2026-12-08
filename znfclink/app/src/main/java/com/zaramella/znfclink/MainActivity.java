package com.zaramella.znfclink;

import android.app.Activity;
import android.content.Intent;
import android.os.Bundle;
import java.util.List;

/**
 * Punto d'ingresso: decide quale schermata aprire in base a quanti link ci sono.
 * Rif. docs/ANALISI.md, UC-008 (Scegliere il link all'apertura).
 */
public class MainActivity extends Activity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        startActivity(route(this));
        finish();
    }

    /** Nessun link: impostazioni. Un link: la sua scheda. Piu' link: la scelta. */
    static Intent route(Activity from) {
        List<Profile> list = new Store(from).load();
        if (list.isEmpty()) {
            return new Intent(from, SettingsActivity.class);
        }
        if (list.size() == 1) {
            return new Intent(from, CardActivity.class).putExtra(CardActivity.EXTRA_ID, list.get(0).id);
        }
        return new Intent(from, ChooserActivity.class);
    }
}
