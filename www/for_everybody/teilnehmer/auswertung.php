<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
</head>

<body>
	<div class=main_block>
		<div class=rm_h1>Auswertung</div>
		<div class=col_block>


			<div class=rm_h2>Abgabe der IGC-Dateien</div>
			<div class=rm_text align="justify">
				Das Auslesen des Loggers wird nicht vom Auswertungsteam, sondern von den Piloten ausgef&uuml;hrt.
				Die IGC-Dateien k&ouml;nnen anschliessend auf der Webseite www.smbirrfeld.ch unter IGC Upload hochgeladen werden.
				Wer keinen eigenen PC dabei hat, kann die daf&uuml;r vorgesehenen PC's im Briefingraum benutzen.
				Wer die M&ouml;glichkeit hat, kann die IGC auch per E-Mail an die Auswerung verschicken. Insbesondere bei Landungen fern des Birrfeldes.
				<br> <b><font color="#FF0000">Achtung: IGC-Datei nach dem Auslesen auf keinen Fall umbenennen!</font></b>
			</div>

			<div class=rm_h2>Identifikation der IGC-Datei</div>
			<div class=rm_text align="justify">
				Damit die IGC-Datei eindeutig dem Piloten zugeordnet werden kann, bitte die <b><font color="#FF0000">LoggerID</font></b>
				(gem&auml;ss untenstehendem Beispiel) bei der Anmeldung vermerken oder	nachtr&auml;glich via Email an das OK senden.
			</div>


			<div class=rm_h2>LoggerId im Namen der IGC-Datei</div>
			<div class=rm_text>
				Die Zusammensetzung des Dateinamens wird anhand des folgenden
				Beispiels ersichtlich: <b>95A<font color="#FF0000">FADN</font>1
				</b>.igc<br>

				<table>
					<tr>
						<th class=th_1>Position</th>
						<th class=th_1>Bedeutung</th>
						<th class=th_1>Wert</th>
					</tr>
					<tr>
						<td class=td_1>1</td>
						<td class=td_1>Jahr</td>
						<td class=td_1>9 -&gt; 2009</td>
					</tr>
					<tr>
						<td class=td_1>2</td>
						<td class=td_1>Monat

						<td class=td_1>5 -&gt; Mai</td>
					</tr>
					<tr>
						<td class=td_1>3</td>
						<td class=td_1>Tag

						<td class=td_1>A -&gt; 10.</td>
					</tr>
					<tr>
						<td class=td_1>4-7</td>
						<td class=td_1><b><font color="#FF0000">LoggerId</font></b>

						<td class=td_1><b><font color="#FF0000">FADN</font></b></td>
					</tr>
					<tr>
						<td class=td_1>8</td>
						<td class=td_1>Flug</td>
						<td class=td_1>1 -&gt; 1. Flug</td>
					</tr>
				</table>
			</div>

		</div>
		<div class=lst_col_block>

			<div class=rm_h2>Loggereinstellung</div>
			<div class=rm_text align="justify">Aufzeichnungsintervall auf maximal
				10 Sekunden einstellen (optimal ist 4 bis 8 Sekunden).</div>
			<div class=rm_text>
				Im Logger sind folgende Angaben zu speichern:
				<ul>
					<li>Pilot</li>
					<li>Kennzeichen</li>
					<li>Wettbewerbsnummer</li>
					<li>Klasse</li>
				</ul>
			</div>

			<div class=rm_h2>Backup-Logger</div>
			<div class=rm_text>
				Als Backup-Logger sind nur noch IGC-Logger und Flarm zugelassen!
			</div>

			<div class=rm_h2>Motorsegler</div>
			<div class=rm_text align="justify">
				Ein Logger mit Motorlaufaufzeichnung ist vorgeschrieben. Siehe SM Reglement 5.1.3.4. f&uuml;r Details.
			</div>

<!--  
			<div class=rm_h2>Auswerteteam</div>
			<div class=rm_text>
				<table>
					<tr>
						<th class=td_1>Ren&eacute; Hunziker</th>
						<th class=td_1>Remo Marley</th>
					</tr>
					<tr>
						<th class=td_1><img src="../../resources/photos/organisation/rhunziker.JPG"	height="145px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Remo_Marley_middle.jpg"	height="145px" border="0" /></th>
					</tr>
				</table>
			</div>
-->
		</div>

		<div class=rm_end></div>

<?php
include '../sponsoren/sponsorenblock.txt';
?>
	</div>
</body>