<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$renderedHTML = <<<EOT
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
	<table border="0">
		<tr>
			<td class=\"nav\" width=\"100\">Resultate/Aufgaben</td>
EOT;

if ($rm_RMSM) {
	$mode = getRequestOrInit('type', 'sm');

	$renderedHTML .= <<<EOT
			<td class=navlink width=\"100\"><a href=\"frame.php?type=sm\" target=\"_parent\">SM</a></td>
			<td class=navlink width=\"100\"><a href=\"frame.php?type=rm\" target=\"_parent\">RM</a></td>
EOT;
	
} else {
	$mode = getRequestOrInit('type', 'rm');

	$renderedHTML .= <<<EOT
			<td class=navlink width=\"100\"><a href=\"frame.php?type=rm\" target=\"_parent\">RM</a></td>
EOT;
	
}
$renderedHTML .= <<<EOT
		</tr>
	</table>
</body>
</html>
EOT;


header('Content-Type: text/html; charset=UTF-8');

echo $renderedHTML;
?>
