<?php
require_once ('inc.php');
require_once ('functions.php');

$hnav = getRequestOrInit('hnav', '');
$page = getRequestOrInit('main', '');

$frameset = <<<EOT
<frameset rows="60,*" border="0" frameborder=no framespacing="2">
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
