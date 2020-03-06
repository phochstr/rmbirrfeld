<?php
require_once ('inc.php');
require_once ('functions.php');

// TODO unify frameset settings (row height) and frame names (hnav, page not menu, main)

$type = getRequestOrInit('type', $rm_RMSM ? 'sm' : 'rm');
$mode = getRequestOrInit('mode', 'res');

$hnav = 'resultate_hnav.php';

if ($type == 'rm')		$page = $rm_soaringspot_url . "/results?lang=de";
if ($type == 'sm')		$page = $sm_soaringspot_url . "/results?lang=de";

$hnav = getRequestOrInit('hnav', '');
$page = getRequestOrInit('main', '');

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
