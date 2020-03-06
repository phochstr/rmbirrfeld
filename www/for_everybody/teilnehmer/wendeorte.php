<?php
require_once ('inc.php');
$renderedHTML = <<<EOT
		<div class=rm_h1>Wendepunktkatalog (Version 2016V1)</div>
		<div class=big_col_block>
			<div class=rm_text>Neu enth&auml;lt das ZIP auch das Format Excel</div>
			<div class=rm_text>
				<table width=250>
					<tr>
						<td class=sidebarlink><a href='../../resources/downloads/LSZF2016V1.zip'>ZIP / Alle Formate</a></td>
					</tr>
				</table>
			</div>
		</div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Wendeorte Download', 'page', $renderedHTML);

?>
