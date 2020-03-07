<?php
require_once ('inc.php');
require_once ('functions.php');
// set today's date as the tentative competition day.
$compDateStr = getRequestOrInit('date', '');

// if we're still in morning (before 11:00), set yesterday as tentative competition day.
if ($compDateStr == '') {
    if (date('G') <= 11) {
        $compDateStr = strftime("%Y-%m-%d", strtotime("-1 days"));
    } else {
        $compDateStr = strftime("%Y-%m-%d", strtotime("today"));
    }
}

// if our date is indeed a competition day, return it.
if (in_array($compDateStr, $rm_dates)) {
    $competitionDate = $compDateStr;
}  // if not, return the last competition date that is less than or equal to the tentative date.
else {
    $competitionDate = $rm_dates[0];
    $compDate = strtotime($compDateStr);
    foreach ($rm_dates as $compDayStr) { // neither elegant nor minimal - but it works.
        if (strtotime($compDayStr) <= $compDate) {
            $competitionDate = $compDayStr;
        }
    }
}
$hnav = getRequestOrInit('hnav', 'auswertung_hnav.php');
$page = getRequestOrInit('main', "igc_download.php?date={$competitionDate}");

$frameset = <<<EOT
<frameset rows="60,*" framespacing="2" frameborder="0">
	<frame name="hnav" marginwidth="5" marginheight="2" scrolling="no"   noresize src="{$hnav}" />
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" noresize src="{$page}" />
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrameset('auswertung hFrame', $frameset);
?>
