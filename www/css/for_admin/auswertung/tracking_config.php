<?php
require_once ('inc.php');
require_once ('functions.php');

$class = getRequestOrInit('datum');
$task = getRequestOrInit('wertung');

// get all dates from news table

$compconfig = new config('compday');

$debug_msg .= '<pre>' . print_r($compconfig, true) . '</pre>';

$rmcomps = $compconfig->getConfigArray();

$debug_msg .= '<pre>' . print_r($rmcomps, true) . '</pre>';



$renderedHTML = <<<EOT
		<div class=rm_h1>Verwaltung Wettbewerbstage</div>
		<div class=big_col_block>
EOT;

foreach ($rmcomps[]) {
	if ($class != 0) {
		$renderedHTML .= <<<EOT
			<table  border=0>
				<colgroup>
					<col width="100px">
					<col width="100px">
				</colgroup>
                <thead>
    				<tr><th colspan=9 text-align="left">$class_name[$class]</th></tr>
    				<tr>
    					<th class=th_1_c>Datum</td>
    					<th class=th_1_c>Wertung</td>
    				</tr>
                </thead>
                <tbody>
EOT;

		$teilnehmerListe->load_class_by_wk($class);
		foreach ($teilnehmerListe->list as $teilnehmer) {
			$pilot 					= $teilnehmer['vorname'] . " " . $teilnehmer['name'];
			$adresse 				= $teilnehmer['adresse'].", " .$teilnehmer['plz']." ".$teilnehmer['wohnort'];
			$loggerId 				= strtoupper($teilnehmer['logger1id']);
			$email		 			= $teilnehmer['email'];
			$flarmId 				= strtoupper($teilnehmer['FlarmId']);
			$fsb 					= $teilnehmer['fsb'];
			$flugz 					= $teilnehmer['flugzeug'];
			$immatrikulation 		= $teilnehmer['immatrikulation'];
			$loggerDisplayClass 	= (isLoggerIdString($loggerId)) 	? "td_1" : "td_e";
			$flarmDisplayClass 		= (isFlarmIdString($flarmId)) 		? "td_1" : "td_e";
			$fsbDisplayClass 		= ($fsb != '0') 					? "td_1" : "td_e";

			$renderedHTML .= <<<EOT
					<tr>
						<form method="POST" name="speichern" action="tracking_config.php">
							<td class=""{$fsbDisplayClass}_c"><input type="text" name="fsb" size="8" value="{$teilnehmer['fsb']}"/></td>
							<td class=td_1>{$pilot}</td>
							<td class=td_1_c>{$immatrikulation}</td>
							<td class=td_1_c>{$flugz}</td>
							<td class=td_1_c>{$teilnehmer['wk']}</td>
							<td class="{$loggerDisplayClass}_c"><input type="text" name="id" size="8" value="{$loggerId}"/></td>
							<td class="{$flarmDisplayClass}_c"><input type="text" name="flarmid" size="8" value="{$flarmId}"/></td>
							<td class=td_1_c><input type="text" name="index" size="8" value="{$teilnehmer['indexwert']}"/></td>
							<td class=td_1_c><input type="submit" name="speichern" value="Update"/></td>
							<input type="hidden" name="login" value="{$teilnehmer['login']}"/>
						</form>
					</tr>
EOT;
		}

		$renderedHTML .= <<<EOT
                </tbody>
			</table>
			<hr />
EOT;

	}
}
$renderedHTML .= <<<EOT
						</td>
					</tr>
				</table>
			</div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Auswertung - Tracking: Aufgabe pro Klasse setzen', 'page', $renderedHTML);

?>
