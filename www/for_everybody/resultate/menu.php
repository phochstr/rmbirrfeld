<?php
require_once ('inc.php');
require_once ('functions.php');
require_once ('classes.php');

$bodyStart = <<<EOT
<body class=menu_body>
    <div class=menu_body>
EOT;
$renderedHTML = <<<EOT
	<table border="0">
		<tr>
			<td class="nav" width="200">Aufgaben & Resultate</td>
EOT;
if ($rm_RMSM) {
	$mode = getRequestOrInit('type', 'sm');

	$renderedHTML .= <<<EOT
			<td class=navlink width="100"><a href="frame.php?type=sm" target="_parent">SM</a></td>
			<td class=navlink width="100"><a href="frame.php?type=rm" target="_parent">RM</a></td>
EOT;
	
} 
	
$renderedHTML .= <<<EOT
		</tr>
	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
