[<img src="https://www.vest-sport.de/forum_files/addon_pdf.svg">](https://www.vest-sport.de/forum)
# PDF-Addons

[![GitHub release](https://img.shields.io/github/release/liga-manager-online/lmo_addon_pdf?include_prereleases=&sort=semver&color=blue)](https://github.com/liga-manager-online/lmo_addon_pdf/releases/)
[![download-badge](https://img.shields.io/github/downloads/liga-manager-online/lmo_addon_pdf/total.svg?style=flat-square "Download status")](https://github.com/liga-manager-online/lmo_addon_pdf/releases/latest "Download status")
[![Donate](https://img.shields.io/badge/-Buy%20me%20a%20coffee-brown.svg)](https://paypal.me/LMOforum)

Dieses PDF Addon Paket enthält 3 PDF Addons verschiedener Autoren. Die <a target="_blank" href="https://github.com/rospdf/pdf-php/">R&OS PHP PDF-Klasse</a>, mit der die PDF-Dateien erzeugt werden, gehört nicht mehr zum Paket. Sie ist ab LMO 4.2.0 Bestandteil des LMO.

1. <a target="_blank" href="https://liga-manager-online.github.io/#addon-pdf-schedule">PDF Spielplan von timme</a> enthält unter anderem die PDF Ausgabedateien pdf-spielplan.php und pdf-tabelle.php

2. <a target="_blank" href="https://liga-manager-online.github.io/#addon-team-schedule">PDF Teamplan von plastic</a> enthält unter anderem die PDF Ausgabedatei pdf-teamplan.php

3. <a target="_blank" href="https://liga-manager-online.github.io/#addon-team-comparison">PDF Teamvergleich von plastic</a> enthält unter anderem die PDF Ausgabedatei stats_viewp.php

Dieses Paket wurde von mir neu geschnürt um diverse festgestellte Bugs zu entfernen und die Möglichkeit der Sprachauswahl aller Dateien zu gewährleisten.
Ich muss außerdem zugeben das ich nicht den originalen LMO 4.0.2a,
von der Webseite www.liga-manager-online.de, genommen habe. Sondern den LMO mit PHP8 Unterstützung aus meinem <a target="_blank" href="https://github.com/liga-manager-online/lmo_core">Repositories</a>.
Außerdem wurde noch die Verwendbarkeit der Addons unter PHP8 getestet. Bei mir lief es auch unter PHP Version 8.2.4.
Also alle hier beschriebenen Einstellungen und Codeänderungen beziehen sich auf die <u>LMO_PHP8</u> Version 4.2.0 oder höher (Mindestanforderung für die Installation dieses Addons).


## Changelog

Die Änderungen stehen in der Datei [Changelog.md](Changelog.md).

R&OS PHP PDF Class
Die R&OS Pdf-Klasse wird verwendet um PDF-Dokumente mit PHP zu erzeugen. Dabei werden keine zusätzlichen Module oder Erweiterungen installiert.
Die R&OS PDF-Klasse kommt mit einer Basisklasse namens "Cpdf.php". Zusätzlich noch mit einer Hilfs-Klasse "Cezpdf.php", um Tabellen zu generieren,
Hintergründe hinzuzufügen und Paging zu bieten.
Die aktuellste stabile Version (0.12.67) wird ab LMO 4.2.0 mit dem LMO ausgeliefert und ist nicht mehr Teil dieses Downloads.
Die im CSV_LMO enthaltene PDF-Klasse ist schon ein sehr alter Vorläufer, mit der Versionsnummer: 0.0.9.
Die neue Version unterstützt nun auch UTF-8. Bzw.. es werden nicht UTF-8 kodierte Strings bei Bedarf automatisch in UTF-8 umgewandelt.

Installation
Das Paket entpacken und die Ordner addon, config, img und lang in das Hauptverzeichnis des LMO kopieren.
Es werden keine vorhandenen LMO-Dateien überschrieben, und am LMO müssen keine Dateien mehr geändert werden:
Der LMO ab Version 4.2.0 bringt die Anbindung bereits mit. Sobald das Addon vorhanden ist, erscheinen die Schaltflächen zur PDF-Ausgabe
in den Ligaansichten und im Adminbereich der Menüpunkt "PDF-Design". Zum Entfernen genügt es, den Ordner addon/pdf zu löschen.

Voraussetzungen: LMO ab Version 4.2.0, PHP 8.2 oder neuer. PHP-Erweiterungen: mbstring und iconv (nötig); optional gd (Logos und Bilder, PNG mit Transparenz, GIF), zlib (komprimierte, kleinere PDFs) und bcmath (nur beim Einbetten eigener TTF-Schriften).

SVG-Teamicons: Die PDF-Klasse kann kein SVG einbetten. Liegt für ein Team ein SVG vor, wandelt das Addon es automatisch in ein PNG um (Imagick, `rsvg-convert` oder ImageMagick `convert`, falls auf dem Server verfügbar) und legt es im LMO-Ordner `output/pdf-icons/` ab. Ist keines der Werkzeuge verfügbar oder lässt sich der Ordner nicht beschreiben, verwendet das PDF wie bisher die PNG-/GIF-/JPG-Datei des Teams (oder kein Icon).

Die PDF-Ausgaben
  - PDF Tabelle und Spieltag: Schaltfläche "Spieltag als PDF-Dokument" neben "Aktuellen Spieltag drucken" (pdf-tabelle.php)
  - PDF Spielplan: Schaltfläche "Ligaspielplan als PDF-Dokument" neben "Ligaspielplan drucken" (pdf-spielplan.php)
  - PDF Teamplan: Schaltfläche "Spielplan als PDF-Dokument" unter der Auswahl "Spielpläne" (pdf-teamplan.php)
  - Ein- und Ausschalten: Optionen > Anzeigen/Darstellung > "PDF-Links" (ab LMO 4.2.0), unabhängig von der "Druckansicht"

Direkter Aufruf, z. B. für die eigene Homepage:
  addon/pdf/pdf-tabelle.php?file=Liga.l98
  addon/pdf/pdf-spielplan.php?file=Liga.l98
  addon/pdf/pdf-teamplan.php?file=Liga.l98&selteam=1
Parameter: file = Ligadatei, selteam = Nummer der Mannschaft, st = Spieltag. KO-Ligen können nicht als PDF ausgegeben werden (Hinweis).

Einstellungen im Adminbereich
Adminmenü → "PDF-Design" (nur Voll-Admin). Alle Einstellungen stehen auf einer Seite und werden vor dem Speichern geprüft:
Design (Modern oder Klassisch), Schrift, Icons, Farben, Linien der Tabellen, Mannschaftsname im Teamplan.
Mit "Standardwerte" wird alles zurückgesetzt; über die Links zur Testausgabe lässt sich das Ergebnis mit einer Liga prüfen (vorher speichern).
Die Werte liegen in config/pdf/cfg.txt.

Anleitung als PDF
Die Anleitung als PDF wird bei jedem Aufruf aus addon/pdf/pdf_addon.txt erzeugt (addon/pdf/pdf-hilfe.php, Link "Hilfe als PDF" im Adminbereich unter "PDF-Design"). Zum Ändern genügt es, die Textdatei zu bearbeiten.
