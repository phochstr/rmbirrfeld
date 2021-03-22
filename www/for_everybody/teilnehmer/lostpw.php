<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ('dblib.inc.php');
<<<<<<< HEAD
$email = "";
$nachricht = "";
$subject = "Passwort zu https://www.rmbirrfeld.ch $rm_name_lang";
=======
$email = '';
$msg = '';
$subject = "Passwort zu www.rmbirrfeld.ch $rm_name_lang";
>>>>>>> refs/heads/master

<<<<<<< HEAD
$action = getPostOrInit('aktion');

if ($action == 'sendMail') {
=======
if (isset($_POST['aktion']) && ($_POST['aktion'] == 'sendMail')) {
>>>>>>> refs/heads/master
	$email = strtolower(trim($_POST['email']));
	
<<<<<<< HEAD
=======
	if (! holeDS($rm_tbl_teilnehmer, 'email', $email)) {
		$msg .= 'Unbekannte Mailadresse. Bitte &uuml;berpr&uuml;fe Deine Eingabe!<br />\n';
	}
>>>>>>> refs/heads/master
	if (empty($email)) {
<<<<<<< HEAD
	    $nachricht .= "Du musst Deine Email-Adresse eingeben! Andernfalls bitte neu anmelden.<br />\n";
	}
	if (! getRowByKeyValuePair($rm_tbl_teilnehmer, 'email', $email)) {
		$nachricht .= "Unbekannte Email-Adresse. Bitte &uuml;berpr&uuml;fe Deine Eingabe!<br />\n";
=======
		$msg .= 'Du musst Deine Email-Adresse eingeben! Andernfalls bitte neu anmelden.<br />\n';
>>>>>>> refs/heads/master
	}
<<<<<<< HEAD
	if ($nachricht == "") { // keine Fehler
		$result = DBQuery("SELECT vorname, login, passwort FROM $rm_tbl_teilnehmer WHERE email ='$email'");
		$userdata = DBFetchAssoc($result);
		// var_dump($geheim);
=======
	if ($msg == '') { // keine Fehler
		$result = DBQuery("SELECT vorname, login, passwort FROM $rm_tbl_teilnehmer WHERE email ='$email'");
		$login = DBFetchAssoc($result);
>>>>>>> refs/heads/master
		// var_dump($_POST);
		$mailto = $email;
<<<<<<< HEAD
		$renderedHTML = "Hallo " . $userdata['vorname'] . "!\n\n" . "Dein Login ist: \"" . $userdata['login'] . "\" \n" . "Dein Passwort: \"" . $userdata['passwort'] . "\" (ohne Anf&uuml;hrungsstriche)\n\n" . "Bewahre Dein Passwort an einem sicheren Ort auf!\n\n" . "Freundliche Gr&uuml;sse \nwww.rmbirrfeld.ch\n" . "Administrator\n\n" . "--------------------------------------------------------\n" . "HINWEIS:\nDiese Email wurde automatisch erstellt.\n" . "Sollten Sie nicht nach dem Passwort gefragt haben,\n" . "hat jemand anders versucht, an Ihr Passwort zu gelangen.\n" . "Keine Angst! Ihre Daten wurden nur an Sie versandt.\n" . "--------------------------------------------------------";
=======
		$renderedHTML = <<<EOT
		Hallo {$login['vorname']}!

Dein Login ist: "{$login['login']}" 
Dein Passwort: "{$login['passwort']}" (ohne Anf&uuml;hrungsstriche)

Bewahre Dein Passwort an einem sicheren Ort auf!

Freundliche Gr&uuml;sse 
www.rmbirrfeld.ch
Administrator

--------------------------------------------------------------
HINWEIS:
Diese Email wurde automatisch erstellt.
Solltest Du nicht nach dem Passwort gefragt haben,
hat jemand anders versucht, an Dein Passwort zu gelangen.

Keine Angst! Deine Daten wurden nur an diese Adresse versandt.
--------------------------------------------------------------
EOT;
>>>>>>> refs/heads/master
		mail($mailto, $subject, html_entity_decode($renderedHTML), 'From: info@rmbirrfeld.ch');
<<<<<<< HEAD
		$nachricht .= "<span style=color:red>Dein Login/Passwort wurde Dir soeben zugeschickt. &Uuml;berpr&uuml;fe jetzt den Eingang Deiner E-Mails!</span>";
=======
		$msg .= "<span style=color:red>Dein Login/Passwort wurde Dir soeben zugeschickt. &Uuml;berpr&uuml;fe jetzt Dein e-Mail Postfach!</span>";
>>>>>>> refs/heads/master
		$form['email'] = '';
	}
}

$renderedHTML = <<<EOT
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
					Falls diese Adresse nicht mehr stimmt, so sende dem Webmaster eine <a href="mailto:webmaster@rmbirrfeld.ch?subject=RM Birrfeld:%20Account-Zugriff">Mitteilung</a>
					schicken.</div>
					<br />
					<b class=\"nachricht\">$msg</b>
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
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Passwort vergessen', 'page', $renderedHTML);

?>
