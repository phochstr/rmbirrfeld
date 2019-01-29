<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");

$menu = getRequestOrInit('menu', 'menu.php');
$folder = getRequestOrInit('folder', '');
$main = getRequestOrInit('main', (($folder == "") ? "" : "picture_list.php?folder='{$folder}'"));

$renderedPage = <<<EOT
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
</head>
<frameset rows="28,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu" marginwidth="0" marginheight="0" scrolling="no"
		noresize src="{$menu}">
	<frame name="main" marginwidth="0" marginheight="0" scrolling="auto"
		noresize src="{$main}">
	<noframes></noframes>
</frameset>
</html>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');
echo $renderedPage;
?>