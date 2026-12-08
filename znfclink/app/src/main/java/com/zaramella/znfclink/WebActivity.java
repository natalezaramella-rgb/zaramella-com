package com.zaramella.znfclink;

import android.annotation.SuppressLint;
import android.os.Bundle;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import java.util.Locale;

/**
 * Base delle schermate disegnate come pagine locali (scheda e scelta del link).
 * Le pagine stanno dentro l'app (cartella assets): non si carica nulla da internet.
 * Rif. docs/ANALISI.md, decisione D-06.
 */
abstract class WebActivity extends TxActivity {

    protected WebView web;

    /** Collega la pagina indicata e l'oggetto che la pagina vede come "ZN". */
    @SuppressLint({"SetJavaScriptEnabled", "JavascriptInterface"})
    protected void setupWeb(Object bridge) {
        setContentView(R.layout.activity_web);
        web = findViewById(R.id.web);
        web.setBackgroundColor(getColor(R.color.bg));
        web.setOverScrollMode(WebView.OVER_SCROLL_NEVER);
        WebSettings settings = web.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setAllowFileAccess(false);
        settings.setAllowContentAccess(false);
        settings.setTextZoom(100);
        // Nessuna navigazione: la pagina resta quella dell'app.
        web.setWebViewClient(new WebViewClient() {
            @Override
            public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                return true;
            }
        });
        web.addJavascriptInterface(bridge, "ZN");
    }

    protected void loadPage(String name) {
        web.loadUrl("file:///android_asset/" + name);
    }

    /** "it" per l'italiano, "en" per tutte le altre lingue. */
    protected static String language() {
        return "it".equals(Locale.getDefault().getLanguage()) ? "it" : "en";
    }

    @Override
    protected void onDestroy() {
        if (web != null) {
            web.destroy();
            web = null;
        }
        super.onDestroy();
    }
}
