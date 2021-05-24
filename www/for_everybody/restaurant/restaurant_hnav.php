<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
			<div class="hnav_item"><h2>Restaurant SM</h2></div>
            <div class="hnav_item"><a href="einleitung.php">&nbsp;Einleitung&nbsp;</a></div>
            <div class="hnav_item"><a href="menukarte.php">&nbsp;Menukarte&nbsp;</a></div>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Newsverwaltung', 'hnav', $renderedHTML);

?>

