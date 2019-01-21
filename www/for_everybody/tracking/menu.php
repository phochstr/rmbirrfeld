<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");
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
<base target="main">
</head>

<body class=menu_body>

<?php
$mode = getRequestOrInit('mode', '');

echo "<table border=\"0\"><tr>";
echo "<td class=\"nav\" width=\"200\">In diesem Frame</td>";
echo "<td class=\"nav\" width=\"100\">Glidertracker</td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=gt-o\" target=\"_parent\">gem. offen</a></td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=gt-s\" target=\"_parent\">gem. 15m</a></td>";
/*
echo "<td class=\"nav\" width=\"100\">FlightRadar24</td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=fr-o\" target=\"_parent\">gem. offen</a></td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=fr-s\" target=\"_parent\">gem. 15m</a></td>";
*/
/*
foreach ($rm_dates as $date) 
{
    echo "<td class=navlink width=\"100\"><a href=\"frame.php?datum=$date&mode=$mode\" target=\"_parent\">$date</a></td>";
}
*/
echo "</tr></table>";

echo "<table border=\"0\"><tr>";
echo "<td class=\"nav\" width=\"200\">In einem seperaten Tab</td>";
echo "<td class=\"nav\" width=\"100\">Glidertracker</td>";
echo "<td class=navlink width=\"100\"><a href=\"http://www.glidertracker.org/#lst=http://smbirrfeld.ch/www/mix-open.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk=http://smbirrfeld.ch/www/mix-open.tsk\" target=\"_blank\">gem. offen</a></td>";
echo "<td class=navlink width=\"100\"><a href=\"http://www.glidertracker.org/#lst=http://smbirrfeld.ch/www/mix-15m.csv&lat=47.5&lon=7.5&z=7&nowelcome&z=9&tsk=http://smbirrfeld.ch/www/mix-15m.tsk\" target=\"_blank\">gem. 15m</a></td>";
/*
echo "<td class=\"nav\" width=\"100\">FlightRadar24</td>";
echo "<td class=navlink width=\"100\"><a href=\"https://www.flightradar24.com/multiview/47.41,8.24/12\" target=\"_blank\">gem. offen</a></td>";
echo "<td class=navlink width=\"100\"><a href=\"https://www.flightradar24.com/multiview/47.41,8.24/12\" target=\"_blank\">gem. 15m</a></td>";
*/

/*
foreach ($rm_dates as $date) 
{
    echo "<td class=navlink width=\"100\"><a href=\"frame.php?datum=$date&mode=$mode\" target=\"_parent\">$date</a></td>";
}
*/
echo "</tr></table>";

?>
</body>
</html>
