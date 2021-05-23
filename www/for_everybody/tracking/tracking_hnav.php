<?php
require_once ('inc.php');
require_once ('tracking_glide_and_seek.php');

// create competitions files just in time.
// sub takes care of directory, and checks if files already exist.

gsTrackingWriteCompetitionFiles(false);


$renderedHTML = <<<EOT
    	<div class="hnav_container">
            <div class="hnav_item">Glide And Seek</div>

EOT;

foreach ($class_key as $class) {
	$compfilename = getGsCurrentCompetitionFileName($class);
	$compname = ($class == 0) ? 'Alle Klassen' : $class_name[$class];
	$renderedHTML .= <<<EOT
            <div class="hnav_item"><a href="http://www.glideandseek.com/?compDataUrl={$rm_tracking_dir_url}/$compfilename" target="_blank">{$compname}</a></div>

EOT;
}
$renderedHTML .= <<<EOT
    	</div> <!-- hnav container -->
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
