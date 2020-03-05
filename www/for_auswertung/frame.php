<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");
// set today's date as the tentative competition day.
$compDateStr = getRequestOrInit('date', '');

// if we're still in morning, set yesterday as tentative competition day.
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
$menu = getRequestOrInit('menu', 'menu.php');
$main = getRequestOrInit('main', "igc_download.php?date={$competitionDate}");

$frameset = <<<EOT
<frameset rows="30,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu" marginwidth="5" marginheight="2" scrolling="no"   noresize src="{$menu}" />
	<frame name="main" marginwidth="5" marginheight="2" scrolling="auto" noresize src="{$main}" />
	<noframes>
	</noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
