package com.zaramella.znfclink;

import android.content.Context;
import android.content.Intent;
import android.graphics.Bitmap;
import android.net.Uri;
import android.os.Bundle;
import android.provider.Settings;
import android.text.format.DateFormat;
import android.view.KeyEvent;
import android.view.View;
import android.view.inputmethod.EditorInfo;
import android.view.inputmethod.InputMethodManager;
import android.widget.Button;
import android.widget.CompoundButton;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.Switch;
import android.widget.TextView;
import android.widget.Toast;
import java.io.File;
import java.io.FileOutputStream;
import java.io.InputStream;
import java.io.OutputStream;
import java.util.Date;

/**
 * Schermata principale: QR code, stato della trasmissione, interruttori e link.
 * Rif. docs/ANALISI.md, UC-001 ... UC-005.
 */
public class MainActivity extends TxActivity implements TxState.Listener {

    private static final int REQUEST_PICK_IMAGE = 1;
    /** Dimensione massima accettata per un'immagine QR scelta dall'utente. */
    private static final long MAX_IMAGE_BYTES = 20L * 1024 * 1024;

    private Prefs prefs;
    private ImageView qrImage;
    private TextView qrHint;
    private View statusDot;
    private TextView statusTitle;
    private TextView statusText;
    private Switch txSwitch;
    private Switch alwaysSwitch;
    private EditText linkEdit;
    private TextView lastRead;
    private Button nfcButton;
    private Button resetQrButton;
    private boolean updatingSwitches;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);
        prefs = new Prefs(this);

        qrImage = findViewById(R.id.qrImage);
        qrHint = findViewById(R.id.qrHint);
        statusDot = findViewById(R.id.statusDot);
        statusTitle = findViewById(R.id.statusTitle);
        statusText = findViewById(R.id.statusText);
        txSwitch = findViewById(R.id.txSwitch);
        alwaysSwitch = findViewById(R.id.alwaysSwitch);
        linkEdit = findViewById(R.id.linkEdit);
        lastRead = findViewById(R.id.lastRead);
        nfcButton = findViewById(R.id.nfcButton);
        resetQrButton = findViewById(R.id.resetQrButton);

        linkEdit.setText(prefs.getLink());

        txSwitch.setOnCheckedChangeListener(new CompoundButton.OnCheckedChangeListener() {
            @Override
            public void onCheckedChanged(CompoundButton button, boolean checked) {
                if (updatingSwitches) {
                    return;
                }
                TxState.txNow = checked; // UC-001: l'utente puo' spegnere la trasmissione
                refresh();
            }
        });
        alwaysSwitch.setOnCheckedChangeListener(new CompoundButton.OnCheckedChangeListener() {
            @Override
            public void onCheckedChanged(CompoundButton button, boolean checked) {
                if (updatingSwitches) {
                    return;
                }
                prefs.setAlwaysOn(checked); // UC-002
                refresh();
            }
        });
        findViewById(R.id.saveButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                saveLink();
            }
        });
        linkEdit.setOnEditorActionListener(new TextView.OnEditorActionListener() {
            @Override
            public boolean onEditorAction(TextView v, int actionId, KeyEvent event) {
                if (actionId == EditorInfo.IME_ACTION_DONE) {
                    saveLink();
                    return true;
                }
                return false;
            }
        });
        qrImage.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startActivity(new Intent(MainActivity.this, QrActivity.class)); // UC-004
            }
        });
        findViewById(R.id.pickButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                pickImage();
            }
        });
        resetQrButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                // UC-005, flusso alternativo: si torna al QR generato dal link.
                Prefs.customQrFile(MainActivity.this).delete();
                refresh();
            }
        });
        nfcButton.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                try {
                    startActivity(new Intent(Settings.ACTION_NFC_SETTINGS));
                } catch (Throwable error) {
                    startActivity(new Intent(Settings.ACTION_WIRELESS_SETTINGS));
                }
            }
        });
        findViewById(R.id.helpButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startActivity(new Intent(MainActivity.this, HelpActivity.class)); // UC-006
            }
        });

        TextView footer = findViewById(R.id.footer);
        String version = "";
        try {
            version = getPackageManager().getPackageInfo(getPackageName(), 0).versionName;
        } catch (Throwable ignored) {
            // La versione e' solo informativa.
        }
        footer.setText(getString(R.string.footer, version));
    }

    @Override
    protected void onResume() {
        super.onResume();
        TxState.listener = this;
        refresh();
    }

    @Override
    protected void onPause() {
        TxState.listener = null;
        super.onPause();
    }

    @Override
    public void onLinkRead() {
        // Chiamata dal servizio NFC quando un altro telefono ha letto tutto il link.
        runOnUiThread(new Runnable() {
            @Override
            public void run() {
                Toast.makeText(MainActivity.this, R.string.toast_read, Toast.LENGTH_SHORT).show();
                refresh();
            }
        });
    }

    /** Riporta sullo schermo lo stato attuale e allinea la trasmissione. */
    private void refresh() {
        applyRouting();

        updatingSwitches = true;
        txSwitch.setChecked(TxState.txNow);
        alwaysSwitch.setChecked(prefs.isAlwaysOn());
        updatingSwitches = false;

        String link = prefs.getLink();
        boolean hasLink = link != null && !link.isEmpty();
        boolean available = nfcAvailable();
        boolean enabled = nfcEnabled();
        boolean on = transmittingNow();

        int title;
        int text;
        if (!available) {
            title = R.string.status_no_nfc_title;
            text = R.string.status_no_nfc_text;
        } else if (!enabled) {
            title = R.string.status_nfc_off_title;
            text = R.string.status_nfc_off_text;
        } else if (!hasLink) {
            title = R.string.status_no_link_title;
            text = R.string.status_no_link_text;
        } else if (on) {
            title = R.string.status_on_title;
            text = R.string.status_on_text;
        } else {
            title = R.string.status_off_title;
            text = R.string.status_off_text;
        }
        statusTitle.setText(title);
        statusText.setText(text);
        statusTitle.setTextColor(getColor(on ? R.color.accent : R.color.fg));
        statusDot.setBackgroundResource(on ? R.drawable.dot_on : R.drawable.dot_off);
        statusDot.clearAnimation();
        if (on) {
            statusDot.startAnimation(android.view.animation.AnimationUtils.loadAnimation(this, R.anim.pulse));
        }
        nfcButton.setVisibility(available && !enabled ? View.VISIBLE : View.GONE);
        txSwitch.setEnabled(available);
        alwaysSwitch.setEnabled(available);

        // UC-004: il QR e' sempre in vista, anche quando l'NFC non c'e' o e' spento.
        int side = Math.min(getResources().getDisplayMetrics().widthPixels,
                getResources().getDisplayMetrics().heightPixels);
        Bitmap qr = QrSource.load(this, side);
        if (qr != null) {
            qrImage.setImageBitmap(qr);
            qrImage.setVisibility(View.VISIBLE);
            qrHint.setText(R.string.qr_hint);
        } else {
            qrImage.setImageDrawable(null);
            qrImage.setVisibility(View.GONE);
            qrHint.setText(R.string.qr_empty);
        }
        resetQrButton.setVisibility(QrSource.hasCustomImage(this) ? View.VISIBLE : View.GONE);

        long last = prefs.getLastRead();
        if (last > 0) {
            Date date = new Date(last);
            lastRead.setText(getString(R.string.last_read,
                    DateFormat.getDateFormat(this).format(date), DateFormat.getTimeFormat(this).format(date)));
        } else {
            lastRead.setText(R.string.last_read_never);
        }
    }

    /** UC-003: salva il link dopo averlo controllato. */
    private void saveLink() {
        String link = LinkRules.normalize(linkEdit.getText().toString());
        if (link == null) {
            linkEdit.setError(getString(R.string.link_invalid));
            return;
        }
        prefs.setLink(link);
        linkEdit.setError(null);
        linkEdit.setText(link);
        linkEdit.clearFocus();
        InputMethodManager keyboard = (InputMethodManager) getSystemService(Context.INPUT_METHOD_SERVICE);
        if (keyboard != null) {
            keyboard.hideSoftInputFromWindow(linkEdit.getWindowToken(), 0);
        }
        Toast.makeText(this, R.string.toast_saved, Toast.LENGTH_SHORT).show();
        refresh();
    }

    /** UC-005: l'utente sceglie una propria immagine del QR dalle foto o dai file. */
    private void pickImage() {
        try {
            Intent intent = new Intent(Intent.ACTION_OPEN_DOCUMENT);
            intent.addCategory(Intent.CATEGORY_OPENABLE);
            intent.setType("image/*");
            startActivityForResult(intent, REQUEST_PICK_IMAGE);
        } catch (Throwable error) {
            Toast.makeText(this, R.string.toast_image_error, Toast.LENGTH_LONG).show();
        }
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode != REQUEST_PICK_IMAGE || resultCode != RESULT_OK || data == null || data.getData() == null) {
            return;
        }
        boolean saved = copyImage(data.getData());
        Toast.makeText(this, saved ? R.string.toast_image_saved : R.string.toast_image_error, Toast.LENGTH_LONG).show();
    }

    /** Copia l'immagine scelta nell'area privata dell'app, cosi' resta disponibile anche se l'originale sparisce. */
    private boolean copyImage(Uri uri) {
        File target = Prefs.customQrFile(this);
        File temp = new File(getFilesDir(), "qr_custom.tmp");
        try (InputStream in = getContentResolver().openInputStream(uri);
             OutputStream out = new FileOutputStream(temp)) {
            if (in == null) {
                return false;
            }
            byte[] buffer = new byte[16 * 1024];
            long total = 0;
            int read;
            while ((read = in.read(buffer)) > 0) {
                total += read;
                if (total > MAX_IMAGE_BYTES) {
                    temp.delete();
                    return false;
                }
                out.write(buffer, 0, read);
            }
        } catch (Throwable error) {
            temp.delete();
            return false;
        }
        android.graphics.BitmapFactory.Options bounds = new android.graphics.BitmapFactory.Options();
        bounds.inJustDecodeBounds = true;
        android.graphics.BitmapFactory.decodeFile(temp.getAbsolutePath(), bounds);
        if (bounds.outWidth <= 0 || bounds.outHeight <= 0) {
            temp.delete();
            return false;
        }
        target.delete();
        return temp.renameTo(target);
    }
}
