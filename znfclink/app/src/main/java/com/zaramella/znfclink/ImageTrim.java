package com.zaramella.znfclink;

/**
 * Trova il riquadro utile di un'immagine con bordi scuri, per mostrare il QR piu' grande possibile.
 * Lavora sui pixel grezzi (ARGB), senza classi Android.
 * Rif. docs/ANALISI.md, UC-005 (Usare una propria immagine QR), regola RB-08.
 */
final class ImageTrim {

    /** Un pixel conta come "contenuto" se almeno un canale supera questa soglia. */
    private static final int THRESHOLD = 60;
    /** Margine scuro lasciato attorno al contenuto, in rapporto al lato. */
    private static final double MARGIN = 0.035;

    private ImageTrim() {
    }

    /**
     * Restituisce {sinistra, alto, larghezza, altezza} del ritaglio quadrato attorno al contenuto,
     * oppure null se non c'e' un bordo scuro da togliere.
     */
    static int[] findCrop(int[] pixels, int width, int height) {
        int minX = width, minY = height, maxX = -1, maxY = -1;
        for (int y = 0; y < height; y++) {
            int row = y * width;
            for (int x = 0; x < width; x++) {
                int p = pixels[row + x];
                int r = (p >> 16) & 0xFF, g = (p >> 8) & 0xFF, b = p & 0xFF;
                if (r > THRESHOLD || g > THRESHOLD || b > THRESHOLD) {
                    if (x < minX) minX = x;
                    if (x > maxX) maxX = x;
                    if (y < minY) minY = y;
                    if (y > maxY) maxY = y;
                }
            }
        }
        if (maxX < 0) {
            return null; // immagine tutta scura
        }
        int side = Math.max(maxX - minX + 1, maxY - minY + 1);
        side += 2 * (int) Math.round(side * MARGIN);
        side = Math.min(side, Math.min(width, height));
        // Se il contenuto occupa gia' quasi tutta l'immagine non si ritaglia nulla.
        if (side >= Math.min(width, height) * 0.97 && width == height) {
            return null;
        }
        int centerX = (minX + maxX + 1) / 2;
        int centerY = (minY + maxY + 1) / 2;
        int left = Math.max(0, Math.min(width - side, centerX - side / 2));
        int top = Math.max(0, Math.min(height - side, centerY - side / 2));
        return new int[]{left, top, side, side};
    }
}
