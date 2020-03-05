<?php
require_once ('../../include/inc.php');

// TODO: Implement for all used classes using $class_name and $class_tracking_name arrays

$bodyStart = <<<EOT
<body class=menu_body>
    <div class=menu_body>
EOT;

$renderedHTML .= <<<EOT
    	<table border="0">
    		<tr>
    			<td class="nav" width="100">Glidertracker</td>
    			<td class=navlink width="100"><a href="http://www.glidertracker.org/#lst={$rm_root_url}/mix-open.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/mix-open.tsk" target="_blank">gem. offen</a></td>
    			<td class=navlink width="100"><a href="http://www.glidertracker.org/#lst={$rm_root_url}/mix-15m.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/mix-15m.tsk" target="_blank">gem. 15m</a></td>
    		</tr>
    	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
