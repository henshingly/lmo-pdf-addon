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

/**
 * Admin page of the PDF addon (included by lmo-adminmain.php, todo=pdfoptions).
 *
 * The form is generated from the field table in pdfAdmFields(); the same table is used to validate the
 * submitted values before they are written to config/pdf/cfg.txt by the LMO core (lmo-savecfg.php).
 * The stored keys of cfg.txt did not change.
 */

require_once(PATH_TO_LMO."/lmo-admintest.php");

/**
 * Text of the addon language file or of the LMO language file.
 * Notation: "p:293" = $text['pdf'][293], "t:437" = $text[437], everything else is used as it is.
 */
function pdfAdmText($part)
{
  global $text;
  if (preg_match('/^p:(\d+)$/', $part, $match)) {
    return (string)($text['pdf'][$match[1]] ?? ($text['pdf'][sprintf('%03d', $match[1])] ?? ''));
  }
  if (preg_match('/^t:(\d+)$/', $part, $match)) {
    return (string)($text[$match[1]] ?? '');
  }
  return $part;
}

/**
 * Joins the parts of a label (see pdfAdmText()).
 */
function pdfAdmLabel(array $parts)
{
  return implode('', array_map('pdfAdmText', $parts));
}

/**
 * Names of the PDF fonts (".afm" files).
 */
function pdfAdmFonts()
{
  $fonts=array();
  foreach (scandir(PATH_TO_ADDONDIR.'/classlib/classes/pdf/fonts') ?: array() as $entry) {
    if (preg_match('/^[A-Za-z0-9_\-]+\.afm$/', $entry)) {
      $fonts[]=$entry;
    }
  }
  return $fonts;
}

/**
 * The fields of the page: key in cfg.txt => definition.
 * type: bool (show/hide), choice (options), int (min, max), text (max length), font, color (keys), grid (bit mask)
 * mode: "classic" = only effective in the classic design (hidden for the modern design)
 */
function pdfAdmFields()
{
  $yesNo=array('1'=>'p:263', '0'=>'p:264');
  $fields=array();
  $add=function ($section, $key, $type, $label, $help, $default, array $extra = array()) use (&$fields) {
    $fields[$key]=array_merge(array('section'=>$section, 'type'=>$type, 'label'=>$label, 'help'=>$help, 'default'=>$default, 'mode'=>'both'), $extra);
  };
  $fontLabel=array('t:437', ': ', 'p:275');
  $titleFontLabel=array('t:437', ': ', 't:537', ' ', 't:16');

  //general
  $add('general', 'lmo_pdf_design', 'choice', array('p:293'), 'p:294', '1', array('options'=>array('1'=>'p:295', '0'=>'p:296')));
  $add('general', 'lmo_pdf_homepage', 'text', array('p:211'), 'p:212', 'your URL or Teamname', array('max'=>80));
  $add('general', 'lmo_pdf_bild', 'text', array('p:209'), 'p:210', 'logo.png', array('max'=>80));
  $add('general', 'lmo_show_pdfimg', 'bool', array('p:209', ': ', 'p:263', '/', 'p:264'), 'p:111', '1');
  $add('general', 'lmo_pdf_font', 'font', array('p:236'), 'p:237', 'Helvetica.afm');
  $add('general', 'RectangleColor', 'color', array('p:226'), 'p:297', '0000ff', array('keys'=>array('RectangleColorRed', 'RectangleColorGreen', 'RectangleColorBlue')));
  $add('general', 'TextColor', 'color', array('t:442'), 'p:198', 'ffffff', array('keys'=>array('TextColorRed', 'TextColorGreen', 'TextColorBlue'), 'mode'=>'classic'));
  $add('general', 'lmo_show_rectangle', 'bool', array('p:112'), 'p:113', '1', array('mode'=>'classic'));
  $add('general', 'lmo_pdf_Rectangle_Width', 'int', array('p:220'), 'p:221', '40', array('min'=>0, 'max'=>300, 'mode'=>'classic'));
  $add('general', 'lmo_pdf_Distance_Side_Edge', 'int', array('p:222'), 'p:223', '7', array('min'=>0, 'max'=>300, 'mode'=>'classic'));
  $add('general', 'lmo_pdf_Distance_Lower_Edge', 'int', array('p:224'), 'p:225', '8', array('min'=>0, 'max'=>300, 'mode'=>'classic'));

  //table and matchday
  $add('table', 'lmo_pdf_matchday_icon', 'bool', array('p:265'), 'p:262', '0');
  $add('table', 'lmo_pdf_table_icon', 'bool', array('p:266'), 'p:262', '1');
  $add('table', 'lmo_pdf_nmatchday_icon', 'bool', array('p:267'), 'p:262', '0');
  $add('table', 'lmo_show_gameday', 'bool', array('t:16', ': ', 'p:108'), 'p:272', '1');
  $add('table', 'lmo_show_table', 'bool', array('t:16', ': ', 'p:109'), 'p:272', '1');
  $add('table', 'lmo_show_nextgameday', 'bool', array('t:16', ': ', 'p:110'), 'p:272', '1');
  $add('matchday', 'table_md_tfontsize', 'int', $titleFontLabel, 't:438', '9', array('min'=>0, 'max'=>72));
  $add('matchday', 'table_md_fontsize', 'int', $fontLabel, 't:438', '8', array('min'=>0, 'max'=>72));
  $add('matchday', 'iconsize_md', 'int', array('p:276'), 'p:277', '8', array('min'=>0, 'max'=>200));
  $add('matchday', 'table_md_width', 'int', array('p:268'), 'p:269', '80', array('min'=>0, 'max'=>100, 'mode'=>'classic', 'unit'=>'%'));
  $add('matchday', 'table_md_gridlines', 'grid', array('p:283', ': ', 'p:279'), 'p:284', '14', array('mode'=>'classic'));
  $add('league', 'table_tb_tfontsize', 'int', $titleFontLabel, 't:438', '12', array('min'=>0, 'max'=>72));
  $add('league', 'table_tb_fontsize', 'int', $fontLabel, 't:438', '10', array('min'=>0, 'max'=>72));
  $add('league', 'iconsize_tb', 'int', array('p:276'), 'p:277', '11', array('min'=>0, 'max'=>200));
  $add('league', 'table_tb_width', 'int', array('p:268'), 'p:270', '80', array('min'=>0, 'max'=>100, 'mode'=>'classic', 'unit'=>'%'));
  $add('league', 'table_tb_gridlines', 'grid', array('p:283', ': ', 'p:279'), 'p:284', '5', array('mode'=>'classic'));

  //schedule
  $add('schedule', 'table_gd_tfontsize', 'int', $titleFontLabel, 't:438', '9', array('min'=>0, 'max'=>72));
  $add('schedule', 'table_gd_fontsize', 'int', $fontLabel, 't:438', '8', array('min'=>0, 'max'=>72));
  $add('schedule', 'lmo_pdf_schedule_icon', 'bool', array('p:265'), 'p:262', '0');
  $add('schedule', 'iconsize_gd', 'int', array('p:276'), 'p:277', '10', array('min'=>0, 'max'=>200));
  $add('schedule', 'table_gd_width', 'int', array('p:268'), 'p:285', '60', array('min'=>0, 'max'=>100, 'mode'=>'classic', 'unit'=>'%'));
  $add('schedule', 'table_gd_gridlines', 'grid', array('p:283', ': ', 'p:279'), 'p:284', '7', array('mode'=>'classic'));

  //team plan
  $add('teamplan', 'lmo_pdf_format', 'choice', array('p:238'), 'p:241', '0', array('options'=>array('1'=>'p:239', '0'=>'p:240')));
  $add('teamplan', 'lmo_pdf_teamfett', 'choice', array('p:242'), 'p:243', '0', array('options'=>array('1'=>'p:244', '0'=>'p:245')));
  $add('teamplan', 'lmo_pdf_teamnamen', 'choice', array('p:246'), 'p:247', '0', array('options'=>array('0'=>'p:248', '2'=>'p:249', '1'=>'p:250')));
  $add('teamplan', 'lmo_pdf_anzeige', 'choice', array('p:251'), 'p:252', '1', array('options'=>array('1'=>'p:253', '0'=>'p:254')));
  $add('teamplan', 'lmo_pdf_serie', 'choice', array('p:255'), 'p:256', '1', array('options'=>array('0'=>'p:259', '1'=>'p:260')));
  $add('teamplan', 'lmo_pdf_teamplanicon', 'bool', array('p:261'), 'p:262', '0');
  foreach (array('port'=>array('portrait', '1', array('10', '15', '10', '62', '38', '150', '50')), 'land'=>array('landscape', '0', array('15', '20', '15', '90', '48', '200', '50'))) as $mode=>$info) {
    $section=$info[0];
    [$fontSize, $titleFontSize, $iconSize, $date, $time, $team, $result]=$info[2];
    $add($section, 'tp_'.$mode.'_tfontsize', 'int', $titleFontLabel, 't:438', $titleFontSize, array('min'=>0, 'max'=>72));
    $add($section, 'tp_'.$mode.'_fontsize', 'int', $fontLabel, 't:438', $fontSize, array('min'=>0, 'max'=>72));
    $add($section, 'iconsize_tp_'.$mode, 'int', array('p:276'), 'p:277', $iconSize, array('min'=>0, 'max'=>200));
    $add($section, 'tp_'.$mode.'_Datum', 'int', array('p:274', ': ', 'p:8'), 'p:286', $date, array('min'=>0, 'max'=>600, 'mode'=>'classic'));
    $add($section, 'tp_'.$mode.'_Zeit', 'int', array('p:274', ': ', 't:549'), 'p:287', $time, array('min'=>0, 'max'=>600, 'mode'=>'classic'));
    $add($section, 'tp_'.$mode.'_Team', 'int', array('p:274', ': ', 't:41', '/', 'p:6'), 'p:288', $team, array('min'=>0, 'max'=>600, 'mode'=>'classic'));
    $add($section, 'tp_'.$mode.'_Result', 'int', array('p:274', ': ', 'p:9'), 'p:289', $result, array('min'=>0, 'max'=>600, 'mode'=>'classic'));
  }
  return $fields;
}

/**
 * Titles of the sections.
 */
function pdfAdmSections()
{
  return array(
    'general'   => array('p:203'),
    'table'     => array('p:15', ' ', 'p:204'),
    'matchday'  => array('p:200', ': ', 'p:273'),
    'league'    => array('p:200', ': ', 'p:271'),
    'schedule'  => array('p:15', ' ', 'p:107'),
    'teamplan'  => array('p:206'),
    'portrait'  => array('p:200', ': ', 'p:239'),
    'landscape' => array('p:200', ': ', 'p:240'));
}

/**
 * Converts the colour values of the cfg.txt (fractions 0.0 to 1.0) to "rrggbb".
 */
function pdfAdmColorToHex(array $fractions)
{
  $hex='';
  foreach ($fractions as $value) {
    $hex.=sprintf('%02x', (int)round(max(0, min(1, (float)$value))*255));
  }
  return $hex;
}

/**
 * Converts "rrggbb" to the three fraction values (two decimals).
 *
 * @return array|null null if the value is not a colour
 */
function pdfAdmHexToColor($hex)
{
  $hex=ltrim((string)$hex, '#');
  if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
    return null;
  }
  $values=array();
  foreach (str_split($hex, 2) as $part) {
    $values[]=number_format(hexdec($part)/255, 2, '.', '');
  }
  return $values;
}

/**
 * Validates the submitted values.
 *
 * @param array $post   $_POST
 * @param array $fields result of pdfAdmFields()
 * @param array $current current values: key in cfg.txt => value
 * @return array array(values (cfg key => value), errors (labels of invalid fields))
 */
function pdfAdmCheck(array $post, array $fields, array $current)
{
  $values=array();
  $errors=array();
  $fonts=pdfAdmFonts();
  foreach ($fields as $key=>$field) {
    $name='xpdf_'.$key;
    $label=pdfAdmLabel($field['label']);
    $raw=$post[$name] ?? null;
    switch ($field['type']) {
      case 'bool':
      case 'choice':
        $allowed=$field['type'] === 'bool' ? array('1', '0') : array_map('strval', array_keys($field['options']));
        if ($raw === null) {
          $values[$key]=(string)($current[$key] ?? $field['default']);
        } elseif (in_array((string)$raw, $allowed, true)) {
          $values[$key]=(string)$raw;
        } else {
          $errors[]=$label;
        }
        break;
      case 'int':
        if ($raw === null || trim((string)$raw) === '') {
          $values[$key]=(string)($current[$key] ?? $field['default']);
        } elseif (preg_match('/^\d{1,4}$/', trim((string)$raw)) && (int)$raw >= $field['min'] && (int)$raw <= $field['max']) {
          $values[$key]=(string)(int)$raw;
        } else {
          $errors[]=$label.' ('.$field['min'].'-'.$field['max'].')';
        }
        break;
      case 'text':
        $value=trim(mb_substr(preg_replace('/[\x00-\x1F\x7F"]/u', '', (string)($raw ?? ($current[$key] ?? $field['default']))), 0, $field['max'], 'UTF-8'));
        $values[$key]=$value;
        break;
      case 'font':
        $value=(string)($raw ?? ($current[$key] ?? $field['default']));
        if (in_array($value, $fonts, true)) {
          $values[$key]=$value;
        } else {
          $errors[]=$label;
        }
        break;
      case 'color':
        $color=$raw === null ? null : pdfAdmHexToColor($raw);
        if ($raw === null) {
          foreach ($field['keys'] as $colorKey) {
            $values[$colorKey]=(string)($current[$colorKey] ?? '0.0');
          }
        } elseif ($color === null) {
          $errors[]=$label;
        } else {
          foreach ($field['keys'] as $index=>$colorKey) {
            $values[$colorKey]=$color[$index];
          }
        }
        break;
      case 'grid':
        $bits=0;
        foreach ((array)($raw ?? array()) as $bit) {
          if (in_array((string)$bit, array('16', '8', '4', '2', '1'), true)) {
            $bits|=(int)$bit;
          }
        }
        $values[$key]=(string)$bits;
        break;
    }
  }
  return array($values, $errors);
}

/**
 * Prints the input of a field.
 */
function pdfAdmInput($key, array $field, $value, array $colorValues)
{
  $name='xpdf_'.$key;
  $change=' onChange="if (typeof dolmoedit === \'function\') { dolmoedit(); }"';
  $title=htmlspecialchars(pdfAdmText($field['help']), ENT_QUOTES, 'UTF-8');
  switch ($field['type']) {
    case 'bool':
    case 'choice':
      $options=$field['type'] === 'bool' ? array('1'=>'p:263', '0'=>'p:264') : $field['options'];
      $html=array();
      foreach ($options as $optionValue=>$optionLabel) {
        $html[]='<label><input type="radio" name="'.$name.'" value="'.htmlspecialchars((string)$optionValue).'"'
          .((string)$value === (string)$optionValue ? ' checked' : '').$change.'> '.htmlspecialchars(pdfAdmText($optionLabel), ENT_QUOTES, 'UTF-8').'</label>';
      }
      return implode(' &nbsp;|&nbsp; ', $html);
    case 'int':
      return '<input class="lmo-formular-input" type="text" inputmode="numeric" name="'.$name.'" size="5" maxlength="4" value="'.htmlspecialchars((string)$value).'" title="'.$field['min'].'-'.$field['max'].'"'.$change.'>'.(isset($field['unit']) ? ' '.$field['unit'] : '');
    case 'text':
      return '<input class="lmo-formular-input" type="text" name="'.$name.'" size="30" maxlength="'.$field['max'].'" value="'.htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8').'" title="'.$title.'"'.$change.'>';
    case 'font':
      $html='<select class="lmo-formular-input" name="'.$name.'" title="'.$title.'"'.$change.'>';
      foreach (pdfAdmFonts() as $font) {
        $html.='<option value="'.htmlspecialchars($font).'"'.($font === $value ? ' selected' : '').'>'.htmlspecialchars(pathinfo($font, PATHINFO_FILENAME)).'</option>';
      }
      return $html.'</select>';
    case 'color':
      return '<input type="color" name="'.$name.'" value="#'.pdfAdmColorToHex($colorValues).'"'.$change.'>';
    case 'grid':
      $labels=array(16=>'p:298', 8=>'p:299', 4=>'p:300', 2=>'p:301', 1=>'p:302');
      $html=array();
      foreach ($labels as $bit=>$label) {
        $html[]='<label style="white-space:nowrap"><input type="checkbox" name="'.$name.'[]" value="'.$bit.'"'.(((int)$value & $bit) ? ' checked' : '').$change.'> '.htmlspecialchars(pdfAdmText($label), ENT_QUOTES, 'UTF-8').'</label>';
      }
      return implode('<br>', $html);
  }
  return '';
}

//current values: the LMO core has loaded config/pdf/cfg.txt into $pdf_<key>
if (!isset($cfgarray['pdf']['lmo_pdf_design'])) {  //new option: modern design is the default
  $cfgarray['pdf']['lmo_pdf_design']='1';
}
$pdfFields=pdfAdmFields();
$pdfCurrent=array();
foreach ($cfgarray['pdf'] as $pdfKey=>$pdfValue) {
  $pdfCurrent[$pdfKey]=isset(${'pdf_'.$pdfKey}) ? ${'pdf_'.$pdfKey} : $pdfValue;
}
$pdfMessage='';
$pdfAction=(string)($_POST['pdf_action'] ?? '');

if ($pdfAction === 'save' || $pdfAction === 'defaults') {
  if ($pdfAction === 'defaults') {
    $pdfValues=array();
    foreach ($pdfFields as $pdfKey=>$pdfField) {
      if ($pdfField['type'] === 'color') {
        $pdfColor=pdfAdmHexToColor($pdfField['default']);
        foreach ($pdfField['keys'] as $pdfIndex=>$pdfColorKey) {
          $pdfValues[$pdfColorKey]=$pdfColor[$pdfIndex];
        }
      } else {
        $pdfValues[$pdfKey]=(string)$pdfField['default'];
      }
    }
    $pdfErrors=array();
  } else {
    [$pdfValues, $pdfErrors]=pdfAdmCheck($_POST, $pdfFields, $pdfCurrent);
  }
  if ($pdfErrors === array()) {
    foreach ($pdfValues as $pdfKey=>$pdfValue) {
      ${'pdf_'.$pdfKey}=$pdfValue;  //the LMO core writes these variables to cfg.txt
      $pdfCurrent[$pdfKey]=$pdfValue;
      $cfgarray['pdf'][$pdfKey]=$pdfValue;
    }
    require(PATH_TO_LMO."/lmo-savecfg.php");
  } else {
    $pdfMessage='<span style="color:red">'.htmlspecialchars(pdfAdmText('p:303'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars(implode('; ', $pdfErrors), ENT_QUOTES, 'UTF-8').'</span>';
  }
}

$pdfModern=(string)($pdfCurrent['lmo_pdf_design'] ?? '1') !== '0';
$pdfUrl=htmlspecialchars($_SERVER['PHP_SELF']).'?action=admin&amp;todo=pdfoptions';

//leagues for the test output
$pdfLeagues=array();
foreach (scandir(PATH_TO_LMO.'/'.$dirliga) ?: array() as $pdfEntry) {
  if (preg_match('/\.l98$/', $pdfEntry)) {
    $pdfLeagues[]=$pdfEntry;
  }
}
?>
<style>
.pdfadm { max-width: 760px; margin: 0 auto; text-align: left; }
.pdfadm h3 { margin: 18px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #999; }
.pdfadm td { padding: 4px 8px; vertical-align: top; }
.pdfadm td.pdfadm-label { text-align: right; white-space: nowrap; width: 38%; }
.pdfadm .pdfadm-note { color: #666; font-size: 90%; }
.pdfadm .pdfadm-buttons { margin: 18px 0; text-align: center; }
.pdfadm.pdfadm-modern .pdfadm-classic { display: none; }
</style>
<table class="lmoSubmenu" width="100%" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><?php echo pdfAdmText('p:201'); ?></td>
  </tr>
</table>
<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><h1><?php echo $text[432]; ?></h1></td>
  </tr>
  <tr>
    <td align="center">
<?php if ($pdfMessage !== '') { ?>
      <p><?php echo $pdfMessage; ?></p>
<?php } ?>
      <form name="lmoedit" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onSubmit="return chklmopass()">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="todo" value="pdfoptions">
        <div class="pdfadm<?php echo $pdfModern ? ' pdfadm-modern' : ''; ?>" id="pdfadm">
          <p class="pdfadm-note"><?php echo htmlspecialchars(pdfAdmText('p:304'), ENT_QUOTES, 'UTF-8'); ?></p>
<?php
$pdfSections=pdfAdmSections();
$pdfLastSection='';
foreach ($pdfFields as $pdfKey=>$pdfField) {
  if ($pdfField['section'] !== $pdfLastSection) {
    if ($pdfLastSection !== '') {
      echo "          </table>\n";
    }
    $pdfLastSection=$pdfField['section'];
    echo '          <h3>'.htmlspecialchars(pdfAdmLabel($pdfSections[$pdfLastSection]), ENT_QUOTES, 'UTF-8')."</h3>\n          <table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\">\n";
  }
  $pdfColorValues=array();
  if ($pdfField['type'] === 'color') {
    foreach ($pdfField['keys'] as $pdfColorKey) {
      $pdfColorValues[]=$pdfCurrent[$pdfColorKey] ?? '0';
    }
  }
  $pdfValue=$pdfCurrent[$pdfKey] ?? $pdfField['default'];
  echo '            <tr class="'.($pdfField['mode'] === 'classic' ? 'pdfadm-classic' : '').'">'
    .'<td class="pdfadm-label"><acronym title="'.htmlspecialchars(pdfAdmText($pdfField['help']), ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars(pdfAdmLabel($pdfField['label']), ENT_QUOTES, 'UTF-8').'</acronym></td>'
    .'<td>'.pdfAdmInput($pdfKey, $pdfField, $pdfValue, $pdfColorValues).'</td></tr>'."\n";
}
echo "          </table>\n";
?>
        </div>
        <div class="pdfadm pdfadm-buttons">
          <button type="submit" name="pdf_action" value="save"><?php echo htmlspecialchars(pdfAdmText('p:305'), ENT_QUOTES, 'UTF-8'); ?></button>
          <button type="submit" name="pdf_action" value="defaults" onclick="return confirm('<?php echo htmlspecialchars(addslashes(pdfAdmText('p:306')), ENT_QUOTES, 'UTF-8'); ?>');"><?php echo htmlspecialchars(pdfAdmText('p:307'), ENT_QUOTES, 'UTF-8'); ?></button>
        </div>
      </form>
<?php if ($pdfLeagues !== array()) { ?>
      <div class="pdfadm" id="pdfadm-test">
        <h3><?php echo htmlspecialchars(pdfAdmText('p:308'), ENT_QUOTES, 'UTF-8'); ?></h3>
        <p class="pdfadm-note"><?php echo htmlspecialchars(pdfAdmText('p:309'), ENT_QUOTES, 'UTF-8'); ?></p>
        <p>
          <select id="pdfadm-liga" class="lmo-formular-input">
<?php foreach ($pdfLeagues as $pdfLeague) { ?>
            <option value="<?php echo htmlspecialchars($pdfLeague, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($pdfLeague, ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
          </select>
          <a id="pdfadm-t1" target="_blank" href="#"><?php echo htmlspecialchars(pdfAdmText('p:310'), ENT_QUOTES, 'UTF-8'); ?></a> |
          <a id="pdfadm-t2" target="_blank" href="#"><?php echo htmlspecialchars(pdfAdmText('p:104'), ENT_QUOTES, 'UTF-8'); ?></a> |
          <a id="pdfadm-t3" target="_blank" href="#"><?php echo htmlspecialchars(pdfAdmText('p:206'), ENT_QUOTES, 'UTF-8'); ?></a>
        </p>
      </div>
<?php } ?>
      <p><a target="_blank" href="<?php echo URL_TO_LMO; ?>/help/index.html#addon-pdf-schedule" title="<?php echo htmlspecialchars(pdfAdmText('p:199'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($text[312], ENT_QUOTES, 'UTF-8'); ?></a>
      | <a target="_blank" href="<?php echo URL_TO_LMO; ?>/addon/pdf/pdf-hilfe.php"><?php echo htmlspecialchars(pdfAdmText('p:311'), ENT_QUOTES, 'UTF-8'); ?></a></p>
    </td>
  </tr>
</table>
<script type="text/javascript">
(function () {
  var box = document.getElementById('pdfadm');
  var radios = document.getElementsByName('xpdf_lmo_pdf_design');
  function design() {
    for (var i = 0; i < radios.length; i++) {
      if (radios[i].checked) {
        box.className = 'pdfadm' + (radios[i].value === '0' ? '' : ' pdfadm-modern');
      }
    }
  }
  for (var i = 0; i < radios.length; i++) {
    radios[i].addEventListener('change', design);
  }
  var liga = document.getElementById('pdfadm-liga');
  function links() {
    if (!liga) { return; }
    var base = '<?php echo URL_TO_LMO; ?>/addon/pdf/';
    var file = encodeURIComponent(liga.value);
    document.getElementById('pdfadm-t1').href = base + 'pdf-tabelle.php?file=' + file;
    document.getElementById('pdfadm-t2').href = base + 'pdf-spielplan.php?file=' + file;
    document.getElementById('pdfadm-t3').href = base + 'pdf-teamplan.php?file=' + file + '&selteam=1';
  }
  if (liga) {
    liga.addEventListener('change', links);
    links();
  }
}());
</script>
