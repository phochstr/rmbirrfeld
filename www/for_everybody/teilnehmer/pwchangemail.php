<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ('dblib.inc.php');
$email = "";
$message = "";
$subject = "Passwort zu https://www.rmbirrfeld.ch $rm_name_lang";

if (isset($_POST['action']) && ($_POST['action'] == 'updatepw')) {
	$email = strtolower(trim($_POST['email']));
	
	if (empty($email)) {
	    $message .= "Du musst Deine Email-Adresse eingeben.<br />\n";
	}
	elseif (! getRowByKeyValuePair($rm_tbl_teilnehmer, 'email', $email)) {
		$message .= "Unbekannte Email-Adresse. Bitte &uuml;berpr&uuml;fe Deine Eingabe!<br />\n";
	}
	else
		$result = DBQuery("SELECT vorname, login FROM $rm_tbl_teilnehmer WHERE email ='$email'");
		$message .= 'DBQuery:' . print_r($result);
		
		$userdata = DBFetchAssoc($result);
		$token = bin2hex(random_bytes(50));
		$result = setPasswordReset($email, $token);
		$message .= 'setPasswordReset:' . print_r($result);
		
		$renderedHTML = <<<EOT
Hallo {$userdata['vorname']}!


Dein Login ist: "{$userdata['login']}". 
Um Dein Passwort zu setzen, klicke auf diesen <a href="{$rm_root_url}/for_everybody/teilnehmer/pwsetnewpw.php?token=" . $token . "\">Link</a>



Freundliche Gr&uuml;sse
www.rmbirrfeld.ch
Administrator

---------------------------------------------------------
HINWEIS:
Diese Email wurde automatisch erstellt.

Solltest Du nicht nach dem Passwort gefragt haben,
hat jemand anders versucht, an Dein Passwort zu gelangen.

Keine Angst! Deine Daten wurden nur an Dich versandt.
---------------------------------------------------------		
EOT;

		
		$headers = 'From: info@rmbirrfeld.ch' . "\r\n" .
		  		'Reply-To: webmaster@rmbirrfeld.ch' . "\r\n" .
		  		'X-Mailer: PHP/' . phpversion();
		$result = mail($email, $subject, html_entity_decode($renderedHTML), $headers);
		$message .= '</p>result: ' . print_r($result);
		$message .= "</p><span style=color:red>Dein Login/Passwort wurde Dir soeben zugeschickt. &Uuml;berpr&uuml;fe jetzt den Eingang Deiner E-Mails!</span></p>";
		$email = '';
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
					Du damals bei Deiner Anmeldung eingegeben hast.<br />
					Wir senden Dir dann per Mail einen Link um Dein Passwort zu ändern!<br />
					<br />
					Falls diese Adresse nicht mehr stimmt, musst Du dem Webmaster eine <a href="mailto:webmaster@rmbirrfeld.ch?subject=RM Birrfeld:%20Account-Zugriff">Mitteilung</a>
					schicken.</div>
					<br />
					<b class="nachricht">$message</b>
					<form method="POST" name="updatepw" action="{$_SERVER['SCRIPT_NAME']}">
						<input type="hidden" name="action" value="updatepw">
						<input type="hidden" name="{session_name()}" value="{session_id()}">
						
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td width="300px"><img src="{$rm_icon_url}/mail2.gif" width="15" height="11" border="0" alt=""> &nbsp;eMail-Adresse:</td>
								<td ><input type="text" width="300px" name="email" value="{$email}">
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
