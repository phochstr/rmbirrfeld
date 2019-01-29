<?php
require_once ("../../include/inc.php");
require_once ("../../include/dblib.inc.php");
require_once ("../../include/functions.php");

$renderedSelection = '';
$select = "SELECT DISTINCT name, vorname, jahrgang, mail, phone, wohnort, gruppe FROM {$rm_tbl_einsaetze} ORDER BY name, vorname, wohnort, gruppe";
$result = DBQuery($select);
$row = DBFetchRow($result);
$i = 0;
while ($row) {
    $renderedSelection .= "<option>" . "{$i},{$row[0]},{$row[1]},{$row[5]},{$row[6]}" . "</option>\n";
    $row = DBFetchRow($result);
    $i += 1;
}


// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo <<< EOT
<html>
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<style type="text/css"><!--@import url(../css/rm.css);--></style>
	</head>
	<body>
		<div class=rm_h1>�ndern von Einsatzdaten</div>
		<br>
		<div class=rm_text>
		W�hle die Person aus, f�r welche du eine �nderung vornehmen m�chstest.
		</div>
		<br>
		<form method="POST" action="../for_everybody/helfer/helfer_einsatz.php">
			<select size=1 name="helfer">
				{$renderedSelection}
			</select>
			<input type=hidden name=submit value="aendern">
			<input type=submit name=aendern value="&auml;ndern">
		</form>
	</body>
</html>

EOT;

?>


