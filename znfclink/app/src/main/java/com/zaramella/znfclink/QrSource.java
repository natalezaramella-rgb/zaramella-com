package com.zaramella.znfclink;

import android.content.Context;
import android.graphics.Bitmap;
import android.graphics.BitmapFactory;
import com.google.zxing.BarcodeFormat;
import com.google.zxing.EncodeHintType;
import com.google.zxing.common.BitMatrix;
import com.google.zxing.qrcode.QRCodeWriter;
import com.google.zxing.qrcode.decoder.ErrorCorrectionLevel;
import java.io.File;
import java.util.EnumMap;
import java.util.Map;

/**
 * Fornisce l'immagine del QR code: quella scelta dall'utente, se c'e', altrimenti un QR
 * generato dal link, giallo su nero.
 * Rif. docs/ANALISI.md, UC-004 (Mostrare il QR code) e UC-005 (Usare una propria immagine QR).
 */
final class QrSource {

    static final int YELLOW = 0xFFFFD500;
    static final int BLACK = 0xFF000000;
    /** Lato massimo, in pixel, a cui si carica un'immagine dell'utente. */
    private static final int MAX_SIDE = 1600;

    private QrSource() {
    }

    static boolean hasCustomImage(Context context) {
        File file = Prefs.customQrFile(context);
        return file.exists() && file.length() > 0;
    }

    /** Immagine da mostrare, oppure null se non c'e' ne' un'immagine ne' un link. */
    static Bitmap load(Context context, int sizePx) {
        Bitmap custom = loadCustom(context);
        if (custom != null) {
            return custom;
        }
        String link = new Prefs(context).getLink();
        if (link == null || link.isEmpty()) {
            return null;
        }
        return generate(link, sizePx);
    }

    /** RB-08: l'immagine dell'utente viene ritagliata dai bordi scuri. */
    private static Bitmap loadCustom(Context context) {
        if (!hasCustomImage(context)) {
            return null;
        }
        try {
            String path = Prefs.customQrFile(context).getAbsolutePath();
            BitmapFactory.Options bounds = new BitmapFactory.Options();
            bounds.inJustDecodeBounds = true;
            BitmapFactory.decodeFile(path, bounds);
            if (bounds.outWidth <= 0 || bounds.outHeight <= 0) {
                return null;
            }
            BitmapFactory.Options options = new BitmapFactory.Options();
            int sample = 1;
            while (Math.max(bounds.outWidth, bounds.outHeight) / sample > MAX_SIDE) {
                sample *= 2;
            }
            options.inSampleSize = sample;
            Bitmap bitmap = BitmapFactory.decodeFile(path, options);
            if (bitmap == null) {
                return null;
            }
            int width = bitmap.getWidth();
            int height = bitmap.getHeight();
            int[] pixels = new int[width * height];
            bitmap.getPixels(pixels, 0, width, 0, 0, width, height);
            int[] crop = ImageTrim.findCrop(pixels, width, height);
            if (crop == null) {
                return bitmap;
            }
            return Bitmap.createBitmap(bitmap, crop[0], crop[1], crop[2], crop[3]);
        } catch (Throwable error) {
            // Immagine illeggibile o troppo grande: si torna al QR generato.
            return null;
        }
    }

    private static Bitmap generate(String link, int sizePx) {
        try {
            Map<EncodeHintType, Object> hints = new EnumMap<>(EncodeHintType.class);
            hints.put(EncodeHintType.ERROR_CORRECTION, ErrorCorrectionLevel.M);
            hints.put(EncodeHintType.MARGIN, 2);
            hints.put(EncodeHintType.CHARACTER_SET, "UTF-8");
            int side = Math.max(240, Math.min(sizePx, MAX_SIDE));
            BitMatrix matrix = new QRCodeWriter().encode(link, BarcodeFormat.QR_CODE, side, side, hints);
            int width = matrix.getWidth();
            int height = matrix.getHeight();
            int[] pixels = new int[width * height];
            for (int y = 0; y < height; y++) {
                for (int x = 0; x < width; x++) {
                    pixels[y * width + x] = matrix.get(x, y) ? YELLOW : BLACK;
                }
            }
            Bitmap bitmap = Bitmap.createBitmap(width, height, Bitmap.Config.ARGB_8888);
            bitmap.setPixels(pixels, 0, width, 0, 0, width, height);
            return bitmap;
        } catch (Throwable error) {
            return null;
        }
    }
}
