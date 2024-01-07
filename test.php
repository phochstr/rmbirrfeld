<?php
    require_once ('functions.php');

    $currentYear = date('Y');
    for ($day = 1; $day <= 365; $day++) {
        // Create a DateTime object for the current day
        $currentDate = new DateTime("$currentYear-01-01 +$day days");
        
        // Echo the formatted date
        echo $currentDate->format('Y-m-d') . "\n" . PHP_EOL;

        echo getWeekdayDateString($currentDate->format('Y-m-d')) . "\n" . PHP_EOL;
    }
   
?>