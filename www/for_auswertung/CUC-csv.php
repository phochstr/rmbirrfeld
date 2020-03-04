<?php
require_once ("../../include/inc.php");
require_once ("../../include/dblib.inc.php");

// SeeYou Competition export of competitor's data. This data can be cut & pasted into each classes' .CUC file as its [Pilots] section.

$query = <<<EOT
  SELECT 
	  vorname 
    , name 
    , UPPER(CONCAT(logger1id, ',')) AS logger 
    , flugzeug 
    , immatrikulation 
    , wk 
    , CASE
    	WHEN (klasse BETWEEN 0 AND 5) THEN klasse
       	ELSE 'unbekannte Klasse!'
      END as klasse  
    , indexwert 
    , gruppe 
    , CASE 
    	WHEN immatrikulation LIKE 'HB-2%' THEN 0
      	WHEN immatrikulation LIKE 'D-K%' THEN 0
      	ELSE 1
      END AS pureglider
 FROM {$rm_tbl_teilnehmer} 
	WHERE rmactiv='ja' 
  ORDER BY klasse, name, vorname;
EOT;

$ResultPointer = DBQuery($query);

$ExportHeader = 'first_name,last_name,flight_recorders,aircraft_model,aircraft_registration,contestant_number,class,handicap,club,pure_glider';
$ExportHeader .= "\r\n";

$renderedHTML = '';

$lastClass = '';

if ($ResultPointer) {
    for ($i = 0; $i < mysqli_num_rows($ResultPointer); $i ++) {
        // do not use the DBFetchRow here since we want utf-8 characters, not html codes.
        $Daten = mysqli_fetch_row($ResultPointer);
        $Daten[6] = $class_name[$Daten[6]]; // convert class number to class name.
        if ($Daten[6] != $lastClass) { // insert a class title to simplify the handling
            if ($lastClass != '') { // if not first entry, add trailing line
                $renderedHTML .= "\r\n";
            }
            $lastClass = $Daten[6];
            $renderedHTML .= "\r\n" . $ExportHeader;
        }
        foreach ($Daten as $data) {
            $renderedHTML .= "\"" . str_replace("\"", "\"\"", $data) . "\",";
        }
        $renderedHTML = substr($renderedHTML, 0, strlen($renderedHTML) - 1) . "\r\n";
    }
    
    // ------------------------------------------------------------------------------------------------
    // Output starts here
    // ------------------------------------------------------------------------------------------------
    
    header('Content-Type: text/x-csv; charset:Windows-1252');
    header('Expires: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Content-Disposition: attachment; filename=Teilnehmerliste-SeeYou-Competition-' . date('Y-m-d') . '.txt');
    header('Pragma: no-cache');
    echo html_entity_decode($renderedHTML,ENT_XHTML) . "\r\n";
}
?>

