<?php
    require_once ('functions.php');
echo <<< EOT
<!doctype html>
<html>
<body>
EOT;
    $currentYear = date('Y');
    echo "Ostern: " . easter_date($currentYear);
    for ($day = 0; $day <= 365; $day++) {
        // Create a DateTime object for the current day
        $currentDate = new DateTime("$currentYear-01-01 +$day days");
        
        // Echo the formatted date
        echo $currentDate->format('Y-m-d') . " " . getWeekdayDateString($currentDate->format('Y-m-d')) . "<br />";
    }
echo <<< EOT
</body>
</html>
EOT;
?>