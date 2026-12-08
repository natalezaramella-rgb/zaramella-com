# ZNfcLink

App Android di Zaramella Consulting: trasforma il telefono in un tag NFC che contiene un link scelto dall'utente. Chi avvicina il proprio telefono apre il link, senza installare niente. Si possono salvare più link: ognuno ha una scheda con logo, contatti e QR code, che si apre anche a tutto schermo quando l'NFC non funziona.

Questo ramo (`znfclink`) contiene solo l'app; il tema del sito è nel ramo `theme`.

- Sorgenti: cartella `znfclink/` (progetto Gradle, Java, nessun server).
- Analisi funzionale, regole e decisioni: `znfclink/docs/ANALISI.md`.
- Build: GitHub Actions (`.github/workflows/znfclink-build.yml`) esegue i test e crea l'APK a ogni modifica; l'APK di prova è nella release `znfclink-prova`.

Stato all'08/12/2026 21:45: versione 0.10.0, con più link e una scheda per ciascuno (logo, contatti, QR). La logica è coperta dai test automatici, ma l'app **non è ancora stata provata su telefoni reali**.

## Compilare in locale

Con Android Studio: aprire la cartella `znfclink/`. Da riga di comando:

```
cd znfclink
./gradlew testReleaseUnitTest assembleRelease
```
