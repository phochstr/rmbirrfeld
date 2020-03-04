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

<script type="text/javascript"
	src="../../../include/highslide/highslide.js"></script>
<link rel="stylesheet" type="text/css"
	href="../../../include/highslide/highslide.css" />
<script type="text/javascript">
	hs.graphicsDir = '../../../include/highslide/graphics/';
	hs.wrapperClassName = 'borderless';
</script>


</head>
<body>
	<div class=main_block>
		<table  align="center" border="0" cellspacing="0" 	cellpadding="0">
			<tr>
					<td class=rm_h1>Zufahrt Birrfeld</td>
					<td class=rm_h1>Lageplan</td>
<!--
					<td class=rm_h1>Zufahrt Fluggel&auml;nde und Camping</td>
					<td class=rm_h1>SM City</td>
-->
			</tr>
			<tr>
				<td>&nbsp;
			</tr>
			<tr valign="middle" align="center">
				<td><a href="../../resources/graphics/organisation/ZufahrtBirrfeld.png" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/ZufahrtBirrfeld.png" height="240px;" border="0" /></a></td>
				<td><a href="../../resources/graphics/organisation/Lageplan_2019.png" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/Lageplan_2019.png" height="240px;" border="0" /></a></td>
<!--
				<td><a href="../../resources/graphics/organisation/Folie2.PNG" class="highslide" onclick="return hs.expand(this)"> <img src="../../resources/graphics/organisation/Folie2.PNG" height="240px;" border="0" title="Klicke" /></a></td>
				<td><a href="../../resources/graphics/organisation/Folie3.PNG" class="highslide" onclick="return hs.expand(this)"> <img	src="../../resources/graphics/organisation/Folie3.PNG" height="240px;" border="0" title="Klicke" /></a></td>
-->

			</tr>
			<tr>
				<td class=rm_h2 align="center">A1 Ausfahrt M&auml;genwil oder <br>A3 Ausfahrt Lupfig!</td>
				<td class=rm_h2 align="center">Lageplan Fluggel&auml;nde</td>
<!--
				<td class=rm_h2 align="center">Zu- und Wegfahrt zum Fluggel&auml;nde und Camping nur von S&uuml;den!</td>
				<td class=rm_h2 align="center">Zugang zur SM City zu Fuss vom Fluggel&auml;nde und Camping oder vom Besucherparkplatz!</td>
-->
			</tr>

		</table>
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