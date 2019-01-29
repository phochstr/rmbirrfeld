<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ("../../../include/dblib.inc.php");
$email = "";
$nachricht = "";
$subject = "Passwort zu www.rmbirrfeld.ch $rm_name_lang";

if (isset($_POST['aktion']) && ($_POST['aktion'] == "sendMail")) {
    $email = strtolower(trim($_POST['email']));
    
    if (! holeDS($rm_tbl_teilnehmer, "email", $email)) {
        $nachricht .= "Diese Email-Adresse ist nicht in der Datenbank eingetragen. Bitte &uuml;berpr&uuml;fe Deine Eingabe!<br>\n";
    }
    if (empty($email)) {
        $nachricht .= "Du musst Deine Email-Adresse eingeben! Andernfalls bitte neu anmelden.<BR>\n";
    }
    if ($nachricht == "") { // keine Fehler
        $ergebnis = DBQuery("SELECT vorname, login, passwort FROM $rm_tbl_teilnehmer WHERE email ='$email'");
        $geheim = DBFetchAssoc($ergebnis);
        // var_dump($geheim);
        // var_dump($_POST);
        $mailto = $email;
        $message = "Hallo " . $geheim['vorname'] . "!\n\n" . "Dein Login ist: \"" . $geheim['login'] . "\" \n" . "Dein Passwort: \"" . $geheim['passwort'] . "\" (ohne Anf&uuml;hrungsstriche)\n\n" . "Bewahre Dein Passwort an einem sicheren Ort auf!\n\n" . "Freundliche Gr&uuml;sse \nwww.rmbirrfeld.ch\n" . "Administrator\n\n" . "--------------------------------------------------------\n" . "HINWEIS:\nDiese Email wurde automatisch erstellt.\n" . "Sollten Sie nicht nach dem Passwort gefragt haben,\n" . "hat jemand anders versucht, an Ihr Passwort zu gelangen.\n" . "Keine Angst! Ihre Daten wurden nur an Sie versandt.\n" . "--------------------------------------------------------";
        mail($mailto, $subject, html_entity_decode($message), 'From: info@rmbirrfeld.ch');
        $nachricht .= "<span style=color:red>Dein Login/Passwort wurde Dir soeben zugeschickt. &Uuml;berpr&uuml;fe jetzt den Eingang Deiner E-Mails!</span>";
        // $nachricht = "<span style=color:red>" . print_r($geheim, true) . "</span>";
        $form['email'] = '';
    }
}


$renderedHTML = <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Passwort vergessen</title>
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
</head>
<body>
	<table class="body" cellspacing="0" cellpadding="0">
		<tr valign="middle" align="center">
			<td>
			<table border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td>
					<div class=rm_h1>Passwort vergessen? Hier wirst Du geholfen!</div>
					<br />
					<br />
					<div class=rm_text>Gib hier Deine <b>E-Mail-Adresse</b> ein, welche
					Du damals bei Deiner Anmeldung eingegeben hast,<br />
					und Dein Login/Passwort wird Dir sofort zugeschickt!<br />
					<br />
					Falls diese Adresse nicht mehr stimmt, musst Du Dich komplett neu
					anmelden oder mir eine <a href="mailto:webmaster@rmbirrfeld.ch&subject='RM Birrfeld: Account-Zugriff'">Mitteilung</a>
					schicken.</div>
					<br />
					<b class=\"nachricht\">$nachricht</b>
					<form method="POST" name="lostpw" action="{$_SERVER['SCRIPT_NAME']}">
						<input type="hidden" name="aktion" value="sendMail"> 					
						<input type="hidden" name="{session_name()}" value="{session_id()}">
	
						<table border="0" cellspacing="0" cellpadding="0">	
							<tr>
								<td width="170px"><img src="{$rm_icon_url}/mail2.gif" width="15" height="11" border="0" alt=""> &nbsp;eMail-Adresse:</td>
								<td><input type="text" name="email" value="{$email}">
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><input type="submit" value="Absenden"></td>
							</tr>
						</table>
						<hr />
		
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td width="170px">&nbsp;</td>
								<td align=center><br />
								<br />
								<input type="button" name="goback" value="zur&uuml;ck zur Auswahl"
									onClick="self.location.href='anmeld-start.php'"></td>
							</tr>
						</table>
	
					</form>
					</td>
				</tr>
			</table>
	
			</td>
		</tr>
	</table>
</body>
</html>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');
echo $renderedHTML;
?>

