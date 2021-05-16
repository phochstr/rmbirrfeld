<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    	<div class="hnav_container">
                
EOT;

foreach ($class_key as $class) {
    if ($class == 0) {
        continue;
    }
    $filename = $class_tracking_name[$class];
    $class_filename = $class_name[$class];
    $renderedHTML .= <<<EOT
    		<div class="hnav_item">
    			<a href="https://glideandseek.com?compDataUrl="$rm_tracking_dir_url/competitions.json" target="_blank">GlideAndSeek.com</a>
            </div>

EOT;
}

$renderedHTML .= <<<EOT
        </div> <!-- hnav_container -->

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Live Tracking', 'hnav', $renderedHTML);

?>
