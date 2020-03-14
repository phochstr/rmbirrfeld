<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
    <table border="0" width="1000">
		<tr>
			<td class="nav" width="175">Infos f&uuml;r Teilnehmer</td>
			<td class="navlink"><a href="einleitung.php">Willkommen</a></td>
			<td class="navlink"><a href="../woistwas/uebersicht.php">Was Ist Wo&nbsp;</a></td>
			<td class="navlink"><a href="administration.php">Admin.</a></td>
			<td class="navlink"><a href="sicherheit.php">Sicherheit</a></td>
			<td class="navlink"><a href="aufbau.php">Aufbau</a></td>
			<td class="navlink"><a href="start_abflug.php">Start</a></td>
			<td class="navlink"><a href="ankunft_landung.php">Landung</a></td>
			<td class="navlink"><a href="luftraeume.php">Luftraum</a></td>
			<td class="navlink"><a href="wendeorte.php">Wendepunkte</a></td>
			<td class="navlink"><a href="auswertung.php">Auswertung</a></td>
			<td class="navlink"><a href="al_deutschland.php">Landungen in D</a></td>
		</tr>
	</table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Infos f&uuml;r Teilnehmer', 'hnav', $renderedHTML);

?>
