<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<link rel="stylesheet" media="screen" href="../../css/rm.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>SM Birrfeld 2018, Informationen für Teilnehmer, Administration</title>
</head>
<body>

	<div class=main_block>
		<div class=rm_h1>Administration</div>
		<div class=col_block>
			<div class=rm_h2>Termine</div>
			<div class=rm_text>
				<table>
					<tr>
						<th class=th_1>Anmeldeschluss RM</th>
						<td class=td_1 colspan=2>Eröffnungsbriefing</td>
					</tr>
					<tr>
						<th class=th_1>Anmeldeschluss SM</th>
						<td class=td_1 colspan=2>Eröffnungsbriefing</td>
						
					</tr>
					<tr>
						<th class=th_1>Eröffnungszeremonie</th>
						<td class=td_1>Freitag, 15. Juni 2018</td>
						<td class=td_1_r>18:00</td>
					</tr>
					<tr>
						<th class=th_1>Eröffnungsbriefing</th>
						<td class=td_1>Freitag, 15. Juni 2018</td>
						<td class=td_1_r>20:00</td>
					</tr>
                    <tr>
						<th class=th_1>T&auml;gliches Briefing</th>
						<td class=td_1>ab 16. Juni 2018</td>
						<td class=td_1_r>10:00</td>
					</tr>
					<tr>
						<th class=th_1>Wettbewerbstage RM</th>
						<td class=td_1>16., 17., 23. und 24. Juni 2018</td>
						<td class=td_1_r></td>
					</tr>
					<tr>
						<th class=th_1>Wettbewerbstage SM</th>
						<td class=td_1>16. bis 24. Juni 2018</td>
						<td class=td_1_r></td>
					</tr>
					<tr>
						<th class=th_1>Abschlussabend</th>
						<td class=td_1>23. Juni 2018</td>
						<td class=td_1_r>20:00</td>
					</tr>
					<tr>
						<th class=th_1>Siegerehrung</th>
						<td class=td_1>24. Juni 2018</td>
						<td class=td_1_r>20:00</td>
					</tr>
				</table>
			</div>

			<div class=rm_h2>Gebühren [CHF]</div>
			<div class=rm_text>
				<table>
						<th class=th_1></th>
						<td class=td_1_r>Normal</td>
						<td class=td_1_r>Junioren</td>
					<tr>
						<th class=th_1>Nenngeld RM</th>
						<td class=td_1_r>150.00</td>
						<td class=td_1_r>80.00</td>
					</tr>
					<tr>
						<th class=th_1>Rückholdienst RM</th>
						<td class=td_1_r>100.00</td>
						<td class=td_1_r>50.00</td>
					</tr>
					<tr>
					</tr>
					<tr>
						<th class=th_1>Nenngeld SM</th>
						<td class=td_1_r>250.00</td>
						<td class=td_1_r>125.00</td>
					</tr>
					<tr>
						<th class=th_1>Rückholdienst SM</th>
						<td class=td_1_r>200.00</td>
						<td class=td_1_r>100.00</td>
					</tr>
					<tr>
					</tr>
					<tr>
						<th class=th_1>Camping RM pauschal</th>
						<td class=td_1_r>50.00</td>
						<td class=td_1_r>25.00</td>
					</tr>
					<tr>
						<th class=th_1>Camping SM pauschal</th>
						<td class=td_1_r>100.00</td>
						<td class=td_1_r>50.00</td>
					</tr>

				</table>
			</div>
			<div class=rm_h2>Camping</div>
			<div class=rm_text>
				Die Kosten für das Campieren werden pro Mannschaft erhoben, unabhängig davon wie viele Personen das sind und wie viele Zelte, Wohnwagen oder Wohnmobile.
			</div>

			<div class=rm_h2>Überweisen statt Barzahlung</div>
			<div class=rm_text>
				Bitte die Beträge für das Nenngeld, Camping und den Rückholdienst im Vorfeld überweisen.
				Die Kosten für Schlepps werden den Teilnehmenden von der Flugschule Birrfeld AG in Rechnung gestellt.
				Teilnehmer aus dem Ausland sollen die Beträge in Bar mitbringen, da sonst unnötige Kosten für die Überweisung anfallen.
			</div>
			
EOT;
switch ($rm_ausrichter) {

    case "SFB":
        $renderedTable .= <<<EOT
			<div class=rm_h2>Überweisung</div>
			<div class=rm_text>
				Einzahlung für: <br /> <b>Segelfluggruppe Birrfeld<br /> Flugplatz
					Birrfeld<br /> 5242 Lupfig
				</b>
			</div>
			<div class=rm_text>
				PC-Konto: <b>80-56214-3, Vermerk RM{$rm_year}</b>
			</div>
			<div class=rm_text>
				IBAN: <b>CH46 0900 0000 8005 6214 3</b>
			</div>
EOT;
	   break;
    case "AFG":
        $renderedTable .= <<<EOT
			<div class=rm_h2>Überweisung</div>
			<div class=rm_text>
				Einzahlung für: <br /> <b>Akademische Fluggruppe<br /> <br /> 8000 Zürich
				</b>
			</div>
			<div class=rm_text>
				PC-Konto: <b>80-25071-6, Vermerk RM{$rm_year}</b>
			</div>
			<div class=rm_text>
				IBAN: <b>CH33 0900 0000 8002 5071 6</b>
			</div>
EOT;
	   break;			    
    case "Lenzburg":
        $renderedTable .= <<<EOT
			<div class=rm_h2>Überweisung</div>
			<table>
				<tr>
					<th class=th_1>Einzahlung für</th>
					<td class=td_1>Schweizermeisterschaft 2018<br>Segelfluggruppe Lenzburg<br>5600 Lenzburg</td>
				</tr>
				<tr>
					<th class=th_1>Bank</th>
					<td class=td_1>Hypothekarbank Lenzburg AG</td>
				</tr>
				<tr>
					<th class=th_1>Clearing-Nummer</th>
					<td class=td_1>8307</td>
				</tr>
				<tr>
					<th class=th_1>Swift-Coce</th>
					<td class=td_1>HYPLCH22</td>
				</tr>
				<tr>
					<th class=th_1>IBAN</th>
					<td class=td_1>CH57 0830 7000 0512 2736 3</td>
				</tr>
				<tr>
					<th class=th_1>Vermerk</th>
					<td class=td_1>SM/RM {$rm_year} + WKZ</td>
				</tr>
			</table>
EOT;
        break;				
}
$renderedTable .= <<<EOT
		</div>
		<div class=lst_col_block>

			<div class=rm_h2>Dokumentenkontrolle</div>
			<div class=rm_text>
				Wir setzen voraus, dass ihr g&uuml;ltige Ausweise besitzt, &uuml;ber entsprechendes Training verf&uuml;gt und 
				dass alle notwendigen Papiere f&uuml;r das Flugzeug vorhanden sind. Die Verantwortung liegt bei den Teilnehmern. 
				<br/>
				Das Reglement verlangt, dass die Teilnehmenden eine g&uuml;ltige Sportlizenz besitzen. 
				Das m&uuml;ssen wir pr&uuml;fen. Bitte weisst diese vor dem Er&ouml;ffnungsbriefings beim Infocorner vor.
			</div>
				
			<div class=rm_h2>Aussenlandem&ouml;glichkeiten</div>
			<div class=rm_text>Die Teilnehmenden sind gebeten, sich mit den Aussenlandem&ouml;glichkeiten im Wettbewerbsgebiet vertraut zu machen.
				Wir empfehlen die bekannten Dokumentationen des s&uuml;dlichen und n&ouml;rdlichen Schwarzwaldes sowie der Alpen und Voralpen. 
				Wir weisen auf die Unverbindlichkeit dieser Dokumentationen hin.
			</div>

EOT;
$renderedTable .= <<<EOT

	
		<div class=rm_h2>Die Jury</div>
		<div class=rm_text>
		<table width=100%>
			<tr>
				<th class=td_1_c><b>Präsident<br>Thomas Frey</th>
				<th class=td_1_c><b>Mitglied<br>Urs Isler</th>
				<th class=td_1_c><b>Mitglied<br>Dirk Reich</th>
			</tr>
			<tr>
				<td class=td_1_c><img src="../../resources/photos/organisation/Thomas_Frey_middle.jpg" height="150"></td>
				<td class=td_1_c><img src="../../resources/photos/organisation/Urs_Isler_middle.jpg" height="150"></td>
				<td class=td_1_c><img src="../../resources/photos/organisation/Dirk_Reich_middle.jpg" height="150"></td>
			</tr>
		</table>
		</div>

		<div class=rm_h2>Die Klassensprecher</div>
		<div class=rm_text>
		<table width=100%>
			<tr>
				<td class=td_1_c><b>gem. offene Klasse</b><br>Gabriel Rossier</td>
				<td class=td_1_c><b>gem. 15m-Klasse</b><br>David Leemann</td>
			</tr>
			<tr>
				<td class=td_1_c><img src="../../resources/photos/teilnehmer/Gabriel_Rossier_middle.jpg" height="150"></td>
				<td class=td_1_c><img src="../../resources/photos/organisation/David_Leemann.jpg" height="150"></td>
			</tr>
		</table>
		</div>
	</div>
EOT;

echo $renderedTable;
?>

	<div class=rm_end></div>

<?php
include '../sponsoren/sponsorenblock.txt';
?>
