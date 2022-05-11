<?php
require_once ('inc.php');

function okEntry(string $title, string $firstname, string $fullname, string $pic_small, string $pic_large) {

    $l_okEntry = <<<EOT
						<th class=td_1>{$title}<br />{$fullname}</th>
						<th>
                            <img src="../../resources/photos/organisation/{$pic_small}" title= "{$firstname}" height="80px;" border="0" />
                        </th>
EOT;
    return $l_okEntry;
}

function nextRow() {
    return <<<EOT
                    </tr>
                    <tr>
EOT;
}

$renderedHTML = <<<EOT
		<div class="rm_h1">Das OK</div>
		<div class=big_col_block>
			<div class="rm_text">
				<table>
					<tr>
EOT;

switch ($rm_ausrichter) {
    case "AFG" :
        $renderedHTML .= okEntry( 'Pr&auml;sident',     'Pascal', 'Pascal Schneider', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Konkurrenzleiter',   'Raphael', 'Raphael Zimmermann', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Auswertung',         'Christian', 'Christian Dornes', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();
		
        $renderedHTML .= okEntry( 'Meteo',              '--', 'Vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Flugbetrieb',          'Alex', 'Alex Zwahlen', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Restaurant',         'Pascal', 'Pascal Schneider', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Luftraumchef',       '--', 'vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg', 'Peter_Hochstrasser.jpg');
        $renderedHTML .= okEntry( 'Medien / PR',        'Du?', 'Vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Sponsoring / PR',    'David', 'David Humair', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
        $renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'schild1.jpg', 'schild1.jpg');

        break;

    case "SFB" :
    	$renderedHTML .= okEntry( 'Pr&auml;sident',     'Andi', 'Andi Hofer', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Konkurrenzleiter',   'Markus', 'Markus Berner', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Meteo',              'Pascal', 'Pascal Wenker', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Auswertung',         'Ren&eacute;', 'Ren&eacute; Hunziker', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Restaurant',         'Walter &amp; Ruedi', 'Walter Spatny<br />Ruedi Bieri', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Luftraum',       	'Kurt', 'Kurt Oswald', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Flugbetrieb',          'Philipp', 'Philipp Haueter', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg', 'Peter_Hochstrasser.jpg');
    	$renderedHTML .= okEntry( 'Medien',      		  'Markus', 'Markus Dietiker', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring',   		 'David', 'David Humair', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
    	$renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'schild1.jpg', 'schild1.jpg');

        break;

    case "SGL" :
    	$renderedHTML .= okEntry( 'OK Pr&auml;sidium',     	'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg', 'Thomas_Schiesser_small.jpg');
		$renderedHTML .= okEntry( 'Konkurrenzleitung',  'Richi', 'Richi H&auml;chler', 'Richard_Haechler_Form_small.jpg', 'Richard_Haechler_Form_middle.jpg');
		$renderedHTML .= okEntry( 'Auswertung',         'Michi', 'Michi Wegmann', 'Michael_Wegmann_middle.jpg', 'Michael_Wegmann_small.jpg');
    	$renderedHTML .= okEntry( 'Luftraum',           'Aurelio', 'Aurelio Vasalli', 'VasalliAurelio_2017_middle.jpg', 'VasalliAurelio_2017_small.jpg');
    	$renderedHTML .= nextRow();
 
    	$renderedHTML .= okEntry( 'Meteo',              'Olivier', 'Olivier Liechti', 'Olivier_Liechti_middle.jpg', 'Olivier_Liechti_small.jpg');
    	$renderedHTML .= okEntry( 'Meteo-Pilot',        'Olivier', 'Olivier Liechti', 'Olivier_Liechti_middle.jpg', 'Olivier_Liechti_small.jpg');
		$renderedHTML .= okEntry( 'Startliste',         'J&ouml;rg', 'J&ouml;rg Muff', 'Joerg_Muff_middle.jpg', 'Joerg_Muff_small.jpg');
    	$renderedHTML .= okEntry( 'Restaurant',         'Regula', 'Regula Zingg-Weber', 'regula_zingg.jpg', 'regula_zingg.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Flugbetrieb',        'Marcel', 'Marcel Panholzer', 'PanholzerMarcel_middle.jpg', 'PanholzerMarcel_small.jpg');
    	$renderedHTML .= okEntry( 'Flugbetrieb',        'Roland', 'Roland Rebmann', 'RebmannRoland_2015_middle.jpg', 'RebmannRoland_2015_small.jpg');
    	$renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'Bruno_Guidi_middle.jpg', 'Bruno_Guidi_small.jpg');
    	$renderedHTML .= okEntry( 'Infrastruktur',    	'Mark', 'Mark K&auml;ppeli', 'Mark_Kaeppeli_middle.jpg', 'Mark_Kaeppeli_small.jpg');
    	$renderedHTML .= nextRow();


    	$renderedHTML .= okEntry( 'Medien',       		'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg', 'Thomas_Schiesser_small.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring',       	'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg', 'Thomas_Schiesser_small.jpg');
    	$renderedHTML .= okEntry( 'Kasse',    			'Matthias', 'Matthias Kramer', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Web',      			'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg', 'Peter_Hochstrasser.jpg');
		$renderedHTML .= nextRow();


        break;
}

    	$renderedHTML .= nextRow();
    	$renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
    	$renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'nopic.jpg', 'nopic.jpg');

        $renderedHTML .= <<<EOT
					</tr>
				</table>
			</div>
			</div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('OK - Kontakte', 'page', $renderedHTML, NULL, TRUE);

?>
