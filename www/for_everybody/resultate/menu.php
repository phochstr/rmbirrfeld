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
$mode = getRequestOrInit('mode', 'sm');

echo "<table border=\"0\"><tr>";
echo "<td class=\"nav\" width=\"100\">Resultate/Aufgaben</td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=sm\" target=\"_parent\">SM</a></td>";
echo "<td class=navlink width=\"100\"><a href=\"frame.php?type=rm\" target=\"_parent\">RM</a></td>";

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
