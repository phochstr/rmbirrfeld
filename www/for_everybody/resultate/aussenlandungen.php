<?
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$index = getRequestOrInit('index', 0);
$datum = getRequestOrInit('datum', $rm_dates[0]);
$mode = getRequestOrInit('mode', '');

header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">
			<!--
			@import url(../../css/rm.css);
			-->
			a { color: #000000; text-decoration: none; border-width: 0px; } 
			a:hover { color: #000000; text-decoration: none; border-width: 0px; } 
			a:link { color: #000000; text-decoration: none; border-width: 0px; } 
			a:active { color: #000000; text-decoration: none; border-width: 0px; }		
		</style>
		<title>Aussenlandungen</title>
		<script type="text/javascript" src="../../../include/helpers.js"></script>
	</head>
EOT;

$performance = new performance();
$als = $performance->al($datum);
$num_al = count($als);

if ($index ++ > 5) {
    $index = 0;
    echo "<body onLoad=\"redirect('performance.php?mode=$mode&datum=$datum&index=$index', 20000)\">";
} else {
    if ($num_al > 0) {
        echo "<body onLoad=\"redirect('aussenlandungen.php?mode=$mode&datum=$datum&index=$index', 20000)\">";
    } else {
        $index = 0;
        echo "<body onLoad=\"redirect('performance.php?mode=$mode&datum=$datum&index=$index', 20000)\">";
    }
}

// birrfeld gps
$home_lat = 47.443419;
$home_lng = 8.229827;

// linker und rechter bild rand
$lng_min = 6.127696;
$lng_max = 11.416156;
// oberer und untere bild rand
$lat_max = 48.750482;
$lat_min = 46.201256;

// degree to pixel factor
$lat_fact = 800 / ($lat_max - $lat_min);
$lng_fact = 1200 / ($lng_max - $lng_min);

echo "<img src=\"../.../../../resources/graphics/organisation/terrain.jpg\" frameborder=\"0\" width=\"1200\" height=\"800\"></img>";

// echo "<div style=\"position:absolute; z-index:2; color: #000; background:$bgcolor; font-size: 14px; top:$top_pos; left:$left_pos; border-style: solid; border-width: 2px; border-color: #444; padding-left:3px; padding-right:3px; padding-top:1px;\">$name</div>";
$top_pos = 10;
$left_pos = 10;
$bgcolor = "#eeeeee";
echo "<div style=\"position:absolute; z-index:2; color: #000; background:$bgcolor; line-height:32px; font-size: 28px; top:$top_pos; left:$left_pos; border-style: solid; border-width: 2px; border-color: #444; padding-left:3px; padding-right:3px; padding-top:1px;\">Aussengelandete Flugzeuge am $datum: $num_al</div>";
$top_pos += 40;
foreach ($class_key as $class) {
    $name = $class_name[$class];
    $bgcolor = $class_bgcolor[$class];
    echo "<div style=\"position:absolute; z-index:2; color: #000; background:$bgcolor; font-size: 14px; top:$top_pos; left:$left_pos; border-style: solid; border-width: 2px; border-color: #444; padding-left:3px; padding-right:3px; padding-top:1px;\">$name</div>";
    $top_pos += 25;
}
$performance = new performance();
$results = $performance->al($datum);
foreach ($results as $result) {
    $wk = $result['wk'];
    $lat = $result['lat'];
    $lng = $result['lng'];
    $klasse = $class_name[$result['klasse']];
    $bgcolor = $class_bgcolor[$result['klasse']];
    
    $left = ($lng - $lng_min) * $lng_fact;
    $top = 800 - ($lat - $lat_min) * $lat_fact * .99 - 12;
    $sign_left = $left + 1;
    $sign_top = $top - 20;
    
    $hor_dist = ($lng - $home_lng) * 111.1 * cos(deg2rad(($lat + $home_lat) / 2));
    $ver_dist = ($lat - $home_lat) * 111.1;
    $dist = round(sqrt($hor_dist * $hor_dist + $ver_dist * $ver_dist), 1);
    $hor_dist = abs(round($hor_dist, 1));
    $ver_dist = abs(round($ver_dist, 1));
    
    $info_text = "'<iframe src=http://www.wikimapia.org/s/#lat=$lat&lon=$lng&z=15&l=0&m=s&v=1&... width=300 height=300 frameborder=0></iframe>";
    $info_text .= "<table width=300>";
    $info_text .= "<tr><td class=th_1>Nummer</td><td class=th_1>$wk</td></tr>";
    $info_text .= "<tr><td class=th_1>Klasse</td><td class=th_1>$klasse</td></tr>";
    $info_text .= "<tr><td class=th_1>PilotIn</td><td class=th_1>" . $result['vorname'] . " " . $result['name'] . "</td></tr>";
    $info_text .= "<tr><td class=th_1>Landeort</td><td class=th_1>" . $result['ort'] . "</td></tr>";
    $info_text .= "<tr><td class=th_1>GPS</td><td class=th_1>$lat N | $lng E</td></tr>";
    $info_text .= "<tr><td class=th_1>Distanz LSZF</td><td class=th_1>$dist km</td></tr>";
    $info_text .= "</table>'";
    
    $cnt_offset = 0;
    $me = false;
    foreach ($results as $result_2) {
        if ($result_2['wk'] == $result['wk']) {
            $me = true;
            continue;
        }
        if ((round($result_2['lat'], 2) == round($lat, 2)) && (round($result_2['lng'], 2) == round($lng, 2)) && ! $me)
            $cnt_offset ++;
    }
    $sign_top -= $cnt_offset * 19;
    echo "<div style=\"position:absolute; z-index:9; color: #000; font-size: 13px; font-weight: bold; ";
    echo "border-style: solid; border-width: 2px; border-color: #444; background:$bgcolor; top:$sign_top; left:$sign_left; padding-left:1px; padding-right:1px; padding-top:1px; \" >";
    echo "<a href=\"http://wikimapia.org/beta/#lat=$lat&lon=$lng&z=14&l=0&m=b&v=1\" onMouseover=\"showtip($info_text, 'orange')\" onMouseout=\"hidetip()\" target=_blank>$wk</a></div>";
    if ($cnt_offset == 0)
        echo "<div style=\"position:absolute; z-index:2; color: #000; font-size: 18px; font-weight: bold; top:$top; left:$left; \">|</div>";
}
echo <<<EOT
			<div id="dhtmltooltip"></div>
			<script type="text/javascript" src="../../include/tooltips.js"></script>
			<div class="rm_end"></div>
			<div class="rm_sponsor"></div>
		</div>
	</body>
</html>
EOT;

?>
