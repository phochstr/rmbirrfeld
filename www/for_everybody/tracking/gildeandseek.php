<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    	<table border="0">
    		<tr>
    			<td class="nav" width="100">GliderTracker</td>
EOT;



foreach ($class_key as $class) {
    if ($class == 0) {
        continue;
    }
    $filename = $class_tracking_name[$class];
    $class_filename = $class_name[$class];
    $renderedHTML .= <<<EOT
    			<td class=navlink width="100"><a href="http://www.glideandsek.com?compData=$rm_tracking_dir_url/competitions.json" target="_blank">{$class_filename}</a></td>
EOT;
}


$renderedHTML .= <<<EOT
    		</tr>
    	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Live Tracking', 'hnav', $renderedHTML);

?>
