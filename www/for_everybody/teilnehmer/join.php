<?php
session_start();
error_reporting(E_ALL);
// print_r($_SESSION);
// print_r($_POST);
require_once ("../../../include/inc.php");
require_once ("../../../include/dblib.inc.php");
$nachricht = "";
$login = "";
$passwort = "";
$pass2 = "";

if (isset($_POST['logged_in']) && $_SESSION['logged_in']) {
    $nachricht = "Du bist bereits eingeloggt!";
    header("Location: anmeld-start.php");
}

if (isset($_POST['aktion']) && $_POST['aktion'] == "join") {
    $login = trim($_POST['login']);
    $passwort = trim($_POST['passwort']);
    $pass2 = trim($_POST['pass2']);
    
    if (empty($login))
        $nachricht .= "F&uuml;lle login aus!<BR>\n";
    if (empty($passwort))
        $nachricht .= "F&uuml;lle passwort aus<BR>\n";
    if (empty($pass2))
        $nachricht .= "F&uuml;lle passwort best&auml;tigen aus!<BR>\n";
    if ($passwort != $pass2)
        $nachricht .= "Die beiden Passworteingaben waren nicht identisch. Bitte wiederholen.<br>\n";
    
    if (holeDS($rm_tbl_teilnehmer, "login", $login)) {
        $nachricht .= "Login <span style=color:red>" . $login . "</span> ist leider schon vergeben. Versuche bitte ein anderes.<br>\n";
    }
    if ($nachricht == "") { // keine Fehler. create user, init session, and go to userdata mask
        $id = neuerBenutzer($login, $passwort);
        initSession($id, $login, $passwort);
        header("Location: update-form.php");
        exit();
    }
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
<title><?php echo $rm_name_lang?> Anmeldungen</title>
</head>

<body>

	<table class="body" cellspacing="0" cellpadding="0">
		<tr valign="middle" align="center">
			<td>


				<table border="0" cellspacing="0" cellpadding="0">

					<tr>
						<td>

							<div class=rm_h1>Registrierung / Anmeldung <?php print $rm_name_lang; ?>&nbsp;&nbsp;&nbsp;&nbsp;<small>(Schritt
									2 von 3)</small>
							</div> <br>
				Um sich f&uuml;r die <?php echo $rm_name_kurz ?> einschreiben zu
				k&ouml;nnen, musst du dich zuerst einmalig <b>registrieren</b>.<br>
							Das Feld <b>Login</b> kannst du frei w&auml;hlen, z.B. aus dem
							Vor- und Nachnamen.<br> <br> Diese Daten werden gespeichert und
							sind <b>f&uuml;r sp&auml;tere RM's</b> falls n&ouml;tig wieder
							abruf- und ver&auml;nderbar!<br> <br> W&auml;hle ein eigenes
							Passwort aus. Notiere Dir <b>Login + Passwort</b>. Es wird Dir <b>nicht</b>
							zugeschickt!<br> <br> Sp&auml;ter kannst Du mit diesem
							Login/Passwort Deine Angaben jederzeit &auml;ndern.
							<hr>

				<?php
    if ($nachricht != "")
        print "<b class=\"nachricht\">$nachricht</b>";
    ?>

				<form method="POST" name="join"
								action="<?php $_SERVER['SCRIPT_NAME']; ?>">
								<input type="hidden" name="aktion" value="join"> <input
									type="hidden" name="<?php print session_name() ?>"
									value="<?php print session_id() ?>">

								<table border="0" cellspacing="0" cellpadding="0">

									<tr>
										<td width="170px"><img
											src="../../resources/graphics/icons/mem.gif" width="9"
											height="13" border="0" alt=""> Login:</td>
										<td><input type="text" name="login"
											value="<?php print $login ?>"></td>

									</tr>

									<tr>
										<td width="170px"><img
											src="../../resources/graphics/icons/key.gif" width="9"
											height="15" border="0" alt=""> Passwort:</td>
										<td><input type="password" name="passwort"
											value="<?php print $passwort ?>"></td>
									</tr>

									<tr>
										<td width="170px"><img
											src="../../resources/graphics/icons/key.gif" width="9"
											height="15" border="0" alt=""> Passwort wiederholen:</td>
										<td><input type="password" name="pass2" value=""></td>
									</tr>

									<tr>
										<td colspan="2"><br> <input type="submit" value="Registieren"></td>

									</tr>
								</table>

							</form>
							<hr>
						</td>
					</tr>
				</table>
				<table border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td align=center><input type="button" name="goback"
							value="zur&uuml;ck zur Auswahl"
							onClick="self.location.href='./anmeld-start.php'"></td>
					</tr>
				</table>

			</td>
		</tr>
	</table>
</body>
</html>
