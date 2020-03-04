<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>


<script type="text/javascript"
	src="../../../include/highslide/highslide.js"></script>
<link rel="stylesheet" type="text/css"
	href="../../../include/highslide/highslide.css" />
<script type="text/javascript">
	hs.graphicsDir = '../../../include/highslide/graphics/';
	hs.wrapperClassName = 'borderless';
</script>


<title>Kontakte</title>
</head>

<body>
	<div class=main_block>
		<div class="rm_h1">Kontakte</div>
		<div class=big_col_block>
			<div class="rm_text">
				<table border="0">
EOT;

switch ($rm_ausrichter) {
    case "AFG" :
        $renderedTable .= <<<EOT
					<tr>
						<th class=td_1>OK Pr&auml;sident<br>Pascal Schneider</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/p_schneider_2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/p_schneider_2.jpg" title= "Pascal"
								height="70px;" border="0" /></a></th>

						<th class=td_1>Konkurrenzleiter<br>Raphael Zimmermann<br>Michael Geissh&uuml;sler</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/michi_geisshuesler_88.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/rz.jpg"
								title="Du?" height="70px;" border="0" /></a>
						</th>

						<th class=td_1>Meteo<br>Olivier Faist</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/o_faist.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/o_faist.jpg" 
								title="Oli Faist" height="70px;" border="0" /></a></th>

						<th class=td_1>Auswertung<br>Christian Dornes</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/c_dornes.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/c_dornes.jpg"
								title="Christian" height="70px;" border="0" /></a>					
					</tr>

					<tr>
						<th class=td_1>K&uuml;che<br>Pascal Schneider</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/p_schneider_2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/p_schneider_2.jpg" title="Pascal"
								height="70px;" border="0" /></a></th>

						<th class=td_1>Luftraumchef<br>Roger Walt</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/r_walt_small.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/r_walt.jpg"
								title="Roger" height="70px;" border="0" /></a>
						</th>
						
						<th class=td_1>Schlepp<br>Bruno Guidi</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/b_guidi.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/b_guidi_small.jpg"
								title="Bruno Guidi" height="70px;" border="0" /></a>
						</th>
						
						<th class=td_1>Startchef<br>Du?</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/nopic.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/nopic.jpg"
								title="Du?" height="70px;" border="0" /></a>


					</tr>


					<tr>
						<th class=td_1>Web Portal<br>Peter Hochstrasser</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Peter_Hochstrasser.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Peter_Hochstrasser_small.jpg"
								title="Peter" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Medien / PR<br>Medienchef</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/nopic.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/uncle-sam-we-want-you_middle.png"
								title="Du?" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Sponsoring / PR<br>David Humair</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/d_humair_278.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/d_humair_278_small.png"
								title="David" height="70px;" border="0"  /></a>
						</th>

					</tr>
					
					<tr>


						<th class=td_1>Aussenlandungen<br>+41 79 205 6474</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/al.jpg" height="70px;"
							border="0" /></th>

						<th class=td_1>Flugplatz Birrfeld<br>+41 56 464 4040</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/schild1.jpg"
							height="70px;" border="0" /></th>

						<th class=td_1>&nbsp;<br>&nbsp;</th>
						<th class=td_1>&nbsp;</th>

						<th class=td_1>&nbsp;<br>&nbsp;</th>
						<th class=td_1>&nbsp;</th>


					</tr>
EOT;
        break;
    case "SFB" :
        $renderedTable .= <<<EOT
					<tr>
						<th class=td_1>OK Chef<br>Andi Hofer
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/ah9.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/ah4.jpg" title="Andi Hofer"
								height="70px;" border="0" /></a></th>

						<th class=td_1>Konkurrenzleitung<br>Markus Berner
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/mb2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/mb1.JPG" title="Markus Berner"
								height="70px;" border="0"  /></a></th>

						
						<th class=td_1>Konkurrenzleitung<br>Marcel Signer
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Marcel_Signer_large.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Marcel_Signer_middle.jpg" title="Marcel Signer"
								height="70px;" border="0"  /></a></th>


						<th class=td_1>Auswertung<br>Ren&eacute; Hunziker
						</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/rhunziker.JPG"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/rhunziker.JPG"
								title="Ren&eacute; Hunziker" height="70px;" border="0"
								 /></a></th>	
					</tr>

					<tr>
						<th class=td_1>Luftraum<br>Kurt Oswald</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Kurt_Oswald_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Kurt_Oswald_large.jpg"
								title="Kurt Oswald" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Meteo<br>Pascal Wenker</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/pasWenker.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/pasWenker.jpg"
								title="Pascal Wenker" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Schlepp<br>Bruno Guidi</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Bruno_Guidi_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Bruno_Guidi_large.jpg"
								title="Bruno Guidi" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Flugbetrieb<br>Philipp Haueter</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/p_haueter_77.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/p_haueter.png"
								title="???" height="70px;" border="0"  /></a>
						</th>
					</tr>
					<tr>
						<th class=td_1>Sponsoring / PR<br>Markus Dietiker</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/madi2.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/madi.jpg"
								title="Markus Dietiker" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Festwirtschaft<br>Walter Spatny<br />Ruedi Bieri</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/RR.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/RRklein.jpg" title="Walter und Ruedi"
								height="70px;" border="0"  /></a></th>

						<th class=td_1>Festwirtschaft<br>Paul Keller</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/pak_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/pak_large.jpg"
								title="Chregel" height="70px;" border="0"  /></a>
						</th>

						<th class=td_1>Festwirtschaft<br>Ernst Kneuss</th>
						<th class=td_1><a
							href="../../resources/photos/organisation/Ernst_Kneuss_middle.jpg"
							class="highslide" onclick="return hs.expand(this)"> <img
								src="../../resources/photos/organisation/Ernst_Kneuss_large.jpg"
								title="Chregel" height="70px;" border="0"  /></a>
					</tr>
 					<tr>
						<th class=td_1>Aussenlandungen<br>+41 79 205 6474</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/al.jpg" height="70px;"
							border="0" /></th>
						<th class=td_1>Flugplatz Birrfeld<br>+41 56 464 4040</th>
						<th class=td_1><img
							src="../../resources/photos/organisation/schild1.jpg"
							height="70px;" border="0" /></th>
						<th class=td_1>&nbsp;<br>&nbsp;</th>
						<th class=td_1>&nbsp;</th>
						<th class=td_1>&nbsp;<br>&nbsp;</th>
						<th class=td_1>&nbsp;</th>
					</tr>
EOT;
        break;
    case "SGL" :
        $renderedTable .= <<<EOT
        			<tr>
						<th class=td_1><b>OK Pr&auml;sident</b><br>Thomas Schiesser<br>ok@smbirrfeld.ch</th>
						<th class=td_1><b>Konkurrenzleiter</b><br>Richi H&auml;chler<br>kl@smbirrfeld.ch</th>
						<th class=td_1><b>Auswertung</b><br>Michi Wegmann</th>
						<th class=td_1><b>Auswertung</b><br>Remo Marley</th>
						<th class=td_1><b>Luftraum</b><br>Kurt Oswald<br></th>
						<th class=td_1><b>Luftraum</b><br>Markus Romer<br></th>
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
						<th class=td_1><b>Meteo</b><br>Olivier Liechti</th>
						<th class=td_1><b>Schlepp</b><br>Bruno Guidi</th>
						<th class=td_1><b>Flugbetrieb</b><br>Urs Pestalozzi</th>
						<th class=td_1><b>Meteo-Pilot (Sa/So)</b><br>Beat M&uuml;ller </th>
						<th class=td_1><b>Meteo-Pilot (Mo-Fr)</b><br>Kurt Oswald </th>
						<th class=td_1><b>Meteo-Pilot (Sa/So)</b><br>Beat L&uuml;thi</th>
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
						<th class=td_1><b>Bauten</b><br>Mark K&auml;ppeli</th>
						<th class=td_1><b>Sponsoring</b><br>Chris Mayer</th>
						<th class=td_1><b>Kasse</b><br>Thomas Naegeli</th>
						<th class=td_1><b>Medien</b><br>Thomas Schiesser</th>
						<th class=td_1><b>Speaker</b><br>Hugo Meyer</th>
						<th class=td_1><b>Startliste</b><br>J&ouml;rg Muff</th>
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
						<th class=td_1><b>Restauration</b><br>Paul Keller</th>
						<th class=td_1><b>Restauration</b><br>Walter Spatny</th>
						<th class=td_1><b>Restauration</b><br>Ernst Kneuss</th>
						<th class=td_1><b>K&uuml;che</b><br>Kathrin Keller</th>
						<th class=td_1><b>K&uuml;che</b><br>Marlen Spatny</th>
						<th class=td_1><b>K&uuml;che</b><br>Katharina Schafroth </th>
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
        
        $renderedTable .= <<<EOT
				</table>
			</div>				
		<div class=rm_end></div>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo $renderedTable;

include '../sponsoren/sponsorenblock.txt';
echo <<<EOT
	</div>
	
</body>
</html>
EOT;
?>

        