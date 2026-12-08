package com.zaramella.znfclink;

import android.content.Context;
import android.graphics.Bitmap;
import android.graphics.BitmapFactory;
import android.net.Uri;
import android.util.Base64;
import java.io.ByteArrayOutputStream;
import java.io.File;
import java.io.FileOutputStream;
import java.io.InputStream;
import java.io.OutputStream;

/**
 * Immagini scelte dall'utente (logo e QR): copia nell'area privata dell'app e caricamento.
 * Rif. docs/ANALISI.md, UC-007 (Gestire i link), regola RB-11.
 */
final class Images {

    /** RB-11: dimensione massima accettata per un'immagine. */
    private static final long MAX_BYTES = 20L * 1024 * 1024;

    private Images() {
    }

    /** Copia l'immagine scelta nel file indicato. Falso se non e' un'immagine utilizzabile. */
    static boolean copyFromUri(Context context, Uri uri, File target) {
        File temp = new File(target.getParentFile(), target.getName() + ".tmp");
        try (InputStream in = context.getContentResolver().openInputStream(uri);
             OutputStream out = new FileOutputStream(temp)) {
            if (in == null) {
                return false;
            }
            byte[] buffer = new byte[16 * 1024];
            long total = 0;
            int read;
            while ((read = in.read(buffer)) > 0) {
                total += read;
                if (total > MAX_BYTES) {
                    temp.delete();
                    return false;
                }
                out.write(buffer, 0, read);
            }
        } catch (Throwable error) {
            temp.delete();
            return false;
        }
        BitmapFactory.Options bounds = new BitmapFactory.Options();
        bounds.inJustDecodeBounds = true;
        BitmapFactory.decodeFile(temp.getAbsolutePath(), bounds);
        if (bounds.outWidth <= 0 || bounds.outHeight <= 0) {
            temp.delete();
            return false;
        }
        target.delete();
        return temp.renameTo(target);
    }

    /** Carica l'immagine riducendola finche' il lato maggiore non supera maxSide. Null se non si legge. */
    static Bitmap load(File file, int maxSide) {
        if (file == null || !file.exists() || file.length() == 0) {
            return null;
        }
        try {
            String path = file.getAbsolutePath();
            BitmapFactory.Options bounds = new BitmapFactory.Options();
            bounds.inJustDecodeBounds = true;
            BitmapFactory.decodeFile(path, bounds);
            if (bounds.outWidth <= 0 || bounds.outHeight <= 0) {
                return null;
            }
            BitmapFactory.Options options = new BitmapFactory.Options();
            int sample = 1;
            while (Math.max(bounds.outWidth, bounds.outHeight) / sample > maxSide) {
                sample *= 2;
            }
            options.inSampleSize = sample;
            return BitmapFactory.decodeFile(path, options);
        } catch (Throwable error) {
            return null;
        }
    }

    /** Immagine come testo "data:image/png;base64,..." da mostrare nelle pagine dell'app. Vuoto se manca. */
    static String dataUri(File file, int maxSide) {
        Bitmap bitmap = load(file, maxSide);
        if (bitmap == null) {
            return "";
        }
        try {
            ByteArrayOutputStream out = new ByteArrayOutputStream();
            bitmap.compress(Bitmap.CompressFormat.PNG, 100, out);
            return "data:image/png;base64," + Base64.encodeToString(out.toByteArray(), Base64.NO_WRAP);
        } catch (Throwable error) {
            return "";
        }
    }
}
