<?php
/** This file is part of PDF Addon for LMO 4.
  * Copyright © 2017 by Dietmar Kersting
  *
  * MINITABLE Addon for LigaManager Online (pdf-tabelle.php and pdf-spielplan.php)
  * Copyright © 2003 by Tim Schumacher
  * timme@uni.de /
  *
  * PDF Addon for LMO 4 für Spielplan (pdf-spielplan.php)
  * Copyright © by Torsten Hofmann V 2.0
  *
  * PDF Addon für LMO 4 is free software: you can redistribute it and/or modify
  * it under the terms of the GNU General Public License as published by
  * the Free Software Foundation, either version 3 of the License, or
  * (at your option) any later version.
  *
  * PDF Addon für LMO 4 is distributed in the hope that it will be useful,
  * but WITHOUT ANY WARRANTY; without even the implied warranty of
  * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
  * GNU General Public License for more details.
  *
  * You should have received a copy of the GNU General Public License
  * along with PDF Addon für LMO 4.  If not, see <http://www.gnu.org/licenses/>.
  *
  * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
  *
  * Diese Datei ist Teil des PDF Addon für LMO 4.
  *
  * PDF Addon für LMO 4 ist Freie Software: Sie können es unter den Bedingungen
  * der GNU General Public License, wie von der Free Software Foundation,
  * Version 3 der Lizenz oder (nach Ihrer Wahl) jeder späteren
  * veröffentlichten Version, weiterverbreiten und/oder modifizieren.
  *
  * PDF Addon für LMO 4 wird in der Hoffnung, dass es nützlich sein wird, aber
  * OHNE JEDE GEWÄHRLEISTUNG, bereitgestellt; sogar ohne die implizite
  * Gewährleistung der MARKTFÄHIGKEIT oder EIGNUNG FÜR EINEN BESTIMMTEN ZWECK.
  * Siehe die GNU General Public License für weitere Details.
  *
  * Sie sollten eine Kopie der GNU General Public License zusammen mit diesem
  * PDF Addon für LMO 4 erhalten haben. Wenn nicht, siehe <http://www.gnu.org/licenses/>.
  *
  * DAS ENTFERNEN ODER DIE ÄNDERUNG DER COPYRIGHT-HINWEISE IST NICHT ERLAUBT!
  */

require_once(PATH_TO_ADDONDIR."/classlib/ini.php");
// PDF-Klasse (R&OS pdf-php) und Erweiterung fuer Bilder in Tabellen; im LMO-Kern (classlib/ini.php) nicht mehr eingebunden
require_once(PATH_TO_ADDONDIR."/classlib/classes/pdf/Cezpdf.php");
require_once(PATH_TO_ADDONDIR."/classlib/classes/pdf/extensions/CezTableImage.php");
require_once(__DIR__."/pdf-layout.php");
if (!defined('VERSIONPDF'))    define('VERSIONPDF','0.12.67'); //Versionsnummer PDF-Class
if (!defined('VERSIONA'))      define('VERSIONA','3.1.1');     //Versionsnummer Teamplan
if (!defined('VERSION'))       define('VERSION','3.1.6');      //Versionsnummer Spielplan
if (!defined('ADDON_NAMEPDF')) define('ADDON_NAMEPDF','ROS PHP Pdf creation class');
if (!defined('ADDON_NAMEA'))   define('ADDON_NAMEA','Teamplan');
if (!defined('ADDON_NAME'))    define('ADDON_NAME','Spielplan');
if (!defined('VERSlON'))       define('VERSlON',ADDON_NAME." ".VERSION." Addon for <c:alink:https://www.liga-manager-online.org/lmo/>LMO 4</c:alink> © 2004 by Tim Schumacher");
if (!defined('VERSlONA'))      define('VERSlONA',"© 2005 by <c:alink:http://httipp.bplaced.de>HT</c:alink>");
if (!defined('TEAM_PLAN'))     define('TEAM_PLAN',ADDON_NAMEA." ".VERSIONA." for <c:alink:https://www.liga-manager-online.org/lmo/>LMO 4</c:alink> ");
if (!defined('PDF_VERSION'))   define('PDF_VERSION',VERSlON);
if (!defined('PDF_CLASS'))     define('PDF_CLASS',"© <c:alink:https://github.com/rospdf/pdf-php>".ADDON_NAMEPDF."</c:alink> ".VERSIONPDF);

$pdfhomepage=           isset($cfgarray['pdf']['lmo_pdf_homepage'])?             $cfgarray['pdf']['lmo_pdf_homepage']:'';             // Homepage URL
$TextColorRed=          isset($cfgarray['pdf']['TextColorRed'])?                 $cfgarray['pdf']['TextColorRed']:'';                 // Value of Red Text
$TextColorGreen=        isset($cfgarray['pdf']['TextColorGreen'])?               $cfgarray['pdf']['TextColorGreen']:'';               // Value of Green Text
$TextColorBlue=         isset($cfgarray['pdf']['TextColorBlue'])?                $cfgarray['pdf']['TextColorBlue']:'';                // Value of Blue Text
$RectangleColorRed=     isset($cfgarray['pdf']['RectangleColorRed'])?            $cfgarray['pdf']['RectangleColorRed']:'';            // Value of Red Rectangle
$RectangleColorGreen=   isset($cfgarray['pdf']['RectangleColorGreen'])?          $cfgarray['pdf']['RectangleColorGreen']:'';          // Value of Green Rectangle
$RectangleColorBlue=    isset($cfgarray['pdf']['RectangleColorBlue'])?           $cfgarray['pdf']['RectangleColorBlue']:'';           // Value of Blue Rectangle
$table_tb_width=        isset($cfgarray['pdf']['table_tb_width'])?               $cfgarray['pdf']['table_tb_width']:'';               // Width of League table
$table_md_width=        isset($cfgarray['pdf']['table_md_width'])?               $cfgarray['pdf']['table_md_width']:'';               // Width of the Matchday table
$table_gd_width=        isset($cfgarray['pdf']['table_gd_width'])?               $cfgarray['pdf']['table_gd_width']:'';               // Width of table in spieltag.php
$Rectangle_Width=       isset($cfgarray['pdf']['lmo_pdf_Rectangle_Width'])?      $cfgarray['pdf']['lmo_pdf_Rectangle_Width']:'';      // Width of the Rectangle
$Distance_Side_Edge=    isset($cfgarray['pdf']['lmo_pdf_Distance_Side_Edge'])?   $cfgarray['pdf']['lmo_pdf_Distance_Side_Edge']:'';   // point pitch of margin left
$Distance_Lower_Edge=   isset($cfgarray['pdf']['lmo_pdf_Distance_Lower_Edge'])?  $cfgarray['pdf']['lmo_pdf_Distance_Lower_Edge']:'';  // point pitch of margin down
$img=                   isset($cfgarray['pdf']['lmo_pdf_bild'])?                 $cfgarray['pdf']['lmo_pdf_bild']:'';                 // name of the image file to be displayed in the pdf
$pdfformat=             isset($cfgarray['pdf']['lmo_pdf_format'])?               $cfgarray['pdf']['lmo_pdf_format']:0;                // Format 1 is portrait format, format 0 is landscape format
$pdfanzeige=            isset($cfgarray['pdf']['lmo_pdf_anzeige'])?              $cfgarray['pdf']['lmo_pdf_anzeige']:1;               //
$pdfteamfett=           isset($cfgarray['pdf']['lmo_pdf_teamfett'])?             $cfgarray['pdf']['lmo_pdf_teamfett']:0;              //
$pdfserie=              isset($cfgarray['pdf']['lmo_pdf_serie'])?                $cfgarray['pdf']['lmo_pdf_serie']:0;                 //
$pdfteamnamen=          isset($cfgarray['pdf']['lmo_pdf_teamnamen'])?            $cfgarray['pdf']['lmo_pdf_teamnamen']:0;             //
$schedule_icon=         isset($cfgarray['pdf']['lmo_pdf_schedule_icon'])?        $cfgarray['pdf']['lmo_pdf_schedule_icon']:0;         // Icon in Schedule Table
$teamplanicon=          isset($cfgarray['pdf']['lmo_pdf_teamplanicon'])?         $cfgarray['pdf']['lmo_pdf_teamplanicon']:0;          // Icon in Teamplan Table
$table_icon=            isset($cfgarray['pdf']['lmo_pdf_table_icon'])?           $cfgarray['pdf']['lmo_pdf_table_icon']:0;            // Icon in League Table
$matchday_icon=         isset($cfgarray['pdf']['lmo_pdf_matchday_icon'])?        $cfgarray['pdf']['lmo_pdf_matchday_icon']:0;         // Icon in Matchday Table
$nmatchday_icon=        isset($cfgarray['pdf']['lmo_pdf_nmatchday_icon'])?       $cfgarray['pdf']['lmo_pdf_nmatchday_icon']:0;        // Icon in next Matchday Table
$pdf_PDF_font=          isset($cfgarray['pdf']['lmo_pdf_font'])?                 $cfgarray['pdf']['lmo_pdf_font']:'';                 // Font for the PDF document
$lmo_show_background=   isset($cfgarray['pdf']['lmo_show_background'])?          $cfgarray['pdf']['lmo_show_background']:0;           //
$lmo_show_gameday=      isset($cfgarray['pdf']['lmo_show_gameday'])?             $cfgarray['pdf']['lmo_show_gameday']:0;              //
$lmo_show_pdfimg=       isset($cfgarray['pdf']['lmo_show_pdfimg'])?              $cfgarray['pdf']['lmo_show_pdfimg']:0;               //
$lmo_show_rectangle=    isset($cfgarray['pdf']['lmo_show_rectangle'])?           $cfgarray['pdf']['lmo_show_rectangle']:0;            //
$lmo_show_table=        isset($cfgarray['pdf']['lmo_show_table'])?               $cfgarray['pdf']['lmo_show_table']:0;                //
$lmo_show_nextgameday=  isset($cfgarray['pdf']['lmo_show_nextgameday'])?         $cfgarray['pdf']['lmo_show_nextgameday']:0;          //
$table_md_gridlines=    isset($cfgarray['pdf']['table_md_gridlines'])?           $cfgarray['pdf']['table_md_gridlines']:0;            //
$table_gd_gridlines=    isset($cfgarray['pdf']['table_gd_gridlines'])?           $cfgarray['pdf']['table_gd_gridlines']:0;            //
$table_tb_gridlines=    isset($cfgarray['pdf']['table_tb_gridlines'])?           $cfgarray['pdf']['table_tb_gridlines']:0;            //
$lmo_pdf_linktarget=    isset($cfgarray['pdf']['lmo_pdf_linktarget'])?           $cfgarray['pdf']['lmo_pdf_linktarget']:0;            //
$table_gd_fontsize=     isset($cfgarray['pdf']['table_gd_fontsize'])?            $cfgarray['pdf']['table_gd_fontsize']:0;             // Font size of the table content matchday in spieltag.php
$table_gd_tfontsize=    isset($cfgarray['pdf']['table_gd_tfontsize'])?           $cfgarray['pdf']['table_gd_tfontsize']:0;            // Font size of table heading table matchday in spieltag.php
$table_md_fontsize=     isset($cfgarray['pdf']['table_md_fontsize'])?            $cfgarray['pdf']['table_md_fontsize']:0;             // Font size of the table content matchday in table.php
$table_md_tfontsize=    isset($cfgarray['pdf']['table_md_tfontsize'])?           $cfgarray['pdf']['table_md_tfontsize']:0;            // Font size of table heading table matchday in table.php
$table_tb_fontsize=     isset($cfgarray['pdf']['table_tb_fontsize'])?            $cfgarray['pdf']['table_tb_fontsize']:0;             // Font size of the table content league in table.php
$table_tb_tfontsize=    isset($cfgarray['pdf']['table_tb_tfontsize'])?           $cfgarray['pdf']['table_tb_tfontsize']:0;            // Font size of table heading table league in table.php
$tp_port_fontsize=      isset($cfgarray['pdf']['tp_port_fontsize'])?             $cfgarray['pdf']['tp_port_fontsize']:0;              // Font size of the table content in portrait format in teamplan.php
$tp_port_tfontsize=     isset($cfgarray['pdf']['tp_port_tfontsize'])?            $cfgarray['pdf']['tp_port_tfontsize']:0;             // Font size of table heading in portrait format in teamplan.php
$tp_port_Datum=         isset($cfgarray['pdf']['tp_port_Datum'])?                $cfgarray['pdf']['tp_port_Datum']:0;                 // Column width Date in portrait format in teamplan.php
$tp_port_Zeit=          isset($cfgarray['pdf']['tp_port_Zeit'])?                 $cfgarray['pdf']['tp_port_Zeit']:0;                  // Column width Time in portrait format in teamplan.php
$tp_port_Team=          isset($cfgarray['pdf']['tp_port_Team'])?                 $cfgarray['pdf']['tp_port_Team']:0;                  // Column width hometeam and guestteam in portrait format in teamplan.php
$tp_port_Result=        isset($cfgarray['pdf']['tp_port_Result'])?               $cfgarray['pdf']['tp_port_Result']:0;                // Column width Result in portrait format in teamplan.php
$tp_land_fontsize=      isset($cfgarray['pdf']['tp_land_fontsize'])?             $cfgarray['pdf']['tp_land_fontsize']:0;              // Font size of the table content in landscape format in teamplan.php
$tp_land_tfontsize=     isset($cfgarray['pdf']['tp_land_tfontsize'])?            $cfgarray['pdf']['tp_land_tfontsize']:0;             // Font size of table heading in landscape format in teamplan.php
$tp_land_Datum=         isset($cfgarray['pdf']['tp_land_Datum'])?                $cfgarray['pdf']['tp_land_Datum']:0;                 // Column width Date in landscape format in teamplan.php
$tp_land_Zeit=          isset($cfgarray['pdf']['tp_land_Zeit'])?                 $cfgarray['pdf']['tp_land_Zeit']:0;                  // Column width Time in landscape format in teamplan.php
$tp_land_Team=          isset($cfgarray['pdf']['tp_land_Team'])?                 $cfgarray['pdf']['tp_land_Team']:0;                  // Column width hometeam and guestteam in landscape format in teamplan.php
$tp_land_Result=        isset($cfgarray['pdf']['tp_land_Result'])?               $cfgarray['pdf']['tp_land_Result']:0;                // Column width Result in landscape format in teamplan.php
$iconsize_gd=           isset($cfgarray['pdf']['iconsize_gd'])?                  $cfgarray['pdf']['iconsize_gd']:0;                   // Icon size in table matchday in spielplan.php
$iconsize_md=           isset($cfgarray['pdf']['iconsize_md'])?                  $cfgarray['pdf']['iconsize_md']:0;                   // Icon size in table matchday in table.php
$iconsize_tb=           isset($cfgarray['pdf']['iconsize_tb'])?                  $cfgarray['pdf']['iconsize_tb']:0;                   // Icon size in table league in table.php
$iconsize_tp_port=      isset($cfgarray['pdf']['iconsize_tp_port'])?             $cfgarray['pdf']['iconsize_tp_port']:0;              // Icon size in portrait format in teamplan.php
$iconsize_tp_land=      isset($cfgarray['pdf']['iconsize_tp_land'])?             $cfgarray['pdf']['iconsize_tp_land']:0;              // Icon size in landscape format in teamplan.php
$pdfimg=                URL_TO_IMGDIR."/pdf/".$img;                                                                                   // The entered file under "lmo_pdf_bild" is located in the folder "URL_TO_LMO/img/pdf/"
$selteam=               (int)($_GET['selteam'] ?? 0);                                                                                 // The number of the selected team
$st=                    (int)($_GET['st'] ?? 0);                                                                                      // number of the matchday
$file=                  pdfCleanFile((string)($_GET['file'] ?? ''), $dirliga ?? '');                                                  // name of the league file (empty if invalid)

/**
 * Checks the league file name from the URL: only names of existing league files (".l98")
 * below the league directory, archive sub folders are allowed.
 *
 * @return string the file name or an empty string if it is not valid
 */
function pdfCleanFile($file, $dir)
{
  $file=str_replace('\\', '/', trim($file));
  if ($file === '' || strlen($file) > 200 || strpos($file, '..') !== false || $file[0] === '/') {
    return '';
  }
  if (!preg_match('/^[\p{L}\p{N} _\-.\/()]+\.l98$/u', $file)) {
    return '';
  }
  return is_file(PATH_TO_LMO.'/'.$dir.$file) ? $file : '';
}

/**
 * Stops the output with an error message (HTTP status and HTML page), used instead of the PDF.
 */
function pdfError($requested, $status = 404, $key = 13)
{
  global $text;
  http_response_code($status);
  header('Content-Type: text/html; charset=utf-8');
  $message=($text['pdf'][$key] ?? 'Error').($requested === '' ? '' : ': '.$requested);
  echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>PDF</title></head><body>'
     . '<p>'.htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p></body></html>';
  exit;
}

/**
 * Converts an SVG icon to a PNG for the PDF (the PDF class cannot embed SVG).
 * Uses Imagick, rsvg-convert or ImageMagick (convert), whichever is available.
 * The PNG is cached in the LMO output folder (or the temp folder) and renewed when the SVG changes.
 *
 * @param string $svgFile full path of the SVG file
 * @return string path of the PNG file or '' if no conversion is possible
 */
function svgToPngPDF($svgFile) {
  static $cache = array();
  if (isset($cache[$svgFile])) {
    return $cache[$svgFile];
  }
  $cache[$svgFile] = '';
  if (!is_file($svgFile) || !is_readable($svgFile)) {
    return '';
  }
  $dirs = array();
  if (isset($GLOBALS['diroutput']) && $GLOBALS['diroutput'] !== '') {
    $dirs[] = PATH_TO_LMO.'/'.trim($GLOBALS['diroutput'], '/').'/pdf-icons';
  }
  $dirs[] = rtrim(sys_get_temp_dir(), '/\\').'/lmo-pdf-icons';
  $height = 128;
  $name = md5($svgFile.'|'.filemtime($svgFile).'|'.filesize($svgFile).'|'.$height).'.png';
  foreach ($dirs as $dir) {
    if (is_file($dir.'/'.$name)) {
      return $cache[$svgFile] = $dir.'/'.$name;
    }
  }
  $target = '';
  foreach ($dirs as $dir) {
    if ((is_dir($dir) || @mkdir($dir, 0775, true)) && is_writable($dir)) {
      $target = $dir.'/'.$name;
      break;
    }
  }
  if ($target === '') {
    return '';
  }
  $tmp = $target.'.'.getmypid().'.tmp';
  $ok = false;
  if (class_exists('Imagick')) {
    try {
      $im = new Imagick();
      $im->setBackgroundColor(new ImagickPixel('transparent'));
      $im->setResolution(300, 300);
      $im->readImage($svgFile);
      $im->setImageFormat('png32');
      $im->resizeImage(0, $height, Imagick::FILTER_LANCZOS, 1);
      $ok = $im->writeImage($tmp);
      $im->clear();
    } catch (Exception $e) {
      $ok = false;
    }
  }
  $exec = function_exists('exec') && !in_array('exec', array_map('trim', explode(',', (string)ini_get('disable_functions'))), true);
  if (!$ok && $exec) {
    $commands = array(
      'rsvg-convert -h '.$height.' -f png -o '.escapeshellarg($tmp).' '.escapeshellarg($svgFile),
      'convert -background none -density 300 '.escapeshellarg($svgFile).' -resize x'.$height.' png32:'.escapeshellarg($tmp),
    );
    foreach ($commands as $command) {
      $out = array();
      $code = 1;
      @exec($command.' 2>&1', $out, $code);
      if ($code === 0 && is_file($tmp) && filesize($tmp) > 0) {
        $ok = true;
        break;
      }
    }
  }
  if ($ok && is_file($tmp) && filesize($tmp) > 0 && @rename($tmp, $target)) {
    return $cache[$svgFile] = $target;
  }
  if (is_file($tmp)) {
    @unlink($tmp);
  }
  return '';
}

function HTML_iconPDF($img_name,$img_type,$img_size='big') {
  // SVG first (one file serves all sizes); only used if it can be converted to PNG
  foreach (array_unique(array($img_size, 'big', 'middle', 'small')) as $svgSize) {
    $svgUrl = findImagePDF($img_name, "/".$img_type."/".$svgSize."/", '.svg');
    if ($svgUrl !== '') {
      $png = svgToPngPDF(PATH_TO_IMGDIR.rawurldecode(substr($svgUrl, strlen(URL_TO_IMGDIR))));
      if ($png !== '') {
        return $png;
      }
      break;
    }
  }
  $subFolder = "/".$img_type."/".$img_size."/";
  foreach( const_array( CLASSLIB_IMG_TYPES ) as $extension) {
    if ($imgHTML = findImagePDF($img_name,$subFolder,$extension) ) {
      break;
    }
    else {
      $imgHTML = URL_TO_IMGDIR."/pdf/".(pdfModern() ? "blank.png" : "no_icon.png");
    }
  }
  return $imgHTML;
}

function findImagePDF ($key,$path,$imgType,$htmlParameter="",$alternative_text='') {
  $key = str_replace('/', '', (string)$key);
  // candidates like in the LMO core: exact name, name without special characters (also with transliterated
  // umlauts/accents), and each of them without trailing digits/I/(A)
  $strip = static function ($name) {
      return preg_replace('/[^a-zA-Z0-9]/', '', $name);
  };
  // Umlauts and accents: file names may also use the transliterated team name (München -> Muenchen or Munchen)
  $german = strtr($key, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue', 'ß' => 'ss']);
  $folded = strtr($key, [
      'ä' => 'a', 'ö' => 'o', 'ü' => 'u', 'Ä' => 'A', 'Ö' => 'O', 'Ü' => 'U', 'ß' => 'ss',
      'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'å' => 'a', 'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Å' => 'A',
      'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E',
      'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'Í' => 'I', 'Ì' => 'I', 'Î' => 'I', 'Ï' => 'I',
      'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ø' => 'o', 'Ó' => 'O', 'Ò' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ø' => 'O',
      'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'Ú' => 'U', 'Ù' => 'U', 'Û' => 'U',
      'ç' => 'c', 'Ç' => 'C', 'ñ' => 'n', 'Ñ' => 'N', 'ý' => 'y', 'ÿ' => 'y', 'Ý' => 'Y',
      'č' => 'c', 'ć' => 'c', 'Č' => 'C', 'Ć' => 'C', 'š' => 's', 'ś' => 's', 'Š' => 'S', 'Ś' => 'S',
      'ž' => 'z', 'ź' => 'z', 'ż' => 'z', 'Ž' => 'Z', 'Ź' => 'Z', 'Ż' => 'Z', 'đ' => 'd', 'Đ' => 'D',
      'ł' => 'l', 'Ł' => 'L', 'ń' => 'n', 'Ń' => 'N', 'ę' => 'e', 'ě' => 'e', 'ř' => 'r', 'ů' => 'u', 'ő' => 'o', 'ű' => 'u',
      'ă' => 'a', 'ą' => 'a', 'ș' => 's', 'ş' => 's', 'ț' => 't', 'ţ' => 't', 'ğ' => 'g', 'ı' => 'i',
  ]);
  $stripped = [$strip($key), $strip($german), $strip($folded)];
  // names that only lost their umlauts/accents, spaces and dots kept (e.g. "FC Bayern Mnchen"), or were transliterated
  $spaced = [$german, $folded, preg_replace('/[^\x00-\x7F]/u', '', $key)];
  $candidates = array_unique(array_merge([$key], $spaced, $stripped, array_map(static function ($name) {
      return preg_replace('/[I(A)0-9]+$/', '', $name);
  }, $stripped)));
  foreach ($candidates as $candidate) {
    if ($candidate !== '' && file_exists(PATH_TO_IMGDIR.$path.$candidate.$imgType)) {
      return URL_TO_IMGDIR.$path.rawurlencode($candidate).$imgType;
    }
  }
  return $alternative_text;
}
?>
