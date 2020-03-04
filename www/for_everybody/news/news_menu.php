<?php
header('Content-Type: text/html; charset=UTF-8');
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$renderedHTML = '';
$newsDates = new NewsDates();
$width = 100 + count($newsDates->list) * 80;
$renderedHTML .= <<<EOT
		<table border="0" width="{$width}">
			<tr>
				<td class=nav>News</td>

EOT;

foreach ($newsDates->list as $newsDate) {
    $renderedHTML .= "				<td class=navlink><a href=news.php?datum={$newsDate['datum']} target=news_main>{$newsDate['titel']}</a></td>\n";
}
$renderedHTML .= <<<EOT
			</tr>
		</table>
EOT;

echo <<<EOT
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<style type="text/css">
		<!--
		@import url(../../css/rm.css);
		-->
		</style>
		<base target=news_main>
	</head>
	<body class=menu_body>
{$renderedHTML}
	</body>
</html>

EOT;

?>
