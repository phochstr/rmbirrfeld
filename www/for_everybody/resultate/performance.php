<?php
require_once("../../../include/inc.php");
require_once("../../../include/functions.php");
require_once("../../../include/classes.php");

mysql_connect($rm_server, $rm_user, $rm_password);
mysql_select_db($rm_db);
$photo_url = $rm_root_url . "/resources/photos/teilnehmer";

header('Content-Type: text/html; charset=UTF-8');
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
@import url(../../css/rm.css);

-->
a {
	color: #000000;
	text-decoration: none;
	border-width: 0px;
}

a:hover {
	color: #000000;
	text-decoration: none;
	border-width: 0px;
}

a:link {
	color: #000000;
	text-decoration: none;
	border-width: 0px;
}

a:active {
	color: #000000;
	text-decoration: none;
	border-width: 0px;
}
</style>
<base target="_self">
<script type="text/javascript" src="../../../include/helpers.js"></script>
</head>

<?php
// get news date in preliminary results table as default
$days_select = "select max(datum) from $rm_tbl_prelres";
$days_result = mysql_query($days_select);
$days_row = mysql_fetch_row( $days_result );
if ( $days_row ) { $datum = $days_row[0]; }

// get date and class selected by the user
$datum = getRequestOrInit('datum', $rm_dates[0]);
$mode  = getRequestOrInit('mode', 'resultate');
$index = getRequestOrInit('index', 0);

$performance = new performance();
$als = $performance->al($datum);
$num_al = count($als);


if ($index++ > 15)
{
	if ($num_al > 0) 	{ $index = 0; echo "<body onLoad=\"redirect('aussenlandungen.php?mode=$mode&datum=$datum&index=$index', 150000)\">"; }
	else			 	{ $index = 0; echo "<body onLoad=\"redirect('performance.php?mode=$mode&datum=$datum&index=$index', 150000)\">"; }
}
else				{ echo "<body onLoad=\"redirect('performance.php?mode=$mode&datum=$datum&index=$index', 20000)\">"; }

//echo "<div class=main_block>";
echo "<div class=rm_h1>Vorl&auml;ufige Resultate am $datum</div><br>";
///echo "<div class=big_col_block>";

// convert to time stamp and find out some attributes
if ( $datum != '' ) { $int_date = strtotime($datum); }
$compDay = date("w", $int_date);
$this_year = date("Y", $int_date);
$this_month = date("n", $int_date);
$easter_int = easter_date($this_year) + (1-date("I", $int_date))*3600;
if ( $easter_int == ($int_date-39*24*3600) ) $compDay = 10;
if ( $easter_int == ($int_date-50*24*3600) ) $compDay = 9;
if ( $easter_int == ($int_date-1*24*3600) )  $compDay = 8;
if ( $easter_int == ($int_date+2*24*3600) )  $compDay = 7;

// create nice text string
$today = date("j", $int_date).". ".$monate[$this_month-1]." ".$this_year;

$teilnehmer = new Teilnehmer();

echo "<table border=0><tr>";

// show results for all class
for ($indexed=0; $indexed<2; $indexed++)
{
	echo "<td valign=top align=left>";
	$cnt = 0;
	foreach ($class_key as $class)  {
		$klasse = $class_name[$class];
		$bgcolor = $class_bgcolor[$class];
		$cnt++;
		if ($indexed == 0 && $cnt > 3 ) continue;
		if ($indexed == 1 && $cnt < 4 ) continue;
		echo "<table border=0 bgcolor=$bgcolor width=600>";
		echo "<tr>";
		echo "<th class=th_1 align=center colspan=3>$class_name[$class]</th>";
		echo "<th class=th_1 align=center>Abflug</th>";
		echo "<th class=th_1 align=center>Ziel</th>";
		echo "<th class=th_1 align=center>Zeit</th>";
		echo "<th class=th_1 align=center>km</th>";
		echo "<th class=th_1 align=center>km/h</th>";
		echo "<th class=th_1 align=center>wo</td>";
		echo "</tr>";
		$rank = 0;

		$results = $performance->results($datum, $class);
		foreach($results as $result)
		{
			$rank++;
			echo "<tr>";
			$td_class = "td_rn";
			$name = substr($result['vorname'],0,1).". ".$result['name'];
			$teiln = $teilnehmer->item_by_wk($result['wk']);
			$foto = $photo_url . "/" . $teiln['foto']."_mini.jpg";
			$foto_small =  $photo_url . "/" . $teiln['foto']."_small.jpg";
			$info_text	= "";
			$info_text	.= "'<table>";
			$info_text	.= "<tr><td colspan=2><img src=$foto_small></td></tr>";
			$info_text	.= "</table>'";

			echo "<td class=$td_class align=right>&nbsp;$rank.&nbsp;</td>";
			echo "<td class=$td_class align=left>" . $result['wk'] . "</td>";
			if ($class == 'Team')	echo "<td class=$td_class align=left>" . $teiln['teamname'] . "</td>";
			else					echo "<td class=$td_class align=left>$name</td>";
			echo "<td class=$td_class align=center>" . $result['abflug'] . "</td>";
			echo "<td class=$td_class align=center>" . $result['ziel'] . "</td>";
			echo "<td class=$td_class align=right>" . $result['timestring'] . "</td>";
			echo "<td class=$td_class align=right>" . $result['strecke'] . "</td>";
			if ($result['speed'] == '0')	echo "<td class=$td_class align=right></td>";
			else						echo "<td class=$td_class align=right>" . $result['speed'] . "</td>";
//			if ($indexed == 1) 			echo "<td class=$td_class align=right>" . $result['indexwert'] . "</td>";
			echo "<td class=$td_class align=center>" . $result['al'] . "</td>";
			echo "</tr>";
		}
		echo "</table><hr>";
	}
}
echo <<<EOT
			</tr></table>
			
			<div id="dhtmltooltip"></div>
			<script type="text/javascript" src="../../include/tooltips.js"></script>
			<div class="rm_end"></div>
			<div class="rm_sponsor"></div>
		</div>
	</body>
</html>
EOT;

?>
