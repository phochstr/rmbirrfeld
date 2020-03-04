<?php
require_once("../../../include/inc.php");

$renderedTable = <<<EOT
<html>
<head>
<link rel="stylesheet" media="screen" href="../../css/rm.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>RM Birrfeld 2019, Informationen f&uuml;r Teilnehmer, Aufbau</title>
</head>
<body>

<div class=main_block>
<div class=rm_h1>Aufbau</div>
<div class=big_col_block>

	<div class=rm_h2>Montagepl&auml;tze</div>
		<div class=rm_text>
			Die Montagepl&auml;tze befinden sich am s&uuml;dlichen Platzrand. Die Flugzeuge verf&uuml;gen, nach Klassen geordnet, &uuml;ber einen Standplatz f&uuml;r den Anh&auml;nger.
			In diesem Bereich k&ouml;nnen die Flugzeuge auch montiert &uuml;bernachten. Es ist darauf zu achten, dass der Zugang zu den Anh&auml;ngern 
			f&uuml;r die anderen Teilnehmenden immer gew&auml;hrt bleibt.
		</div>

	<div class=rm_h2>Montieren / Aufstellen / Komprimieren</div>
		<div class=rm_text>
			In der Regel wird montiert. Ausnahmen davon werden per WhatsApp und im Internet publiziert.
			Aufgestellt wird, sobald die Pistenrichtung klar ist (Haflinger mit Fahne am Pistenkopf).
			Dreissig Minuten vor dem Start wird komprimiert.
		</div>

	<div class=rm_h2>Wasserballast</div>
		<div class=rm_text>
			Wasserballast ist bis zum zugelassenen Gesamtgewicht erlaubt. 
			Ausnahmen werden rechtzeitig kommuniziert.
		</div>



	<div class=rm_h2>Durchsagen der Konkurrenzleitung</div>
		<div class=rm_text>
			Durchsagen der Konkurrenzleitung erfolgen auf der Omega-Frequenz. 
			In bestimmten F&auml;llen werden wir Mitteilungen auch per WhatsApp versenden (z.B. Startverschiebungen).
		</div>

	<div class=rm_h2>Privatfahrzeuge auf der Piste</div>
		<div class=rm_text>
			Privatfahrzeuge sind auf der Piste ausschliesslich f&uuml;r den Transport der Flugzeuge zum Startplatz zugelassen. 
			W&auml;hrend des Flugbetriebs sind Fahrten auch am Pistenrand nur in Absprache mit dem Flugdienstleiter erlaubt.
		</div>

	<div class=rm_h2>Fahrzeuge im Flugplatzbereich</div>
		<div class=rm_text>
			Bitte beachten, dass im unmittelbaren Bereich
			s&uuml;dlich Hangar 1,2,3 zu keiner Zeit Fahrzeuge abgestellt werden d&uuml;rfen.
			Die Teilnehmer werden gebeten ihre Fahrzeuge auf dem Parkplatz
			Pistenkopf 08 stehen zu lassen und zu Fuss zum Briefing zu kommen.
		</div>


	</div>
	<div class=rm_end></div>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo $renderedTable;

include '../sponsoren/sponsorenblock.txt';
echo <<<EOT
	</div>
	
</body>
</html>
EOT;
?>
