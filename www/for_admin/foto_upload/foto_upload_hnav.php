<?php
require_once ('inc.php');


$teilnehmer = $rm_root . "/resources/photos/teilnehmer/";

$renderedHTML = <<<EOT
            <div class="hnav_item"><h2>Galerie</h2></div>
            <div class="hnav_item"><a href=picture_list.php?folder={$teilnehmer}>Teilnehmer</a></div>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('OK - Photoverwaltung', 'hnav', $renderedHTML);

?>
