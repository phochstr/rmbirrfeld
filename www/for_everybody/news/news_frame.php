<?php
require_once ('inc.php');
require_once ('classes.php');

$page = "news.php?datum={$rm_new_year}";

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    $page = "news.php?datum=" . $lastNewsDate;
}
$hnav = 'news_hnav.php';

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=no framespacing="0">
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
