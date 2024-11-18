<?php
require_once ('inc.php');
require_once ('functions.php');


$id = getRequestOrInit('id', '');
$datum = getRequestOrInit('datum', '');
$zeit = getRequestOrInit('zeit', '');
$titel = getRequestOrInit('titel', '');
$text = getRequestOrInit('text', '');
$action = getRequestOrInit('action', '');

$currentDatesQuery = <<<EOT
    SELECT COUNT(*) FROM `config` WHERE year = '$rm_year';
EOT;

$currentDates = DBQuery( $currentDatesQuery);
if (0 < $currentDates) {
    $rm_msg .= "There are already $currentDates entries for this year - please check manually!";
} else {
    /*
    INSERT INTO `config` (`year`, `area`, `name`, `value`, `type`) VALUES
    ('2022', 'compday', '2022-05-21', '0', 'int'),
    ('2022', 'compday', '2022-05-22', '1', 'int'),
    ('2022', 'compday', '2022-05-23', '2', 'int'),
    ('2022', 'compday', '2022-05-24', '3', 'int');
    */
    $newsInitQuery = <<<EOT
        INSERT INTO `config` (`year`, `area`, `name`, `value`, `type`) VALUES
    EOT;
    $i = 0;
    foreach ($day in $rm_dates) {
        $newsQuery .= <<<EOT
            ('$rm_year', 'compday', '$day', '$i', 'int'),
    EOT;
        $i += 1;
    }
    $newsInitQuery = rtrim($newsInitQuery) . ";";

    $retval = DBQuery($newsInitQuery);
}
$renderedHTML = <<<EOT
        <br />
        <div class=\"rm_h1\">News Daten setzen</div>
EOT;

 
// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('OK - News verwalten', 'page', $renderedHTML);

?>


