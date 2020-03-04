<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");

$menu = getRequestOrInit('menu', 'menu.php');
$folder = getRequestOrInit('folder', '');
$main = getRequestOrInit('main', (($folder == "") ? "" : "picture_list.php?folder='{$folder}'"));

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu" marginwidth="0" marginheight="0" scrolling="no" noresize src="{$menu}">
	<frame name="main" marginwidth="0" marginheight="0" scrolling="auto" noresize src="{$main}">
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
