<?php
require_once ('inc.php');

function okEntry(string $title, string $firstname, string $fullname, string $pic_small) {

    $l_okEntry = <<<EOT
						<td class=td_1>
							{$title}<br />{$fullname}
						</td>
						<td>
                            <img src="../../resources/photos/organisation/{$pic_small}" title= "{$firstname}" style="max-width: 100px; max-height:80px; border:0" />
                        </td>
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
					<colgroup>
						<col width="150px" />
						<col width="100px" />
					</colgroup>
					<tr>
EOT;

switch ($rm_ausrichter) {
    case "AFG" :
        $renderedHTML .= okEntry( 'Pr&auml;sident',     'Pascal', 'Pascal Schneider', 'pascal_schneider_small.jpg');
        $renderedHTML .= okEntry( 'Konkurrenzleiter',   'Raphael', 'Raphael Zimmermann', 'Raphael_Zimmermann.jpg');
        $renderedHTML .= okEntry( 'Konkurrenzleiter',   'Daniel', 'Daniel M&uuml;ller 1', 'Daniel_Mueller_1.jpg');
        $renderedHTML .= nextRow();
		
        $renderedHTML .= okEntry( 'Meteo',              'Olivier', 'Olivier Liechti', 'Olivier_Liechti_small.jpg');
        $renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'Bruno_Guidi_middle.jpg');
        $renderedHTML .= okEntry( 'Flugbetrieb',        'Alex', 'Alex Zwahlen', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Flugbetrieb',        'Emmanuel', 'Emmanuel Heer', 'Emmanuel_Heer.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Luftraumchef',       'David', 'David Humair', 'David_Humair.jpg');
        $renderedHTML .= okEntry( 'Auswertung',         'Christian', 'Christian Dornes', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Auswertung',         'Loïc', 'Loïc Germeau', 'nopic.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Restaurant',         'Pascal', 'Pascal Schneider', 'pascal_schneider_small.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg');
        $renderedHTML .= okEntry( 'Web Portal',         'Philipp', 'Philipp Lüthi', 'nopic.jpg');
		$renderedHTML .= okEntry( 'Medien / PR',        'Du?', 'Vakant', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Sponsoring / PR',    'Du?', 'Vakant', 'nopic.jpg');
        $renderedHTML .= nextRow();

        break;

    case "SFB" :
    	$renderedHTML .= okEntry( 'Pr&auml;sident',     'Andi', 'Andi Hofer', 'andi-02.jpg');
    	$renderedHTML .= okEntry( 'Konkurrenzleiter',   'Andi', 'Andi Hofer', 'andi-03.jpg');
    	$renderedHTML .= okEntry( 'Meteo',              'Pascal', 'Pascal Wenker', 'p_wenker.jpg');
    	$renderedHTML .= okEntry( 'Auswertung',         'Marcel &amp; Ren&eacute;', 'Marcel Signer<br>Ren&eacute; Hunziker', 'Marcel_Signer_middle.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Restaurant',         'Ruedi &amp; Walter', 'Ruedi Bieri<br>Walter Spatny', 'RR.jpg');
    	$renderedHTML .= okEntry( 'Restaurant',         'Wolf &amp; Peter', 'Wolf Lobato<br>Peter Stutz', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'Bruno_Guidi_middle.jpg');
    	$renderedHTML .= okEntry( 'Flugbetrieb',        '-', '-', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg');
    	$renderedHTML .= okEntry( 'Medien',      		'Andi', 'Andi Hofer', 'andi-04.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring',   		'Andi', 'Andi Hofer', 'andi-05.jpg');

        break;

    case "SGL" :
    	$renderedHTML .= okEntry( 'OK Pr&auml;sidium', 	'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg');
		$renderedHTML .= okEntry( 'Konkurrenzleitung',  'Richi', 'Richi H&auml;chler', 'Richard_Haechler_Form_small.jpg');
		$renderedHTML .= okEntry( 'Auswertung',         'Michi', 'Michi Wegmann', 'Michael_Wegmann_middle.jpg');
    	$renderedHTML .= okEntry( 'Luftraum',           'Aurelio', 'Aurelio Vasalli', 'VasalliAurelio_2017_middle.jpg');
    	$renderedHTML .= nextRow();
 
    	$renderedHTML .= okEntry( 'Meteo',              'Olivier', 'Olivier Liechti', 'Olivier_Liechti_middle.jpg');
    	$renderedHTML .= okEntry( 'Meteo-Pilot',        'Olivier', 'Olivier Liechti', 'Olivier_Liechti_middle.jpg');
		$renderedHTML .= okEntry( 'Startliste',         'J&ouml;rg', 'J&ouml;rg Muff', 'Joerg_Muff_middle.jpg');
    	$renderedHTML .= okEntry( 'Restaurant',         'Regula', 'Regula Zingg-Weber', 'regula_zingg.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Flugbetrieb',        'Marcel', 'Marcel Panholzer', 'PanholzerMarcel_middle.jpg');
    	$renderedHTML .= okEntry( 'Flugbetrieb',        'Roland', 'Roland Rebmann', 'RebmannRoland_2015_middle.jpg');
    	$renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'Bruno_Guidi_middle.jpg');
    	$renderedHTML .= okEntry( 'Infrastruktur',    	'Mark', 'Mark K&auml;ppeli', 'Mark_Kaeppeli_middle.jpg');
    	$renderedHTML .= nextRow();


    	$renderedHTML .= okEntry( 'Medien',       		'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring',       	'Thomas', 'Thomas Schiesser', 'Thomas_Schiesser_middle.jpg');
    	$renderedHTML .= okEntry( 'Kasse',    			'Matthias', 'Matthias Kramer', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Web',      			'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg');
		$renderedHTML .= nextRow();

        break;
}

    	$renderedHTML .= nextRow();
    	$renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al-small.jpg');
    	$renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', '../../graphics/sponsoren/logo_red.png');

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
