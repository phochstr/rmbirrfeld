<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    	<table border="0">
    		<tr>
    			<td class="nav" width="100">GliderTracker</td>
    			<td class=navlink width="100"><a href="http://www.glideandsek.com?compData=$rm_tracking_dir_url/competitions-${today}.json" target="_blank">Alle Klassen</a></td>
    		</tr>
    	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Live Tracking', 'hnav', $renderedHTML);

?>
