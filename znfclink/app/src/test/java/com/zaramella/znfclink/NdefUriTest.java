package com.zaramella.znfclink;

import static org.junit.Assert.assertArrayEquals;
import static org.junit.Assert.assertEquals;

import java.nio.charset.StandardCharsets;
import org.junit.Test;

/** Test di UC-001, regola RB-03 (docs/ANALISI.md). */
public class NdefUriTest {

    @Test
    public void httpsLinkUsesShortPrefix() {
        byte[] message = NdefUri.encodeMessage("https://zaramella.com/vcard");
        byte[] tail = "zaramella.com/vcard".getBytes(StandardCharsets.UTF_8);
        byte[] expected = new byte[5 + tail.length];
        expected[0] = (byte) 0xD1;
        expected[1] = 0x01;
        expected[2] = (byte) (tail.length + 1);
        expected[3] = 0x55;
        expected[4] = 0x04;
        System.arraycopy(tail, 0, expected, 5, tail.length);
        assertArrayEquals(expected, message);
    }

    @Test
    public void longestPrefixWins() {
        assertEquals(0x02, NdefUri.encodeMessage("https://www.example.com")[4]);
        assertEquals(0x01, NdefUri.encodeMessage("http://www.example.com")[4]);
        assertEquals(0x03, NdefUri.encodeMessage("http://example.com")[4]);
    }

    @Test
    public void longLinkUsesFourByteLength() {
        StringBuilder sb = new StringBuilder("https://example.com/");
        while (sb.length() < 400) {
            sb.append('a');
        }
        byte[] message = NdefUri.encodeMessage(sb.toString());
        int payload = sb.length() - "https://".length() + 1;
        assertEquals((byte) 0xC1, message[0]);
        assertEquals(payload, ((message[2] & 0xFF) << 24) | ((message[3] & 0xFF) << 16)
                | ((message[4] & 0xFF) << 8) | (message[5] & 0xFF));
        assertEquals(0x55, message[6]);
        assertEquals(7 + payload, message.length);
    }
}
