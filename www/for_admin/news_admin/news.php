<?php
error_reporting(E_ALL);
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");


// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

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
<title>News Vorbereitung</title>
</head>
<body>

<?php
$id =     getRequestOrInit('id', '');
$datum =  getRequestOrInit('datum', "{$rm_new_year}"); // Init als Vorbereitungsnews
$zeit =   getRequestOrInit('zeit', date("H:i:s"));
$action = getRequestOrInit('action', '');

$result = '';

$isVorbereitung = ($datum == "{$rm_new_year}");

switch ($action) {
    case 'create':
        $newsItems = new NewsItems();
        $newsItems->create_item($datum, $zeit);
        break;
    case 'delete':
        $newsItems = new NewsItems();
        $newsItems->delete_item($id);
        break;
    case 'release':
        $newsDates = new NewsDates();
        $newsDates->release($datum);
        break;
    case 'lock':
        $newsDates = new NewsDates();
        $newsDates->lock($datum);
        break;
    case 'release_item':
        $newsItems = new NewsItems();
        $newsItems->release_item($id);
        break;
    case 'lock_item':
        $newsItems = new NewsItems();
        $newsItems->lock_item($id);
        break;
    case 'copy_item':
        $newsItems = new NewsItems();
        $result = $newsItems->copy_item($id, $datum);
        break;
    case 'duplicate_item':
        $newsItems = new NewsItems();
        $result = $newsItems->duplicate_item($id, $zeit);
        break;
}

// create readable date
$int_date = strtotime($datum);
$compDay = date("w", $int_date);
$this_year = date("Y", $int_date);
$this_month = date("n", $int_date);

if ($isVorbereitung) {
    $newsHeader = 'Vorbereitungs-News';
} else {
    $newsHeader = 'News am ' .date("j", $int_date) . ". " . $monate[$this_month - 1] . " " . $this_year;
}

// read all News Dates - prep period ($rm_new_year), competition days
$newsDates = new NewsDates();
foreach ($newsDates->list as $newsDate) {
    if ($newsDate['datum'] != $datum) continue;
    
    // create headers and show news items pertaining to this NewsDate.
    if ($newsDate['released'] == 'on') {
        echo "<br><div class=\"rm_h1\">$newsHeader (publiziert) verwalten</div>";
        echo "<div class=rm_h2><a href=news.php?action=lock&datum={$datum}>nicht publizieren</<a></div>";
    } else {
        echo "<br><div class=\"rm_h1\">$newsHeader (nicht publiziert) verwalten</div>";
        echo "<div class=rm_h2><a href=news.php?action=release&datum={$datum}>publizieren</<a></div>";
    }
    break;
}
echo "<div class=rm_h2><a href=news.php?action=create&datum={$datum}>neuer Eintrag</<a></div>";

// retrieve newsItems pertaining to selected newsDate.
$newsItems = new NewsItems($datum);
foreach ($newsItems->list as $newsItem) {
    echo "<hr><table>";
    echo "<tr>";
    if ($newsItem['released'] == 'on'){
        echo "<td class=th_1 width=120><a href=news.php?action=lock_item&id={$newsItem['id']}&datum={$datum}>nicht publizieren</a></td>";
        echo "<td class=th_1 width=100>{$newsItem['datum']}</td><td class=th_1 width=100>{$newsItem['zeit']}</td><td class=th_1>{$newsItem['titel']}</td>";
    } else {
        echo "<td class=th_1 width=120><a href=news.php?action=release_item&id={$newsItem['id']}&datum={$datum}>publizieren</a></td>";
        echo "<td class=td_e width=100>{$newsItem['datum']}</td><td class=td_e width=100>{$newsItem['zeit']}</td><td class=td_e>{$newsItem['titel']}</td>";
        echo "<td class=th_1 width=120><a href=news.php?action=delete&id={$newsItem['id']}&datum={$datum} onclick=\"return confirm('Wirklich l&ouml;schen?')\">l&ouml;schen</a></td>";
    }    
    echo "</tr><tr>";
    
    echo "<td class=th_1 width=60><a href=news_change.php?id=" . $newsItem['id'] . ">&auml;ndern</a></td>";
    
    if ($newsItem['released'] == 'on')
        echo "<td class=td_1 colspan=\"3\" width=\"700\">" . $newsItem['text'] . "</td></tr>";
    else
        echo "<td class=td_e colspan=\"3\" width=\"700\">" . $newsItem['text'] . "</td></tr>";
    echo "</table>";
    
    echo "<table><tr>";
    echo "<td class=th_1>Diesen Eintrag an einem anderen Tag nochmals verwenden</td>";
    $newsDates = new NewsDates();
    foreach ($newsDates->list as $newsDate) {
        if ($newsDate['datum'] == $datum)
            echo "<td class=td_1></td>";
        else
            echo "<td class=td_1><a href=news.php?action=copy_item&id=" . $newsItem['id'] . "&datum=" . $newsDate['datum'] . ">" . $newsDate['datum'] . "</a></td>";
    }
    echo "</tr><tr>";
    echo "<td class=th_1>Diesen Eintrag an gleichen Tag nochmals verwenden (um $zeit)</td>";
    $newsDates = new NewsDates();
    foreach ($newsDates->list as $newsDate) {
        if ($newsDate['datum'] == $datum)
            echo "<td class=td_1><a href=news.php?action=duplicate_item&id=" . $newsItem['id'] . "&zeit=$zeit>" . $newsItem['datum'] . "</td>";
        else
            echo "<td class=td_1></a></td>";
    }
    echo "</tr><table>";
}
echo "<hr>";

echo "<br><div class=rm_h2>$result</div>";

?>
<div class="rm_end"></div>
</body>
</html>

