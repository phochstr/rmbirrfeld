<?php
require_once ("../../include/inc.php");
require_once ("../../include/dblib.inc.php");

/*
 * ** BITTE NICHT VER�NDERN! ***
 *
 * Script zum erstellen einer Liste lediglich zum Erfassen der Landezeiten
 * der Flugzeuge in den verschiedenen Kassen. Es entsteht eine CSV-Datei,
 * welche mit EXCEL ge�ffnet und ver�ndert (optisch verbessert, umsortiert)
 * werden kann.
 */

$ResultPointer = DBQuery("SELECT  * FROM $rm_tbl_teilnehmer WHERE rmactiv='ja' order by klasse, wk");
header('Content-Type: text/x-csv');
header('Expires: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Content-Disposition: attachment; filename=StartListe-' . gmdate('d-M-Y') . '.csv');
header('Pragma: no-cache');

$leer = '';
echo $Titel = "Klasse;WK;Immatr;Flugzeug;Landezeit;Name;Vorname\r\n";

for ($i = 0, $Export = ""; $i < mysqli_num_rows($ResultPointer); $i ++) {
    $Daten = mysqli_fetch_object($ResultPointer);
    
    $classe = "";
    $landing = 'Landung';
    
    if ($Daten->klasse == 0) {
        $classe = "keine";
    }
    if ($Daten->klasse == 1) {
        $classe = "Offene";
    }
    if ($Daten->klasse == 2) {
        $classe = "18m";
    }
    if ($Daten->klasse == 3) {
        $classe = "15m";
    }
    if ($Daten->klasse == 4) {
        $classe = "STD";
    }
    if ($Daten->klasse == 5) {
        $classe = "JSM";
    }
    
    $Spalte[] = str_replace("\"", "\"\"", $classe);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->wk);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->immatrikulation);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->flugzeug);
    $Spalte[] = str_replace("\"", "\"\"", $leer);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->name);
    $Spalte[] = str_replace("\"", "\"\"", $Daten->vorname);
    
    for ($j = 0; $j < count($Spalte); $j ++) {
        $Export .= "\"" . $Spalte[$j] . "\"";
        if ($j != count($Spalte) - 1) {
            $Export .= ";";
        }
    }
    
    $Export .= "\r\n";
    $Spalte = "";
}

$Export = utf8_decode($Export);
echo $Export;
?>
