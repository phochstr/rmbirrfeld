<?php
require_once ('inc.php');
require_once ('functions.php');

$menuEntries = $rm_dates;

$renderedHTML = <<<EOT
        <table>
            <tr>
            <td class="nav" width="100">IGC Downloads</td>
EOT;

foreach ($menuEntries as $menuEntry) {
    
    $formattedDate = formattedDate($menuEntry);
    $renderedHTML .= <<<EOT
			<td class="navlink"><a href="igc_download.php?date={$menuEntry}">{$formattedDate}</a></td>
EOT;
}

$renderedHTML .= <<<EOT
            <td class="navlink"><a href="tracking_generate_class_lists.php</a></td>
			<td class="navlink"><a href="tracking_generate_tasks.php</a></td>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Auswertung - IGC Download', 'hnav', $renderedHTML);

?>
