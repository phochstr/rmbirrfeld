<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");
require_once ("../../include/functions.php");
require_once ("../../include/class.phpmailer.php");

$teilnehmerListe = new Teilnehmer();

foreach ($class_key as $class)
{
	if ($class == 0) 		continue;

	$teilnehmerListe->load_by_check($class);
	
	if(preg_match('/15/', $class_name[$class])) $filename = "mix-15m.csv"; else $filename = "mix-open.csv";
	
	$file 		= $base."/www/".$filename;
	$handle 	= fopen ($file , "w");
	$line 		= "ID,CALL,CN,TYPE,NAME";
	fwrite($handle, $line."\n");
	foreach ($teilnehmerListe->list as $teilnehmer) 
	{
		$ID 	= '06'.strtoupper($teilnehmer['FlarmId']);
		$CALL 	= strtoupper($teilnehmer['immatrikulation']);
		$CN		= strtoupper($teilnehmer['wk']);
		$TYPE 	= $teilnehmer['flugzeug'];
		$NAME 	= $teilnehmer['vorname']." ".$teilnehmer['name'];
		
		if ($ID == '06?')
		{
			$ID = substr('06'.$CN.'XXXXXX',0,8);
		}
		$line 	= $ID.",".$CALL.",".$CN.",".$TYPE." / ".$NAME;
		fwrite($handle, $line."\n");

	}
	fclose($handle);
	
	$message 					= "Das File ".$filename." wurde erzeugt und liegt auf smbirrfeld.ch/www.";
	$subject 	 				= "File ".$filename." wurde erzeugt";

	$email 						= new PHPMailer();
	$email->From      			= $sm_mail;
	$email->FromName  			= 'SM Birrfeld 2018';
	$email->Subject   			= $subject;
	$email->Body      			= $message;
	$email->AddAddress			( 'rihaechler@bluewin.ch' );
	$email->AddAddress			( 'marcel@mrp.ch' );

	$file_to_attach = 			$file;

	$email->AddAttachment( $file_to_attach );
	$email->Send();
}
echo "</body></html>";
?>


