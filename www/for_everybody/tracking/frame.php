<?php
require_once ('inc.php');
require_once ('functions.php');
require_once ('classes.php');

// TODO: Implement for all used classes using $class_name and $class_tracking_name arrays



$type = getRequestOrInit('type', 'gt-o');

$hnav = 'tracking_hnav.php';
$page = '';

if ($type == 'gt-o')	$page = "https://www.glidertracker.org/#lst={$rm_root_url}/tracking/mix-open.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/tracking/mix-open.tsk";
if ($type == 'gt-s')	$page = "https://www.glidertracker.org/#lst={$rm_root_url}/tracking/mix-15m.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk={$rm_root_url}/tracking/mix-15m.tsk";
if ($type == 'fr-o')	$page = "https://www.flightradar24.com/multiview/47.41,8.24/12";
if ($type == 'fr-s')	$page = "https://www.flightradar24.com/multiview/47.41,8.24/12";

$frameset = <<<EOT
<frameset rows="60,*" border="0" frameborder=yes framespacing="0">
	<frame name="hnav"  marginwidth="5" marginheight="2" scrolling="no"   src="{$hnav}" noresize>
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" src="{$page}" noresize>
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

$rm_displayFrameset($frameset);
?>
