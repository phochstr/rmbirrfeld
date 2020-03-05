<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/classes.php");

$main = "news.php?datum={$rm_new_year}";

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    $main = "news.php?datum=" . $lastNewsDate;
}
$menu = 'news_menu.php';

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=no framespacing="0">
	<frame name="nav"  marginwidth="5" marginheight="2" scrolling="no"   src="{$menu}" noresize>
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" src="{$main}" noresize>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
