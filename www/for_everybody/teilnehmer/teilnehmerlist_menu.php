<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$bodyStart = <<<EOT
<body class=menu_body>
    <div class=main_block>
EOT;

$renderedHTML = <<<EOT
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
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
