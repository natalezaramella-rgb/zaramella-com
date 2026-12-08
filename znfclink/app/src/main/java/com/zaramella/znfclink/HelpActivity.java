package com.zaramella.znfclink;

import android.os.Bundle;
import android.view.View;

/**
 * Guida dell'app, sempre raggiungibile dalla schermata principale.
 * Rif. docs/ANALISI.md, UC-006 (Leggere la guida).
 */
public class HelpActivity extends TxActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_help);
        findViewById(R.id.helpClose).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                finish();
            }
        });
    }
}
