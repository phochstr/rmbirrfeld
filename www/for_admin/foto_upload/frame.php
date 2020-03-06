<?php
require_once ('inc.php');
require_once ('functions.php');

$hnav = getRequestOrInit('hnav', 'foto_upload_hnav.php');
$folder = getRequestOrInit('folder', '');
$page = getRequestOrInit('main', (($folder == "") ? "" : "picture_list.php?folder='{$folder}'"));

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=yes framespacing="0">
	<frame name="hnav" marginwidth="0" marginheight="0" scrolling="no" noresize src="{$hnav}">
	<frame name="page" marginwidth="0" marginheight="0" scrolling="auto" noresize src="{$page}">
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

$rm_displayFrameset($frameset);
?>
