<?php
error_reporting(E_ALL);
require_once ("../../../include/inc.php");
require_once ("../../../include/classes.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/helfer_2018_inc.php");

// Datumsrechnung - wieviele Tage dauert's noch, bis die RM losgeht
$datum = getRequestOrInit('datum', $rm_dates[0]);
$more = getRequestOrInit('more', false);
if ($datum < $rm_dates[0]) 
{
    $datum = $rm_new_year;
}
$isVorbereitung = ($datum == $rm_new_year);


$today = date("Y-m-d");
$int_date = strtotime(date("Y-m-d"));
$compDay = date("w", $int_date);
$this_year = date("Y", $int_date);
$this_month = date("n", $int_date);
$today2 = date("j", $int_date).". ".$monate[$this_month-1]." ".$this_year;

$start_date = strtotime($rm_dates[0]);
$start_year = date("Y", $start_date);
$start_month = date("n", $start_date);
$start_day = date("d", $start_date);

$rest = date("z", mktime(0, 0, 0, $start_month, $start_day, $start_year)) - date("z") + 1;
if ($rest < 0) $rest += 365;


$newsDates = new NewsDates();
$titel = '';
$newsDatePublished = false;
foreach ($newsDates->list as $newsDate) 
{
    if ($newsDate['datum'] != $datum) 
	{ 
        continue;
    }
    $titel = $newsDate['titel'];
    $newsDatePublished = ($newsDate['released'] == 'on');
    break;
}

// Birrfeld Roundshot Kamera Einbindung
$renderedTable = <<<EOT
	<div class=main_block>
		<table>
			<tr>
				<td align="center">
					<script src="https://backend.roundshot.com/js/roundshot_animated_thumbnail.js" type="text/javascript"></script>
					<script type="text/javascript"> roundshot.animate({ picture: "https://backend.roundshot.com/cams/341/thumbnail", link: "https://birrfeld.roundshot.com/", angle: 360, width: 1000, height: 120, bounce: false, open_in_new_tab: true }); </script>
				</td>
			</tr>
		</table>
EOT;
	
if ($isVorbereitung)
{
	// Chregel's Total etwas erweitert: Wenn niemand angemeldet ist, so wird auch das korrekt dargestellt.
	$teilnehmer_list = new Teilnehmer();
	$total = 0;
	foreach ($teilnehmer_list->list as $teilnehmer) 
	{
		if ($teilnehmer['rmactiv'] == 'ja') 
		{
			$total ++;
		}
	}


	if 		($total < 1)	$msg = "Es sind noch keine Teilnehmer angemeldet";
	elseif	($total < 2)	$msg = "Es ist ein Teilnehmer angemeldet";
	else					$msg = "Es sind {$total} Teilnehmer angemeldet";

	$errMsg = '';
	$result = DBQuery("SELECT count(*) FROM {$rm_tbl_einsaetze} where deleted is NULL");
	$row = DBFetchRow($result);
	$total_meldungen = $row[0];
	$left = $total_einsaetze - $total_meldungen;
	if ($rm_use_helfer) 
	{
		if 		($left < 1)			$miss = "| Es sind alle Helfereins&auml;tze besetzt! Danke!";
		elseif 	($left < 2)			$miss = "| Es ist noch 1 Helfereinsatz offen.";
		else						$miss = "| Es sind noch {$left} Helfereins&auml;tze offen.";
	} else {
		$miss = '';
	}
	$renderedTable .= <<<EOT
 		<div class="rm_h1">Noch $rest Tage | $msg $miss</div>	   		
		<div class=big_col_block>
EOT;
}
else
{
	$renderedTable .= <<<EOT
 		<div class="rm_h1">News am {$newsDate['titel']}</div>	   		
		<div class=big_col_block>
EOT;
}


if ($newsDatePublished) 
{
	$count = 0;
    // freigegebene News-Items für selektiertes Datum holen    
    $newsItems = new NewsItems($datum);
    foreach ($newsItems->list as $newsItem) 
	{
		if ($isVorbereitung && $count++ > 3 && !$more) break;
		if ($newsItem['released'] == 'off')		continue;
        $tmp = (($isVorbereitung) ? "" : substr($newsItem['zeit'], 0, 5)." | ");
        $renderedTable .= <<<EOT
		  	<div class=rm_h2>{$tmp}{$newsItem['titel']}</div>
			<div class=rm_text>{$newsItem['text']}</div>

EOT;
    }
	if ($isVorbereitung && !$more)
	{
		$renderedTable .= <<<EOT
		<div class=rm_h2><a href=news.php?more=1&datum={$datum}>mehr ...</a></div>
EOT;
	}
	if ($isVorbereitung && $more)
	{
		$renderedTable .= <<<EOT
		<div class=rm_h2><a href=news.php?more=0&datum={$datum}>weniger ...</a></div>
EOT;
	}
}
    
$renderedTable = encodeToUtf8($renderedTable);

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">
		<!--
		@import url(../../css/rm.css);
		-->
		</style>
		<title>LiveTicker</title>
	</head>
	<body onLoad="redirect('news.php?datum={$datum}', 60000)">
		<div>{$renderedTable}</div>
		<div class=rm_end></div>
EOT;
		
include ('../sponsoren/sponsorenblock.txt');
echo <<<EOT
</body>
</html>
EOT;
?>
