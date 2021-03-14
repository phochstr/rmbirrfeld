<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ('dblib.inc.php');
$email = "";
$nachricht = "";
$subject = "Passwort zu https://www.rmbirrfeld.ch $rm_name_lang";

// ENTER A NEW PASSWORD
if (isset($_POST['new_password'])) {
    $new_pass = mysqli_real_escape_string($db, $_POST['new_pass']);
    $new_pass_c = mysqli_real_escape_string($db, $_POST['new_pass_c']);
    
    // Grab to token that came from the email link
    $token = $_SESSION['token'];
    if (empty($new_pass) || empty($new_pass_c)) array_push($errors, "Passwort leer");
    if ($new_pass !== $new_pass_c) array_push($errors, "Passworte stimmen nicht überein");
    if (count($errors) == 0) {
        // select email address of user from the password_reset table
        $sql = "SELECT email FROM password_reset WHERE token='$token' LIMIT 1";
        $results = mysqli_query($db, $sql);
        $email = mysqli_fetch_assoc($results)['email'];
        
        if ($email) {
            $new_pass = md5($new_pass);
            $sql = "UPDATE users SET password='$new_pass' WHERE email='$email'";
            $results = mysqli_query($db, $sql);
            header('location: index.php');
        }
    }
}

if (isset($_POST['aktion']) && ($_POST['aktion'] == 'sendMail')) {
	$email = strtolower(trim($_POST['email']));
	
	if (empty($email)) {
	    $nachricht .= "Du musst Deine Email-Adresse eingeben! Andernfalls bitte neu anmelden.<br />\n";
	}
	if (! getRowByKeyValuePair($rm_tbl_teilnehmer, 'email', $email)) {
		$nachricht .= "Unbekannte Email-Adresse. Bitte &uuml;berpr&uuml;fe Deine Eingabe!<br />\n";
	}
	if ($nachricht == "") { // keine Fehler
		$result = DBQuery("SELECT vorname, login, passwort FROM $rm_tbl_teilnehmer WHERE email ='$email'");
		$userdata = DBFetchAssoc($result);
		// var_dump($geheim);
		// var_dump($_POST);
		$mailto = $email;
		$renderedHTML = "Hallo " . $userdata['vorname'] . "!\n\n" . "Dein Login ist: \"" . $userdata['login'] . "\" \n" . "Dein Passwort: \"" . $userdata['passwort'] . "\" (ohne Anf&uuml;hrungsstriche)\n\n" . "Bewahre Dein Passwort an einem sicheren Ort auf!\n\n" . "Freundliche Gr&uuml;sse \nwww.rmbirrfeld.ch\n" . "Administrator\n\n" . "--------------------------------------------------------\n" . "HINWEIS:\nDiese Email wurde automatisch erstellt.\n" . "Sollten Sie nicht nach dem Passwort gefragt haben,\n" . "hat jemand anders versucht, an Ihr Passwort zu gelangen.\n" . "Keine Angst! Ihre Daten wurden nur an Sie versandt.\n" . "--------------------------------------------------------";
		mail($mailto, $subject, html_entity_decode($renderedHTML), 'From: info@rmbirrfeld.ch');
		$nachricht .= "<span style=color:red>Dein Login/Passwort wurde Dir soeben zugeschickt. &Uuml;berpr&uuml;fe jetzt den Eingang Deiner E-Mails!</span>";
		// $nachricht = "<span style=color:red>" . print_r($geheim, true) . "</span>";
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
					Falls diese Adresse nicht mehr stimmt, musst Du Dich komplett neu
					anmelden oder mir eine <a href="mailto:webmaster@rmbirrfeld.ch?subject=RM Birrfeld:%20Account-Zugriff">Mitteilung</a>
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
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Passwort vergessen', 'page', $renderedHTML);

?>
