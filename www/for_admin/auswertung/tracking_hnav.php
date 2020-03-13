<?php
require_once ('inc.php');

$menuEntries = $rm_dates;

$renderedHTML = <<<EOT
        <table>
            <tr>
                <td class="nav" width="200">Tracking Dateien erstellen</td>
                <td class="navlink"><a href="tracking_generate_class_lists.php"</a>Teilnehmer</td>
    			<td class="navlink"><a href="tracking_generate_tasks.php"</a>Aufgaben</td>
            </tr>
        </table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Auswertung - IGC Download', 'hnav', $renderedHTML);

?>
