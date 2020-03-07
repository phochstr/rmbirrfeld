<?php
require_once ('inc.php');
require_once ('functions.php');

$renderedHTML = <<<EOT
	<table border="0">
		<tr>
			<td class="nav" width="200">Aufgaben & Resultate</td>
EOT;
if ($rm_RMSM) {
	$mode = getRequestOrInit('type', 'sm');

	$renderedHTML .= <<<EOT
			<td class=navlink width="100"><a href="frame.php?type=sm">SM</a></td>
			<td class=navlink width="100"><a href="frame.php?type=rm">RM</a></td>
EOT;
	
} else {
    $mode = getRequestOrInit('type', 'rm');

    $renderedHTML .= <<<EOT
			<td class=navlink width="100"><a href="frame.php?type=rm">RM</a></td>
EOT;
    
}
	
$renderedHTML .= <<<EOT
		</tr>
	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Resultate', 'hnav', $renderedHTML);

?>
