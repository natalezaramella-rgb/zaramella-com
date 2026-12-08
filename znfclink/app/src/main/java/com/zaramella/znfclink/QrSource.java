package com.zaramella.znfclink;

import android.content.Context;
import android.graphics.Bitmap;
import com.google.zxing.BarcodeFormat;
import com.google.zxing.EncodeHintType;
import com.google.zxing.common.BitMatrix;
import com.google.zxing.qrcode.QRCodeWriter;
import com.google.zxing.qrcode.decoder.ErrorCorrectionLevel;
import java.io.File;
import java.util.EnumMap;
import java.util.Map;

/**
 * Fornisce il QR code di una scheda: l'immagine scelta dall'utente, se c'e', altrimenti
 * un QR generato dal link, giallo su nero.
 * Rif. docs/ANALISI.md, UC-004 (Mostrare il QR code), regola RB-08.
 */
final class QrSource {

    static final int YELLOW = 0xFFFFD500;
    static final int BLACK = 0xFF000000;
    /** Lato massimo, in pixel, a cui si carica un'immagine dell'utente. */
    private static final int MAX_SIDE = 1600;

    private QrSource() {
    }

    static boolean hasCustomImage(Context context, Profile profile) {
        File file = Store.qrFile(context, profile.id);
        return file.exists() && file.length() > 0;
    }

    /** Vero se la scheda ha un QR da mostrare. */
    static boolean available(Context context, Profile profile) {
        return profile.showQr && (hasCustomImage(context, profile) || !profile.link.isEmpty());
    }

    /** Immagine da mostrare, oppure null se la scheda non mostra il QR. */
    static Bitmap load(Context context, Profile profile, int sizePx) {
        if (!profile.showQr) {
            return null;
        }
        Bitmap custom = loadCustom(context, profile);
        if (custom != null) {
            return custom;
        }
        if (profile.link.isEmpty()) {
            return null;
        }
        return generate(profile.link, sizePx);
    }

    /** RB-08: l'immagine dell'utente viene ritagliata dai bordi scuri. */
    private static Bitmap loadCustom(Context context, Profile profile) {
        try {
            Bitmap bitmap = Images.load(Store.qrFile(context, profile.id), MAX_SIDE);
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
