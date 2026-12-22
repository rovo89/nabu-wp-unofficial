# Installation und Betrieb mit SSH

Für alle, die ihren Server über die Kommandozeile verwalten. Der einfache Weg
über das Backend steht im [README](../README.md#installation).

Theme und Plugin kommen hier als Kopie eines Git-Stands auf den Server.
Vorausgesetzt sind SSH-Zugang und [wp-cli](https://wp-cli.org/) auf dem Server
sowie dieses Repository auf dem eigenen Rechner.

## Einrichten

Nach der WordPress-Installation beim Hoster, einmalig:

1. `.env.example` nach `.env` kopieren, die Werte `NABU_PROD_*` eintragen und
   `./scripts/deploy.sh` ausführen. Das Skript legt das Repository neben den
   Dokumentenstamm, kopiert Theme und Plugin nach `wp-content` und aktiviert
   beide.
2. Auf dem Server Sprache und Plugins einrichten, Deutsch (Sie) wie die Texte
   des Themes:

   ```bash
   wp language core install de_DE_formal --activate
   wp plugin install wp-nested-pages embed-privacy safe-svg --activate
   wp plugin auto-updates enable wp-nested-pages embed-privacy safe-svg
   wp language plugin install embed-privacy de_DE_formal
   ```

3. Das Seitengerüst anlegen: im Backend mit dem Knopf unter *Einstellungen →
   NABU Gruppe*, oder von der Kommandozeile samt Gruppendaten, siehe unten.
4. Nur nach dem Weg über die Kommandozeile: im Backend unter *Einstellungen →
   Permalinks* einmal speichern. Erst dann schreibt WordPress auf Apache die
   `.htaccess`, ohne die jede Unterseite mit 404 antwortet. Der Knopf im
   Backend erledigt das selbst.

## Gruppendaten aus einer Datei

`scripts/group.example.json` als `group.json` auf den Server kopieren,
außerhalb des Repositorys (das `deploy.sh` bei jedem Lauf ersetzt), etwa nach
`/nabu-config/group.json`. Ausfüllen, dann:

```bash
wp eval-file <repository>/scripts/scaffold.php /nabu-config/group.json
```

Das Skript legt an, was fehlt; bestehende Seiten bleiben, wie sie sind. Die
Datei überschreibt dagegen die Gruppendaten, Titel und Untertitel der Website.
Wer sie später im Backend ändert, lässt das Skript also nicht noch einmal mit
der alten Datei laufen. Ohne Angabe einer Datei schreibt es auf einer Website
ohne Gruppendaten die Werte der Beispielgruppe.

## Aktualisieren

```bash
./scripts/deploy.sh --dry-run   # zeigt nur, was käme
./scripts/deploy.sh             # bringt den aktuellen Git-Stand auf den Server
./scripts/deploy.sh v1.1.0      # einen bestimmten Tag
```

Das Arbeitsverzeichnis muss sauber sein. Inhalte, Uploads und `wp-config.php`
bleiben unberührt.

Theme und Plugin melden im Backend auch neue Releases von GitHub. Wer eigene
Änderungen über `deploy.sh` ausliefert, lässt die automatischen
Aktualisierungen für beide aus: Ein neueres Release würde sie überschreiben.

Templates und Template-Teile, die im Site-Editor gespeichert wurden, liegen
als Kopie in der Datenbank und bekommen keine Änderungen aus dem Theme mehr,
bis jemand dort die Anpassungen zurücksetzt.

## Kopie von Produktion

`./scripts/staging-refresh.sh` holt Datenbank und Uploads in die lokale
staging-Instanz (siehe [Entwicklung](entwicklung.md#testinstanzen)), ohne auf
dem Server etwas zu ändern. Lokal ersetzt es, was dort lag.

## Favicon des Hosters

Liegt im Dokumentenverzeichnis eine `favicon.ico` des Hosters, muss sie weg:
Suchmaschinen fragen diese Adresse ab und übernehmen sonst deren Icon.
