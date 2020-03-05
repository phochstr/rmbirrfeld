<?php
require_once ('../../include/functions.php');

// TODO unify frameset settings (row height) and frame names (nav, page not menu, main)
// TODO rename top menus to nav
// TODO make sure all framesets have a noframes clause


$type = getRequestOrInit('type', $rm_RMSM ? 'sm' : 'rm');
$mode = getRequestOrInit('mode', 'res');

$menu = "menu.php";

if ($type == 'rm')		$main = $rm_soaringspot_url . "/results?lang=de";
if ($type == 'sm')		$main = $sm_soaringspot_url . "/results?lang=de";

$menu = getRequestOrInit('menu', '');
$main = getRequestOrInit('main', '');

$frameset = <<<EOT
<frameset rows="60,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu"  marginwidth="5" marginheight="2" scrolling="no"   src="{$menu}" noresize>
	<frame name="main" marginwidth="5" marginheight="2" scrolling="auto" src="{$main}" noresize>
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
