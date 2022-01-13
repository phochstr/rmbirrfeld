<?php
require_once ('inc.php');
require_once ('functions.php');

$total = 0;

$renderedHTML = <<<EOT
		<div class=rm_h1>Angemeldete Teilnehmende</div>
		<div class=big_col_block>
			<table border=0 width=60%>
EOT;

foreach ( $class_key as $class ) {
	if ($class != 0) {
		$klasse = $class_name [$class];
		if ($klasse != $msgSelect) {
			$bgcolor = $class_bgcolor [$class];
			$cnt = 0;
			$teilnehmer_list = new Teilnehmer ();
			$teilnehmer_list->load_class_by_wk ( $class );
			foreach ( $teilnehmer_list->list as $teilnehmer ) {
				$cnt ++;
				$total ++;
			}
			if ($cnt > 0) 			$tnTotal ="$cnt Teilnehmer*in";
			if ($cnt > 1) 			$tnTotal ="$cnt Teilnehmer*innen";
			if ($cnt < 1) 			$tnTotal ="noch keine Anmeldungen";
			$renderedHTML .= <<<EOT
						<tr><td valign=top align=center>
							<table border=0 bgcolor=$bgcolor width=100%>
EOT;
			if ($rm_RMSM) {
				$renderedHTML .= <<<EOT
								<tr><th colspan=7>$class_name[$class]&nbsp;({$tnTotal})</th></tr>
								<th class=td_1_c>SM/RM</th><th class=td_1>WKZ</th><th class=td_1>Name</th><th class=td_1>Immatrikulation</th><th class=td_1>Flugzeug</th><th class=td_1>Junior*in</th><th class=td_1>Index</th></tr>
EOT;
			} else {
				$renderedHTML .= <<<EOT
								<tr><th colspan=6>$class_name[$class]&nbsp;({$tnTotal})</th></tr>
								<tr><th class=td_1>WKZ</th><th class=td_1>Name</th><th class=td_1>Immatrikulation</th><th class=td_1>Flugzeug</th><th class=td_1>Junior*in</th><th class=td_1>Index</th></tr>
EOT;
			}
			foreach ( $teilnehmer_list->list as $teilnehmer ) {
				// Wettbewerbskennzeichen in Uppercase
				$wk = strtoupper ( $teilnehmer ['wk'] );
				$immatrikulation = urlencode ( $teilnehmer ['immatrikulation'] );

				$teamname = $teilnehmer ['teamname'];
				$index = $teilnehmer ['indexwert'];
				$pilot1 = $teilnehmer ['name'] . " " . $teilnehmer ['vorname'];
				$flugzeug = $teilnehmer ['flugzeug'];
				$name = ($class == $rm_TeamClassIndex) ? $teamname : $pilot1;

				$comment = ($teilnehmer ['junior'] == 'ja') ? '<img src=' . $rm_icon_url . '/check.png width="15">' : '';

				if ($rm_RMSM) {
					if (preg_match ( '/nur rm/', strtolower ( $teilnehmer ['angaben'] ) )) {
						$tmp_image = '<img src=' . $rm_icon_url . '/ag.png width="15">';
						$renderedHTML .= <<<EOT
														<tr>
															<td class=td_1_c>{$tmp_image}</td>
EOT;
					} else {
						$tmp_image = '<img src=' . $rm_icon_url . '/ch.png width="15">';
					}
				} 

				$renderedHTML .= <<<EOT
														<td class=td_1_c>&nbsp;{$wk}&nbsp;</td>
														<td class=td_1>&nbsp;{$name}&nbsp;</td>
														<td class=td_1_c>&nbsp;{$immatrikulation}&nbsp;</td>
														<td class=td_1>&nbsp;{$flugzeug}&nbsp;</td>
														<td class=td_1_c>&nbsp;{$comment}&nbsp;</td>
														<td class=td_1_r>&nbsp;{$index}&nbsp;</td>
													</tr>
EOT;
			}
			$renderedHTML .= <<<EOT
											</table>
										</td></tr>
EOT;
		}
	}
}
if ($total > 0) 			$tnTotal ="$total Teilnehmer*in";
if ($total > 1) 			$tnTotal ="$total Teilnehmer*innen";
if ($total < 1) 			$tnTotal ="noch keine Anmeldungen";

$renderedHTML .= <<<EOT
			</tr>
		</table>
		<div class=rm_h2>{$tnTotal}</div>
	</div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('Teilnehmer', 'page', $renderedHTML);

?>


