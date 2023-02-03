<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
	<div class=rm_h1>Willkommen</div>
	<div class=big_col_block>
		<div class=rm_h2>Willkommen auf dem Birrfeld</div>
		<div class=rm_text>
			Die {$rm_ausrichter_lang} heisst die Piloten und ihre Helfer herzlich willkommen.<br />
			Wir w&uuml;nschen uns einen spannenden Wettbewerb auf hohem sportlichen Niveau mit interessanten und lehrreichen Fl&uuml;gen.</br>
			Sicherheit ist unser h&ouml;chstes Gebot.</br>
			Bitte unterst&uuml;tzt uns in diesem Bestreben!
		</div>
		<div class=rm_h2>Team-Klasse</div>
		<div class=rm_text>
			An der RM-Birrfeld wird dieses Jahr eine Team-Klasse gef&uuml;hrt. Diese soll den Einstieg in die Wettbewerbsfliegerei erleichtern. 
			Sinn ist es, den gemeinsamen Streckenflug zu f&ouml;rdern und interessierte Piloten an Wettbewerbe heranzuf&uuml;hren. 
			<p/>
			<ul>
				<li>Es steht ein Betreuer f&uuml;r Beratung und Tipps zur Verf&uuml;gung</li>
				<li>Separate Wertung als gemischte Klasse mit Indexpunkten nach RM-Reglement</li>
				<li>Angepasste Aufgaben</li>
				<li>Mehrere Piloten k&ouml;nnen tageweise abwechseln</li>
				<li>Einsitzer oder Doppelsitzer</li>
				<li>Kein Wasserballast</li>
			</ul>
		</div>
		<div class=rm_h2>Campieren an der RM</div>
		<div class=rm_text>
			W&auml;hrend des Wettbewerbes besteht die M&ouml;glichkeit auf dem Flugplatz zu campieren.<br />
			Es ist nicht geplant, elektrische Energie bereitzustellen.<br />
			Sanit&auml;re Einrichtungen befinden sich im RM-Dorf.
		</div>
		<div class=rm_h2>Fahrzeuge im Flugplatzbereich</div>
		<div class=rm_text>
			Stellt bitte niemals Fahrzeuge im unmittelbaren Bereich der s&uuml;dlichen Hangars 1,2,3 ab!<br />
			Lasst Eure Fahrzeuge auf dem Parkplatz s&uuml;dlich Pistenkopf 08 stehen und kommt zu Fuss ins JSM/RM Dorf.
		</div>
		<div class=rm_h2>Zufahrt zum Segelflugbereich</div>
		<div class=rm_text>
			Der Segelflugbereich kann nur noch via westliche Seite des Platzes und Pistenkopf 08 erreicht werden.<br />
			Der Weg s&uuml;dlich des Platzes ist die einzige Verbindung zu Pistenkopf 26.
		</div>
EOT;
if ($rm_angebot_rueckholer) {
    $renderedHTML .= <<<EOT
		<div class=rm_h2>R&uuml;ckholservice</div>
		<div class=rm_text>
			Wir bieten einen R&uuml;ckholservice an. Autoschl&uuml;ssel beim Infocorner abgeben und bei Bedarf anrufen.<br />
			Wer diesen Dienst beanspruchen m&ouml;chte, bezahlt pauschal und im Voraus. Es fallen keine weiteren Kosten an.<br />
			Wurde der Dienst w&auml;hrend der RM/SM nie	ben&ouml;tigt, wird der halbe Preis zur&uuml;ckerstattet.<br />
			Wir vermitteln nur den R&uuml;ckholer. Das Fahrzeug stellt Ihr. Es muss in einwandfreiem Zustand sein und gen&uuml;gend Energievorrat haben.<br />
			Die Versicherung ist Eure Sache. Wir lehnen jede Haftung f&uuml;r Sch&auml;den im Zusammenhang mit dem Service ab.
		</div>
EOT;
}

$renderedHTML .= <<<EOT
		</div>
EOT;



// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Einleitung f&uuml;r Teilnehmer', 'page', $renderedHTML);

?>
