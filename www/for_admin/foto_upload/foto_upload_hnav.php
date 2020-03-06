<?php
require_once ('inc.php');


$teilnehmer = $rm_root . "/resources/photos/teilnehmer/";

$renderedHTML = <<<EOT
        <table>
            <tr>
                <td class=nav width=150>Galerie</td>
                <td class=navlink><a href=picture_list.php?folder={$teilnehmer} target="page">Teilnehmer</a></d>
            </tr>
        </table>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('OK - Photoverwaltung', 'hnav', $renderedHTML);

?>
