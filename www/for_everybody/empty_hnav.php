<?php
require_once ('inc.php');
$renderedHTML = <<<EOT
			<div class="hnav_item"><h2></h2></div>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Leere horizontale Navigation', 'hnav', $renderedHTML);

?>
