package com.zaramella.znfclink;

import android.content.ClipData;
import android.content.ClipboardManager;
import android.content.Context;
import android.content.Intent;
import android.os.Bundle;
import android.provider.Settings;
import android.webkit.JavascriptInterface;
import android.widget.Toast;
import org.json.JSONException;
import org.json.JSONObject;

/**
 * Scheda di un link: logo, nome, contatti, link, stato dell'NFC e pulsante del QR code.
 * E' la schermata che vede il cliente; mentre e' aperta il link viene trasmesso via NFC.
 * Rif. docs/ANALISI.md, UC-009 (Mostrare la scheda), UC-001 e UC-004.
 */
public class CardActivity extends WebActivity implements TxState.Listener {

    static final String EXTRA_ID = "id";

    private Store store;
    private String profileId;
    private volatile String shown = "";

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        store = new Store(this);
        profileId = getIntent().getStringExtra(EXTRA_ID);
        if (profileId != null) {
            store.setActive(profileId); // RB-10: da ora e' la scheda pubblicata
        }
        setupWeb(new Bridge());
    }

    @Override
    protected boolean publishes() {
        return true;
    }

    @Override
    protected void onResume() {
        Profile profile = store.find(profileId);
        if (profile == null) {
            // La scheda e' stata eliminata dalle impostazioni.
            super.onResume();
            startActivity(MainActivity.route(this));
            finish();
            return;
        }
        store.setActive(profile.id);
        super.onResume();
        TxState.listener = this;
        String data = buildData(profile);
        if (!data.equals(shown)) {
            shown = data;
            loadPage("card.html");
        } else {
            pushState();
        }
    }

    @Override
    protected void onPause() {
        TxState.listener = null;
        super.onPause();
    }

    @Override
    public void onLinkRead() {
        runOnUiThread(new Runnable() {
            @Override
            public void run() {
                if (web != null) {
                    web.evaluateJavascript("window.znRead&&window.znRead()", null);
                }
            }
        });
    }

    /** Stato dell'NFC come lo mostra la scheda. */
    private String txState() {
        if (!nfcAvailable()) {
            return "no_nfc";
        }
        if (!nfcEnabled()) {
            return "nfc_off";
        }
        return TxState.txNow ? "on" : "off";
    }

    private void pushState() {
        if (web != null) {
            web.evaluateJavascript("window.znState&&window.znState('" + txState() + "')", null);
        }
    }

    private String buildData(Profile p) {
        try {
            JSONObject o = new JSONObject();
            o.put("lang", language());
            o.put("label", p.displayLabel());
            o.put("link", p.link);
            o.put("linkShort", LinkRules.shortLabel(p.link));
            o.put("first", p.firstName.trim());
            o.put("last", p.lastName.trim());
            o.put("title", p.title.trim());
            o.put("org", p.org.trim());
            o.put("phone", p.phone.trim());
            o.put("email", p.email.trim());
            o.put("email2", p.email2.trim());
            o.put("web", p.web.trim());
            o.put("linkedin", p.linkedin.trim());
            o.put("address", p.address.trim());
            o.put("vat", p.vat.trim());
            o.put("logo", Images.dataUri(Store.logoFile(this, p.id), 512));
            o.put("logoStyle", p.logoStyle);
            o.put("hasQr", QrSource.available(this, p));
            o.put("multiple", store.load().size() > 1);
            o.put("tx", txState());
            return o.toString();
        } catch (JSONException error) {
            return "{}";
        }
    }

    /** Metodi chiamati dalla pagina della scheda. */
    public final class Bridge {
        @JavascriptInterface
        public String getData() {
            return shown;
        }

        /** UC-001: mette in pausa o riprende la trasmissione; con l'NFC spento apre le impostazioni. */
        @JavascriptInterface
        public void toggleTx() {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    if (!nfcAvailable()) {
                        return;
                    }
                    if (!nfcEnabled()) {
                        try {
                            startActivity(new Intent(Settings.ACTION_NFC_SETTINGS));
                        } catch (Throwable error) {
                            startActivity(new Intent(Settings.ACTION_WIRELESS_SETTINGS));
                        }
                        return;
                    }
                    TxState.txNow = !TxState.txNow;
                    applyRouting();
                    pushState();
                }
            });
        }

        /** UC-004: QR code a tutto schermo. */
        @JavascriptInterface
        public void openQr() {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    startActivity(new Intent(CardActivity.this, QrActivity.class)
                            .putExtra(EXTRA_ID, profileId));
                }
            });
        }

        @JavascriptInterface
        public void openSettings() {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    startActivity(new Intent(CardActivity.this, SettingsActivity.class));
                }
            });
        }

        /** Torna alla scelta del link. */
        @JavascriptInterface
        public void switchLink() {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    startActivity(new Intent(CardActivity.this, ChooserActivity.class)
                            .addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP));
                    finish();
                }
            });
        }

        /** UC-009: copia negli appunti il contatto toccato. */
        @JavascriptInterface
        public void copy(final String text) {
            runOnUiThread(new Runnable() {
                @Override
                public void run() {
                    ClipboardManager clipboard = (ClipboardManager) getSystemService(Context.CLIPBOARD_SERVICE);
                    if (clipboard != null && text != null) {
                        clipboard.setPrimaryClip(ClipData.newPlainText("ZNfcLink", text));
                        Toast.makeText(CardActivity.this, R.string.toast_copied, Toast.LENGTH_SHORT).show();
                    }
                }
            });
        }
    }
}
