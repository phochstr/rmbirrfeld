<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    <div class=main_block>
    	<div class=rm_h1>Willkommen</div>
    	<div class=big_col_block>
    		<div class=rm_h2>Willkommen auf dem Birrfeld</div>
    		<div class=rm_text>
    			Die Segelfluggruppe Birrfeld heisst die Piloten und ihre Helfer herzlich willkommen. 
    			Wir w&uuml;nschen uns einen spannenden Wettbewerb auf hohem sportlichen Niveau mit interessanten und lehrreichen Fl&uuml;gen.</br> 
    			Sicherheit ist unser h&ouml;chstes Gebot.</br>
            	Alle Beteiligten sind aufgerufen, uns in diesem Bestreben zu unterst&uuml;tzen.
    		</div>
    		<div class=rm_h2>Campieren an der RM</div>
    		<div class=rm_text>
    			W&auml;hrend des Wettbewerbes besteht die M&ouml;glichkeit auf dem Flugplatz zu campieren.
    			Es ist nicht geplant, elektrische Energie bereitzustellen.
            	Sanit&auml;re Einrichtungen befinden sich im RM-Dorf.
    		</div>
    		<div class=rm_h2>Fahrzeuge im Flugplatzbereich</div>
    		<div class=rm_text>
    			Bitte beachten, dass im unmittelbaren Bereich s&uuml;dlich Hangar 1,2,3 zu keiner Zeit Fahrzeuge abgestellt werden d&uuml;rfen.
            	Die Teilnehmer werden gebeten, ihre Fahrzeuge auf dem Parkplatz s&uuml;dlich Pistenkopf 08 stehen zu lassen und zu Fuss zum Briefing zu kommen.
    		</div>
    		<div class=rm_h2>Zufahrt zum Segelflugbereich</div>
    		<div class=rm_text>
    			Bitte beachten, dass die Zufahrt zum Segelflugbereich nur noch auf der westlichen Seite m&ouml;glich ist. 
    		</div>		
    		<div class=rm_h2>R&uuml;ckholservice</div>
    		<div class=rm_text>
    			Wir bieten einen R&uuml;ckholservice an. Autoschl&uuml;ssel beim Infocorner abgeben und bei Bedarf anrufen. 
    			Wer diesen Dienst beanspruchen m&ouml;chte, bezahlt pauschal und im Voraus (siehe unten). Es fallen keine weiteren Kosten an. 
    			Wurde der Dienst w&auml;hrend der RM/SM nie	ben&ouml;tigt, werden CHF 100.00 zur&uuml;ckerstattet.
    			Wir vermitteln nur den R&uuml;ckholer. Das Fahrzeug ist durch die Teilnehmenden zu stellen und muss in einwandfreiem Zustand sein. 
    			Die Versicherung ist Sache der Teilnehmenden. Der Organisator lehnt jede Haftung f&uuml;r Sch&auml;den im Zusammenhang mit dem Service ab.
    		</div>	
    		<div class=rm_h2>Pl&auml;ne und Karten</div>
    		<div class="sidebarlink"><b><a	href="../woistwas/uebersicht.php" target="_self">Was Ist Wo&nbsp;</a></b></div>		   
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Einleitung f&uuml;r Teilnehmer', 'page', $renderedHTML);

?>
