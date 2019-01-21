<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");


$type = getRequestOrInit('type', 'sm');
$mode = getRequestOrInit('mode', 'res');

$menu = "menu.php";
$main = $rm_soaringspot_url . "/results?lang=de";

if ($type == 'rm')		$main = $rm_soaringspot_url . "/results?lang=de";
if ($type == 'sm')		$main = $sm_soaringspot_url . "/results?lang=de";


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