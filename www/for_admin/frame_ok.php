<?php
require_once ('inc.php');
require_once ('functions.php');
require_once ('classes.php');


// --- prepare for news ---

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    $datum = $lastNewsDate;
} else {
    $datum = $rm_new_year;
}

$datum = getRequestOrInit('datum', $datum);
$hnav = getRequestOrInit('hnav', 'news_admin/news_admin_hnav.php');
$page = getRequestOrInit('page', "news_admin/news.php?datum={$datum}");

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    if ($lastNewsDate < $rm_dates[0]) {
        $lastNewsDate = $rm_new_year;
    }
    $newspage = "news.php?datum=" . $lastNewsDate;
} else {
    $newspage = "news.php?datum=" . $rm_new_year;
}
$newsadmpath = 'news_admin';

$frameset = <<<EOT
<frameset cols="125,*" framespacing="2" frameborder="0">
	<frame name="vnav" noresize src="vnav_ok.php" marginwidth="2" marginheight="2" scrolling="auto" />
    <frameset rows="60,*" framespacing="2" frameborder="0">
    	<frame name="hnav"  marginwidth="5" marginheight="2" scrolling="no"   src="{$hnav}" noresize>
    	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" src="{$page}" noresize>
    </frameset>
<!--
	<frame name="frameset" src="frame.php?hnav=news_admin/news_admin_hnav.php&page=news_admin/{$newspage}" marginwidth="2" marginheight="2" scrolling="auto" />
-->
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrameset("ADMIN - {$rm_name_lang}", $frameset);
?>
