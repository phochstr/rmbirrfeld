<?php
require_once ('inc.php');

$menuEntries = $rm_dates;

$renderedHTML = <<<EOT
        <table>
            <tr>
                <td class="nav" width="200">Tracking konfigurieren</td>
                <td class="navlink"><a href="tracking_set_tasks.php"</a>Aufgaben</td>
            </tr>
        </table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Auswertung - Tracking Konfiguration', 'hnav', $renderedHTML);

?>
