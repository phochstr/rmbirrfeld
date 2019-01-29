<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");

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
<base target=main>
</head>
<body class=menu_body>
<?php
$teilnehmer = $rm_root . "/resources/photos/teilnehmer/";

echo "<table><tr>";
echo "<td class=nav width=150>Galerie</td>";
echo "<td class=navlink><a href=picture_list.php?folder=$teilnehmer target=main>Teilnehmer</a></d>";

echo "</table></tr>";
?>

</body>
</html>

