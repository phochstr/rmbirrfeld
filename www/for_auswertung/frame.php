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
$menu = getRequestOrInit('menu', "menu.php");
$main = getRequestOrInit('main', "igc_download.php?date={$competitionDate}");


// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../css/rm.css);
-->
</style>
</head>

<frameset rows="28,*" border="0" frameborder=yes framespacing="0">
	<frame name="menu" marginwidth="5" marginheight="2" scrolling="no"
		noresize src="<?php
echo "$menu";
?>">
	<frame name="main" marginwidth="5" marginheight="2" scrolling="auto"
		noresize src="<?php
echo "$main";
?>">
	<noframes>
	</noframes>
</frameset>