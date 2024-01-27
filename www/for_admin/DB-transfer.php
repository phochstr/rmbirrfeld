<?php
require_once ('inc.php');
require_once ('dblib.inc.php');

/*
 * Die vorliegende Datei DB-transfer.php macht wie der Name schon sagt, eine Daten�bernahme
 * aus der online-DB der RM-Birrfeld in CSV-Form f�r das Startlistenprogramm "www.startlist.de",
 * welches von Christian Thomann SFB an der RM 2016 geff�hrt wird.
 * VIP bedeutet Vereinsinterne Personen, Piloten welche zum Flugpatz geh�ren.
 * Das DB-transfer.php darf nicht ver�ndert werden, sonst l�uft es nicht mehr. Diese Option
 * wurde auch nur f�r Ch. Thomann programmiert und l�uft nicht auf gleichlautenden Prgrammen andernorts.
 *
 * --->>> ALSO BITTE HIER NICHTS VERAENDERN! <<<---
 */

$ResultPointer = DBQuery("SELECT  * 	FROM $rm_tbl_teilnehmer  WHERE rmactiv='ja' order by name, vorname");

header('Content-Type: text/x-csv');
header('Expires: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Content-Disposition: attachment; filename=RM-StartListe-' . gmdate('d-M-Y') . '.csv');
header('Pragma: no-cache');

$leer = '';
$Schein = 'Scheininhaber';
$FiBuKonto = '1100';
$Gruppe = 'Birrfeld';

for ($i = 0, $renderedHTML = ""; $i < mysqli_num_rows($ResultPointer); $i ++) {
    $Daten = mysqli_fetch_object($ResultPointer);
    
    $Schein = 'Scheininhaber'; // n�tig als Segelflugpilot
    $Gruppe = 'Birrfeld'; // n�tig f�r Startlistenprogramm
    
    $Spalte[] = str_replace("\"", "\"\"", $Daten->name);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->vorname);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->adresse);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->plz);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->wohnort);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->telp);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->telg);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->mobp);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->email);
    $Spalte[] = str_replace("\"", "\"\"", $Gruppe);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $Schein);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $FiBuKonto);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    
    for ($j = 0; $j < count($Spalte); $j ++) {
        $renderedHTML .= "\"" . $Spalte[$j] . "\"";
        if ($j != count($Spalte) - 1) {
            $renderedHTML .= ";";
        }
    }
    $renderedHTML .= "\r\n";
    $Spalte = "";
}
$renderedHTML = mb_convert_encoding($renderedHTML, 'ISO-8859-1', 'UTF-8');
echo $renderedHTML;
?>
