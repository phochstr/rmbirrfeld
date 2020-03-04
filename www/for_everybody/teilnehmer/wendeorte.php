<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
</head>
<body>

	<div class=main_block>
		<div class=rm_h1>Wendepunktkatalog (Version 2016V1)</div>
		<div class=big_col_block>
			<div class=rm_text>Neu enth&auml;lt das ZIP auch das Format Excel</div>
			<div class=rm_text>
				<table width=250>
					<tr>
						<td class=sidebarlink><a href='../../resources/downloads/LSZF2016V1.zip'>ZIP / Alle Formate</a></td>
					</tr>
				</table>
			</div>
		</div>
		<div class=rm_end></div>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo $renderedTable;

include '../sponsoren/sponsorenblock.txt';
echo <<<EOT
	</div>
	
</body>
</html>
EOT;
?>