<?php
require_once ('inc.php');

require_once ('functions.php');

$renderedHTML = "<p /><h1>{$rm_name_lang} Live Tracking</h1>Folgende Tracking-Klassendateien wurden erzeugt:<p />";

$teilnehmerListe = new Teilnehmer ();

foreach ($class_key as $class) {
    if ($class == 0) {
		continue;
    }

	$teilnehmerListe->load_class_by_wk($class);

	$filename = $class_tracking_name[$class] . '.csv';

	$file = 'file://' . $rm_tracking_dir . '/' . $filename;
	$handle = fopen($file, 'w');
	$line = 'ID,CALL,CN,TYPE,NAME';
	fwrite($handle, $line);

	foreach ( $teilnehmerListe->list as $teilnehmer ) {
		$CALL = strtoupper($teilnehmer ['immatrikulation']);
		$CN = strtoupper($teilnehmer ['wk']);
		$ID = '06' . strtoupper($teilnehmer ['FlarmId']);
		if ($ID == '06?') {
		    $ID = substr('06' . $CN . 'XXXXXX', 0, 8);
		}
		$NAME = $teilnehmer ['vorname'] . ' ' . $teilnehmer ['name'];
		$TYPE = $teilnehmer ['flugzeug'];
		
		$line = $ID . "," . $CALL . "," . $CN . "," . $TYPE . "," . $NAME;
		fwrite($handle, $line);
	}
	fclose($handle);
	
	$filename = $class_tracking_name[$class] . '.json';
	
	$file = 'file://' . $rm_tracking_dir . '/' . $filename;
	$handle = fopen($file, 'w');

	
	foreach ( $teilnehmerListe->list as $teilnehmer ) {
	    $CALL = strtoupper($teilnehmer ['immatrikulation']);
	    $CN = strtoupper($teilnehmer ['wk']);
	    $ID = '06' . strtoupper($teilnehmer ['FlarmId']);
	    if ($ID == '06?') {
	        $ID = substr('06' . $CN . 'XXXXXX', 0, 8);
	    }
	    $NAME = $teilnehmer ['vorname'] . ' ' . $teilnehmer ['name'];
	    $TYPE = $teilnehmer ['flugzeug'];
	    
	    $line = $ID . "," . $CALL . "," . $CN . "," . $TYPE . "," . $NAME;
	    fwrite($handle, $line);
	}
	fclose($handle);
	

	$renderedHTML .= <<<EOT
	<p />Das File <a href="{$rm_tracking_dir_url}/{$filename}" target="_blank">{$filename}</a> f&uuml;r Klasse {$class_name[$class]} wurde erzeugt<br/>
EOT;
}

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Live Tracking - Pilotendateien pro Klasse', 'page', $renderedHTML);

?>

