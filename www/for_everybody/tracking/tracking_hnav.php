<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    	<table border="0">
    		<tr>
    			<td class="nav" width="100">Glide And Seek</td>
                <td class=navlink width="100"><a href="http://www.glideandseek.com/?compData=https://rmbirrfeld.ch/www/trk/competitions.json" target="_blank">Glide And Seek</a></td>
    		</tr>
    	</table>
EOT;

/*
$renderedHTML = <<<EOT
    	<table border="0">
    		<tr>
    			<td class="nav" width="100">Glidertracker</td>
EOT;



foreach ($class_key as $class) {
    if ($class == 0) {
        continue;
    }
    $filename = $class_tracking_name[$class];
    $class_filename = $class_name[$class];
    $renderedHTML .= <<<EOT
    			<td class=navlink width="100"><a href="http://www.glidertracker.org/#lst={$rm_root_url}/{$filename}.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/{$filename}.tsk" target="_blank">{$class_filename}</a></td>
EOT;
}
        

$renderedHTML .= <<<EOT
    		</tr>
    	</table>
EOT;
*/
// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Live Tracking', 'hnav', $renderedHTML);

?>
