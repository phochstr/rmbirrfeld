<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);
require_once ("../../../include/inc.php");
require_once ("../../../include/classes.php");
require_once ("../../../include/functions.php");

// main code ...

// need to rewrite such that Index yes/no comes from DB instead of from hardcoded logic.
$class = getRequestOrInit('class', '');
$showIndex = '';

$nextClassUrl = '';
if ($class > 0 && $class < count($class_name)) {
    $nextClassUrl = '?class=' . (string)( (int) $class + 1);
}

if ($class_indexed[$class] == "1") {
    $showIndex = ' (Index)';
}



$tnlist = new Teilnehmer($class);

$renderedTable = '';
foreach ($tnlist->list as $tn) {
    if ($tn['name'] != '') {
        $immatrikulation = $tn['immatrikulation'];
        $websafe_immatrikulation = urlencode($immatrikulation);
        $name = $tn['vorname'] . " " . $tn['name'];
		if (preg_match('/nur rm/', strtolower($tn['angaben']))) $name .= ' (nur RM)';
        $pilots = $name;
        if ($class == $rm_TeamClassIndex) {
            $teamname = $tn['teamname'];
            $pilots .= ($tn['pilot2'] == '') ? '' : ("<br>" . $tn['pilot2']);
            $pilots .= ($tn['pilot3'] == '') ? '' : ("<br>" . $tn['pilot3']);
            $pilots .= ($tn['pilot4'] == '') ? '' : ("<br>" . $tn['pilot4']);
            $pilots .= ($tn['pilot5'] == '') ? '' : ("<br>" . $tn['pilot5']);
            $indexwert = ' ( ' . $tn['indexwert'] . ')';
        } else {
            if ($class == 'gem. 15m') {
                $indexwert = ' (' . $tn['indexwert'] . ')';
            } else {
                if ($class == 'JSM') {
                    $indexwert = ' (' . $tn['indexwert'] . ')';
                } else {
                    $indexwert = '';
                }
            }
        }
        
        $renderedTable .= <<<EOT
			<a href=teilnehmer_detail.php?immatrikulation={$websafe_immatrikulation}>{$name} / {$immatrikulation} / {$tn['flugzeug']} / {$tn['wk']} $indexwert
				<span>
					<table class=tn_tbl>
EOT;
        
        if ($class == $rm_TeamClassIndex) {
            $renderedTable .= <<<EOT
						<tr><td class=th_1>Team</td><td class=td_1>{$teamname}</td></tr>
						<tr><td class=th_1>Piloten</td><td class=td_1>{$pilots}</td></tr>
EOT;
        } else {
            $renderedTable .= <<<EOT
						<tr><td class=th_1>Pilot</td><td class=td_1>{$name}</td></tr>
EOT;
        }
        $renderedTable .= <<<EOT
						<tr><td class=th_1>Wohnort</td><td class=td_1>{$tn['wohnort']} </td></tr>
						<tr><td class=th_1>Gruppe</td><td class=td_1>{$tn['gruppe']} </td></tr>
						<tr><td class=th_1>Flugzeug</td><td class=td_1>{$tn['immatrikulation']} / {$tn['flugzeug']} / {$tn['wk']}</td></tr>
EOT;
        
        for ($i = 1; $i <= 5; $i ++) {
            $idx = ($i == 1) ? '' : (string) $i;
            if ($tn["foto{$idx}"] != "") {
                $foto = $tn["foto{$idx}"];
                $renderedTable .= <<<EOT
						<tr><td class=td_1 colspan=2 align=center><img border=0 src={$rm_tn_photos_url}/{$foto}_midi.jpg></td></tr>
EOT;
            }
        }
        $renderedTable .= <<<EOT
					</table>
				</span>
			</a>
EOT;
    }
}

// $renderedTable = encodeToUtf8($renderedTable);

// --------------------------------------------------------------------------------
// no output above this line....
header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);

div.tn {
	position: absolute;
	top: 60px;
	left: 10px;
	width: 400px;
}

a {
	color: #000000;
	background-color: #f1f1f1;
	display: block;
	padding: 2px 2px;
	margin: 0 0 2px;
	text-decoration: none;
	line-height: 15px;
	font-size: 13px;
}

a:hover {
	color: #000001;
	background-color: #d0d0d0;
}

a span {
	display: none;
}

.tn a:hover span {
	position: absolute;
	top: -3px;
	left: 420px;
	width: 450px;
	display: block;
	line-height: 25px;
	font-size: 14px;
}

a:hover span {

}

.th_1 {
	padding: 2px 2px;
	margin: 0 0 2px;
	text-decoration: none;
	line-height: 15px;
	font-size: 13px;
}

.
tn_tbl {
	border: 2;
	cellspacing: 1;
}
-->
</style>
<script type="text/javascript" src="../../../include/helpers.js"></script>
</head>
<body onLoad="redirect('teilnehmerlist_class.php{$nextClassUrl}', 15000)">
	<div class=main_block>
		<div class=rm_h1>Teilnehmer der Klasse "{$class_name[$class]}" {$rm_name_lang}</div>
		<div class=big_col_block>
			<div class="tn">
				{$renderedTable}
			</div>
		</div>

EOT;

//include ('../sponsoren/sponsorenblock.txt');

echo <<<EOT
	</div>
</body>
</html>
EOT;
?>
