package com.zaramella.znfclink;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertNull;

import org.junit.Test;

/** Test di UC-003, regole RB-04 e RB-05 (docs/ANALISI.md). */
public class LinkRulesTest {

    @Test
    public void addsHttpsWhenMissing() {
        assertEquals("https://zaramella.com/vcard", LinkRules.normalize("  zaramella.com/vcard "));
    }

    @Test
    public void keepsCompleteLinks() {
        assertEquals("https://zaramella.com/vcard/", LinkRules.normalize("https://zaramella.com/vcard/"));
        assertEquals("http://example.com/a?b=c", LinkRules.normalize("HTTP://example.com/a?b=c"));
    }

    @Test
    public void refusesWhatIsNotAWebAddress() {
        assertNull(LinkRules.normalize(null));
        assertNull(LinkRules.normalize("   "));
        assertNull(LinkRules.normalize("tel://123"));
        assertNull(LinkRules.normalize("intent://scan/#Intent;end"));
        assertNull(LinkRules.normalize("https://localhost"));
        assertNull(LinkRules.normalize("due parole.com"));
        assertNull(LinkRules.normalize("https://"));
    }

    @Test
    public void refusesLinksThatAreTooLong() {
        StringBuilder sb = new StringBuilder("https://example.com/");
        while (sb.length() <= LinkRules.MAX_LENGTH) {
            sb.append('a');
        }
        assertNull(LinkRules.normalize(sb.toString()));
    }
}
