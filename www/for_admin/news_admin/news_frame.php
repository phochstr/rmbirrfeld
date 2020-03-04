<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$main = "news.php?datum=" . $rm_new_year;

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    if ($lastNewsDate < $rm_dates[0]) {
        $lastNewsDate = $rm_new_year;
    }
    $main = "news.php?datum=" . $lastNewsDate;
}

$renderedPage = <<<EOT
	<frameset rows="30,*" border="0" frameborder=yes framespacing="0">
		<frame name="news_menu" marginwidth="5" marginheight="2" scrolling="no" noresize src=news_menu.php >
		<frame name="news_main" marginwidth="5" marginheight="2" scrolling="auto" noresize src="{$main}">
	</frameset>
	<noframes></noframes>
</html>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($renderedPage);
?>
