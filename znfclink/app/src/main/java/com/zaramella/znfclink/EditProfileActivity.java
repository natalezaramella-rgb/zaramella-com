package com.zaramella.znfclink;

import android.app.AlertDialog;
import android.content.DialogInterface;
import android.content.Intent;
import android.graphics.Bitmap;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.Spinner;
import android.widget.Switch;
import android.widget.TextView;
import android.widget.Toast;
import java.io.File;

/**
 * Aggiunta e modifica di un link: nome, link, logo, QR code e contatti facoltativi.
 * Rif. docs/ANALISI.md, UC-007 (Gestire i link), UC-003 (regole sul link), UC-005 (immagine QR).
 */
public class EditProfileActivity extends TxActivity {

    private static final int REQUEST_LOGO = 1;
    private static final int REQUEST_QR = 2;

    private Store store;
    private Profile profile;
    private boolean isNew;

    private EditText labelEdit;
    private EditText linkEdit;
    private ImageView logoPreview;
    private Button removeLogo;
    private Spinner logoStyle;
    private Switch showQr;
    private ImageView qrPreview;
    private Button removeQr;
    private EditText firstEdit;
    private EditText lastEdit;
    private EditText titleEdit;
    private EditText orgEdit;
    private EditText phoneEdit;
    private EditText emailEdit;
    private EditText email2Edit;
    private EditText webEdit;
    private EditText linkedinEdit;
    private EditText addressEdit;
    private EditText vatEdit;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_edit);
        store = new Store(this);

        String id = savedInstanceState != null
                ? savedInstanceState.getString(CardActivity.EXTRA_ID)
                : getIntent().getStringExtra(CardActivity.EXTRA_ID);
        profile = store.find(id);
        isNew = profile == null;
        if (isNew) {
            profile = new Profile();
            profile.id = id != null ? id : Store.newId();
        }

        labelEdit = findViewById(R.id.editLabel);
        linkEdit = findViewById(R.id.editLink);
        logoPreview = findViewById(R.id.logoPreview);
        removeLogo = findViewById(R.id.removeLogo);
        logoStyle = findViewById(R.id.logoStyle);
        showQr = findViewById(R.id.showQr);
        qrPreview = findViewById(R.id.qrPreview);
        removeQr = findViewById(R.id.removeQr);
        firstEdit = findViewById(R.id.editFirst);
        lastEdit = findViewById(R.id.editLast);
        titleEdit = findViewById(R.id.editTitle);
        orgEdit = findViewById(R.id.editOrg);
        phoneEdit = findViewById(R.id.editPhone);
        emailEdit = findViewById(R.id.editEmail);
        email2Edit = findViewById(R.id.editEmail2);
        webEdit = findViewById(R.id.editWeb);
        linkedinEdit = findViewById(R.id.editLinkedin);
        addressEdit = findViewById(R.id.editAddress);
        vatEdit = findViewById(R.id.editVat);

        ((TextView) findViewById(R.id.editHeading)).setText(isNew ? R.string.edit_title_new : R.string.edit_title);

        if (savedInstanceState == null) {
            labelEdit.setText(profile.label);
            linkEdit.setText(profile.link);
            logoStyle.setSelection(Math.max(0, Math.min(2, profile.logoStyle)));
            showQr.setChecked(profile.showQr);
            firstEdit.setText(profile.firstName);
            lastEdit.setText(profile.lastName);
            titleEdit.setText(profile.title);
            orgEdit.setText(profile.org);
            phoneEdit.setText(profile.phone);
            emailEdit.setText(profile.email);
            email2Edit.setText(profile.email2);
            webEdit.setText(profile.web);
            linkedinEdit.setText(profile.linkedin);
            addressEdit.setText(profile.address);
            vatEdit.setText(profile.vat);
        }

        findViewById(R.id.pickLogo).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                pickImage(REQUEST_LOGO);
            }
        });
        removeLogo.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Store.logoFile(EditProfileActivity.this, profile.id).delete();
                showImages();
            }
        });
        findViewById(R.id.pickQr).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                pickImage(REQUEST_QR);
            }
        });
        removeQr.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Store.qrFile(EditProfileActivity.this, profile.id).delete();
                showImages();
            }
        });
        findViewById(R.id.saveButton).setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                save();
            }
        });
        Button delete = findViewById(R.id.deleteButton);
        delete.setVisibility(isNew ? View.GONE : View.VISIBLE);
        delete.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                confirmDelete();
            }
        });
    }

    @Override
    protected void onSaveInstanceState(Bundle outState) {
        super.onSaveInstanceState(outState);
        outState.putString(CardActivity.EXTRA_ID, profile.id);
    }

    @Override
    protected void onResume() {
        super.onResume();
        showImages();
    }

    private void showImages() {
        Bitmap logo = Images.load(Store.logoFile(this, profile.id), 512);
        logoPreview.setImageBitmap(logo);
        logoPreview.setVisibility(logo != null ? View.VISIBLE : View.GONE);
        removeLogo.setVisibility(logo != null ? View.VISIBLE : View.GONE);
        logoStyle.setVisibility(logo != null ? View.VISIBLE : View.GONE);
        findViewById(R.id.logoStyleLabel).setVisibility(logo != null ? View.VISIBLE : View.GONE);

        Bitmap qr = Images.load(Store.qrFile(this, profile.id), 512);
        qrPreview.setImageBitmap(qr);
        qrPreview.setVisibility(qr != null ? View.VISIBLE : View.GONE);
        removeQr.setVisibility(qr != null ? View.VISIBLE : View.GONE);
    }

    private void pickImage(int request) {
        try {
            Intent intent = new Intent(Intent.ACTION_OPEN_DOCUMENT);
            intent.addCategory(Intent.CATEGORY_OPENABLE);
            intent.setType("image/*");
            startActivityForResult(intent, request);
        } catch (Throwable error) {
            Toast.makeText(this, R.string.toast_image_error, Toast.LENGTH_LONG).show();
        }
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (resultCode != RESULT_OK || data == null || data.getData() == null) {
            return;
        }
        File target;
        if (requestCode == REQUEST_LOGO) {
            target = Store.logoFile(this, profile.id);
        } else if (requestCode == REQUEST_QR) {
            target = Store.qrFile(this, profile.id);
        } else {
            return;
        }
        boolean saved = Images.copyFromUri(this, data.getData(), target);
        Toast.makeText(this, saved ? R.string.toast_image_saved : R.string.toast_image_error, Toast.LENGTH_SHORT).show();
        showImages();
    }

    private static String text(EditText edit) {
        return edit.getText().toString().trim();
    }

    /** UC-007: controlla il link (RB-04, RB-05) e salva la scheda. */
    private void save() {
        String link = LinkRules.normalize(linkEdit.getText().toString());
        if (link == null) {
            linkEdit.setError(getString(R.string.link_invalid));
            linkEdit.requestFocus();
            return;
        }
        profile.label = text(labelEdit);
        profile.link = link;
        profile.logoStyle = logoStyle.getSelectedItemPosition();
        profile.showQr = showQr.isChecked();
        profile.firstName = text(firstEdit);
        profile.lastName = text(lastEdit);
        profile.title = text(titleEdit);
        profile.org = text(orgEdit);
        profile.phone = text(phoneEdit);
        profile.email = text(emailEdit);
        profile.email2 = text(email2Edit);
        profile.web = text(webEdit);
        profile.linkedin = text(linkedinEdit);
        profile.address = text(addressEdit);
        profile.vat = text(vatEdit);
        store.upsert(profile);
        Toast.makeText(this, R.string.toast_saved, Toast.LENGTH_SHORT).show();
        finish();
    }

    private void confirmDelete() {
        new AlertDialog.Builder(this)
                .setTitle(R.string.delete_title)
                .setMessage(getString(R.string.delete_message, profile.displayLabel()))
                .setNegativeButton(R.string.delete_cancel, null)
                .setPositiveButton(R.string.delete_confirm, new DialogInterface.OnClickListener() {
                    @Override
                    public void onClick(DialogInterface dialog, int which) {
                        store.delete(profile.id);
                        finish();
                    }
                })
                .show();
    }
}
