# Entwicklung

Ein Block-Theme und ein Plugin, ohne Elternthema, Build-Kette und
`node_modules`: Was im Repository liegt, ist das, was auf den Server kommt.

Code und Kommentare sind Englisch. Alles Sichtbare ist Deutsch, auch Adressen
wie `/termine/` und die Dokumentation für Nutzer*innen.

## Aufbau

| Pfad | Inhalt |
|---|---|
| `themes/nabu-unofficial/` | Das Theme: `theme.json`, Templates und Template-Teile, Vorlagen (Patterns), Stylesheet, zwei kleine Skripte und die eigenen Blöcke (`inc/`). |
| `plugins/nabu-unofficial-content/` | Das Plugin: Inhaltstyp Termin (`nabu_event`) mit Berichten, Zusatzfelder, Gruppendaten, Verbandsmeldungen und das Seitengerüst. Getrennt vom Theme, damit die Inhalte einen Theme-Wechsel überleben. |
| `scripts/setup.sh`, `teardown.sh` | Lokale Testinstanz aufsetzen und entfernen. |
| `scripts/scaffold.php`, `demo-content.php` | Seitengerüst von der Kommandozeile; Testinhalte für die lokale Instanz. |
| `scripts/export-content.php`, `import-content.php` | Von Hand angelegte Inhalte samt Bildern zwischen Instanzen übertragen. |
| `scripts/fetch-sample-data.py`, `placeholder-images.py` | Echte Beispieltexte holen (nur Testmaterial); Platzhalterbilder erzeugen. |
| `scripts/deploy.sh`, `staging-refresh.sh` | Betrieb über SSH, siehe [server.md](server.md). |

**Gruppendaten:** Alles, was eine Gruppe von der nächsten unterscheidet, steht
in der Option `nabu_group` (*Einstellungen → NABU Gruppe*). Kopf- und
Fußbereich, Kontaktblock und Rechtsseiten lesen die Werte über die
Block-Bindings-Quelle `nabu/group`. In den Theme-Dateien steht kein Ortsname
und keine Anschrift.

**Seitengerüst:** `nabu_scaffold_run()` in `inc/scaffold.php` des Plugins, für
den Knopf im Backend und `scripts/scaffold.php` gleichermaßen. Es legt nur an,
was fehlt.

## Syntaxprüfung

Braucht nur Docker, keine Testinstanz und kein installiertes PHP:

```bash
docker run --rm -v "$PWD":/app:ro -w /app --entrypoint sh wordpress:cli-php8.5 -c \
  'find themes plugins scripts -name "*.php" -print0 | xargs -0 -n1 php -l'
```

## Testinstanzen

Nur nötig, um eine Änderung in WordPress auszuprobieren:

```bash
cp .env.example .env                      # einmalig
NABU_INSTANCE=clean ./scripts/setup.sh    # etwa 2 Minuten beim ersten Mal
```

Es gibt zwei Instanzen mit derselben `docker-compose.yml`:

| | Port | Inhalt |
|---|---|---|
| **clean** | 8091, im Netz erreichbar | Demo-Inhalte, Anmeldung `admin`/`admin` |
| **staging** (Standard der Skripte) | 8090, nur `127.0.0.1` | Kopie einer echten Website, siehe [server.md](server.md#kopie-von-produktion) |

Theme und Plugin sind eingebunden, nicht kopiert: Eine Codeänderung ist sofort
sichtbar, `setup.sh` muss dafür nicht noch einmal laufen. `setup.sh` und
`teardown.sh` lassen staging ohne `NABU_FORCE=1` in Ruhe. Ein neuer Image-Tag
in `docker-compose.yml` hebt bestehende Instanzen nicht an; das macht
`wp core update`.

`setup.sh` installiert auch die drei empfohlenen Plugins. `NABU_PAGE_TREE=0`
lässt Nested Pages weg, `NABU_EMBEDS=0` Embed Privacy, `NABU_SVG=0` Safe SVG.

**Beispielinhalte nicht veröffentlichen:** `setup.sh` holt Texte und Fotos
einer echten NABU-Gruppe nach `scripts/sample-data/` (nicht im Git). Sie
gehören dieser Gruppe und dürfen weder online gehen noch auf Screenshots im
Repository landen. `NABU_SAMPLE_DATA=0` holt sie nicht; dann bleiben
Platzhalter stehen.

## Release

1. `Version` in `themes/nabu-unofficial/style.css` und in
   `plugins/nabu-unofficial-content/nabu-unofficial-content.php` auf dieselbe
   neue Nummer setzen und committen.
2. Einen Tag mit Beschreibung setzen und pushen. Die Beschreibung wird zum
   Text des Releases, den auch die Gruppen lesen: auf Deutsch und ohne
   Technik.

   ```bash
   git tag -a v1.2.0
   git push origin v1.2.0
   ```

`.github/workflows/release.yml` prüft, dass Tag und Versionen
zusammenpassen, und hängt drei Dateien an ein GitHub-Release: die ZIP-Dateien
von Theme und Plugin und `update.json` mit Version und Voraussetzungen.

**Ein Release erreicht alle Websites.** Theme und Plugin fragen über den
Header `Update URI` und ihr `inc/updates.php` die `update.json` des neuesten
Releases ab, meist zweimal am Tag. Wo automatische Aktualisierungen
eingeschaltet sind, installiert WordPress die neue Version ohne Zutun. Also
vorher testen. Ein fehlerhaftes Release ersetzt man durch eines mit höherer
Nummer; zurück auf eine niedrigere geht WordPress nicht. Als „Pre-release“
markierte Releases bekommt niemand angeboten.
