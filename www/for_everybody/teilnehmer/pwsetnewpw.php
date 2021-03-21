<?php
session_start();
error_reporting(E_ALL);
require_once ('dblib.inc.php');

$email = '';
$message = array('');
$token = '';
$debug_msg = '';
$debug = true;

// grab the token from the email link (from the URL)
$token = getRequestOrInit('token', '');
$debug_msg .= '$_REQUEST[\'token\'] = ' . "'{$token}'";

if ($token != '') {
    $results = DBQuery("SELECT email FROM {$rm_tbl_pwreset} WHERE token='$token'");
    if (!$results) {
        array_push($message, 'Keinen passenden Passwort-Änderungsantrag gefunden!');
        header( "refresh: 5; url='$rm_url'");
        
    }
    $email = DBFetchAssoc($results)['email'];
    $debug_msg .= "<br />email = '$email'";
}

if (isset($_POST['action']) && $_POST['action'] = 'resetpw') {
    $debug_msg .= '<br />$_POST[\'action\'] = resetpw';

    $new_pass = escapeString( $_POST['new_pass']);
    $new_pass_c = escapeString($_POST['new_pass_c']);
    $debug_msg .= "new passwords:<br />'{$new_pass}'<br />'{$new_pass_c}'<br />";

    // grab the token from the form post
    if (isset($_POST['token']) && $_POST['token'] != '')  {
        $token = $_POST['token'];
        $debug_msg .= '$_POST[\'token\'] = ' . "'{$token}'";
    }    
    if ($token != '') {
        $debug_msg .= "token = '{$token}'";
        
        if (empty($new_pass) || empty($new_pass_c)) {
            array_push($message, 'Passwort leer!');
        }
        if ($new_pass != $new_pass_c) {
            array_push($message, 'Passworte stimmen nicht überein!');
        }
        if ($message[0] == '') {
            // select email address of user from the password_reset table
            $results = DBQuery("SELECT email FROM {$rm_tbl_pwreset} WHERE token='$token'");
            $email = DBFetchAssoc($results)['email'];
            $debug_msg .= "<br />email = '$email'";
            
            if ($email) {
                $new_pass = hashPassword($new_pass);
                $debug_msg .= "<br />password hash = '$new_pass'";
                // save the new password hash
                $results = DBQuery("UPDATE {$rm_tbl_teilnehmer} SET passwort='$new_pass' WHERE email='$email'");
                if (! $results) {
                    $dberr = DBErrList();
                    $message = array_merge( $message, $dberr );
                } else {
                    $debug_msg .= "<br />password saved";
                    
                    // if successully updated, delete the token entry in password_reset table
                    $results = DBQuery("DELETE FROM password_reset WHERE email='$email'");
                    $debug_msg = '<pre>' . print_r($results, true) . '</pre>';
                    if (! $results) {
                        $dberr = DBErrList();
                        $message = array_merge( $message, $dberr );
                    } else {
                        $debug_msg .= "<br />password_reset entry deleted";
                        array_push ($message, 'Passwort erfolgreich gesetzt');
                        if (!debug) {
                            header("location: {$rm_url}");
                        }
                    }
                }
            }
        } else {
            $debug_msg .= '<p>errors found <pre>' . print_r($message, true) .'</pre>';
        }
    } else {
        array_push($message, 'Diese Seite kann nur per Mail Link geöffnet werden!');
    }
}
if ($message[0] != '') {
    $msgs = '<p><span style=color:red>';
    foreach ($message as $m) {
        $msgs .= $m . '<br />';
    }
    $msgs .= '</span><p>';
} else {
    $msgs = '';
}
$renderedHTML = <<<EOT
	<table class="body" cellspacing="0" cellpadding="0">
		<tr valign="middle" align="center">
			<td>
			<table border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td>
					<div class=rm_h1>Setze ein neues Passwort</div>	
{$msgs}				
    					<form method="POST" name="newpw" action="{$_SERVER['SCRIPT_NAME']}">
    						<input type="hidden" name="action" value="resetpw">
                            <input type="hidden" name="token" value="{$token}">
    						<input type="hidden" name="{session_name()}" value="{session_id()}">
    						
    						<table border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td><b>{$msgs}&nbsp;</b></td>
                                </tr>
    							<tr>
    								<td width="170px"><img src="{$rm_icon_url}/key1.png" width="15" height="11" border="0" alt=""> &nbsp;Neues Passwort:</td>
    								<td><input type="password" name="new_pass" value=""></td>
    							</tr>
    							<tr>
    								<td width="170px"><img src="{$rm_icon_url}/key1.png" width="15" height="11" border="0" alt=""> &nbsp;Wiederholung:</td>
    								<td><input type="password" name="new_pass_c" value=""></td>
    							</tr>
    							<tr>
    								<td>&nbsp;</td>
    								<td><input type="submit" value="Speichern"></td>
    							</tr>
    						</table>
        					<br />
    						<hr />						
        					<br />
        					<br />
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
