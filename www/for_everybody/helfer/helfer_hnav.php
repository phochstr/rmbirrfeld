<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    	<table border="0">
    		<tr>
    			<td class="navlink"><a href="einsatzplan_sm.php">Eins&auml;tze</a></td>
    			<td class="navlink">|</td>
    			<td class="navlink"><a href="helfer_helferwahl.php">Anmelden</a></td>
    		</tr>
    	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Newsverwaltung', 'hnav', $renderedHTML);

?>
