# Changelog

Änderungen am PDF-Addon-Paket (neueste Version zuerst). Zurück zur [README](README.md).

## 4.0.1 – 27.12.2026

- Die PDF-Schaltflächen (Spieltag, Ligaspielplan, Teamplan) haben einen eigenen Schalter: Admin > Optionen > Anzeigen/Darstellung > "PDF-Links" (erscheint nur, wenn das Addon installiert ist, benötigt LMO 4.2.0). Bisher verschwanden die PDF-Schaltflächen zusammen mit der "Druckansicht", wenn diese abgeschaltet wurde. Mit einem älteren LMO ohne den Schalter bleibt das alte Verhalten.
- Die Versionsangabe in der composer.json (angezeigt unter Optionen > PHP-Anforderungen) stand noch auf 3.3.0 und ist jetzt aktuell.

## 4.0.0 – 12.12.2026

- Die Schaltflächen "Spieltag", "Ligaspielplan" und "Spielplan" als PDF im modernen Stil mit PDF-Symbol (img/pdf.svg, gemeinsam mit dem Addon Teamvergleich).
  Die Schaltflächen nutzen ein einfaches Formular statt eines Bootstrap-Modals und funktionieren dadurch auch ohne Bootstrap.
- Teamplan: eine Tabelle je Halbserie im modernen Design, Uhrzeit linksbündig, Ergebnis rechtsbündig.
- Ligaspielplan: keine leeren Seiten mehr, auch nicht mit Teamicons.
- Teamicons: Icon, Teamname, Datum, Uhrzeit, Ergebnis und Zahlen stehen mittig in der Zeilenhöhe (modernes und klassisches Design).
  Die Icongröße ist die Breite des Icons in Punkten, die Höhe passt sich an.
- Neue Anleitung als PDF: addon/pdf/pdf-hilfe.php erzeugt sie bei jedem Aufruf aus addon/pdf/pdf_addon.txt (Link "Hilfe als PDF" im Admin); die Dateien help/readme.php und readme.pdf entfallen.
- Die PDF-Klassenbibliothek (R&OS pdf-php, addon/classlib/classes/pdf) gehört nicht mehr zum Paket, sie wird ab LMO 4.2.0 mit dem LMO ausgeliefert. Das Addon funktioniert deshalb erst ab LMO 4.2.0. Die Schriftauswahl im Admin zeigt nur noch die 14 Standardschriften.
- Admin: Hilfelink auf die neue Hilfeseite, Spaltenbreiten des Teamplans nur noch beim klassischen Design, Hilfetext der Icongröße präzisiert.
- Keine Einträge "Page Building" mehr im error_log; lmo.png ohne Interlacing gespeichert (die PDF-Klasse unterstützt kein Interlacing).
- Links auf die neue Projektseite https://www.liga-manager-online.org/lmo/ umgestellt.
- Kroatische Sprachdatei vollständig, Fehler in der bosnischen Sprachdatei (zusammengezogene Zeilen) behoben.
- Neue Datei .gitattributes: ZIP-Download und Release enthalten nur addon, config, img und lang.

## 3.3.0 – 29.11.2026

- Neues PDF-Design (Option "Design der PDF-Ausgabe" in den globalen Einstellungen, Standard "Modern"; "Klassisch" liefert die bisherige Ausgabe):
  Kopfzeile mit Logo und Liganame, Kopf- und Fußzeile auf jeder Seite mit Seitenzahl, Datum und Homepage, ruhige Tabellen
  (waagerechte Linien, helle Schattierung, Akzentfarbe aus der Farbe des Rechtecks). Die Seitenleisten entfallen, die Tabellen nutzen die volle Breite.
- Mannschaften ohne Icon zeigen keinen Platzhalter mehr; die Spaltenbreiten des Teamplans passen sich dem Inhalt an.
- Datei pdf-layout.php (gemeinsames Layout, Klasse PdfStyledTable).
- Admin-Seite neu aufgebaut: eine Seite statt vier Tabs, Felder aus einer Tabelle erzeugt und geprüft, Fehlermeldung bei ungültigen Angaben,
  Farbfelder statt je drei Auswahllisten, Linien der Tabellen als Kontrollkästchen, beim modernen Design nur die wirksamen Einstellungen,
  Schaltfläche "Standardwerte" und Links zur Testausgabe einer Liga. Die Schlüssel der cfg.txt sind unverändert.
  Entfernt (nicht mehr benötigt): lmo-color_help.php, Colorhelp.pdf, Farbhilfe.pdf, pdf-select_matchdayformat.php, pdf-select_tableformat.php.
- Fehlerbehandlung: ungültige oder fehlende Liga im URL-Parameter file führt zu einer Fehlerseite (HTTP 400/404) statt zu einem PHP-Fehler.
  Die Parameter file, st und selteam werden geprüft (nur vorhandene .l98-Dateien, Zahlen als Zahlen).
- KO-Ligen (ohne Mannschaften im Ligaformat) stürzen nicht mehr ab, sondern zeigen einen Hinweis (HTTP 501).
  Fehlende Mannschaften in einzelnen Partien und fehlender Key enableGameSort erzeugen keine PHP-Warnungen mehr.
- Admin-Optionen: alle Werte werden vor dem Speichern geprüft (Zahlenbereiche, Farben 0,0 bis 1,0, Schalter 0/1, Schriftdatei, Texte ohne Zeilenumbrüche).
- Die Einbettung der PDFs in den Ligaseiten kodiert die Parameter (rawurlencode); pdf-teamplan.php ist jetzt UTF-8.
- R&OS Klasse 0.12.67 jetzt wieder im Originalzustand (bisher abweichende Dateien), nur die include-Pfade verwenden __DIR__.
  Die Dateien sind identisch mit dem Addon Teamvergleich (https://github.com/liga-manager-online/lmo_addon_teamvergleich).
- PDF-Klasse und CezTableImage werden in addon/pdf/ini.php geladen, da sie im LMO-Kern (classlib/ini.php) nicht mehr eingebunden werden
  (Fehler "Class CezTableImage not found").
- Fehler behoben: Die Schaltfläche für den Spieltag trug die Beschriftung des Ligaspielplans (jetzt "Spieltag als PDF-Dokument").
- Mindestanforderung LMO 4.2.0; an LMO-Dateien muss nichts mehr geändert werden. Hilfe (help/pdf_addon.txt, readme.pdf) überarbeitet.
- Lizenz der R&OS Klasse (MIT) und der Schrift-Lizenz ergänzt, getestet mit PHP 8.3.

## 3.2.0 – 30.11.2023

- Dateiupdate der R&OS Klasse von 0.12.49 -> 0.12.67

## 3.1.0 – 30.03.2021

- Dateiupdate der R&OS Klasse von 0.12.41 -> 0.12.49

## 3.0.5 – 17.03.2019

- Dateiupdate der R&OS Klasse von 0.12.41 -> 0.12.49

## 3.0.3 – 03.08.2017

- Dateiupdate der R&OS Klasse von 0.12.40 -> 0.12.41
- sortierte Ausgabe der Partien eines Spieltages in pdf-tabelle.php und 
  pdf-spielplan.php (wenn in den Grundeistellungen des Ligen Files dieses
  eingestellt wurde "->Datumssortierung<-". Ansonsten Ausgabe wie in der Adminansicht)

## 3.0.2 – 19.07.2017

- Dateiupdate der R&OS Klasse von 0.12.39 -> 0.12.40
- Ausgabe der Mannschaftsicon in den Tabellen und Spielplänen mittels
  C:showimage:'.HTML_iconPDF($tableRow[$key]->name,'teams').' 11>
  C:showimage:'.HTML_iconPDF($partie->gast->name,'teams').' 9> und 
  C:showimage:'.HTML_iconPDF($partie->heim->name,'teams').' 9>
  und dem einfügen einer geänderten HTML_icon Funktion als function HTML_iconPDF()
  und einer function findImage() als function findImagePDF() in die ini.php.

## 3.0.1 – 08.07.2017

- Dateiupdate der R&OS Klasse von 0.12.38 -> 0.12.39

## 3.0rc – 28.04.2017

- Einbindung aller einzelnen Addons in einer Addonoberfläche im Adminmenü
- Anpassungen an PHP 7
- Dateiupdate der R&OS PDF-Klasse von 0.11.6 -> 0.12.38

## 2.3 – 10.01.2013

- Update der alten PDF-Klasse aus dem CSV-Download des LMO's. Von 0.0.9 -> 0.11.6

## 2.2 – 16.12.2012

- Anpassungen der Originalen PDF Addons aus dem Forum des <a target="_blank" href="https://www.liga-manager-online.org/forum/viewforum.php?f=1">LMO</a>.
