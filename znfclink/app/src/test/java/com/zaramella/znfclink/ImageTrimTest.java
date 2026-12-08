package com.zaramella.znfclink;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNotNull;
import static org.junit.Assert.assertNull;
import static org.junit.Assert.assertTrue;

import org.junit.Test;

/** Test di UC-005, regola RB-08 (docs/ANALISI.md). */
public class ImageTrimTest {

    private static int[] image(int size, int from, int to) {
        int[] px = new int[size * size];
        java.util.Arrays.fill(px, 0xFF000000);
        for (int y = from; y < to; y++) {
            for (int x = from; x < to; x++) {
                px[y * size + x] = 0xFFFFD500;
            }
        }
        return px;
    }

    @Test
    public void cropsTheDarkBorder() {
        int[] crop = ImageTrim.findCrop(image(1000, 130, 890), 1000, 1000);
        assertNotNull(crop);
        assertEquals(crop[2], crop[3]);
        assertTrue(crop[2] < 1000 && crop[2] >= 760);
        assertTrue(crop[0] <= 130 && crop[0] + crop[2] >= 890);
        assertTrue(crop[1] <= 130 && crop[1] + crop[3] >= 890);
    }

    @Test
    public void leavesFullImagesAlone() {
        assertNull(ImageTrim.findCrop(image(400, 2, 398), 400, 400));
        assertNull(ImageTrim.findCrop(image(400, 0, 0), 400, 400));
    }
}
