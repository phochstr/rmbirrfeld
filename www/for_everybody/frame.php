<?php
require_once ('../../include/inc.php');
require_once ('../../include/functions.php');

$menu = getRequestOrInit('menu', '');
$main = getRequestOrInit('main', '');

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=no framespacing="2">
	<frame name="nav"  marginwidth="5" marginheight="2" scrolling="no"   src="{$menu}" noresize>
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" src="{$main}" noresize>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
