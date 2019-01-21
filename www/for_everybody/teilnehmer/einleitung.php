<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<link rel="stylesheet" media="screen" href="../../css/rm.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>SM Birrfeld 2018, Informationen für Teilnehmer, Willkommen</title>
</head>
<body>

<div class=main_block>
	<div class=rm_h1>Willkommen</div>
	<div class=big_col_block>
		<div class=rm_h2>Willkommen auf dem Birrfeld</div>
		<div class=rm_text>
		Das Birrfeld heisst die Piloten und ihre Helfer herzlich willkommen. 
		Wir wünschen uns einen spannenden Wettbewerb auf hohem sportlichen Niveau mit interessanten und lehrreichen Flügen. 
		Sicherheit ist unser höchstes Gebot. Alle Beteiligten sind aufgerufen, uns in diesem Bestreben zu unterstützen.
		</div>

		<div class=rm_h2>Ferien auf dem Flugplatz</div>
		<div class=rm_text>
		Für die SM/RM Birrfeld 2018 gilt das Motto: Ferien auf dem Flugplatz. Darum wird genügend Platz für Camping vorhanden sein. Ebenso saubere, getrennte Duschen und Toiletten.
		Wir hoffen, dass viele Teilnehmer und Helfer von diesem Angebot Gebrauch machen, sodass in der SM City auch zu später Stunde das Leben noch pulsiert.
		Das Restaurant hat täglich von 08:00 bis 23:00 Uhr geöffnet. Ab 20:00 ist die Bar offen. Junge und junggebliebene servieren exotische Kreationen.
		Am Abend können wir wahlweise Kinofilme oder Spiele der Fussball-WM zeigen.
		Zudem kann man sich am Töggelikasten heisse Matches liefern oder am Modelflugsimulator sein Können demonstrieren.
		Oder mann macht es sich in der Launch gemühtlich und geniesst ein kühles Bier.
		</div>

		<div class=rm_h2>Anregungen der Teilnehmenden</div>
		<div class=rm_text>
		Für Anregungen im Vorfeld der SM sind wir dankbar.
		Während des SM wenden sich Teilnehmende an die Klassensprecher,
		welche die Anregungen an die Wettbewerbsleitung weiterleiten.
		</div>

		<div class=rm_h2>Reglemente</div>
		<div class=rm_text>
			Es gelten das aktuelle SM Reglement des SFVS sowie die relevanten Teile des Sporting Code der FAI.
			Diese werden konsequent angewandt! Spielraum wird zu Gunsten der Teilnehmenden genutzt.
			Es ist die Aufgabe der Teilnehmenden über genügend Kenntnisse der Reglemente zu verfügen. Bei Fragen stehen wir natürlich zur Verfügung 
			und werden auf spezielle Punkte und Neuerungen hinweisen. 
		</div>
		
		<div class=rm_h2>Rückholservice</div>
		<div class=rm_text>
			Wir bieten einen Rückholservice an. Autoschlüssel beim Infocorner abgeben und bei Bedarf anrufen. 
			Wer diesen Dienst beanspruchen möchte, bezahlt pauschal und im Voraus. Es fallen keine weiteren Kosten an. 
			Wurde der Dienst während der RM/SM nie	benötigt, werden CHF 50.00 (RM), bzw. CHF 100.00 zurückerstattet.
			Junioren erhalten bei nicht Benützung den vollen Betrag zurück.
			Wir vermitteln nur den Rückholer. Das Fahrzeug ist durch die Teilnehmenden zu stellen und muss in einwandfreiem Zustand sein. 
			Die Versicherung ist Sache der Teilnehmenden. Der Organisator lehnt jede Haftung für Schäden im Zusammenhang mit dem Service ab.
		</div>

		<div class=col_block>
			<table><tr>
			<td><div class=rm_h2>Für&nbsp;das&nbsp;OK</div><div class=rm_text>Thomas Schiesser</div></td>
			<td><img src="../../resources/photos/organisation/Thomas_Schiesser_middle.jpg" height="175"></td>
			</tr></table>
		</div>

		<div class=lst_col_block>
			<table><tr>
			<td text-align=top><div class=rm_h2>Für&nbsp;die&nbsp;Konkurrenzleitung</div><div class=rm_text>Richard Hächler</div></td>
			<td><img src="../../resources/photos/organisation/Richard_Haechler_Form_middle.jpg" height="175"></td>
			</tr></table>
			</div>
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
