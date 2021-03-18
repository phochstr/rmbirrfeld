<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ('dblib.inc.php');
$email = '';
$message = '';

// ENTER A NEW PASSWORD
if (isset($_POST['action']) && $_POST['action'] = 'resetpw') {
    $new_pass = escapeString( $_POST['new_pass']);
    $new_pass_c = escapeString($_POST['new_pass_c']);
    
    
    // Grab to token that came from the email link
    $token = $_SESSION['token'];
    if (empty($new_pass) || empty($new_pass_c)) {
        array_push($message, 'Passwort leer!');
    }
    if ($new_pass !== $new_pass_c) {
        array_push($message, 'Passworte stimmen nicht überein!');
    }
    if (count($errors) == 0) {
        // select email address of user from the password_reset table
        $sql = "SELECT email FROM password_reset WHERE token='$token'";
        $results = mysqli_query($db, $sql);
        if ($debug) {
            $debug_msg .= print_r($results);
        }
        $email = mysqli_fetch_assoc($results)['email'];
        
        if ($email) {
            $new_pass = md5($new_pass);
            $sql = "UPDATE users SET password='$new_pass' WHERE email='$email'";
            $results = mysqli_query($db, $sql);
            header('location: index.php');
        }
    }
}

$renderedHTML = <<<EOT
	<table class="body" cellspacing="0" cellpadding="0">
		<tr valign="middle" align="center">
			<td>
			<table border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td>
					<div class=rm_h1>Setze ein neues Passwort</div>
					<br />
					<br />
					<b class=\"nachricht\">$message</b>
					<form method="POST" name="newpw" action="{$_SERVER['SCRIPT_NAME']}">
						<input type="hidden" name="action" value="resetpw">
						<input type="hidden" name="{session_name()}" value="{session_id()}">
						
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td width="170px"><img src="{$rm_icon_url}/key1.png" width="15" height="11" border="0" alt=""> &nbsp;Neues Passwort:</td>
								<td><input type="password" name="new_pass" value="">
								</td>
							</tr>
							<tr>
								<td width="170px"><img src="{$rm_icon_url}/key1.png" width="15" height="11" border="0" alt=""> &nbsp;Wiederholung:</td>
								<td><input type="password" name="new_pass_c" value="">
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><input type="submit" value="Speichern"></td>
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

rm_displayPageAndSponsors('Passwort setzen', 'page', $renderedHTML);

?>
