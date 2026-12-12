<?php
/**
 * Renders a PDF button (PDF icon + short label) that opens the PDF in a new tab.
 * The icon is img/pdf.svg in the LMO root (shared with the Teamvergleich addon).
 *
 * @param string $script  file name in addon/pdf, e.g. 'pdf-tabelle.php'
 * @param array  $fields  hidden form fields (name => value)
 * @param string $label   visible short label
 * @param string $title   tooltip / accessible name (long text)
 */
function lmoPdfButton($script, array $fields, $label, $title)
{
    static $styleDone = false;
    if (!$styleDone) {
        $styleDone = true;
        echo '<style>
.lmoPdfBtn{display:inline-flex;align-items:center;gap:.5em;padding:.4em 1em .4em .8em;border:1px solid #b9c2d0;border-radius:999px;background:#fff;color:#1f3050;font:inherit;font-weight:600;line-height:1.2;cursor:pointer;box-shadow:0 1px 2px rgba(0,0,0,.08);transition:background .15s,border-color .15s,box-shadow .15s}
.lmoPdfBtn:hover,.lmoPdfBtn:focus-visible{background:#eef3fb;border-color:#6f8fc4;box-shadow:0 2px 6px rgba(31,48,80,.18)}
.lmoPdfBtn img{display:block;width:1.2em;height:auto}
@media (prefers-color-scheme:dark){.lmo-darkmode:not(.lmo-theme-light) .lmoPdfBtn{background:#232a36;border-color:#4a5568;color:#e2e5ea;box-shadow:none}.lmo-darkmode:not(.lmo-theme-light) .lmoPdfBtn:hover,.lmo-darkmode:not(.lmo-theme-light) .lmoPdfBtn:focus-visible{background:#2d3748;border-color:#7a93c0}.lmo-darkmode:not(.lmo-theme-light) .lmoPdfBtn img{background:#fff;border-radius:2px;padding:1px}}.lmo-darkmode.lmo-theme-dark .lmoPdfBtn{background:#232a36;border-color:#4a5568;color:#e2e5ea;box-shadow:none}.lmo-darkmode.lmo-theme-dark .lmoPdfBtn:hover,.lmo-darkmode.lmo-theme-dark .lmoPdfBtn:focus-visible{background:#2d3748;border-color:#7a93c0}.lmo-darkmode.lmo-theme-dark .lmoPdfBtn img{background:#fff;border-radius:2px;padding:1px}
</style>' . "\n";
    }
    echo '<form method="get" action="' . htmlspecialchars(URL_TO_LMO . '/addon/pdf/' . $script, ENT_QUOTES) . '" target="_blank" style="display:inline">';
    foreach ($fields as $name => $value) {
        echo '<input type="hidden" name="' . htmlspecialchars($name, ENT_QUOTES) . '" value="' . htmlspecialchars((string)$value, ENT_QUOTES) . '">';
    }
    echo '<button type="submit" class="lmoPdfBtn" title="' . htmlspecialchars($title, ENT_QUOTES) . '">'
        . '<img src="' . htmlspecialchars(URL_TO_IMGDIR . '/pdf.svg', ENT_QUOTES) . '" alt="" aria-hidden="true">'
        . '<span>' . htmlspecialchars($label, ENT_QUOTES) . '</span></button></form>' . "\n";
}

/** Short label from the language file; falls back to the long text */
function lmoPdfLabel($shortKey, $longKey)
{
    global $text;
    $short = trim((string)($text['pdf'][$shortKey] ?? ''));
    return $short !== '' ? $short : (string)($text['pdf'][$longKey] ?? '');
}
