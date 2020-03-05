<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

// TODO: Implement for all used classes using $class_name and $class_tracking_name arrays



$type = getRequestOrInit('type', 'gt-o');

$menu = "menu.php";
$main = "";

if ($type == 'gt-o')	$main = "https://www.glidertracker.org/#lst={$rm_root_url}/tracking/mix-open.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/tracking/mix-open.tsk";
if ($type == 'gt-s')	$main = "https://www.glidertracker.org/#lst={$rm_root_url}/tracking/mix-15m.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/tracking/mix-15m.tsk";
if ($type == 'fr-o')	$main = "https://www.flightradar24.com/multiview/47.41,8.24/12";
if ($type == 'fr-s')	$main = "https://www.flightradar24.com/multiview/47.41,8.24/12";

$frameset = <<<EOT
<frameset rows="60,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu"  marginwidth="5" marginheight="2" scrolling="no"   src="{$menu}" noresize>
	<frame name="main" marginwidth="5" marginheight="2" scrolling="auto" src="{$main}" noresize>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
