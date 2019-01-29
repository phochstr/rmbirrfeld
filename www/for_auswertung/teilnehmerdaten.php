<?php
require_once ("../../include/inc.php");
require_once ("../../include/classes.php");
require_once ("../../include/functions.php");

$login = getRequestOrInit('login');
$index = getRequestOrInit('index');
$fsb = getRequestOrInit('fsb');
$id = getRequestOrInit('id');
$flarmid = getRequestOrInit('flarmid');

$teilnehmerListe = new Teilnehmer();

if ($login != '') {
    if ($index != '') {
        $teilnehmerListe->set_index_by_login($login, $index);
    }
    if ($fsb != '') {
        $teilnehmerListe->set_fsb_by_login($login, $fsb);
    }
    if ($id != '') {
        $teilnehmerListe->set_id_by_login($login, $id);
    }
    if ($flarmid != '') {
        $teilnehmerListe->set_flarmid_by_login($login, $flarmid);
    }
}

$renderedTable = '';
$cnt = 0;
foreach ($class_key as $class) {
    if ($class != 0) {
        $renderedTable .= <<<EOT
							<table bgcolor={$class_bgcolor[$class]} border=0>
								<tr><th colspan=11>$class_name[$class]</th></tr>
								<tr>
									<th class=th_1 width=40>FSB</td>
									<th class=th_1>Teilnehmer</td>
									<th class=th_1>Immatr.</td>
									<th class=th_1>Flz</td>
									<th class=th_1>WK</td>
									<th class=th_1 width=60>Logger</td>
									<th class=th_1 width=60>Flarm</td>
									<th class=th_1>Index</td>
								</tr>
EOT;
        
        $teilnehmerListe->load_class_by_wk($class);
        foreach ($teilnehmerListe->list as $teilnehmer) {
            $pilot 					= $teilnehmer['vorname'] . " " . $teilnehmer['name'];
            $adresse 				= $teilnehmer['adresse'].", " .$teilnehmer['plz']." ".$teilnehmer['wohnort'];
            $loggerId 				= strtoupper($teilnehmer['logger1id']);
            $email		 			= $teilnehmer['email'];
            $flarmId 				= strtoupper($teilnehmer['FlarmId']);
            $fsb 					= $teilnehmer['fsb'];
            $flugz 					= $teilnehmer['flugzeug'];
            $immatrikulation 		= $teilnehmer['immatrikulation'];
            $loggerDisplayClass 	= (isLoggerIdString($loggerId)) 	? "td_1_c" : "td_e_c";
            $flarmDisplayClass 		= (isFlarmIdString($flarmId)) 		? "td_1_c" : "td_e_c";
            $fsbDisplayClass 		= ($fsb != '0') 					? "td_1_c" : "td_e_c";
            
            $renderedTable .= <<<EOT
								<tr>
									<form method="POST" name="speichern" action="teilnehmerdaten.php">
										<td class={$fsbDisplayClass}><input type="text" name="fsb" size="3" value="{$teilnehmer['fsb']}"/></td>
										<td class=td_1>{$pilot}</td>
										<td class=td_1_c>{$immatrikulation}</td>
										<td class=td_1>{$flugz}</td>
										<td class=td_1_c>{$teilnehmer['wk']}</td>
										<td class={$loggerDisplayClass}><input type="text" name="id" size="5" value="{$loggerId}"/></td>
										<td class={$flarmDisplayClass}><input type="text" name="flarmid" size="6" value="{$flarmId}"/></td>
										<td class=td_1_c><input type="text" name="index" size="5" value="{$teilnehmer['indexwert']}"/></td>
										<td class=td_1_c><input type="submit" name="speichern" value="Update!"/></td>
										<input type="hidden" name="login" size="50"	value="{$teilnehmer['login']}"/>
									</form>
								</tr>
EOT;
        }
        
        $renderedTable .= <<<EOT
							</table>
							<br>
EOT;

/*
        $cnt ++;
        if ($cnt % 3 == 0) {
            $renderedTable .= <<<EOT
							</td>
						<td valign=top>
EOT;

        }
*/
    }
}

$renderedTable = encodeToUtf8($renderedTable);
// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------
header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<style type="text/css">
		<!--
		@import url(../css/rm.css);

		-->
		input {
			font-size: 10px;
			line-height: 10px;
			padding: 0px;
			margin: 0px;
		}
		</style>
		<title>Auswertung - RM Birrfeld</title>
	</head>
	<body>
		<div class=main_block>
			<div class=rm_h1>Verwaltung Logger-Id und Index</div>
			<div class=big_col_block>
				<table>
					<tr>
						<td valign=top>
{$renderedTable}
						</td>
					</tr>
				</table>
			</div>
			<div class=rm_end></div>
		</div>
		</div>
	</body>
</html>
EOT;

?>