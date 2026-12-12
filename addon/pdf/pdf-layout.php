<?php
/**
 * PDF Addon for LMO 4: shared layout of the PDF output (modern design).
 *
 * The modern design is used unless "lmo_pdf_design=0" is set in config/pdf/cfg.txt (classic design).
 * It replaces the coloured side bars by a header and a footer on every page and gives the tables
 * a quiet look (horizontal lines, light shading). All other options of the admin page still apply.
 *
 * This file is part of PDF Addon for LMO 4 and licensed under the GPL, see ini.php.
 */

/**
 * @return bool true if the modern design is active
 */
function pdfModern()
{
  global $cfgarray;
  return (string)($cfgarray['pdf']['lmo_pdf_design'] ?? '1') !== '0';
}

/**
 * Accent colour (the colour of the rectangle in the admin options) as array(r, g, b) with values from 0 to 1.
 */
function pdfAccent()
{
  global $RectangleColorRed, $RectangleColorGreen, $RectangleColorBlue;
  $accent=array();
  foreach (array($RectangleColorRed, $RectangleColorGreen, $RectangleColorBlue) as $value) {
    $accent[]=max(0.0, min(1.0, (float)$value));
  }
  return $accent;
}

/**
 * Returns the lighter tint of a colour (0 = the colour itself, 1 = white).
 */
function pdfTint(array $colour, $amount)
{
  return array_map(function ($value) use ($amount) {
    return $value+(1-$value)*$amount;
  }, $colour);
}

/**
 * Draws header and footer (to be called while the object for all pages is open).
 *
 * @param object $pdf    the PDF object
 * @param float  $width  page width
 * @param float  $height page height
 * @param string $title  league name
 * @param string $credit text in the footer (left)
 */
function pdfFrame($pdf, $width, $height, $title, $credit)
{
  global $text, $pdfhomepage, $lmo_show_pdfimg, $img;
  $accent=pdfAccent();
  $left=50;
  $right=$width-50;

  //logo (optional) and league name
  $titleX=$left;
  $logo=PATH_TO_IMGDIR.'/pdf/'.basename((string)$img);
  if ($lmo_show_pdfimg==1 && $img !== '' && is_file($logo) && ($size=@getimagesize($logo)) !== false && $size[1] > 0) {
    $logoHeight=30;
    $logoWidth=min(120, $logoHeight*$size[0]/$size[1]);
    $type=$size[2];
    if ($type === IMAGETYPE_PNG) {
      $pdf->addPngFromFile($logo, $left, $height-46, $logoWidth, $logoHeight);
      $titleX+=$logoWidth+10;
    } elseif ($type === IMAGETYPE_JPEG) {
      $pdf->addJpegFromFile($logo, $left, $height-46, $logoWidth, $logoHeight);
      $titleX+=$logoWidth+10;
    }
  }
  $pdf->setColor(0.12, 0.12, 0.12);
  $pdf->addText($titleX, $height-38, 16, '<b>'.$title.'</b>');

  //lines
  $pdf->setStrokeColor($accent[0], $accent[1], $accent[2]);
  $pdf->setLineStyle(1.5);
  $pdf->line($left, $height-52, $right, $height-52);
  $pdf->setStrokeColor(0.8, 0.8, 0.8);
  $pdf->setLineStyle(0.5);
  $pdf->line($left, 36, $right, 36);

  //footer
  $pdf->setColor(0.5, 0.5, 0.5);
  $pdf->addText($left, 24, 6, $credit);
  $homepage=trim((string)$pdfhomepage);
  if ($homepage !== '' && $homepage !== 'your URL or Teamname') {
    $pdf->addText(($width-$pdf->getTextWidth(8, $homepage))/2, 24, 8, $homepage);
  }
  $stamp=date("d.m.Y - H:i")." ".$text['pdf'][103];
  $pdf->addText($right-45-$pdf->getTextWidth(8, $stamp), 24, 8, $stamp);
  $pdf->setColor(0, 0, 0);
  $pdf->setStrokeColor(0, 0, 0);
  $pdf->ezStartPageNumbers($right, 24, 8, 'right', '{PAGENUM} / {TOTALPAGENUM}');
}

/**
 * PDF class with the modern table design.
 */
class PdfStyledTable extends CezTableImage
{
  /** @var bool true: the column widths are calculated from the content (ignores the widths in the options) */
  public $autoColumnWidths=false;

  /**
   * Cells without a team icon get an invisible image of the same height as the icons in the row.
   * Otherwise the row is higher only because of the icon and the other cells (date, time, result)
   * stick to the top while the team names sit at the bottom.
   */
  protected function equalizeIconRows(array &$data)
  {
    static $sizes=array();
    $pattern='/<C:showimage:(\\S+)((?:\\s+\\d+)*)>/';
    $blank=urlencode(PATH_TO_IMGDIR.'/pdf/blank.png');  // local path: keeps the PNG transparency (URLs are converted to JPEG)
    foreach ($data as &$row) {
      if (!is_array($row)) {
        continue;
      }
      $maxHeight=0;
      $cellImages=array();
      foreach ($row as $key => $cell) {
        if (!is_string($cell) || !preg_match_all($pattern, $cell, $matches, PREG_SET_ORDER)) {
          continue;
        }
        foreach ($matches as $match) {
          $numbers=preg_split('/\\s+/', trim($match[2]), -1, PREG_SPLIT_NO_EMPTY);
          $file=urldecode($match[1]);
          if (!isset($sizes[$file])) {
            $info=@getimagesize($file);
            $sizes[$file]=is_array($info) && $info[0] > 0 ? array($info[0], $info[1]) : array(0, 0);
          }
          list($origWidth, $origHeight)=$sizes[$file];
          if (isset($numbers[1]) && $numbers[1] > 0) {
            $height=(float)$numbers[1];
          } elseif (isset($numbers[0]) && $numbers[0] > 0 && $origWidth > 0) {
            $height=$numbers[0]/$origWidth*$origHeight;
          } else {
            $height=(float)$origHeight;
          }
          $maxHeight=max($maxHeight, $height);
          $cellImages[$key][]=array($match[0], $file, $height);
        }
      }
      if ($maxHeight <= 0) {
        continue;
      }
      foreach ($cellImages as $key => $images) {  //centre smaller icons in the row height, too
        if (count($images) == 1 && $images[0][2] < $maxHeight) {
          $info=$sizes[$images[0][1]];
          $height=$images[0][2];
          $width=$info[1] > 0 ? round($height/$info[1]*$info[0]) : 0;
          $row[$key]=str_replace($images[0][0], '<C:showimage:'.urlencode($images[0][1]).' '.$width.' '.round($height).' 0 '.round($maxHeight).'>', $row[$key]);
        }
      }
      foreach ($row as $key => $cell) {
        if (is_scalar($cell) && strpos((string)$cell, '<C:showimage:') === false) {  //numbers are scalars, too
          $row[$key]=$cell.'<C:showimage:'.$blank.' 1 '.round($maxHeight).'>';
        }
      }
    }
    unset($row);
  }

  public function ezTable(&$data, $cols = '', $title = '', $options = '')
  {
    if (pdfModern()) {
      $options=is_array($options) ? $options : array();
      foreach ($data as &$row) {  //no placeholder image for teams without an icon
        foreach ($row as &$cell) {
          if (is_string($cell)) {
            $cell=preg_replace('/<C:showimage:[^>]*\/blank\.png[^>]*>/', '', $cell);
          }
        }
        unset($cell);
      }
      unset($row);
      $this->equalizeIconRows($data);
      if ($this->autoColumnWidths && isset($options['cols']) && is_array($options['cols'])) {
        foreach ($options['cols'] as $name => $column) {
          unset($options['cols'][$name]['width']);
        }
      }
      $accent=pdfAccent();
      $options=array_merge($options, array(
        'gridlines'          => EZ_GRIDLINE_HEADERONLY+EZ_GRIDLINE_ROWS,
        'lineCol'            => array(0.82, 0.82, 0.82),
        'innerLineThickness' => 0.4,
        'outerLineThickness' => 1,
        'shaded'             => 1,
        'shadeCol'           => array(0.965, 0.965, 0.965),
        'shadeCol2'          => array(1, 1, 1),
        'shadeHeadingCol'    => pdfTint($accent, 0.88),
        'textCol'            => array(0.1, 0.1, 0.1),
        'rowGap'             => 3,
        'colGap'             => 6,
        'xPos'               => 'centre',
        'xOrientation'       => 'centre',
        'width'              => $this->ez['pageWidth']-$this->ez['leftMargin']-$this->ez['rightMargin']));
    } else {
      $this->equalizeIconRows($data);  //classic design: same vertical alignment of rows with icons
    }
    return parent::ezTable($data, $cols, $title, $options);
  }
}
