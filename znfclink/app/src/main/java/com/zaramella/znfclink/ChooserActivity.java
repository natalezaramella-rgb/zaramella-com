package com.zaramella.znfclink;

import android.content.Intent;
import android.os.Bundle;
import android.webkit.JavascriptInterface;
import java.util.List;
import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

/**
 * Con piu' link, e' la prima schermata: chiede quale pubblicare. Ogni voce mostra la
 * miniatura del logo, se c'e', e il nome dato alla scheda.
 * Rif. docs/ANALISI.md, UC-008 (Scegliere il link all'apertura), regola RB-09.
 */
public class ChooserActivity extends WebActivity {

    private volatile String shown = "";

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setupWeb(new Bridge());
    }

    @Override
    protected void onResume() {
        super.onResume();
        List<Profile> list = new Store(this).load();
        if (list.size() < 2) {
            // I link sono cambiati dalle impostazioni: si riparte dall'ingresso.
            startActivity(MainActivity.route(this));
            finish();
            return;
        }
        String data = buildData(list);
        if (!data.equals(shown)) {
            shown = data;
            loadPage("chooser.html");
        }
    }

    private String buildData(List<Profile> list) {
        try {
            JSONArray links = new JSONArray();
            for (Profile p : list) {
                JSONObject o = new JSONObject();
                o.put("id", p.id);
                o.put("label", p.displayLabel());
                o.put("linkShort", LinkRules.shortLabel(p.link));
                o.put("logo", Images.dataUri(Store.logoFile(this, p.id), 192));
                o.put("logoStyle", p.logoStyle);
                links.put(o);
            }
            return new JSONObject().put("lang", language()).put("links", links).toString();
        } catch (JSONException error) {
            return "{\"lang\":\"en\",\"links\":[]}";
        }
    }

    /** Metodi chiamati dalla pagina. */
    public final class Bridge {
        @JavascriptInterface
        public String getData() {
            return shown;
        }

        @JavascriptInterface
        public void choose(final String id) {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    startActivity(new Intent(ChooserActivity.this, CardActivity.class)
                            .putExtra(CardActivity.EXTRA_ID, id));
                }
            });
        }

        @JavascriptInterface
        public void openSettings() {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    startActivity(new Intent(ChooserActivity.this, SettingsActivity.class));
                }
            });
        }
    }
}
