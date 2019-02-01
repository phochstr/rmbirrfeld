<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

header ( 'Content-Type: text/html; charset=UTF-8' );

$renderedHTML = <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css">
	<!--
	@import url(../../css/rm.css);
	-->
	</style>
	<title>Menu Teilnehmer-Info</title>
	<base target="page">
</head>
<body class=menu_body>
	<table border="0" width="1000">
		<tr>
			<td class="nav" width="100">Teilnehmer</td>
			<td class="navlink" width="150"><a href=teilnehmerlist.php>alle&nbsp;Klassen</a></td>
EOT;

foreach ( $class_key as $class ) {
	if ($class != 0) {
		$renderedHTML .= <<<EOT
					<td class="navlink" width="150"><a href="teilnehmerlist_class.php?class=$class">{$class_name[$class]}</a></td>
		EOT;
	}
}
$renderedHTML .= <<<EOT
	<table>
		<tr>
EOT;
$teilnehmerList = new Teilnehmer ();

foreach ( $class_key as $class ) {
	if ($class == 0)
		continue;

	$teilnehmerList->load_class_by_wk ( $class );
	foreach ( $teilnehmerList->list as $teilnehmer ) {
		$wk = strtoupper ( $teilnehmer ['wk'] );
		$immatrikulation = urlencode ( $teilnehmer ['immatrikulation'] );

		$renderedHTML .= <<<EOT
			<td class="navlink" width="15"><a href="teilnehmer_detail.php?immatrikulation=$immatrikulation">&nbsp;{$wk}&nbsp;</a></td>		
EOT;
	}
}
$renderedHTML .= <<<EOT
		</tr>
	</table>
</body>
</html>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------


header('Content-Type: text/html; charset=UTF-8');

echo $renderedHTML;
?>

