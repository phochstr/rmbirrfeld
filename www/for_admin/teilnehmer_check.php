<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");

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

$renderedTable = '';
$tot_betrag = 0;
$tot_camping = 0;
$tot_rueckholen = 0;
$summe_betrag = 0;
$summe_rueckholen = 0;
$summe_nenngeld = 0;
foreach ($class_key as $class) {
    if ($class != 0) {
        
        $renderedTable .= <<<EOT
							<table bgcolor={$class_bgcolor[$class]} border=0">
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
								<tr><th colspan=11>$class_name[$class]</th></tr>
								<tr>
									<th class=th_1>SM/RM</th>
									<th class=th_1_c>WK</th>
									<th class=th_1>Teilnehmer</th>
									<th class=th_1_c>Betrag</th>
									<th class=th_1_c>Bezahlt</th>
									<th class=th_1_c>Sportlizenz</th>
									<th class=th_1_c>Nenngeld</th>
									<th class=th_1_c colspan=2>Rückholen</th>
									<th class=th_1_c colspan=2>Camping</th>
									<th class=th_1_c>Junior</th>
									
<!--   Falls keine T-Shirts abgegeben werden, so muss die nächste Zeil das colspan="2" gelöscht werden, d.h. der Titel wird von zweispaltig auf einspaltig gewechselt!
       SIEHE AUCH AB ZEILE 130 - 175!!!  -->      
									<th class=th_1_c >Shirt</th>									
								</tr>
EOT;
        
        $teilnehmerList->load_class_by_wk($class);
        $cnt = 0;
		foreach ($teilnehmerList->list as $teilnehmer) 
		{
			$camping = 0;
			$rueckholen = 0;
			if ($teilnehmer['rmaktiv'] == 'nein')		continue;
			if ($teilnehmer['camping'] == 'ja')			$tot_camping++;
			if ($teilnehmer['rueckholen'] == 'ja')		$tot_rueckholen++;
			
			if (preg_match('/nur rm/', strtolower($teilnehmer['angaben'])))
			{
				if ($teilnehmer['junior'] == 'ja')
				{
					$nenngeld = 80;
					if ($teilnehmer['camping'] == 'ja')			$camping = 25;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = 50;
				}
				else
				{
					$nenngeld = 150;
					if ($teilnehmer['camping'] == 'ja')			$camping = 50;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = 100;
				}
			}
			else
			{
				if ($teilnehmer['junior']== 'ja')
				{
					$nenngeld = 125;
					if ($teilnehmer['camping'] == 'ja')			$camping = 50;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = 100;
				}
				else
				{
					$nenngeld = 250;
					if ($teilnehmer['camping'] == 'ja')			$camping = 100;
					if ($teilnehmer['rueckholen'] == 'ja')		$rueckholen = 200;
				}
			}
			$nenngeld_str 		 = strtochf($nenngeld);
			$camping_str		 = strtochf($camping);
			$rueckholen_str		 = strtochf($rueckholen);
			$betrag				 = $nenngeld + $camping + $rueckholen;
			$summe_nenngeld		+= $nenngeld;
			$summe_rueckholen	+= $rueckholen;
			$summe_camping		+= $camping;
			$summe_betrag 		+= $betrag;
			$betrag_str = strtochf($betrag);
			$tmp_name = $teilnehmer['name'].' '.$teilnehmer['vorname'];
//			if (preg_match('/nur rm/', strtolower($teilnehmer['angaben']))) $tmp_name .= ' / nur RM';
//			if ($teilnehmer['junior'] == 'ja')	 							$tmp_name .= ' / Junior';

			if (preg_match('/nur rm/', strtolower($teilnehmer['angaben']))) $tmp_image = '<img src='.$rm_icon_url.'/ag.png width="18">';
			else															$tmp_image = '<img src='.$rm_icon_url.'/ch.png width="18">';
			
            $commontext = "&login={$teilnehmer['login']}\" onclick=\"return confirm('Hat {$teilnehmer['vorname']} {$teilnehmer['name']} wirklich ";
            $renderedTable .= <<<EOT

								<tr>
									<td class=td_1_c>{$tmp_image}</td>
									<td class=td_1_c>{$teilnehmer['wk']}</td>
									<td class=td_1>{$tmp_name}</td>
									<td class=td_1_c>{$betrag_str}</td>
EOT;
            if ($teilnehmer['bezahlt'] != "" && $teilnehmer['bezahlt'] != '0000-00-00') {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=notpayed{$commontext}NICHT bezahlt?')"> {$teilnehmer['bezahlt']}</a></td>
EOT;
            } else {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=payed{$commontext}bezahlt?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
            }
            
            if ($teilnehmer['ausweise'] != "nein") {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=ausweisenotok{$commontext}KEINE g&uuml;ltigen Papiere?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            } else {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=ausweiseok{$commontext}g&uuml;ltige Papiere?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
            }
            $renderedTable .= <<<EOT
									<td class=td_1_c>{$nenngeld_str}</td>
									<td class=td_1_c>{$rueckholen_str}</td>
EOT;
            
            if ($teilnehmer['rueckholen'] != "nein") {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=notrueckholen{$commontext}den R&uuml;ckholservice abbestellt?')"><img src="{$rm_icon_url}/car_compact_green.png" width="16"></a></td>
EOT;
            } else {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=rueckholen{$commontext}den R&uuml;ckholservice gebucht?')">&nbsp;</a></td>
EOT;
            }
             $renderedTable .= <<<EOT
									<td class=td_1_c>{$camping_str}</td>
EOT;
           
            if ($teilnehmer['camping'] != "nein") {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=keincamping{$commontext}keine Campingabsicht?')"><img src="{$rm_icon_url}/zelt.png" width="30"></a></td>
EOT;
            } else {
                $renderedTable .= <<<EOT

									<td class=td_1_c><a href="teilnehmer_check.php?action=camping{$commontext}Campingabsicht?')">&nbsp;</a></td>
EOT;
            }
            
			if ($teilnehmer['junior'] != "nein") {
				$renderedTable .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=keinjunior{$commontext}keinen Junior Status?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            }
            else {
				$renderedTable .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=junior{$commontext}Jonior Status?')">&nbsp;</a></td>
EOT;
             }
			
            // ------------------------------------------------------------------------------------------------------------
            
            /*
             * Der folgende Abschnitt stellt die Kontrolle f�r den Bezug von T-Shirts, Kaffetassen oder andere Gegenst�nde dar.
             * In der Datenbank kann f�r T-Shirts im Feld "gift" jeweils die Gr�sse S, M, L und XL oder �hnlich bei der Anmeldung eingetragen werden.
             * In diesem Fall werden somit 2 Spalten n�tig: Gr�sse und Kontrollfeld.
             * Weiter unten ist f�r eine Kafffeetasse nur eine Kolonne n�tig. Dieser Abschnitt ist also einstweilen auskommentiert.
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
             * Der folgende Abschnitt stellt die Kontrolle f�r den Bezug von Kaffetassen oder anderen Gegenst�nde dar.
             * In diesem Fall hier f�r Gegenst�nde ohne Gr�ssenauswahl wird also nur eine Spalte ben�tigt: die Kontrollspalte.
             * Bitte bei einem Wechseln also auch nur den einen oder anderen Abschnitt auskommentieren.
             * BITTE NICHTS LOESCHEN!
             */
            
      
             // BEGINN KAFFEETASSE ODER GEGENSTAND AUSSER T-SHIRT
             
			if ($teilnehmer['gotgift'] != "nein") {
				$renderedTable .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=notgotgift{$commontext}das Mitnahmegeschenk noch nicht bezogen?')"><img src="{$rm_icon_url}/check.png" width="16"></a></td>
EOT;
            }
            else {
				$renderedTable .= <<<EOT
				<td class=td_1_c><a href="teilnehmer_check.php?action=gotgift{$commontext}das Mitnahmegeschenk bezogen?')"><img src="{$rm_icon_url}/nav_plain_red.png" width="16"></a></td>
EOT;
             }
             
             // ENDE DER KAFFEETASSE

            
            // ------------------------------------------------------------------------------------------------------------
            
            $cnt ++;
            $renderedTable .= <<<EOT

								</tr>
EOT;
        }
				

    $renderedTable .= <<<EOT
							</table><br>
EOT;

   }
}
	$summe_nenngeld_str 	= strtochf($summe_nenngeld);
	$summe_camping_str 		= strtochf($summe_camping);
	$summe_rueckholen_str	= strtochf($summe_rueckholen);
 	$tot_betrag 			= $summe_nenngeld + $summe_camping + $summe_rueckholen;
	$tot_betrag_str 		= strtochf($tot_betrag);

    $renderedTable .= <<<EOT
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
									<th class=th_1_c></th>
									<th class=th_1_c></th>
								</tr>
							</table>
EOT;
// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------
    
header('Content-Type: text/html; charset=UTF-8');

echo <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">
		<!--
		@import url(../css/rm.css);
		-->		
		</style>
		<script type="text/javascript" src="../../include/helpers.js"></script>
	</head>

	<body onLoad="redirect('teilnehmer_check.php', 30000)">
		<div class="main_block">
			<div class="rm_h1">Check In</div>
			<div class="big_col_block">
{$renderedTable}
			</div>
	
		</div>
	</body>
</html>
EOT;
?>
