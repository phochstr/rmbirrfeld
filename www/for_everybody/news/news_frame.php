<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/classes.php");

$main = "news.php?datum={$rm_new_year}";

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    $main = "news.php?datum=" . $lastNewsDate;
}

header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<html>
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css">
	<!--
	@import url(../../css/rm.css);
	-->
	</style>
	</head>

	<frameset rows="30,*" border="0" frameborder=no framespacing="0">
		<frame name="news_menu" marginwidth="5" marginheight="2" scrolling="no" noresize src=news_menu.php >
		<frame name="news_main" marginwidth="5" marginheight="2" scrolling="auto" noresize src="{$main}">  
	</frameset>
	<noframes></noframes>
</html>
EOT;
?>