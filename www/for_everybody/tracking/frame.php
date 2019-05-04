<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");


$type = getRequestOrInit('type', 'gt-o');

$menu = "menu.php";
$main = "";

if ($type == 'gt-o')	$main = "https://www.glidertracker.org/#lst=https://smbirrfeld.ch/www/mix-open.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk=https://smbirrfeld.ch/www/mix-open.tsk";
if ($type == 'gt-s')	$main = "https://www.glidertracker.org/#lst=https://smbirrfeld.ch/www/mix-15m.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk=https://smbirrfeld.ch/www/mix-15m.tsk";
if ($type == 'fr-o')	$main = "https://www.flightradar24.com/multiview/47.41,8.24/12";
if ($type == 'fr-s')	$main = "https://www.flightradar24.com/multiview/47.41,8.24/12";


header('Content-Type: text/html; charset=UTF-8');
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
</head>

<frameset rows="60,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu" marginwidth="5" marginheight="2" scrolling="no"
		noresize src="<?php echo "$menu"; ?>">
	<frame name="main" marginwidth="5" marginheight="2" scrolling="auto"
		noresize src="<?php echo "$main"; ?>">
	<noframes></noframes>
</frameset>
</html>