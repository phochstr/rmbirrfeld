<?php
    require_once ('functions.php');
echo <<< EOT
<!doctype html>
<html>
<body>
EOT;
    $currentYear = date('Y');
    $newYear = new DateTime("$currentYear-01-01");
//    echo "Neujahr (epoch): " . $newYear  . "<br />";
//    echo "Ostern  (epoch): " . easter_date($currentYear) . "<br />";
    echo "Neujahr: " . $newYear->format("z") . "<br />";
    echo "Ostern:  " . easter_date($currentYear)->format("z") . "<br />";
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