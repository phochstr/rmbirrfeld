<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");
require_once ("../../include/fpdf.php");

class PDF extends FPDF
{

    function Header()
    {
        global $rm_name_lang, $rm_logo_png, $klasse, $class_name;
        
        $this->Rect(20, 6, 170, 22);
        $this->Image($rm_logo_png, 21, 7, 15);
        $this->SetFont('Helvetica', 'B', 22);
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0, 0, 0);
        $this->CellNormal(30, 8, '', 0, 0, 'L', 0);
        $this->CellNormal(130, 8, $rm_name_lang, 0, 1, 'C', 0);
        $this->SetFont('Helvetica', 'B', 18);
        $this->CellNormal(30, 10, '', 0, 0, 'L', 0);
        $this->CellNormal(130, 8, 'Teilnehmerliste ' . $class_name[$klasse], 0, 1, 'C', 0);
        $this->Ln(4);
    }

    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this->SetY(- 15);
        
        $account = getenv("REMOTE_USER");
        $now_text = date("j.n.Y H:i", time());
        $this->SetFont('Helvetica', '', 9);
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0, 0, 0);
        $this->CellNormal(50, 10, 'Ausdruck vom ' . $now_text . '  durch ' . $account, 0, 0, 'L', 1);
        $this->CellNormal(95, 10, 'Seite ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }

    /*
     * convert text so UTF-8 Umlauts get rendered correctly on PDF
     */
    function CellNormal($a, $b, $c, $d, $e, $f, $g = 0)
    {
        $this->Cell($a, $b, utf8_decode($c), $d, $e, $f, $g);
    }

    /**
     * Produce a cell based on a condition: if value is OK, normal font, if value is bad, bold font
     *
     * @param bool $condition            
     * @param string $valueOK            
     * @param string $valueBad            
     * @param int $w            
     * @param int $h            
     * @param int $border            
     * @param int $ln            
     * @param string $align            
     * @param bool $fill            
     * @param string $link            
     */
    function CellNormalOrBold($condition, $valueOK, $valueBad, $w, $h = 0, $border = 0, $ln = 0, $align = '', $fill = false, $link = '')
    {
        if ($condition) {
            $this->CellNormal($w, $h, $valueOK, $border, $ln, $align, $fill, $link);
        } else {
            $this->SetFont('Helvetica', 'B', 0); // leave family and size same as before
            $this->CellNormal($w, $h, $valueBad, $border, $ln, $align, $fill, $link);
            $this->SetFont('Helvetica', '', 0); // just turn off bold
        }
    }

    function MultiCell($w, $h, $txt, $border = 0, $align = 'J', $fill = false)
    {
        parent::MultiCell($w, $h, utf8_decode($txt), $border, $align, $fill);
    }
}

$lh = 5; // line height of the participant table.

$pdf = new PDF('P');
$pdf->AliasNbPages();
$pdf->SetLeftMargin(20);
$pdf->SetRightMargin(20);
$pdf->SetAutoPageBreak(true, 7 * $lh);

$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);

$pdf->SetFont('Helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetDrawColor(0, 0, 0);

$teilnehmerliste = new Teilnehmer();
$teilnehmerliste->load_all_by_class();

$last_class = '';

foreach ($teilnehmerliste->list as $teilnehmer) 
{
    $klasse = $teilnehmer['klasse'];
    if ($last_class != $klasse) 
	{
        $pdf->AddPage();
        $last_class = $klasse;
        $index = 0;
    }
    
    // alternierend dunkle und helle Einträge
    if ($index % 2 == 0)
        $pdf->SetFillColor(220, 220, 220);
    else
        $pdf->SetFillColor(255, 255, 255);
    
    $teilnehmer['telp'] = formattedPhone($teilnehmer['telp']);
    $teilnehmer['mobp'] = formattedPhone($teilnehmer['mobp']);
    $teilnehmer['telg'] = formattedPhone($teilnehmer['telg']);
    $teilnehmer['mobg'] = formattedPhone($teilnehmer['mobg']);
    
    // Zeile 1
    $pdf->SetFont('Helvetica', 'B', 11);
    $pdf->CellNormal(60, $lh, $teilnehmer['wk'] . ': ' . $teilnehmer['name'] . ' ' . $teilnehmer['vorname'], 1, 0, 'L', 1);
    $pdf->SetFont('', '', 9);
    $pdf->CellNormal(66, $lh, $teilnehmer['adresse'] . ', ' . $teilnehmer['plz'] . ' ' . $teilnehmer['wohnort'], 1, 0, 'L', 1);
    $pdf->CellNormal(20, $lh, $teilnehmer['sportlizenz'], 1, 0, 'C', 1);
    $pdf->CellNormal(20, $lh, $teilnehmer['igc_rank_id'], 1, 0, 'C', 1);
    $pdf->CellNormalOrBold(($teilnehmer['rueckholen'] != 'ja'), 'nicht rückholen', 'rückholen', 24, $lh, 1, 1, 'C', 1);
    
    // Zeile 2
    $pdf->CellNormal(45, $lh, 'p ' . $teilnehmer['telp'], 1, 0, 'C', 1);
    $pdf->CellNormal(40, $lh, 'm p ' . $teilnehmer['mobp'], 1, 0, 'C', 1);
    $pdf->CellNormal(41, $lh, 'g ' . $teilnehmer['telg'], 1, 0, 'C', 1);
    $pdf->CellNormal(44, $lh, 'm g ' . $teilnehmer['mobg'], 1, 1, 'C', 1);
    
    // Zeile 3
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->CellNormal(20, $lh, $teilnehmer['immatrikulation'], 1, 0, 'L', 1);
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->CellNormal(25, $lh, $teilnehmer['flugzeug'], 1, 0, 'C', 1);
    $pdf->CellNormal(12, $lh, $teilnehmer['indexwert'], 1, 0, 'C', 1);
    $pdf->CellNormal(28, $lh, $teilnehmer['logger1'], 1, 0, 'C', 1);
    $pdf->CellNormalOrBold(($teilnehmer['logger1id'] != '' && $teilnehmer['logger1id'] != 'XXXX'), $teilnehmer['logger1id'], '????', 41, $lh, 1, 0, 'L', 1);
    $pdf->CellNormal(44, $lh, $teilnehmer['gruppe'], 1, 1, 'L', 1);
    
    $pdf->SetFont('', 'B');
    $pdf->CellNormal(20, $lh, 'FSB:' . $teilnehmer['fsb'], 1, 0, 'L', 1);
    $pdf->SetFont('', '');
    $pdf->CellNormal(50, $lh, $teilnehmer['email'], 1, 0, 'L', 1);
    $pdf->CellNormal(20, $lh, $teilnehmer['gift'], 1, 0, 'C', 1);
    $pdf->CellNormalOrBold(($teilnehmer['camping'] == 'nein'), ' kein Camping', ' Camping', 26, $lh, 1, 0, 'C', 1);
    $pdf->CellNormalOrBold(($teilnehmer['ausweise'] == 'ja'), 'Ausweise OK', 'Ausweise ??', 27, $lh, 1, 0, 'C', 1);
    $pdf->CellNormalOrBold(($teilnehmer['bezahlt'] != '' && $teilnehmer['bezahlt'] != '0000-00-00'), 'bezahlt', 'noch nicht bez.', 27, $lh, 1, 1, 'C', 1);

    if ($teilnehmer['klasse'] == $rm_TeamClassIndex) 
	{
        $pdf->CellNormal(42, $lh, 'Pilot 2: ' . $teilnehmer['pilot2'], 1, 0, 'L', 1);
        $pdf->CellNormal(42, $lh, 'Pilot 3: ' . $teilnehmer['pilot3'], 1, 0, 'L', 1);
        $pdf->CellNormal(42, $lh, 'Pilot 4: ' . $teilnehmer['pilot4'], 1, 0, 'L', 1);
        $pdf->CellNormal(44, $lh, 'Pilot 5: ' . $teilnehmer['pilot5'], 1, 1, 'L', 1);
    }
    $pdf->MultiCell(170, $lh, 'Notfall: ' . $teilnehmer['notfallkontakt1'], 1, 'L', 1);
    
    if ($teilnehmer['angaben'] != '') 
	{
        $pdf->MultiCell(170, $lh, $teilnehmer['angaben'], 1, 'L', 1);
    }
    
    $index ++;
    $pdf->Ln(2);
}
?>
