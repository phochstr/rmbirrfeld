<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");
require_once ("../../include/functions.php");


$teilnehmerListe = new Teilnehmer();

$renderedTable = '';
$cnt = 0;
$renderedTable .= <<<EOT
					<table border=0>
						<tr>
							<th class=th_1>Teilnehmer</td>
							<th class=th_1>Adresse</td>
							<th class=th_1>E-Mail</td>
							<th class=th_1>Mobile P</td>
						</tr>
EOT;

foreach ($teilnehmerListe->list as $teilnehmer) 
{
	if ($teilnehmer['rmactiv'] == 'ja') continue;
	$pilot 					= $teilnehmer['name'] . " " . $teilnehmer['vorname'];
	$adresse 				= $teilnehmer['adresse'].", " .$teilnehmer['plz']." ".$teilnehmer['wohnort'];
	$email		 			= $teilnehmer['email'];
	$mobil_p		 		= $teilnehmer['mobp'];
	
	$renderedTable .= <<<EOT
						<tr>
							<form method="POST" name="speichern" action="teilnehmerdaten.php">
								<td class=td_1>{$pilot}</td>
								<td class=td_1>{$adresse}</td>
								<td class=td_1>{$email}</td>
								<td class=td_1>{$mobil_p}</td>
							</form>
						</tr>
EOT;
}

$renderedTable .= <<<EOT
					</table>
					<br>
EOT;



$renderedTable = encodeToUtf8($renderedTable);
// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------
header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">
		<!--
		@import url(../css/rm.css);

		-->
		input {
			font-size: 10px;
			line-height: 10px;
			padding: 0px;
			margin: 0px;
		}
		</style>
		<title>Auswertung - RM Birrfeld</title>
	</head>
	<body>
		<div class=main_block>
			<div class=rm_h1>Ehemalige Teilnehmer</div>
			<div class=big_col_block>
				<table>
					<tr>
						<td valign=top>{$renderedTable}</td>
					</tr>
				</table>
			</div>
			<div class=rm_end></div>
		<div class=rm_sponsor></div>
		</div>
	</body>
</html>
EOT;

?>