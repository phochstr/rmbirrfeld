<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<link rel="stylesheet" media="screen" href="../../css/rm.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>RM Birrfeld 2019, Informationen f&uuml;r Teilnehmer, Willkommen</title>
</head>
<body>

<div class=main_block>
	<div class=rm_h1>Landungen in Deutschland</div>
	<div class=big_col_block>
		<div class=rm_h2>Unliebsame Ereignisse</div>
		<div class=rm_text>
		Nach den unliebsamen Ereignissen vor einigen Jahren, haben wir im Vorfeld den Kontakt gesucht mit den zuständigen Hauptzollämter.
		Wir wollen sicherstellen, dass klar ist, wie vorgegangen werden muss, sollte anlässlich der RM eine Landung auf deutschem Gebiet notwendig werden.
		Nachfolgen die Antwort:<br/><b>
		Im Jahr 2014 war der Streckenflugausweis Gegenstand einer rechtlichen Überprüfung durch das deutsche Bundesministerium der Finanzen.
		Dabei wurde festgestellt, dass die nationalen Regelungen zum Streckenflugausweis aus dem Jahr 1971 bereits seit 1994 mit Inkrafttreten
		des damaligen EU-Zollrechts nicht mehr vereinbar und somit nicht mehr rechtsgültig sind. Es gibt schlichtweg keinen Streckenflugausweis mehr.
		Die alten nationalen Regelungen aus 1971 sind nicht mit EU-Recht vereinbar.
		<br/><br/>
		Der EU-Gesetzgeber hat jedoch erkannt, dass Notsituationen entstehen können, in denen Luftfahrzeuge infolge eines unvorhergesehenen Ereignisses oder höherer Gewalt
		zur unplanmäßigen Landung auf einem zollrechtlich nicht zugelassenen Flugplatz gezwungen sind. Die Zollbehörden sind jedoch über die Landung unverzüglich zu unterrichten. </b>
		<br/><br/>
		Für uns sind die Hauptzollämter Karlsruhe, Lörach, Singen und Ulm relevant. Von diesen Stellen haben wir jeweils eine oder mehrer Telefonnummern erhalten.
		Im Falle einer Aussenladung, kann man entsprechend dem Landeort eine der folgenden Nummern anrufen und die Landung melden:
		</br></br>
		
		<table>
			<tr><th class="th_1">Karlsruhe</th><td class="td_1">+49 7213 710 311</td><td class="td_1"></td><tr>
			<tr><th class="th_1">Lörach</th><td class="td_1">+49 7621 6869 1600</td><td class="td_1"></td><tr>
			<tr><th class="th_1">Singen/Waldshut</th><td class="td_1">+49 7751 873 60</td><td class="td_1"></td><tr>
			<tr><th class="th_1">Singen/Konstanz</th><td class="td_1">+49 7531 124 260</td><td class="td_1"></td><tr>
			<tr><th class="th_1">Ulm</th><td class="td_1">+49 7319 6481 407</td><td class="td_1">oder</td><tr>
			<tr><th class="th_1">Ulm</th><td class="td_1">+49 7319 6481 440</td><td class="td_1"></td><tr>
			<tr><th class="th_1">Ulm</th><td class="td_1">+49 7541 284 625</td><td class="td_1">Ausserhalb der Bürozeiten</td><tr>
		</table>
		</br>
		<b>Immer den Namen des Zollbeamten notieren!</b>
		</br></br>
		<img border="0" src="../../resources/graphics/organisation/hza_map.png" width="500"></br>
 		</div>
 		
 		
EOT;
echo $renderedTable;
?>

	<div class=rm_end></div>

<?php
include '../sponsoren/sponsorenblock.txt';
?>

</div>
</body>
</html>
