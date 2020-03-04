<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>
<title>Sponsoren RM Birrfeld</title>
</head>
<body>

	<div class=main_block>
		<div class="rm_h1">Unsere Sponsoren</div>
		<div class=big_col_block>
			<div class="rm_text">
				Wir m&ouml;chten uns bei allen Unternehmen, Institutionen und Privatpersonen bedanken, welche uns unterst&uuml;tzen.<br />
				Solche Anl&auml;sse sind undenkbar ohne eine entsprechende Unterst&uuml;tzung.
			</div>
		</div>
		<div class=rm_end></div>

EOT;

if ($classkey["JSM"]) {
    $renderedTable .= <<<EOT
		<div class=big_col_block>
		<br><br>
		<div class="rm_h1">Unterst&uuml;zung f&uuml;r die CH-Junioren</div>
			<div class="rm_text">
				Wir haben ein "Sparschwein" aufgestellt, um den CH-Junioren nicht die vollen Schleppkosten verrechnen zu m&uuml;ssen.<br />
				Verschiedene Personen und Institutionen haben bis jetzt geholfen das Schwein zu f&uuml;ttern. 
			</div>

			<div class="rm_text">
				<b>&nbsp;Ruedi St&uuml;ssi, Dielsdorf</b>
			</div>
			<div class="rm_text">
				<b>&nbsp;Thomas H&uuml;mbelin, Rupperswil</b>
			</div>
			<div class="rm_text">
				<b>&nbsp;Richi H&auml;chler, Dielsdorf</b>
			</div>
			<div class="rm_text">
				<b>&nbsp;Segelfluggruppe Lenzburg</b>
			</div>

			<div class="rm_text">
				Aktuell sollten die Mittel ausreichen, um den Junioren eine Reduktion der Schleppminuten im Bereich von Fr 2.00 zu gew&auml;hren.
				Nat&uuml;rlich nehmen wir weiterhin Spenden entgegen.
				Herzlichen Dank f&uuml;r die Unterst&uuml;tzung. 
			</div>
		</div>
EOT;
}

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
