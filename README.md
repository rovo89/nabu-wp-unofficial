# NABU Unofficial – WordPress für NABU-Gruppen

Ein WordPress-Theme mit passendem Plugin, das die Website einer
NABU-Ortsgruppe so aussehen lässt, wie man es vom NABU kennt. Für Gruppen,
die ihre Website selbst mit WordPress betreiben möchten statt mit dem
Jimdo-Webbaukasten des NABU.

![Startseite einer Beispielgruppe mit Navigation, großem Bild und den nächsten Terminen](docs/images/startseite.jpg)

> **Inoffiziell:** Dieses Projekt wird nicht vom NABU herausgegeben und ist
> nicht von ihm freigegeben.

## Was Sie bekommen

- **Das Aussehen:** Farben, Schrift und Seitenaufbau nach dem Vorbild von
  nabu.de, auch auf dem Handy.
- **Termine** mit Datum, Ort und Treffpunkt. Vergangene Termine können einen
  Bericht bekommen.
- **Alle wichtigen Seiten als Gerüst:** Startseite, Über uns, Aktuelles,
  Termine, Aktivitäten, Mitmachen, Kontakt, Impressum und
  Datenschutzerklärung.
- **Gruppendaten an einer Stelle:** Anschrift, Kontakt, Spendenkonto und
  Treffen tragen Sie einmal ein; sie erscheinen überall, wo sie gebraucht
  werden.
- **Neues vom NABU:** aktuelle Meldungen der NABU-Verbände.
- **Datensparsam:** Schriften und Bilder kommen von Ihrer eigenen Website,
  nicht von Google oder anderen Anbietern.

![Terminübersicht mit Kacheln und Seitenspalte](docs/images/termine.jpg)

## Was Sie brauchen

- eine eigene WordPress-Website, **ab WordPress 6.9**, am besten frisch
  installiert und auf „Deutsch (Sie)“ eingestellt
- einen Zugang als Administrator*in
- das **Logo Ihrer Gruppe**. Es liegt diesem Projekt nicht bei; Sie bekommen
  es über NABU-Publishing im NABU-Netz. Bis dahin zeigt die Website einen
  Platzhalter.

Sie haben schon eine Website mit Inhalten? Machen Sie vorher eine Sicherung.
Ihre Seiten und Beiträge bleiben erhalten, das Aussehen ändert sich komplett.

## Installation

1. Laden Sie auf der
   [Download-Seite](https://github.com/rovo89/nabu-wp-unofficial/releases/latest)
   unter „Assets“ diese beiden Dateien herunter und entpacken Sie sie nicht:
   - `nabu-unofficial-theme.zip` (das Theme)
   - `nabu-unofficial-plugin.zip` (das Plugin)
2. **Theme installieren:** *Design → Themes → Theme hinzufügen → Theme
   hochladen*, `nabu-unofficial-theme.zip` auswählen, installieren und aktivieren.
3. **Plugin installieren:** *Plugins → Plugin hinzufügen → Plugin hochladen*,
   `nabu-unofficial-plugin.zip` auswählen, installieren und aktivieren.
4. **Seiten anlegen:** Oben im Backend erscheint jetzt ein Hinweis. Klicken
   Sie dort auf **Seitengerüst anlegen**. Seiten, die es schon gibt, werden
   dabei nicht verändert.

   ![Hinweis im Backend mit dem Knopf „Seitengerüst anlegen“](docs/images/seitengeruest.jpg)

   Hat Ihre Website schon eine feste Startseite, erscheint der Hinweis nicht.
   Den Knopf finden Sie dann weiter unten auf der Seite
   *Einstellungen → NABU Gruppe*.
5. **Gruppendaten eintragen:** unter *Einstellungen → NABU Gruppe*.
6. **Empfohlene Plugins installieren:** Dieselbe Seite listet unten drei
   kostenlose Plugins auf. Sie sind für das Logo im SVG-Format, für Karten
   bei Terminen und zum Sortieren der Seiten da.

Fertig – Ihre Website steht. Jetzt fehlen noch Ihre Inhalte.

## Bevor die Website online geht

- [ ] **Logo** hochgeladen. Solange es fehlt, führt ein Hinweis im Backend zur
      richtigen Stelle.
- [ ] **Website-Icon** gesetzt, unter *Einstellungen → Allgemein*: ein
      quadratisches Bild mit mindestens 512 × 512 Pixeln und etwas Rand.
- [ ] **Platzhalter ersetzt:** eigene Texte und Bilder auf allen Seiten, der
      Vorstand auf *Über uns*.
- [ ] **Bildrechte geklärt:** Fotos aus der NABU-Medienbibliothek oder von
      Mitgliedern verwenden, nicht einfach von nabu.de kopieren.
- [ ] **Impressum und Datenschutzerklärung** vervollständigt. Stellen in
      [eckigen Klammern] müssen Sie ausfüllen. Die Texte sind Vorlagen und
      keine Rechtsberatung; lassen Sie sie prüfen.
- [ ] **Für Suchmaschinen sichtbar:** Unter *Einstellungen → Lesen* ist
      „Suchmaschinen davon abraten, diese Website zu indexieren“ **nicht**
      angehakt.

Wie Sie Termine, Meldungen und Bilder pflegen, steht in der
**[Anleitung für die Redaktion](docs/redaktion.md)**.

## Aktualisieren

Neue Versionen erscheinen im Backend unter *Dashboard → Aktualisierungen*, wie
bei anderen Themes und Plugins auch. Ihre Inhalte und Einstellungen bleiben
beim Aktualisieren erhalten.

Am bequemsten ist es, wenn WordPress das selbst übernimmt. Schalten Sie dafür
einmal **Automatische Aktualisierungen aktivieren** ein:

- für das Plugin unter *Plugins* in der Zeile „NABU
  Unofficial“
- für das Theme unter *Design → Themes*, nach einem Klick auf „NABU
  Unofficial“

[Was sich geändert hat](https://github.com/rovo89/nabu-wp-unofficial/releases),
steht auf GitHub. Von dort holt Ihre Website auch die neuen Versionen. Dabei
werden keine Daten Ihrer Besucher*innen übertragen.

## Wenn etwas nicht klappt

- **„Dem Theme fehlt das Stylesheet“ oder eine ähnliche Meldung beim
  Hochladen:** Vermutlich ist es das ZIP des ganzen Projekts („Source code“).
  Nehmen Sie die beiden Dateien aus Schritt 1.
- **Die Startseite geht, alle anderen Seiten melden „Nicht gefunden“:** Öffnen
  Sie *Einstellungen → Permalinks* und klicken Sie einmal auf *Änderungen
  speichern*.
- **Etwas anderes:** Beschreiben Sie das Problem gern
  [auf GitHub](https://github.com/rovo89/nabu-wp-unofficial/issues) (dafür
  ist ein kostenloses Konto nötig).

## Mehr dazu

| | |
|---|---|
| [Anleitung für die Redaktion](docs/redaktion.md) | Termine, Meldungen, Seiten und Bilder pflegen |
| [Installation mit SSH](docs/server.md) | für Technikaffine: über die Kommandozeile einrichten und aktualisieren |
| [Entwicklung](docs/entwicklung.md) | am Theme oder Plugin mitarbeiten |

## Lizenz

[GPL-2.0-or-later](LICENSE): Sie dürfen Theme und Plugin kostenlos nutzen,
verändern und weitergeben. Die Schrift Source Sans 3 (Adobe) und die
Pfeilsymbole aus Font Awesome stehen unter der SIL Open Font License. Logo
und Farbwerte des NABU gehören dem NABU; das Theme verwendet die Farben,
bringt aber kein Logo mit.
