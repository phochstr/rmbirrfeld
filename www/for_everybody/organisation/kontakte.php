<?php
require_once ('inc.php');

function okEntry(string $title, string $firstname, string $fullname, string $pic_small, string $pic_large) {

    $l_okEntry = <<<EOT
						<th class=td_1>{$title}<br />{$fullname}</th>
						<th class=td_1_c_e>
                            <a class="highslide" href="../../resources/photos/organisation/{$pic_large}" onclick="return hs.expand(this)">
                                <img src="../../resources/photos/organisation/{$pic_small}" title= "{$firstname}" height="70px;" border="0" />
                            </a>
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
		<div class="rm_h1">Kontakte</div>
		<div class=big_col_block>
			<div class="rm_text">
				<table>
				<colgroup>
					<col width='12%'>
					<col width='13%'>
					<col width='12%'>
					<col width='13%'>
					<col width='12%'>
					<col width='13%'>
					<col width='12%'>
					<col width='13%'>
				</colgroup>
                    <tr>
EOT;

switch ($rm_ausrichter) {
    case "AFG" :
        $renderedHTML .= okEntry( 'Pr&auml;sident',     'Pascal', 'Pascal Schneider', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Konkurrenzleiter',   'Raphael', 'Raphael Zimmermann', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Meteo',              '--', 'Vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Auswertung',         'Christian', 'Christian Dornes', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();

        $renderedHTML .= okEntry( 'Restaurant',         'Pascal', 'Pascal Schneider', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Luftraumchef',       '--', 'vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Flugbetrieb',          'Alex', 'Alex Zwahlen', 'nopic.jpg', 'nopic.jpg');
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
    	$renderedHTML .= okEntry( 'Medien / PR',        'Markus', 'Markus Dietiker', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring / PR',    'David', 'David Humair', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
    	$renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'schild1.jpg', 'schild1.jpg');

        break;

    case "SGL" :
    	$renderedHTML .= okEntry( 'Pr&auml;sident',     'Thomas', 'Thomas Schiesser', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Konkurrenzleiter',   'Richi', 'Richi H&auml;chler', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Meteo',              'Olivier', 'Olivier Liechti', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Auswertung',         'Michi', 'Michi Wegmann', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Luftraum',       	'Kurt', 'Kurt Oswald', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Restaurant',         'Walter &amp; Ruedi', 'Walter Spatny<br />Ruedi Bieri', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Flugbetrieb',        'Urs', 'Urs Pestalozzi', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Meteo-Pilot',        'Beat', 'Beat L&uuml;thi', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Speaker',            'Hugo', 'Hugo Meyer', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Bauten',    			'Mark K&auml;ppeli', 'Mark K&auml;ppeli', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg', 'Peter_Hochstrasser.jpg');
    	$renderedHTML .= okEntry( 'Medien / PR',        'Thomas', 'Thomas Schiesser', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Sponsoring / PR',    'Chris', 'Chris Mayer', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= okEntry( 'Kasse',    			'Thomas ', 'Thomas Naegeli', 'nopic.jpg', 'nopic.jpg');
    	$renderedHTML .= nextRow();

    	$renderedHTML .= nextRow();

    	$renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
    	$renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'nopic.jpg', 'nopic.jpg');

        break;
}

        $renderedHTML .= <<<EOT
				</table>
			</div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('OK - Kontakte', 'page', $renderedHTML, NULL, TRUE);

?>
