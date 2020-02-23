<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<link rel="stylesheet" media="screen" href="../../css/rm.css">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>RM Birrfeld 2019, Informationen f&uuml;r Teilnehmer, Administration</title>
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
						<td class=td_1 colspan=2><b>Am Er&ouml;ffnungsbriefing</b></td>
					</tr>
					<tr>
						<th class=th_1>Er&ouml;ffnungsbriefing</th>
EOT;

$renderedTable .= <<<EOT
						<td class=td_1>Freitag, 29. Mai ${$rm_year}</td>
EOT;

$renderedTable .= <<<EOT
						<td class=td_1_r>09:30</td>
					</tr>
                    <tr>
						<th class=th_1>T&auml;gliches Briefing</th>
						<td class=td_1>ab 30. Mai ${$rm_year}</td>
						<td class=td_1_r>10:00</td>
					</tr>
					<tr>
						<th class=th_1>Wettbewerbstage RM</th>
						<td class=td_1>${$rm_datum}</td>
						<td class=td_1_r></td>
					</tr>
					<tr>
						<th class=th_1>Siegerehrung</th>
						<td class=td_1>1. Juni ${$rm_year}</td>
						<td class=td_1_r>ca. 20:00</td>
					</tr>
				</table>
			</div>

			<div class=rm_h2>Preise</div>
			<div class=rm_text>
				<table>
						<th class=th_1>Nenngeld</th>
						<td class=td_1_r>Senior</td>
						<td class=td_1_r>Junior</td>
					<tr>
						<th class=th_1>Nenngeld RM</th>
						<td class=td_1_r>CHF ${$rm_nenngeld_senior}.-</td>
						<td class=td_1_r>CHF ${$rm_nenngeld_junior}.-</td>
					</tr>
					<tr>
						<th class=th_1>Camping</th>
						<td class=td_1_r>CHF ${$rm_camping_senior}.-</td>
						<td class=td_1_r>CHF ${$rm_camping_junior}.-</td>
					</tr>
<!--
					<tr>
						<th class=th_1>R&uuml;ckholservice</th>
						<td class=td_1_r>CHF ${$rm_rueckholen_senior}.-</td>
						<td class=td_1_r>CHF ${$rm_rueckholen_junior}.-</td>
					</tr>
-->
					<tr>
					</tr>
				</table>
			</div>
			<div class=rm_text>
                Barzahlung: 
                <ol>
                    <li>Zuschlag von CHF ${$rm_barzuschlag}.-</li>
                    <li>Bezahlung vor dem ersten Briefing am Infocorner ab 08:00 Uhr!</li>
                </ol>
            </div>

			<div class=rm_h2>&Uuml;berweisen statt Barzahlung</div>
			<div class=rm_text>
				Bitte die Betr&auml;ge f&uuml;r das Nenngeld, Camping und den R&uuml;ckholdienst im Vorfeld &Uuml;berweisen.
				Die Kosten f&uuml;r Schlepps werden den Teilnehmenden von der Flugschule Birrfeld AG in Rechnung gestellt.
				Teilnehmer aus dem Ausland sollen die Betr&auml;ge in Bar mitbringen, da sonst unn&ouml;tige Kosten f&uuml;r die &Uuml;berweisung anfallen.
			</div>
			
EOT;
switch ($rm_ausrichter) {

    case "AFG":
        $renderedTable .= <<<EOT
			<div class=rm_h2>&Uuml;berweisung</div>
			<div class=rm_text>
				Einzahlung f&uuml;r: <br /> <b>Akademische Fluggruppe<br />8000 Z&uuml;rich
				</b>
			</div>
			<div class=rm_text>
				PC-Konto: <b>80-25071-6, Vermerk RM {$rm_year} sowie Name &amp; WKZ</b>
			</div>
			<div class=rm_text>
				IBAN: <b>CH33 0900 0000 8002 5071 6</b>
			</div>
EOT;
	   break;			    
    case "Lenzburg":
        $renderedTable .= <<<EOT
			<div class=rm_h2>&Uuml;berweisung</div>
			<table>
				<tr>
					<th class=th_1>Einzahlung f&uuml;r</th>
					<td class=td_1>Schweizermeisterschaft {$rm_year}<br>Segelfluggruppe Lenzburg<br>5600 Lenzburg</td>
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
    case "SFB":
        $renderedTable .= <<<EOT
			<div class=rm_h2>&Uuml;berweisung</div>
			<div class=rm_text>
				Einzahlung f&uuml;r: <br /> <b>Segelfluggruppe Birrfeld<br /> Flugplatz
					Birrfeld<br /> 5242 Lupfig
				</b>
			</div>
			<div class=rm_text>
				PC-Konto: <b>80-56214-3, Vermerk RM {$rm_year}</b>
			</div>
			<div class=rm_text>
				IBAN: <b>CH46 0900 0000 8005 6214 3</b>
			</div>
EOT;
        break;
        
    default:
    	echo "<div class=error>Ausrichter nicht korrekt gesetzt in inc.php - nicht gefunden in administration.php</div>";
    	break;
    	
}
$renderedTable .= <<<EOT
		</div>
		<div class=lst_col_block>
			<div class=rm_h2>Dokumentenkontrolle</div>
			<div class=rm_text>
				Wir setzen voraus, dass ihr g&uuml;ltige Ausweise besitzt, und &uuml;ber das vorgeschriebene Training verf&uuml;gt. Auch nehmen wir an,
				dass alle notwendigen Papiere f&uuml;r das Flugzeug vorhanden sind. Die Verantwortung liegt bei den Teilnehmern. Wir werden
				das nicht kontrollieren.
				<br/>
				Das Reglement verlangt, dass Ihr f&uuml;r die Teilnahme eine g&uuml;ltige Sportlizenz besitzt. Folgende Dokumente sind vor dem ersten Briefing beim Infocorner vorzuweisen (ab 08:00):
			</div>
			<li class=rm_text>Sportlizenz</li>			
			<div class=rm_h2>Reglemente</div>
			<div class=rm_text>Die RM wird nach den g&uuml;ltigen SM/RM Reglemente des SFVS durchgef&uuml;hrt.
			Bitte beachten, dass die Reglemente auf 2019 leicht angepasst wurden:
			</div>
			<div class="sidebarlink"><b><a	href="https://www.segelflug.ch/sport/reglemente/" target="_blank">SM Reglemente</a></b></div>			
			<div class=rm_h2>Aussenlandem&ouml;glichkeiten</div>
			<div class=rm_text>Die Teilnehmenden sind gebeten, sich mit den Aussenlandem&ouml;glichkeiten im Wettbewerbsgebiet vertraut zu machen.
				Wir empfehlen die bekannten Dokumentationen des s&uuml;dlichen und n&ouml;rdlichen Schwarzwaldes sowie der Alpen und Voralpen. 
				Wir weisen auf die Unverbindlichkeit dieser Dokumentationen hin.
			</div>
EOT;
$renderedTable .= <<<EOT

<!--	
		<div class=rm_h2>Die Jury</div>
		<div class=rm_text>
		<table width=100%>
			<tr>
				<th class=td_1_c><b>Pr&auml;sident<br>Thomas Frey</th>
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
-->

<!--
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
-->
	</div>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo $renderedTable;
?>

	<div class=rm_end></div>

<?php
include '../sponsoren/sponsorenblock.txt';
?>
