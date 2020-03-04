<?php
require_once ("../../include/inc.php");
require_once ("../../include/dblib.inc.php");

$ResultPointer = DBQuery("SELECT 
			fsb, vorname, name, adresse , plz , wohnort, telp, telg, mobp, mobg, 
			immatrikulation, wk, klasse, teamname, 
			gift, flugzeug, gruppe, email, 
			notfallkontakt1, logger1, logger1id, foto, 
			pilot2, pilot3, pilot4, pilot5, sportlizenz, camping, rueckholen, flarm, angaben   
		FROM $rm_tbl_teilnehmer 
		WHERE rmactiv='ja' order by name, vorname");

$renderedHTML = "FSB-Nr;Vorname;Name;Strasse;PLZ;Ort;TelP;TelG;HandyP;HandyG;Immatrikulation;WK;Klasse;Teamname;T-Shirt;Flugzeug;Gruppe;e-Mail;Notfall-Kontakt;Logger;LoggerID;Foto;Pilot2;Pilot3;Pilot4;Pilot5;Sportliz;Camping;Rueckholen;Flarm;Angaben\r\n";

for ($i = 0; $i < mysqli_num_rows($ResultPointer); $i ++) {
    // do not use the DBFetchRow here since we want utf-8 characters, not html codes.
    $Daten = mysqli_fetch_row($ResultPointer);
    foreach ($Daten as $data) {
        $renderedHTML .= "\"" . str_replace("\"", "\"\"", $data) . "\";";
    }
    $renderedHTML = substr($renderedHTML, 0, strlen($renderedHTML) - 1) . "\r\n";
}
$renderedHTML = utf8_decode($renderedHTML);


// ------------------------------------------------------------------------------------------------
// Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/x-csv; charset=Windows-1252');
header('Expires: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Content-Disposition: attachment; filename=RM-Birrfeld-' . gmdate('d-M-Y') . '.csv');
header('Pragma: no-cache');
echo $renderedHTML;
?>

