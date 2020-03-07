<?php
require_once ('inc.php');

function okEntry(string $title, string $firstname, string $fullname, string $pic_small, string $pic_large) {

    $l_okEntry = <<<EOT
						<th class=td_1>{$title}<br />{$fullname}</th>
						<th class=td_1>
                            <a class="highslide" href="../../resources/photos/organisation/{$pic_large}" onclick="return hs.expand(this)"> 
                                <img src="../../resources/photos/organisation/{$pic_small}" title= "{$firstname}" height="70px;" border="0" />
                            </a>
                        </th>
EOT;
    return $l_okEntry;
}
function emptyEntry() {
    return <<<EOT
						<th class=td_1>&nbsp;<br />&nbsp;</th>
						<th class=td_1>&nbsp;</th>
						<th class=td_1>&nbsp;<br />&nbsp;</th>
						<th class=td_1>&nbsp;</th>
					</tr>
EOT;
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
        $renderedHTML .= okEntry( 'Pr&auml;sident',     'Pascal', 'Pascal Schneider', 'p_schneider_2.jpg', 'p_schneider_2.jpg');
        $renderedHTML .= okEntry( 'Konkurrenzleiter',   'Raphael<br />Michi', 'Raphael Zimmermann<br />Michi Geissh&uuml;sler', 'rz.jpg', 'michi_geisshuesler_88.jpg');
        $renderedHTML .= okEntry( 'Meteo',              'Olivier', 'Olivier Faist', 'o_faist.jpg', 'o_faist.jpg');
        $renderedHTML .= okEntry( 'Auswertung',         'Christian', 'Christian Dornes', 'c_dornes.jpg', 'c_dornes.jpg');
        $renderedHTML .= nextRow();
        
        $renderedHTML .= okEntry( 'Restaurant',         'Pascal', 'Pascal Schneider', 'p_schneider_2.jpg', 'p_schneider_2.jpg');
        $renderedHTML .= okEntry( 'Luftraumchef',       'Roger', 'Roger Walt', 'r_walt.jpg', 'r_walt.jpg');
        $renderedHTML .= okEntry( 'Schlepp',            'Bruno', 'Bruno Guidi', 'b_guidi.jpg', 'b_guidi_small.jpg');
        $renderedHTML .= okEntry( 'Startchef',          'Du?', 'Vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= nextRow();
        
        $renderedHTML .= okEntry( 'Web Portal',         'Peter', 'Peter Hochstrasser', 'Peter_Hochstrasser_small.jpg', 'Peter_Hochstrasser.jpg');
        $renderedHTML .= okEntry( 'Medien / PR',        'Du?', 'Vakant', 'nopic.jpg', 'nopic.jpg');
        $renderedHTML .= okEntry( 'Sponsoring / PR',    'David', 'David Humair', 'd_humair_278_small.png', 'd_humair_278.jpg');
        $renderedHTML .= nextRow();
        
        $renderedHTML .= okEntry( 'Aussenlandungen',    '+41 79 205 6474', '+41 79 205 6474', 'al.jpg', 'al.jpg');
        $renderedHTML .= okEntry( 'Flugplatz Birrfeld', '+41 56 464 4040', '+41 56 464 4040', 'schild1.jpg', 'schild1.jpg');

        
        break;
    case "SFB" :
        $renderedHTML .= <<<EOT
					<tr>
						<th class=td_1>OK Chef<br />Andi Hofer
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/ah9.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/ah4.jpg" title="Andi Hofer"
								height="70px;" border="0" /></a></th>

						<th class=td_1>Konkurrenzleitung<br />Markus Berner
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/mb2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/mb1.JPG" title="Markus Berner"
								height="70px;" border="0"  /></a></th>

						
						<th class=td_1>Konkurrenzleitung<br />Marcel Signer
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Marcel_Signer_large.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Marcel_Signer_middle.jpg" title="Marcel Signer"
								height="70px;" border="0"  /></a></th>


						<th class=td_1>Auswertung<br />Ren&eacute; Hunziker
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/rhunziker.JPG"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/rhunziker.JPG"
								title="Ren&eacute; Hunziker" height="70px;" border="0"
								 /></a></th>	
					</tr>

					<tr>
						<th class=td_1>Luftraum<br />Kurt Oswald</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Kurt_Oswald_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Kurt_Oswald_large.jpg"
								title="Kurt Oswald" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Meteo<br />Pascal Wenker</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/pasWenker.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/pasWenker.jpg"
								title="Pascal Wenker" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Schlepp<br />Bruno Guidi</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Bruno_Guidi_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Bruno_Guidi_large.jpg"
								title="Bruno Guidi" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Flugbetrieb<br />Philipp Haueter</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/p_haueter_77.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/p_haueter.png"
								title="???" height="70px;" border="0"  /></a>
						</th>
					</tr>
					<tr>
						<th class=td_1>Sponsoring / PR<br />Markus Dietiker</th>
						<th class=td_1>
                          <a
							href="../../resources/photos/organisation/madi2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/madi.jpg"
								title="Markus Dietiker" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Festwirtschaft<br />Walter Spatny<br />Ruedi Bieri</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/RR.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/RRklein.jpg" title="Walter und Ruedi"
								height="70px;" border="0"  /></a></th>

						<th class=td_1>Festwirtschaft<br />Paul Keller</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/pak_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/pak_large.jpg"
								title="Chregel" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Festwirtschaft<br />Ernst Kneuss</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Ernst_Kneuss_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Ernst_Kneuss_large.jpg"
								title="Chregel" height="70px;" border="0"  /></a>
					</tr>
 					<tr>
						<th class=td_1>Aussenlandungen<br />+41 79 205 6474</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/al.jpg" height="70px;"
							border="0" /></th>
						<th class=td_1>Flugplatz Birrfeld<br />+41 56 464 4040</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/schild1.jpg"
							height="70px;" border="0" /></th>
						<th class=td_1>&nbsp;<br />&nbsp;</th>
						<th class=td_1>&nbsp;</th>
						<th class=td_1>&nbsp;<br />&nbsp;</th>
						<th class=td_1>&nbsp;</th>
					</tr>
EOT;
        break;
    case "SGL" :
        $renderedHTML .= <<<EOT
        			<tr>
						<th class=td_1><b>OK Pr&auml;sident</b><br />Thomas Schiesser<br />ok@smbirrfeld.ch</th>
						<th class=td_1><b>Konkurrenzleiter</b><br />Richi H&auml;chler<br />kl@smbirrfeld.ch</th>
						<th class=td_1><b>Auswertung</b><br />Michi Wegmann</th>
						<th class=td_1><b>Auswertung</b><br />Remo Marley</th>
						<th class=td_1><b>Luftraum</b><br />Kurt Oswald<br /></th>
						<th class=td_1><b>Luftraum</b><br />Markus Romer<br /></th>
					</tr>
					<tr>
						<th class=td_1><img	src="../../resources/photos/organisation/Thomas_Schiesser_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Richard_Haechler_Form_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Michael_Wegmann_middle.jpg"	height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Remo_Marley_middle.jpg"	height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Kurt_Oswald_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Markus_Romer_middle.jpg" height="160px" border="0" /></th>
					</tr>
					
					<tr><td></td>
					</tr>
					
					<tr>
						<th class=td_1><b>Meteo</b><br />Olivier Liechti</th>
						<th class=td_1><b>Schlepp</b><br />Bruno Guidi</th>
						<th class=td_1><b>Flugbetrieb</b><br />Urs Pestalozzi</th>
						<th class=td_1><b>Meteo-Pilot (Sa/So)</b><br />Beat M&uuml;ller </th>
						<th class=td_1><b>Meteo-Pilot (Mo-Fr)</b><br />Kurt Oswald </th>
						<th class=td_1><b>Meteo-Pilot (Sa/So)</b><br />Beat L&uuml;thi</th>
					</tr>
					<tr>
						<th class=td_1><img src="../../resources/photos/organisation/Olivier_Liechti_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Bruno_Guidi_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Urs_Pestalozzi_middle.jpg"	height="160px" width="90px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Beat_Mueller_middle.jpg"	height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Kurt_Oswald_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Beat_Luethi_middle.jpg"	height="160px" border="0" /></th>
					</tr>
					
					<tr><td></td>
					</tr>
					
					<tr>
						<th class=td_1><b>Bauten</b><br />Mark K&auml;ppeli</th>
						<th class=td_1><b>Sponsoring</b><br />Chris Mayer</th>
						<th class=td_1><b>Kasse</b><br />Thomas Naegeli</th>
						<th class=td_1><b>Medien</b><br />Thomas Schiesser</th>
						<th class=td_1><b>Speaker</b><br />Hugo Meyer</th>
						<th class=td_1><b>Startliste</b><br />J&ouml;rg Muff</th>
					</tr>
					<tr>
						<th class=td_1><img	src="../../resources/photos/organisation/Mark_Kaeppeli_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Chris_Mayer_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Thomas_Naegeli_2.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Thomas_Schiesser_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Hugo_Meyer_middle.jpg" height="160px" border="0" /></th>
						<th class=td_1><img	src="../../resources/photos/organisation/Joerg_Muff_middle.jpg" height="160px" border="0" /></th>
					</tr>

					<tr><td></td>
					</tr>
					
					<tr>
						<th class=td_1><b>Restauration</b><br />Paul Keller</th>
						<th class=td_1><b>Restauration</b><br />Walter Spatny</th>
						<th class=td_1><b>Restauration</b><br />Ernst Kneuss</th>
						<th class=td_1><b>K&uuml;che</b><br />Kathrin Keller</th>
						<th class=td_1><b>K&uuml;che</b><br />Marlen Spatny</th>
						<th class=td_1><b>K&uuml;che</b><br />Katharina Schafroth </th>
					</tr>
					<tr>
						<th class=td_1><img src="../../resources/photos/organisation/pak.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Walter_Spatny.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Ernst_Kneuss.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Kathrin_Keller.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Marlen_Spatny_.jpg" height="160px" border="0" /></th>
						<th class=td_1><img src="../../resources/photos/organisation/Katharina_Schafroth.jpg" height="160px" border="0" /></th>
					</tr>
					<tr><td></td>
					</tr>
EOT;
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
        