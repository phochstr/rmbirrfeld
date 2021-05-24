<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
			<div class="hnav_item"><h2></h2></div>
			<div class="hnav_item"><a href="einsatzplan_sm.php">Eins&auml;tze</a></div>
    		<div class="hnav_item"><a href="helfer_helferwahl.php">Anmelden</a></div>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Newsverwaltung', 'hnav', $renderedHTML);

?>
