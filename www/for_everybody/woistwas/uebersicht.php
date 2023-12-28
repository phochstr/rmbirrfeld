<?php
require_once ('inc.php');
$renderedHTML = <<<EOT
		<table  align="center" border="0" cellspacing="0" 	cellpadding="0">
			<tr>
					<td class=rm_h1>Zufahrt Birrfeld</td>
					<td class=rm_h1>Lageplan</td>
					<td class=rm_h1>RM City</td>
			</tr>
			<tr>
				<td>&nbsp;
			</tr>
			<tr valign="middle" align="center">
				<td><a href="../../resources/graphics/organisation/ZufahrtBirrfeld.png" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/ZufahrtBirrfeld.png" height="240px;" border="0" /></a></td>
				<td><a href="../../resources/graphics/organisation/Lageplan.png" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/Lageplan.png" height="240px;" border="0" /></a></td>
				<td><a href="../../resources/graphics/organisation/{$rm_comp_type}_City.jpg" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/{$rm_comp_type}_City.PNG" height="240px;" border="0" /></a></td>
			</tr>
			<tr>
				<td class=rm_h2 align="center">A1 Ausfahrt M&auml;genwil oder <br />A3 Ausfahrt Lupfig!</td>
				<td class=rm_h2 align="center">Lageplan Fluggel&auml;nde</td>
				<td class=rm_h2 align="center">{$rm_comp_type} City</td>
			</tr>
		</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Wo ist was?', 'page', $renderedHTML, NULL, TRUE);

?>
