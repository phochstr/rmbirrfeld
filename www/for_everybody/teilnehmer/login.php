<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ("../../../include/dblib.inc.php");

$nachricht = "";
$debug = '';
// $debug .= '<br>$_SESSION = ' . print_r( $_SESSION, TRUE);
// $debug .= '<br>$_POST = ' . print_r($_POST, TRUE);
$login = "";
$passwort = "";

if (isset($_POST['logged_in']) && $_SESSION['logged_in']) {
    $nachricht = 'Du bist bereits eingeloggt!';
}

if (isset($_POST['aktion']) && ($_POST['aktion'] == 'login')) {
    $login = trim($_POST['login']);
    $passwort = trim($_POST['passwort']);
    
    if (empty($login) || empty($passwort)) {
        $nachricht = 'Du musst alle Felder ausf&uuml;llen.<BR>';
    } else {
        $teilnehmer = ueberpruefePasswort($login, $passwort);
        
        if (! $teilnehmer) {
            $nachricht = 'Falsches Login/Passwort. Versuche es nochmal!<br>';
        }
        
        if ($nachricht == "") { // keine Fehler
            initSession($teilnehmer['id'], $login, $passwort);
            header("Location: anmeld-start.php");
            exit();
        }
    }
}
$msg = "";
if ($nachricht != "") {
    $msg = "			<b class=\"nachricht\">$nachricht</b>";
}
if ($debug != "") {
    if ($nachricht != "") {
        $msg .= "<br>";
    }
    $msg .= "			<b class=\"nachricht\">DEBUG: $debug</b>";
}

// header('Content-Type: text/html; charset=UTF-8');

$renderedHTML = <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css">
	<!--
	@import url(../../css/rm.css);
	-->
	</style>
	<title>{$rm_name_lang} Login</title>
	</head>
	<body>	
		<div class=main_block>
		<div class=rm_h1>Login zum Update der Pilotendaten {$rm_name_lang}</div>
		<div class=big_col_block><br>
{$msg}
			<form method="POST" name="join" action="{$_SERVER ['SCRIPT_NAME']}">
			
				<input type="hidden" name="aktion" value="login"> <input type="hidden" name="{session_name()}" value="{session_id()}">
			
				<table class="rm_no_borders" width="100%">
					<colgroup>
						<col width="20%">
						<col width="80%">
					</colgroup>
					<tr>
						<td class="td_1_r">Login:&nbsp;&nbsp;&nbsp;<img src="../../resources/graphics/icons/mem.gif"></td>
						<td class="td_1_l"><input type="text" name="login" value="{$login}"></td>
					</tr>
					<tr>
						<td class="td_1_r">Passwort:&nbsp;&nbsp;&nbsp;<img src="../../resources/graphics/icons/key.gif"></td>
						<td class="td_1_l"><input type="password" name="passwort" value="{$passwort}"></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td class="td_1_l"><input type="submit" value="Login">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Passwort vergessen?&nbsp;<input type="button" name="Verweis" value="Passwort zusenden" onClick="self.location.href='lostpw.php'"></td>
					</tr>
				</table>
			</form>
		</div>
EOT;

echo $renderedHTML;
?>
		<div class=rm_end></div>

<?php
include '../sponsoren/sponsorenblock.txt';
?>

</div>

</body>
</html>

