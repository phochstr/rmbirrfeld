<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");

$menuEntries = $rm_dates;

$bodyStart = <<<EOT
<body class=menu_body>
    <div class=menu_body>
EOT;

$renderedHTML = <<<EOT
        <table>
            <tr>
            <td class="nav" width="100">IGC Download</td>
EOT;

foreach ($menuEntries as $menuEntry) {
    
    $formattedDate = formattedDate($menuEntry);
    $renderedHTML .= <<<EOT
				<td class="navlink">
					<a target=main href="igc_download.php?date={$menuEntry}">{$formattedDate}</a>
				</td>
EOT;
}

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
