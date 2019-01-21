<?
require_once("../../../include/inc.php");
require_once("../../../include/functions.php");
?>
<html>
<head>
<style type="text/css"><!--@import url(../../css/rm.css);--></style>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>SM Birrfeld 2012, Menu Programm</title>
<base target="page">
</head>
<body class=menu_body>

<?php

echo "<table><tr>";
echo "<td class=\"nav\">Programm</td>";
echo "<td class=navlink><a href=\"../themaframe.php?menu=program/program_menu.php&main=program/program.php\" target=\"_parent\">Übersicht</a></td>";
echo "<td class=navlink><a href=\"../themaframe.php?menu=program/program_menu.php&main=program/program_2012-05-16.php\" target=\"_parent\">Mi. 16. Mai</a></td>";

foreach ($rm_dates as $date)
{
	$formattedDate = formattedShortDate($date);
	echo "<td class=navlink><a href=\"../themaframe.php?menu=program/program_menu.php&main=program/program_$date.php\" target=\"_parent\">$formattedDate</a></td>";
}
echo "<td class=navlink><a href=\"../themaframe.php?menu=program/program_menu.php&main=program/program_2012-05-27.php\" target=\"_parent\">So. 27. Mai</a></td>";
echo "</tr></table>";

?>
</body>

</html>
