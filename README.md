[<img src="https://www.vest-sport.de/forum_files/addon_pdf.svg">](https://www.vest-sport.de/forum)
# PDF-Addons

Dieses PDF Addon Paket enthält den offiziellen GIT-Klon der R&OS PHP PDF-Klasse und 3 PDF Addons verschiedener Autoren
1.  <a target="_blank" href="https://github.com/rospdf/pdf-php/">ROS PHP Pdf creation class</a> enthält die Source Dateien der PDF-Klasse
	
2. <a target="_blank" href="https://www.liga-manager-online.de/homepage/homepage/addons/pdf-spielplan.html/">PDF Spielplan von timme</a> enthält unter anderem die PDF Ausgabedateien pdf-spielplan.php und pdf-tabelle.php

3. <a target="_blank" href="https://www.liga-manager-online.de/homepage/homepage/addons/teamplan.html/">PDF Teamplan von plastic</a> enthält unter anderem die PDF Ausgabedatei pdf-teamplan.php

4. <a target="_blank" href="https://www.liga-manager-online.de/homepage/homepage/addons/teamvergleich.html/">PDF Teamvergleich von plastic</a> enthält unter anderem die PDF Ausgabedatei stats_viewp.php

Dieses Paket wurde von mir neu geschnürt um diverse festgestellte Bugs zu entfernen und die Möglichkeit der Sprachauswahl aller Dateien zu gewährleisten.
Ich muss außerdem zugeben das ich nicht den originalen <a href="https://www.liga-manager-online.de/homepage/homepage/download/">LMO 4.0.2a</a>,
von der Webseite www.liga-manager-online.de, genommen habe. Sondern den LMO mit PHP8 Unterstützung aus meinem <a target="_blank" href="https://github.com/henshingly/lmo_php8">Repositories</a>.
Außerdem wurde noch die Verwendbarkeit der Addons unter PHP8 getestet. Bei mir lief es auch unter PHP Version 8.2.4.
Also alle hier beschriebenen Einstellungen und Codeänderungen beziehen sich auf die <u>LMO_PHP8</u> Version 4.2.0 oder höher (Mindestanforderung für die Installation dieses Addons).


Changelog


3.3.0
  29.11.2026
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
    Die Dateien sind identisch mit dem Addon Teamvergleich (https://github.com/henshingly/lmo-teamvergleich).
  - PDF-Klasse und CezTableImage werden in addon/pdf/ini.php geladen, da sie im LMO-Kern (classlib/ini.php) nicht mehr eingebunden werden
    (Fehler "Class CezTableImage not found").
  - Lizenz der R&OS Klasse (MIT) und der Schrift-Lizenz ergänzt, getestet mit PHP 8.3.

3.2.0
  30.11.2023
  - Dateiupdate der R&OS Klasse von 0.12.49 -> 0.12.67

3.1.0
  30.03.2021
  - Dateiupdate der R&OS Klasse von 0.12.41 -> 0.12.49

3.0.5
  17.03.2019
  - Dateiupdate der R&OS Klasse von 0.12.41 -> 0.12.49

3.0.3
  03.08.2017
  - Dateiupdate der R&OS Klasse von 0.12.40 -> 0.12.41
  - sortierte Ausgabe der Partien eines Spieltages in pdf-tabelle.php und 
    pdf-spielplan.php (wenn in den Grundeistellungen des Ligen Files dieses
    eingestellt wurde "->Datumssortierung<-". Ansonsten Ausgabe wie in der Adminansicht)

3.0.2
  19.07.2017
  - Dateiupdate der R&OS Klasse von 0.12.39 -> 0.12.40
  - Ausgabe der Mannschaftsicon in den Tabellen und Spielplänen mittels
    C:showimage:'.HTML_iconPDF($tableRow[$key]->name,'teams').' 11>
    C:showimage:'.HTML_iconPDF($partie->gast->name,'teams').' 9> und 
    C:showimage:'.HTML_iconPDF($partie->heim->name,'teams').' 9>
    und dem einfügen einer geänderten HTML_icon Funktion als function HTML_iconPDF()
    und einer function findImage() als function findImagePDF() in die ini.php.


3.0.1
  08.07.2017
  - Dateiupdate der R&OS Klasse von 0.12.38 -> 0.12.39


3.0rc
  28.04.2017
  - Einbindung aller einzelnen Addons in einer Addonoberfläche im Adminmenü
  - Anpassungen an PHP 7
  - Dateiupdate der R&OS PDF-Klasse von 0.11.6 -> 0.12.38


2.3
  10.01.2013
  - Update der alten PDF-Klasse aus dem CSV-Download des LMO's. Von 0.0.9 -> 0.11.6


2.2
  16.12.2012
  - Anpassungen der Originalen PDF Addons aus dem Forum des <a target="_blank" href="https://www.liga-manager-online.de/lmo-forum/">LMO</a>.

R&OS PHP PDF Class
Die R&OS Pdf-Klasse wird verwendet um PDF-Dokumente mit PHP zu erzeugen. Dabei werden keine zusätzlichen Module oder Erweiterungen installiert.
Die R&OS PDF-Klasse kommt mit einer Basisklasse namens "Cpdf.php". Zusätzlich noch mit einer Hilfs-Klasse "Cezpdf.php", um Tabellen zu generieren,
Hintergründe hinzuzufügen und Paging zu bieten.
Ich habe die aktuellste stabile Version in diesen Download integriert.
Die im CSV_LMO enthaltene PDF-Klasse ist schon ein sehr alter Vorläufer, mit der Versionsnummer: 0.0.9.
Die neue Version unterstützt nun auch UTF-8. Bzw.. es werden nicht UTF-8 kodierte Strings bei Bedarf automatisch in UTF-8 umgewandelt.
Die neuen Dateien der Klasse überschreiben einige alte aus dem Download der CSV-Version des LMO's.

Installation
Zur Installation des kompletten Pakets dieses zuerst einmal entpacken. Den entpackten Ordner "lmo_root" öffnen nun sollten dort einige Ordner zu sehen sein. Diese heißen -

  - addons
  - config
  - help
  - img
  - lang
alle Ordner kopieren und in das Hauptverzeichnis deines LMO's einfügen.
Es werden nur einige Schriftarten der alten PDF-Klasse von Wayne Munro, R&OS Ltd überschrieben.
Das PDF-ADDON ist nun integriert. Weiter geht es mit dem Einbinden der Designoberfläche, des PDF-ADDON, in das Adminmenü.

--------------------------------------------------------------------------------------------------------------------------------------------------------------------------


PDF-Design Oberfläche - Adminmenü

Installation

1. Zuerst einmal wurden alle Dateien schon in Dein LMO Hauptverzeichnis kopiert? Wenn Du diese Frage mit "JA" beantworten kannst dann geht es weiter.

2. Du öffnest mit einem Texteditor die Datei 
   - lmo-adminmain.php
Diese befindet sich im Hauptverzeichnis Deines LMO's.

1. Änderung
Die Zeilen 206 - 210 sehen folgendermaßen aus.

    /*Viewer-Addon*/
    elseif($todo=="vieweroptions"){
      require(PATH_TO_ADDONDIR."/viewer/lmo-adminvieweroptions.php");
    }
    /*Viewer-Addon*/

<u>unter</u> die letzte Zeile
"/*Viewer-Addon*/"
fügst Du folgenden Code ein.

    /*PDF-Addon*/
    elseif($todo=="pdfoptions"){
      require(PATH_TO_ADDONDIR."/pdf/lmo-adminpdfoptions.inc.php");
    }
    /*PDF-Addon*/

danach sollte es so aussehen.

    /*Viewer-Addon*/
    elseif($todo=="vieweroptions"){
      require(PATH_TO_ADDONDIR."/viewer/lmo-adminvieweroptions.php");
    }
    /*Viewer-Addon*/
    /*PDF-Addon*/
    elseif($todo=="pdfoptions"){
      require(PATH_TO_ADDONDIR."/pdf/lmo-adminpdfoptions.inc.php");
    }
    /*PDF-Addon*/

------------------------------------------------------------

2. Änderung
Nun zum nächsten Codeeinfügen. Es sind die Zeilen 150 - 152. Die sollten so aussehen.

    /*Viewer-Addon*/
    $viewer_addr_optionen = $_SERVER['PHP_SELF']."?action=admin&amp;todo=vieweroptions";
    /*Viewer-Addon*/

Darunter (<u>nach</u> "/*PDF-Addon*/") folgenden Code einfügen.

    /*PDF-Addon*/
    $pdf_addr_optionen = $_SERVER['PHP_SELF']."?action=admin&amp;todo=pdfoptions";
    /*PDF-Addon*/

der Codebereich sollte nun so aussehen.

    /*Viewer-Addon*/
    $viewer_addr_optionen = $_SERVER['PHP_SELF']."?action=admin&amp;todo=vieweroptions";
    /*Viewer-Addon*/
    /*PDF-Addon*/
    $pdf_addr_optionen = $_SERVER['PHP_SELF']."?action=admin&amp;todo=pdfoptions";
    /*PDF-Addon*/

------------------------------------------------------------

3. Änderung
kommen wir nun zum letzten einfügen von PHP Code in der lmo-admimain.php.
Die Zeilen 104 - 106 sehen so aus.

    echo $text['viewer'][20];
  }
  /*Viewer-Addon*/

<u>darunter</u> nun den letzten Code einfügen. (wieder nach dem "/*Viewer-Addon*/")

  /*PDF-Addon*/
  echo "&nbsp;";
  if (($todo!="pdfoptions")){
    echo "<a href='{$adda}pdfoptions' onclick='return chklmolink();' title='{$text['pdf'][201]}'>{$text['pdf'][200]}</a>";
  } else {
    echo $text['pdf'][200];
  }
  /*PDF-Addon*/

der gesamte Codebereich sollte nun so aussehen.

    echo $text['viewer'][20];
  }
  /*Viewer-Addon*/
  /*PDF-Addon*/
  echo "&nbsp;";
  if (($todo!="pdfoptions")){
    echo "<a href='{$adda}pdfoptions' onclick='return chklmolink();' title='{$text['pdf'][201]}'>{$text['pdf'][200]}</a>";
  } else {
    echo $text['pdf'][200];
  }
  /*PDF-Addon*/

Das war es auch schon für diesen Teil mit den Änderungen im Code. Die oberen 3 Codeänderungen haben nun die Ansicht des Adminbereiches um einen neuen Menüpunkt erweitert.

--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

PDF Spielplan

Ermöglicht das Erstellen von Spielplänen im PDF-Format.
Nach der erfolgreichen Einbindung erscheint unterhalb der Links 'Aktuellen Spieltag drucken' ein weiterer Link namens 'Spieltag als PDF-Dokument'.
Dieser zeigt den aktuellen Spieltag, die aktuelle Tabelle und den folgenden Spieltag in einer PDF Datei an.
Unter dem Link 'Ligaspielplan drucken' erscheint der Link 'Ligaspielplan als PDF-Dokument'.
Beim betätigen dieses Links erscheint eine Ausgabe aller Spieltage der Liga als PDF Datei.


Installation

1. Zuerst einmal, du hast die Dateien aus der Installation der R&OS PHP PDF Class schon in Deinen LMO kopierst.

2. Nun öffnest Du die Datei
   - lmo-showmain2.php
Diese befindet sich im Hauptverzeichnis Deines LMO's.
Die Zeilen 244, 245 und 246 sehen folgendermaßen aus.

        $output_savehtml.=ob_get_contents();ob_end_clean();
  }
}

<u>nach der ERSTEN schließenden Klammer</u> "}" (Zeile 245) fügst Du folgenden Code ein.

  // PDF ADDON BEGIN
  if (file_exists(PATH_TO_ADDONDIR.'/pdf/lmo-showmain2.inc.php'))
    include(PATH_TO_ADDONDIR.'/pdf/lmo-showmain2.inc.php');
  // PDF ADDON END

danach sollte es so aussehen.

        $output_savehtml.=ob_get_contents();ob_end_clean();
  }
  // PDF ADDON BEGIN
  if (file_exists(PATH_TO_ADDONDIR.'/pdf/lmo-showmain2.inc.php'))
    include(PATH_TO_ADDONDIR.'/pdf/lmo-showmain2.inc.php');
  // PDF ADDON END
}

Das war es schon mit der Einbindung des PDF-Addon Spielplan

--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

PDF Teamplan

Ermöglicht die Ausgabe im Link Spielpläne des LMO in einer PDF Ausgabe.
Hier werden die gezeigten Partien (der ganzen Session) einer ausgewählten Mannschaft als PDF-Dokument dargestellt.
Nach der Installation erscheint unterhalb des Auswahlfensters 'Spielpläne' ein neuer Link 'Spielplan als PDF-Dokument'.

Installation

1. Zuerst einmal, du hast die Dateien aus der Installation der R&OS PHP PDF Class schon in Deinen LMO kopierst.

2. Nun öffnest Du folgende Datei aus dem Hauptverzeichnis Deines LMO's
     - lmo-showprogram.php
<u>nach die letzte Zeile</u> (Zeile 161)

}?>

folgendes einfügen

<?php
// Teamplan ADDON BEGIN
if (file_exists(PATH_TO_ADDONDIR.'/pdf/lmo-showprogram.inc.php'))
  include(PATH_TO_ADDONDIR.'/pdf/lmo-showprogram.inc.php');
// Teamplan ADDON END
?>

danach sollte es so aussehen.

}?>
<?php
// Teamplan ADDON BEGIN
if (file_exists(PATH_TO_ADDONDIR.'/pdf/lmo-showprogram.inc.php'))
  include(PATH_TO_ADDONDIR.'/pdf/lmo-showprogram.inc.php');
// Teamplan ADDON END
?>


Das war es schon mit der Einbindung des PDF-Addon Teamplan
