package com.zaramella.znfclink;

import android.graphics.Bitmap;
import android.os.Bundle;
import android.view.View;
import android.view.WindowManager;
import android.widget.ImageView;

/**
 * QR code di una scheda a tutto schermo, su fondo nero e con la luminosita' al massimo,
 * per farlo inquadrare o fotografare. Un tocco chiude la schermata.
 * Rif. docs/ANALISI.md, UC-004 (Mostrare il QR code).
 */
public class QrActivity extends TxActivity {

    @Override
    protected boolean publishes() {
        return true; // mentre il QR e' aperto la trasmissione NFC continua
    }

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_qr);

        WindowManager.LayoutParams params = getWindow().getAttributes();
        params.screenBrightness = WindowManager.LayoutParams.BRIGHTNESS_OVERRIDE_FULL;
        getWindow().setAttributes(params);
        getWindow().addFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON);

        Profile profile = new Store(this).find(getIntent().getStringExtra(CardActivity.EXTRA_ID));
        ImageView image = findViewById(R.id.qrFull);
        int side = Math.min(getResources().getDisplayMetrics().widthPixels,
                getResources().getDisplayMetrics().heightPixels);
        Bitmap bitmap = profile == null ? null : QrSource.load(this, profile, side);
        if (bitmap == null) {
            finish();
            return;
        }
        image.setImageBitmap(bitmap);
        findViewById(R.id.qrRoot).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                finish();
            }
        });
    }
}
