<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");

$menuEntries = $rm_dates;

$renderedTable = '';
foreach ($menuEntries as $menuEntry) {
    
    $formattedDate = formattedDate($menuEntry);
    $renderedTable .= <<<EOT
				<td class="navlink">
					<a target=main href="igc_download.php?date={$menuEntry}">{$formattedDate}</a>
				</td>
EOT;
}

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo <<<EOT
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../css/rm.css);
-->
</style>
<base target="main">
</head>
<body class=menu_body>

	<table>
		<tr>
			<td class="nav" width="100">IGC Download</td>
EOT;

echo $renderedTable;

echo <<<EOT
			</tr>
	</table>
</body>


</html>
EOT;
?>