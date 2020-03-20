<?php

// TODO - Querchecken mit anderen Berechnungen (Barzahlungs-Zuschlag)
require_once ('inc.php');
require_once ('functions.php');

$action = getRequestOrInit('action');
$login = getRequestOrInit('login');

$teilnehmerList = new Teilnehmer();

function strtochf($value)
{
	$strtochf = '';
	if ($value > 0)
	{
		if ($value > 999)	$strtochf = floor($value/1000)."'";
		$strtochf .= round($value % 1000).".00";
	}
	return $strtochf;
}

switch ($action) {
    case 'payed':
        $teilnehmerList->set_paid_by_login($login);
        break;
    case 'notpayed':
        $teilnehmerList->reset_paid_by_login($login);
        break;
    case 'ausweiseok':
        $teilnehmerList->set_ausweise_ok_by_login($login);
        break;
    case 'ausweisenotok':
        $teilnehmerList->reset_ausweise_ok_by_login($login);
        break;
    case 'rueckholen':
        $teilnehmerList->set_rueckholen_by_login($login);
        break;
    case 'notrueckholen':
        $teilnehmerList->reset_rueckholen_by_login($login);
        break;
    case 'gotgift':
        $teilnehmerList->set_gotgift_ok_by_login($login);
        break;
    case 'notgotgift':
        $teilnehmerList->reset_gotgift_ok_by_login($login);
        break;
    case 'camping':
        $teilnehmerList->set_camping_ok_by_login($login);
        break;
    case 'keincamping':
        $teilnehmerList->reset_camping_ok_by_login($login);
        break;
    case 'junior':
        $teilnehmerList->set_junior_ok_by_login($login);
        break;
    case 'keinjunior':
        $teilnehmerList->reset_junior_ok_by_login($login);
        break;
    default:
        break;
}

$renderedHTML = <<<EOT
			<div class="rm_h1">Admin Check - Check In</div>
			<div class="big_col_block">
EOT;

$tot_betrag = 0;
$tot_camping = 0;
$tot_rueckholen = 0;
$tot_barzuschlag = 0;
$summe_betrag = 0;
$summe_rueckholen = 0;
$summe_nenngeld = 0;
$summe_barzuschlag = 0;

foreach ($class_key as $class) {
    if ($class != 0) {
        
        $renderedHTML .= <<<EOT
							<table bgcolor={$class_bgcolor[$class]} border=0">
								<colgroup>
									<col width="30">
									<col width="30">
									<col width="180">
									<col width="60">
									<col width="60">
									<col width="60">
									<col width="80">
									<col width="80">
									<col width="80">
									<col width="80">
									<col width="80">
									<col width="80">
								</colgroup>
								<tr><th colspan=11>$class_name[$class]</th></tr>
								<tr>
									<th class=th_1_c>SM/RM</th>
									<th class=th_1_c>WK</th>
									<th class=th_1  >Teilnehmer</th>
									<th class=th_1_c>Sportlizenz</th>
									<th class=th_1_c>Shirtgr]ouml;sse</th>
									<th class=th_1_c>Junior</th>
									<th class=th_1_c>Bezahlt</th>
									<th class=th_1_c>Total</th>
									<th class=th_1_c>Nenngeld</th>
									<th class=th_1_c>R&uuml;ckholen</th>
									<th class=th_1_c>Camping</th>
									<th class=th_1_c>Barzuschlag</th>
								</tr>
EOT;
        
        $teilnehmerList->load_class_by_wk($class);
		foreach ($teilnehmerList->list as $teilnehmer) 
		{
			$camping = 0;
			$rueckholen = 0;
			$barzuschlag = 0;
			$sm_participant = $rm_RMSM ? ((preg_match('/nur rm/', strtolower($teilnehmer['angaben']))) ? false : true) : false;
			
			if ($teilnehmer['camping'] == 'ja')			$tot_camping++;
			if ($teilnehmer['rueckholen'] == 'ja')		$tot_rueckholen++;
			if ($teilnehmer['bezahlt'] != "" && $teilnehmer['bezahlt'] != '0000-00-00') {
			    $barzuschlag = 0;
			} else {
			    $barzuschlag = $sm_participant ? $sm_barzuschlag : $rm_barzuschlag;
			}
			
			if ($sm_participant) {
				if ($teilnehmer['junior'] == 'ja') {
					$nenngeld = $rm_nenngeld_junior;
					if ($teilnehmer['camping'] == 'ja')			$camping = $rm_camping_junior;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = $rm_rueckholen_junior;
				} else {
				    $nenngeld = $rm_nenngeld_senior;
				    if ($teilnehmer['camping'] == 'ja')			$camping = $rm_camping_senior;
				    if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = $rm_rueckholen_senior;
				}
			} else {
				if ($teilnehmer['junior']== 'ja') {
				    $nenngeld = $sm_nenngeld_junior;
				    if ($teilnehmer['camping'] == 'ja')			$camping = $sm_camping_junior;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = $sm_rueckholen_senior;
				}
				else {
				    $nenngeld = $sm_nenngeld_senior;
				    if ($teilnehmer['camping'] == 'ja')			$camping = $sm_camping_senior;
				    if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = $sm_rueckholen_senior;
				}
			}
            // Total fuer Teilnehmer
			$betrag				 = $nenngeld + $camping + $rueckholen + $barzuschlag;
			
			// Summen fuer Totalzeile   
			$summe_nenngeld		+= $nenngeld;
			$summe_rueckholen	+= $rueckholen;
			$summe_camping		+= $camping;
			$summe_barzuschlag  += $barzuschlag;
			$summe_betrag 		+= $betrag;
			
			// CHF Strings fuer Teilnehmerzeile
			$nenngeld_str 		 = strtochf($nenngeld);
			$camping_str		 = strtochf($camping);
			$rueckholen_str		 = strtochf($rueckholen);
			$barzuschlag_str     = strtochf($barzuschlag);
			$betrag_str          = strtochf($betrag);
			$tmp_name = $teilnehmer['name'].' '.$teilnehmer['vorname'];

			if ($sm_participant) {
   				$tmp_image = '<img src='.$rm_icon_url.'/ch.png width="18">';
			} else{
			    $tmp_image = '<img src='.$rm_icon_url.'/ag.png width="18">';
			}
            $commontext = "&login={$teilnehmer['login']}\" onclick=\"return confirm('Hat {$tmp_name} wirklich ";
            $renderedHTML .= <<<EOT

								<tr>
									<td class=td_1_c>{$tmp_image}</td>
									<td class=td_1_c>{$teilnehmer['wk']}</td>
									<td class=td_1>{$tmp_name}</td>
									<td class=td_1_c>{$betrag_str}</td>
EOT;
            if ($barzuschlag == 0) {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=notpayed{$commontext}NICHT bezahlt?')"> {$teilnehmer['bezahlt']}</a></td>
EOT;
            } else {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=payed{$commontext}bezahlt?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
            }
            
            if ($teilnehmer['ausweise'] != 'nein') {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=ausweisenotok{$commontext}KEINE g&uuml;ltigen Papiere?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            } else {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=ausweiseok{$commontext}g&uuml;ltige Papiere?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
            }
            $renderedHTML .= <<<EOT
									<td class=td_1_c>{$nenngeld_str}</td>
									<td class=td_1_c>{$rueckholen_str}</td>
EOT;
            
            if ($teilnehmer['rueckholen'] != 'nein') {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=notrueckholen{$commontext}den R&uuml;ckholservice abbestellt?')"><img src="{$rm_icon_url}/car_compact_red.png" width="16"></a></td>
EOT;
            } else {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=rueckholen{$commontext}den R&uuml;ckholservice gebucht?')">&nbsp;</a></td>
EOT;
            }
             $renderedHTML .= <<<EOT
									<td class=td_1_c>{$camping_str}</td>
EOT;
           
             if ($teilnehmer['camping'] != 'nein') {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=keincamping{$commontext}keine Campingabsicht?')"><img src="{$rm_icon_url}/zelt.png" width="30">&nbsp;</a></td>
EOT;
            } else {
                $renderedHTML .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=camping{$commontext}Campingabsicht?')"></a></td>
EOT;
            }
            
            if ($teilnehmer['junior'] != 'nein') {
				$renderedHTML .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=keinjunior{$commontext}keinen Junior Status?')"><img src="{$rm_icon_url}/check.png" width="16">&nbsp;</a></td>
EOT;
            }
            else {
				$renderedHTML .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=junior{$commontext}Junior Status?')"></a></td>
EOT;
             }
			
            // ------------------------------------------------------------------------------------------------------------
            
            /*
             * Der folgende Abschnitt stellt die Kontrolle fuer den Bezug von T-Shirts, Kaffetassen oder andere Gegenstaende dar.
             * In der Datenbank kann fuer T-Shirts im Feld "gift" jeweils die Groesse S, M, L und XL oder aehnlich bei der Anmeldung eingetragen werden.
             * In diesem Fall werden somit 2 Spalten noetig: Groesse und Kontrollfeld.
             * Weiter unten ist fuer eine Kafffeetasse nur eine Kolonne noetig. Dieser Abschnitt ist also einstweilen auskommentiert.
             * Bitte bei einem Wechseln also auch nur den einen oder anderen Abschnitt auskommentieren.
             * BITTE NICHTS LOESCHEN!
             */
            // ------------------------------------------------------------------------------------------------------------
           /*
            if ($teilnehmer['gotgift'] != "nein") {
                $renderedTable .= <<<EOT
									<td class=td_1_c width="30">{$teilnehmer['gift']}</td> 
									<td class=td_1_c width="30"><a href="teilnehmer_check.php?action=notgotgift{$commontext}das Mitnahmegeschenk noch nicht bezogen?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            } else {
                $renderedTable .= <<<EOT
									<td class=td_1_c width="30">{$teilnehmer['gift']}</td> 
									<td class=td_1_c width="30" title="Gib ein T-Shirt Gr&ouml;sse: {$teilnehmer['gift']}"><a href="teilnehmer_check.php?action=gotgift{$commontext}das Mitnahmegeschenk bezogen?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
            }
			*/
            // ------------------------------------------------------------------------------------------------------------
            
            /*
             * Der folgende Abschnitt stellt die Kontrolle fuer den Bezug von Kaffetassen oder anderen Gegenstaende dar.
             * In diesem Fall hier fuer Gegenstaende ohne Groessenauswahl wird also nur eine Spalte benoetigt: die Kontrollspalte.
             * Bitte bei einem Wechseln also auch nur den einen oder anderen Abschnitt auskommentieren.
             * BITTE NICHTS LOESCHEN!
             */
            
      
             // BEGINN KAFFEETASSE ODER GEGENSTAND AUSSER T-SHIRT
             
			if ($teilnehmer['gotgift'] != 'nein') {
				$renderedHTML .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=notgotgift{$commontext}das Mitnahmegeschenk noch nicht bezogen?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            }
            else {
				$renderedHTML .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=gotgift{$commontext}das Mitnahmegeschenk bezogen?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
             }
             
             // ENDE DER KAFFEETASSE

            
            // ------------------------------------------------------------------------------------------------------------
            
            if ($teilnehmer[''])
             
            $renderedHTML .= <<<EOT

								</tr>
EOT;
        }
				

    $renderedHTML .= <<<EOT
							</table><br />
EOT;

   }
}
	$summe_nenngeld_str 	= strtochf($summe_nenngeld);
	$summe_camping_str 		= strtochf($summe_camping);
	$summe_rueckholen_str	= strtochf($summe_rueckholen);
	$summe_barzuschlag_str  = strtochf($summe_barzuschlag);
	$tot_betrag 			= $summe_nenngeld + $summe_camping + $summe_rueckholen + $summe_barzuschlag;
	$tot_betrag_str 		= strtochf($tot_betrag);

    $renderedHTML .= <<<EOT
				<table border=0>
					<colgroup>
						<col width="40">
						<col width="40">
						<col width="180">
						<col width="80">
						<col width="80">
						<col width="80">
						<col width="80">
						<col width="60">
						<col width="40">
						<col width="60">
						<col width="60">
						<col width="50">
						<col width="50">
					</colgroup>
					<tr>
						<th class=th_1></th>
						<th class=th_1></th>
						<th class=th_1>Total</th>
						<th class=th_1_c>{$tot_betrag_str}</th>
						<th class=th_1_c></th>
						<th class=th_1_c></th>
						<th class=th_1_c>{$summe_nenngeld_str}</th>
						<th class=th_1_c>{$summe_rueckholen_str}</th>
						<th class=th_1_c></th>
						<th class=th_1_c>{$summe_camping_str}</th>
						<th class=th_1_c></th>
						<th class=th_1_c>{$summe_barzuschlag_str}</th>
						<th class=th_1_c></th>
					</tr>
				</table>
            </div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('KL - Teilnehmer-Check', 'page', $renderedHTML);

?>
