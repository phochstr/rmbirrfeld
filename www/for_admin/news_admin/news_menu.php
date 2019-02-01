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
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>


<body class=menu_body>


</head>
<base target=main>

<?php

$newsDates = new NewsDates();
$width = 150 + (count($newsDates->list) +1) * 100;
echo "<table><tr>";
echo "<td class=nav width=\"150\">Liveticker verwalten</td>";
foreach ($newsDates->list as $newDate)
{
    echo "<td class=navlink width=\"80\"><a href=news.php?datum={$newDate['datum']} target=news_main>{$newDate['titel']}</a></td>";
}
echo "</tr></table>";
?>

</body>
</html>

