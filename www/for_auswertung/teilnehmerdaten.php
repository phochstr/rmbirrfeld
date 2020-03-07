<?php
require_once ('inc.php');
require_once ('classes.php');
require_once ('functions.php');

$login = getRequestOrInit('login');
$index = getRequestOrInit('index');
$fsb = getRequestOrInit('fsb');
$id = getRequestOrInit('id');
$flarmid = getRequestOrInit('flarmid');

$teilnehmerListe = new Teilnehmer();

if ($login != '') {
	if ($index != '') {
		$teilnehmerListe->set_index_by_login($login, $index);
	}
	if ($fsb != '') {
		$teilnehmerListe->set_fsb_by_login($login, $fsb);
	}
	if ($id != '') {
		$teilnehmerListe->set_id_by_login($login, $id);
	}
	if ($flarmid != '') {
		$teilnehmerListe->set_flarmid_by_login($login, $flarmid);
	}
}

$renderedHTML = <<<EOT
			<div class=rm_h1>Verwaltung Logger-Id und Index</div>
			<div class=big_col_block>
EOT;

foreach ($class_key as $class) {
	if ($class != 0) {
		$renderedHTML .= <<<EOT
			<table bgcolor={$class_bgcolor[$class]} border=0 width=100%>
				<colgroup>
					<col width="10%">
					<col width="30%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<tr><th colspan=8>$class_name[$class]</th></tr>
				<tr>
					<th class=th_1>FSB</td>
					<th class=th_1>Teilnehmer</td>
					<th class=th_1>Immatr.</td>
					<th class=th_1>Flz</td>
					<th class=th_1>WK</td>
					<th class=th_1>Logger</td>
					<th class=th_1>Flarm</td>
					<th class=th_1>Index</td>
				</tr>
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
			$loggerDisplayClass 	= (isLoggerIdString($loggerId)) 	? "td_1_c" : "td_e_c";
			$flarmDisplayClass 		= (isFlarmIdString($flarmId)) 		? "td_1_c" : "td_e_c";
			$fsbDisplayClass 		= ($fsb != '0') 					? "td_1_c" : "td_e_c";
			
			$renderedHTML .= <<<EOT
								<tr>
									<form method="POST" name="speichern" action="teilnehmerdaten.php">
										<td class={$fsbDisplayClass}><input type="text" name="fsb" size="3" value="{$teilnehmer['fsb']}"/></td>
										<td class=td_1>{$pilot}</td>
										<td class=td_1_c>{$immatrikulation}</td>
										<td class=td_1>{$flugz}</td>
										<td class=td_1_c>{$teilnehmer['wk']}</td>
										<td class={$loggerDisplayClass}><input type="text" name="id" size="5" value="{$loggerId}"/></td>
										<td class={$flarmDisplayClass}><input type="text" name="flarmid" size="6" value="{$flarmId}"/></td>
										<td class=td_1_c><input type="text" name="index" size="5" value="{$teilnehmer['indexwert']}"/></td>
										<td class=td_1_c><input type="submit" name="speichern" value="Update!"/></td>
										<input type="hidden" name="login" size="50"	value="{$teilnehmer['login']}"/>
									</form>
								</tr>
EOT;
		}
		
		$renderedHTML .= <<<EOT
							</table>
							<br />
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

rm_displayPageAndSponsors('Auswertung - Verwaltung Logger-Id und Index', 'page', $renderedHTML);

?>
