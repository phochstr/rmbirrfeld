<?php
    require_once ('functions.php');

    $currentYear = date('Y');
    for ($day = 0; $day <= 365; $day++) {
        // Create a DateTime object for the current day
        $currentDate = new DateTime("$currentYear-01-01 +$day days");
        
        // Echo the formatted date
        echo $currentDate->format('Y-m-d') . " " . getWeekdayDateString($currentDate->format('Y-m-d')) . "\r\n";
    }
   
?>