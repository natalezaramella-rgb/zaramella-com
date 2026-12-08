package com.zaramella.znfclink;

import static org.junit.Assert.assertArrayEquals;
import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertFalse;
import static org.junit.Assert.assertTrue;

import java.io.ByteArrayOutputStream;
import java.util.Arrays;
import org.junit.Test;

/** Test di UC-001, regole RB-01 e RB-02 (docs/ANALISI.md): la sequenza che fa un telefono lettore. */
public class Type4TagEmulatorTest {

    private static final byte[] SELECT_APP = {0x00, (byte) 0xA4, 0x04, 0x00, 0x07,
            (byte) 0xD2, 0x76, 0x00, 0x00, (byte) 0x85, 0x01, 0x01, 0x00};
    private static final byte[] SELECT_CC = {0x00, (byte) 0xA4, 0x00, 0x0C, 0x02, (byte) 0xE1, 0x03};
    private static final byte[] SELECT_NDEF = {0x00, (byte) 0xA4, 0x00, 0x0C, 0x02, (byte) 0xE1, 0x04};

    private static byte[] read(int offset, int le) {
        return new byte[]{0x00, (byte) 0xB0, (byte) (offset >> 8), (byte) offset, (byte) le};
    }

    private static byte[] data(byte[] response) {
        assertTrue(response.length >= 2);
        assertEquals((byte) 0x90, response[response.length - 2]);
        assertEquals(0x00, response[response.length - 1]);
        return Arrays.copyOf(response, response.length - 2);
    }

    /** Legge il tag come farebbe un telefono: CC, lunghezza, poi il messaggio a blocchi. */
    private static byte[] readWholeTag(Type4TagEmulator tag) {
        assertArrayEquals(Type4TagEmulator.SW_OK, tag.process(SELECT_APP));
        assertArrayEquals(Type4TagEmulator.SW_OK, tag.process(SELECT_CC));
        byte[] cc = data(tag.process(read(0, 15)));
        assertEquals(15, cc.length);
        int maxLe = ((cc[3] & 0xFF) << 8) | (cc[4] & 0xFF);
        assertEquals(0xE1, cc[9] & 0xFF);
        assertEquals(0x04, cc[10] & 0xFF);
        assertEquals(0x00, cc[13]);
        assertEquals((byte) 0xFF, cc[14]);

        assertArrayEquals(Type4TagEmulator.SW_OK, tag.process(SELECT_NDEF));
        byte[] nlen = data(tag.process(read(0, 2)));
        int length = ((nlen[0] & 0xFF) << 8) | (nlen[1] & 0xFF);
        ByteArrayOutputStream out = new ByteArrayOutputStream();
        int offset = 2;
        while (out.size() < length) {
            int chunk = Math.min(maxLe, length - out.size());
            byte[] part = data(tag.process(read(offset, chunk)));
            out.write(part, 0, part.length);
            offset += part.length;
        }
        return out.toByteArray();
    }

    @Test
    public void readerGetsTheWholeMessage() {
        byte[] message = NdefUri.encodeMessage("https://zaramella.com/vcard");
        Type4TagEmulator tag = new Type4TagEmulator(message);
        assertFalse(tag.consumeNdefRead());
        assertArrayEquals(message, readWholeTag(tag));
        assertTrue(tag.consumeNdefRead());
        assertFalse(tag.consumeNdefRead());
    }

    @Test
    public void longMessageIsReadInBlocks() {
        StringBuilder sb = new StringBuilder("https://example.com/");
        while (sb.length() < 450) {
            sb.append('x');
        }
        byte[] message = NdefUri.encodeMessage(sb.toString());
        assertArrayEquals(message, readWholeTag(new Type4TagEmulator(message)));
    }

    @Test
    public void otherApplicationsAreRefused() {
        Type4TagEmulator tag = new Type4TagEmulator(NdefUri.encodeMessage("https://example.com"));
        byte[] other = {0x00, (byte) 0xA4, 0x04, 0x00, 0x07,
                (byte) 0xA0, 0x00, 0x00, 0x00, 0x04, 0x10, 0x10, 0x00};
        assertArrayEquals(Type4TagEmulator.SW_FILE_NOT_FOUND, tag.process(other));
        assertArrayEquals(Type4TagEmulator.SW_FILE_NOT_FOUND, tag.process(SELECT_NDEF));
    }

    @Test
    public void tagIsReadOnly() {
        Type4TagEmulator tag = new Type4TagEmulator(NdefUri.encodeMessage("https://example.com"));
        tag.process(SELECT_APP);
        tag.process(SELECT_NDEF);
        byte[] update = {0x00, (byte) 0xD6, 0x00, 0x00, 0x02, 0x00, 0x00};
        assertArrayEquals(Type4TagEmulator.SW_READ_ONLY, tag.process(update));
    }

    @Test
    public void readingWithoutSelectionIsRefused() {
        Type4TagEmulator tag = new Type4TagEmulator(NdefUri.encodeMessage("https://example.com"));
        assertArrayEquals(Type4TagEmulator.SW_NOT_ALLOWED, tag.process(read(0, 2)));
        tag.process(SELECT_APP);
        tag.process(SELECT_CC);
        assertArrayEquals(Type4TagEmulator.SW_WRONG_OFFSET, tag.process(read(200, 2)));
        assertArrayEquals(Type4TagEmulator.SW_INS_NOT_SUPPORTED, tag.process(new byte[]{0x00, 0x20, 0x00, 0x00}));
    }

    @Test
    public void selectApplicationIsRecognised() {
        assertTrue(Type4TagEmulator.isSelectApplication(SELECT_APP));
        assertFalse(Type4TagEmulator.isSelectApplication(SELECT_CC));
        assertFalse(Type4TagEmulator.isSelectApplication(new byte[]{0x00}));
    }
}
