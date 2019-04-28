<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");
require_once ("../../include/functions.php");
require_once ("../../include/class.phpmailer.php");

// prepare mail with all created files
$newEmail = new PHPMailer ();
$newEmail->setFrom ( $rm_mail_sender, $rm_name_lang );
$newEmail->Subject = "Tracking: Teilnehmer-Dateien wurden erzeugt";
$newEmail->isHTML ( true ); 

foreach ($mailto_list_tracking as $recipient) {
	$newEmail->AddAddress ( $recipient );
}

$message = "<h1>{$rm_name_lang} Live Tracking</h1>Folgende Tracking-Klassendateien wurden erzeugt:<p/>";

$teilnehmerListe = new Teilnehmer ();

foreach ( $class_key as $class ) {
	if ($class == 0)
		continue;

	$teilnehmerListe->load_class_by_wk ( $class );

	$filename = $class_tracking_name [$class] . '.csv';

	$file = $rm_tracking_dir . '/' . $filename;
	$handle = fopen ( $file, "w" );
	$line = "ID,CALL,CN,TYPE,NAME";
	fwrite ( $handle, $line . "\n" );

	foreach ( $teilnehmerListe->list as $teilnehmer ) {
		$ID = '06' . strtoupper ( $teilnehmer ['FlarmId'] );
		if ($ID == '06?') {
			$ID = substr ( '06' . $CN . 'XXXXXX', 0, 8 );
		}
		$CALL = strtoupper ( $teilnehmer ['immatrikulation'] );
		$CN = strtoupper ( $teilnehmer ['wk'] );
		$TYPE = $teilnehmer ['flugzeug'];
		$NAME = $teilnehmer ['vorname'] . " " . $teilnehmer ['name'];

		$line = $ID . "," . $CALL . "," . $CN . "," . $TYPE . " / " . $NAME;
		fwrite ( $handle, $line . "\n" );
	}
	fclose ( $handle );

	$message .= "<p>Das File <a href=\"{$rm_web_url}{$file}\">" . $filename . "</a> f&uuml;r Klasse {$classname($class)} wurde erzeugt<br/>";

	$newEmail->AddAttachment ( $file, $filename );
}

// now, complete the e-mail message and send the mail.
$newEmail->Body = $message;
$newEmail->Send ();

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header ( 'Content-Type: text/html; charset=UTF-8' );
echo <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<style type="text/css">
	<!--
	@import url(../css/rm.css);
	-->
	</style>
	<base target="_self">
</head>

<body>
	<h1>subject</h1>
	{$message}
</body>
</html>
EOT;

?>


