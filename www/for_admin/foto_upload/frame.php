<?php
require_once ('inc.php');
require_once ('functions.php');

$hnav = getRequestOrInit('hnav', 'foto_upload_hnav.php');
$folder = getRequestOrInit('folder', '');
$page = getRequestOrInit('main', (($folder == "") ? "" : "picture_list.php?folder='{$folder}'"));

$frameset = <<<EOT
<frameset rows="60,*" framespacing="2" frameborder="0">
	<frame name="hnav" marginwidth="0" marginheight="0" scrolling="no" noresize src="{$hnav}">
	<frame name="page" marginwidth="0" marginheight="0" scrolling="auto" noresize src="{$page}">
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrameset('admin foto upload hFrame', $frameset);
?>
