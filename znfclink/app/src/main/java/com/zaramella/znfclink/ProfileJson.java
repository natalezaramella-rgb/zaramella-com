package com.zaramella.znfclink;

import java.util.ArrayList;
import java.util.List;
import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

/**
 * Conversione delle schede da e verso JSON, per salvarle sul telefono.
 * Rif. docs/ANALISI.md, UC-007 (Gestire i link).
 */
final class ProfileJson {

    private ProfileJson() {
    }

    static JSONObject toJson(Profile p) {
        JSONObject o = new JSONObject();
        try {
            o.put("id", p.id);
            o.put("label", p.label);
            o.put("link", p.link);
            o.put("showQr", p.showQr);
            o.put("logoStyle", p.logoStyle);
            o.put("firstName", p.firstName);
            o.put("lastName", p.lastName);
            o.put("title", p.title);
            o.put("org", p.org);
            o.put("phone", p.phone);
            o.put("email", p.email);
            o.put("email2", p.email2);
            o.put("web", p.web);
            o.put("linkedin", p.linkedin);
            o.put("address", p.address);
            o.put("vat", p.vat);
        } catch (JSONException impossible) {
            // Le chiavi sono fisse e i valori sono stringhe, numeri o booleani.
        }
        return o;
    }

    static Profile fromJson(JSONObject o) {
        Profile p = new Profile();
        p.id = o.optString("id", "");
        p.label = o.optString("label", "");
        p.link = o.optString("link", "");
        p.showQr = o.optBoolean("showQr", true);
        p.logoStyle = o.optInt("logoStyle", Profile.LOGO_ORIGINAL);
        p.firstName = o.optString("firstName", "");
        p.lastName = o.optString("lastName", "");
        p.title = o.optString("title", "");
        p.org = o.optString("org", "");
        p.phone = o.optString("phone", "");
        p.email = o.optString("email", "");
        p.email2 = o.optString("email2", "");
        p.web = o.optString("web", "");
        p.linkedin = o.optString("linkedin", "");
        p.address = o.optString("address", "");
        p.vat = o.optString("vat", "");
        return p;
    }

    static String listToString(List<Profile> list) {
        JSONArray array = new JSONArray();
        for (Profile p : list) {
            array.put(toJson(p));
        }
        return array.toString();
    }

    /** Legge l'elenco salvato; un testo vuoto o rovinato da' un elenco vuoto, mai un errore. */
    static List<Profile> listFromString(String text) {
        List<Profile> list = new ArrayList<>();
        if (text == null || text.isEmpty()) {
            return list;
        }
        try {
            JSONArray array = new JSONArray(text);
            for (int i = 0; i < array.length(); i++) {
                JSONObject o = array.optJSONObject(i);
                if (o == null) {
                    continue;
                }
                Profile p = fromJson(o);
                if (!p.id.isEmpty() && !p.link.isEmpty()) {
                    list.add(p);
                }
            }
        } catch (JSONException error) {
            list.clear();
        }
        return list;
    }
}
