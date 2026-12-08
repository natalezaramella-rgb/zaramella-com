package com.zaramella.znfclink;

import android.content.Intent;
import android.os.Bundle;
import android.text.format.DateFormat;
import android.view.View;
import android.widget.CompoundButton;
import android.widget.LinearLayout;
import android.widget.Switch;
import android.widget.TextView;
import java.util.Date;
import java.util.List;

/**
 * Impostazioni: elenco dei link con il pulsante per aggiungerne, opzione "Sempre attivo", guida.
 * Rif. docs/ANALISI.md, UC-007 (Gestire i link), UC-002 (Sempre attivo), UC-006 (Guida).
 */
public class SettingsActivity extends TxActivity {

    private Store store;
    private LinearLayout listView;
    private TextView emptyView;
    private Switch alwaysSwitch;
    private TextView alwaysDesc;
    private TextView lastRead;
    private boolean updating;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_settings);
        store = new Store(this);

        listView = findViewById(R.id.linkList);
        emptyView = findViewById(R.id.linkEmpty);
        alwaysSwitch = findViewById(R.id.alwaysSwitch);
        alwaysDesc = findViewById(R.id.alwaysDesc);
        lastRead = findViewById(R.id.lastRead);

        findViewById(R.id.addButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startActivity(new Intent(SettingsActivity.this, EditProfileActivity.class));
            }
        });
        alwaysSwitch.setOnCheckedChangeListener(new CompoundButton.OnCheckedChangeListener() {
            @Override
            public void onCheckedChanged(CompoundButton button, boolean checked) {
                if (!updating) {
                    store.setAlwaysOn(checked); // UC-002
                }
            }
        });
        findViewById(R.id.helpButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startActivity(new Intent(SettingsActivity.this, HelpActivity.class)); // UC-006
            }
        });
        findViewById(R.id.doneButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                close();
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
        store.cleanOrphans();
        refresh();
    }

    @Override
    public void onBackPressed() {
        close();
    }

    /** Uscendo si torna alla schermata giusta per i link che ci sono adesso. */
    private void close() {
        if (isTaskRoot() && !store.load().isEmpty()) {
            startActivity(MainActivity.route(this));
        }
        finish();
    }

    private void refresh() {
        List<Profile> list = store.load();
        listView.removeAllViews();
        for (final Profile p : list) {
            View row = getLayoutInflater().inflate(R.layout.item_profile, listView, false);
            ((TextView) row.findViewById(R.id.itemLabel)).setText(p.displayLabel());
            ((TextView) row.findViewById(R.id.itemLink)).setText(LinkRules.shortLabel(p.link));
            row.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    startActivity(new Intent(SettingsActivity.this, EditProfileActivity.class)
                            .putExtra(CardActivity.EXTRA_ID, p.id));
                }
            });
            listView.addView(row);
        }
        emptyView.setVisibility(list.isEmpty() ? View.VISIBLE : View.GONE);

        updating = true;
        alwaysSwitch.setChecked(store.isAlwaysOn());
        updating = false;
        alwaysSwitch.setEnabled(nfcAvailable());
        Profile active = store.active();
        alwaysDesc.setText(active == null
                ? getString(R.string.always_on_desc)
                : getString(R.string.always_on_desc_link, active.displayLabel()));

        long last = store.getLastRead();
        if (last > 0) {
            Date date = new Date(last);
            lastRead.setText(getString(R.string.last_read,
                    DateFormat.getDateFormat(this).format(date), DateFormat.getTimeFormat(this).format(date)));
        } else {
            lastRead.setText(R.string.last_read_never);
        }
    }
}
