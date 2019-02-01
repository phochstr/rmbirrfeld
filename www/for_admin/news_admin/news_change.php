<?php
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
<title>RM Birrfeld News</title>
</head>
<body>

<?php
$id = getRequestOrInit('id', '');
$datum = getRequestOrInit('datum', '');
$zeit = getRequestOrInit('zeit', '');
$titel = getRequestOrInit('titel', '');
$text = getRequestOrInit('text', '');
$action = getRequestOrInit('action', '');

if ($action == 'update') {
    $newsItems = new NewsItems();
    $newsItems->update_item($id, $datum, $zeit, $titel, $text);
}

echo "<br><div class=\"rm_h1\">Eintrag &auml;ndern</div>";
echo "<form>";

$newsItems = new NewsItems();
$newsItem = $newsItems->item_by_id($id);
$cols = 120;
$rows = 25;

echo "<table class=rm_no_border>";
echo "<tr><td>Datum:</td><td><input 		name=\"datum\" 					value=\"" . $newsItem['datum'] . "\"></input></td></tr>";
echo "<tr><td>Zeit:</td><td><input 		name=\"zeit\"					value=\"" . $newsItem['zeit'] . "\"></input></td></tr>";
echo "<tr><td>Titel:</td><td><input 		name=\"titel\"	size=\"100\"	value=\"" . $newsItem['titel'] . "\"></input></td></tr>";
echo "<tr><td valign=top>Text:</td><td><textarea 	name=\"text\" cols=$cols rows=$rows>" . $newsItem['text'] . "</textarea></td></tr>";
echo "</table>";

echo "<input type=\"hidden\" name=\"id\" value=" . $newsItem['id'] . "></input>";
echo "<input type=\"submit\" name=\"action\" value=update></input>";
echo "<form>";
echo "<div class=rm_h2><a href=news.php?datum=" . $newsItem['datum'] . ">Zur&uuml;ck</<a></div><br>";

?>

<div class="rm_end"></div>
</body>
</html>

