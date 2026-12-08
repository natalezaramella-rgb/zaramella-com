package com.zaramella.znfclink;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.assertFalse;
import static org.junit.Assert.assertTrue;

import java.util.ArrayList;
import java.util.List;
import org.junit.Test;

/** Test di UC-007 e della regola RB-09 (docs/ANALISI.md). */
public class ProfileTest {

    private static Profile sample() {
        Profile p = new Profile();
        p.id = "abc";
        p.label = "Zaramella Consulting";
        p.link = "https://zaramella.com/vcard";
        p.showQr = false;
        p.logoStyle = Profile.LOGO_YELLOW;
        p.firstName = "Natale";
        p.lastName = "Zaramella";
        p.title = "CEO";
        p.org = "Zaramella Consulting s.r.l.";
        p.phone = "+39 000 000 0000";
        p.email = "a@example.com";
        p.email2 = "b@example.com";
        p.web = "zaramella.com";
        p.linkedin = "in/esempio";
        p.address = "Via Esempio 1, Padova";
        p.vat = "01234567890";
        return p;
    }

    @Test
    public void listSurvivesSaveAndLoad() {
        List<Profile> list = new ArrayList<>();
        list.add(sample());
        Profile second = new Profile();
        second.id = "def";
        second.link = "https://example.com/";
        list.add(second);

        List<Profile> loaded = ProfileJson.listFromString(ProfileJson.listToString(list));
        assertEquals(2, loaded.size());
        Profile p = loaded.get(0);
        assertEquals("abc", p.id);
        assertEquals("Zaramella Consulting", p.label);
        assertEquals("https://zaramella.com/vcard", p.link);
        assertFalse(p.showQr);
        assertEquals(Profile.LOGO_YELLOW, p.logoStyle);
        assertEquals("Natale", p.firstName);
        assertEquals("Zaramella", p.lastName);
        assertEquals("CEO", p.title);
        assertEquals("Zaramella Consulting s.r.l.", p.org);
        assertEquals("+39 000 000 0000", p.phone);
        assertEquals("a@example.com", p.email);
        assertEquals("b@example.com", p.email2);
        assertEquals("zaramella.com", p.web);
        assertEquals("in/esempio", p.linkedin);
        assertEquals("Via Esempio 1, Padova", p.address);
        assertEquals("01234567890", p.vat);
        assertTrue(loaded.get(1).showQr);
    }

    @Test
    public void brokenDataGivesAnEmptyList() {
        assertTrue(ProfileJson.listFromString(null).isEmpty());
        assertTrue(ProfileJson.listFromString("").isEmpty());
        assertTrue(ProfileJson.listFromString("{non json").isEmpty());
        assertTrue(ProfileJson.listFromString("[{\"id\":\"x\"}]").isEmpty());
    }

    @Test
    public void displayLabelFallsBackInOrder() {
        Profile p = sample();
        assertEquals("Zaramella Consulting", p.displayLabel());
        p.label = "  ";
        assertEquals("Natale Zaramella", p.displayLabel());
        p.firstName = "";
        p.lastName = "";
        assertEquals("Zaramella Consulting s.r.l.", p.displayLabel());
        p.org = "";
        assertEquals("zaramella.com/vcard", p.displayLabel());
    }

    @Test
    public void shortLabelDropsSchemeAndSlash() {
        assertEquals("zaramella.com/vcard", LinkRules.shortLabel("https://www.zaramella.com/vcard/"));
        assertEquals("example.com", LinkRules.shortLabel("http://example.com"));
        assertEquals("", LinkRules.shortLabel(null));
    }
}
