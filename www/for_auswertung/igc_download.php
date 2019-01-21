<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");
require_once ("../../include/classes.php");
require_once ("../../include/rm.class.zip.php");

error_reporting(E_ALL);

/**
 * from a date 'yyyy-mm-dd' generate an IGC Date String 'YMD'.
 *
 * @param unknown_type $date            
 */
function getIgcDateString($day)
{
    $igcDate = new IGCFileNameHandler();
    $igcDate->setDate($day);
    return $igcDate->getIgcDate();
}

function finishTable()
{
    return <<<EOT
								</table>
								<hr>
EOT;
}

// ------------------------------------------------------------------------------------------
// code starts here
// ------------------------------------------------------------------------------------------

// get url commands
$action = getRequestOrInit('action');
$competitionDate = getRequestOrInit('date', $rm_dates[1]);

$formattedCompetitionDate = formattedDate($competitionDate);

$folder = $rm_igc;
$folderUrl = $rm_igc_url;

$errorMsg = '';

// generate compressed archive (per competition day)

if ($action == 'Dateien komprimieren') {
    
    // logger files are in one directory per year
    // thus, get file list per competition day, and generate zip per competition day, if necessary.
    // necessary = there is at least one logger file of the day that has been modified after the day's archive has been created.
    
    foreach ($rm_dates as $compDay) {
        
        // get all logger files of specified day in directory
        $igcDateString = getIgcDateString($compDay);
        
        // $files contains no paths!
        $files = filelist($folder, "/" . $igcDateString . ".*igc|" . $igcDateString . ".*lxn/i");
        
        if (count($files) > 0) {
            $zipFilename = "flights-{$compDay}.zip";
            $zip = new rm_ZipArchive();
            $tmp = $zip->open($folder . "/" . $zipFilename, ZipArchive::OVERWRITE);
            if ($tmp) {
                sort($files);
                reset($files);
                
                foreach ($files as $file) {
                    
                    // pretty important to add the path here in the first parameter and ...
                    // to add the "local name" as the second parameter. Otherwise, the whole path gets saved in the ZIP!
                    $tmp = $zip->addFile($folder . "/" . $file, $file);
                    if (! $tmp) {
                        $zipError = $zip->getStatusString();
                        $errorMsg .= "<div class=\"errormessage\">failed to add {$file} to {$zipFilename}:{$zipError}</div>";
                    }
                }
                $tmp = $zip->close();
                if (! $tmp) {
                    $zipError = $zip->getStatusString();
                    $errorMsg .= "<div class=\"errormessage\">failed to close {$zipFilename}:{$zipError}</div>";
                }
            } else {
                $zipError = $zip->getStatusString();
                $errorMsg .= "<div class=\"errormessage\">failed to open {$zipFilename}:{$zipError}</div>";
            }
        }
    }
}
$igcDateString = getIgcDateString($competitionDate);

$files = filelist($folder, "/{$igcDateString}.*\.igc|{$igcDateString}.*\.lxn/i");
sort($files);
reset($files);

$list = array();
$teilnehmerListe = new Teilnehmer();
$teilnehmerListe->load_by_class();
$newestFile = "01-01 00:00";

// generate list of known loggers and their files
foreach ($teilnehmerListe->list as $teilnehmer) {
    $id = strtoupper($teilnehmer['logger1id']);
    
    // handle multiple loggers per participant:
    // generate array with one loggerid per array element. In most cases, the array has 1 element only.
    $ids = preg_split("/[,\.][ ]{0,1}/", $id);
    
    $found = false;
    $fileid = "";
    foreach ($files as $file) {
        $timestamp = date("m-d H:i", filemtime($folder . "/" . $file));
        if ($newestFile < $timestamp) {
            $newestFile = $timestamp;
        }
        // IGC FileName = <year><month><day><manufacturer><logger_serial_3chars><sequence_number>.igc where
        // year = 0-9
        // month = 1-9,a-c (1..12)
        // day = 1-9,a-u (1..31)
        // manufacturer = a..z, 0..9
        // logger_serial_3chars = 3 character long serial ID consisting of numbers and characters
        // sequence_number = flight record on this date with this logger (1..9)
        // we pick manufacturer + logger_serial_3chars
        $fileid = strtoupper(substr($file, 3, 4));
        $found = (in_array($fileid, $ids));
        if ($found)
            break;
    }
    $entry = array();
    $entry['file'] = ($found) ? $file : "";
    $entry['zeit'] = ($found) ? $timestamp : "";
    $entry['id'] = $id;
    $entry['wk'] = $teilnehmer['wk'];
    $entry['pilot'] = $teilnehmer['vorname']." ". $teilnehmer['name'];
    $entry['klasse'] = $teilnehmer['klasse'];
    $list[] = $entry;
}

// generate list of non-assigned loggers
foreach ($files as $file) {
    $timestamp = date("m-d H:i", filemtime($folder . "/" . $file));
    $fileid = strtoupper(substr($file, 3, 4));
    $found = false;
    foreach ($teilnehmerListe->list as $teilnehmer) {
        $id = strtoupper($teilnehmer['logger1id']);
        
        // handle multiple loggers per participant
        $ids = preg_split("/[,\.][ ]{0,1}/", $id);
        
        if (in_array($fileid, $ids)) {
            $found = true;
            break;
        }
    }
    if (! $found) {
        $entry = array();
        $entry['file'] = $file;
        $entry['zeit'] = $timestamp;
        $entry['id'] = $fileid;
        $entry['wk'] = "";
        $entry['pilot'] = "";
        $entry['klasse'] = "";
        $list[] = $entry;
    }
}

$last_class = "";
$renderedTable = '';
$cnt = 0;

// we render a table for each class. there are 3 tables per column.
foreach ($class_key as $class) {
    if ($class != 0) {
        $klasse = $class_name[$class];
        $bgcolor = $class_bgcolor[$class];
        $renderedTable .= <<<EOT
								<table bgcolor={$bgcolor} width="100%" border=0>
									<colgroup>
										<col width="50px">
										<col width="40px">
										<col width="20px">
										<col width="10px">
										<col width="100px">
									</colgroup>
									<tr><th colspan=5>{$klasse}</th<tr>
									<tr>
										<th class=th_1_c>Datei</td>
										<th class=th_1_c>geladen</td>
										<th class=th_1_c>Id</td>
										<th class=th_1_c>WZ</td>
										<th class=th_1>TeilnehmerIn</td>
									</tr>
EOT;
        // now, generate the table entries
        foreach ($list as $item) {
            $fileUrl = $folderUrl . "/" . $item['file'];
            $fileName = strtolower($item['file']);
            $uploadTime = (($item['zeit'] == $newestFile) ? "<b>{$item['zeit']}</b>" : $item['zeit']);
            $loggerid = $item['id'];
            
            if ($item['klasse'] != $class)
                continue;
            $renderedTable .= <<<EOT
									<tr>
										<td class=td_1><a href="{$fileUrl}">{$fileName}</a></td>
										<td class=td_1_c>{$uploadTime}</td>
										<td class=td_1_c>{$loggerid}</td>
										<td class=td_1_c>{$item['wk']}</td>
										<td class=td_1>{$item['pilot']}</td>
									</tr>
EOT;
        }
        $renderedTable .= finishTable();
        
        $cnt ++;
        if ($cnt % 3 == 0) {
            $renderedTable .= <<<EOT
								</td>
								<td valign=top>
EOT;
        }
    }
}
// compress button etc.
$renderedTable .= <<<EOT
								<table bgcolor="#cccccc" width="100%" border=0>
									<tr>
										<th class=th_1>
											<form>
												<input type="hidden" name="date" value="{$competitionDate}">
												<input type="submit" name="action" value="Dateien komprimieren">
											</form>
										</th>
										<th class=th_1_c>Anzahl Dateien</td>
										<th class=th_1_c>erstellt</td>
										<th class=th_1_c>aktuell?</td>
									</tr>
EOT;

// now, list all zip files.
$files = filelist($folder, "/.zip/i");
// ... if there are any
if (count($files) > 0) {
    sort($files);
    reset($files);
    
    foreach ($files as $file) {
        $filepath = $folder . "/" . $file;
        $timestamp = date("m-d H:i", filemtime($filepath));
        $zip = new ZipArchive();
        $zip->open($filepath);
        $num = $zip->numFiles;
        $actualityMsg = "<img src=\"{$rm_icon_url}/" . (($newestFile < $timestamp) ? "nav_plain_green.png" : "nav_plain_red.png") . "\" width=15 height=15>";
        $timestamp = htmlentities($timestamp);
        $renderedTable .= <<<EOT
									<tr>
										<td class="td_1">
											<a href="{$folderUrl}/{$file}">{$file}<a>
										</td>
										<td class="td_1_c">{$num}</td>
										<td class="td_1_r">{$timestamp}</td>
										<td class="td_1_c">{$actualityMsg}</td>
									</tr>
EOT;
    }
}
$renderedTable .= finishTable();

// finally, the unknown logger files

$renderedTable .= <<<EOT
								<table bgcolor="#cccccc" width="100%" border=0>
									<tr>
										<th class=th_1>nicht registrierte Logger</th>
										<th class=th_1_c>geladen</th>
										<th class=th_1_c>ID (name)</th>
										<th class=th_1_c>ID (Inhalt)</th>
									</tr>
EOT;

foreach ($list as $item) {
    if ($item['klasse'] == "") {
        
        $fileName = htmlentities(strtolower($item['file']));
        $fileUrl = $rm_igc_url . "/" . $item['file'];
        
        $inhalt = file($folder . "/" . $item['file']);
        $info_text = "<div class=tooltip><table width=100%>";
        $tmp_id = substr($inhalt[0], 1, 1) . substr($inhalt[0], 4, 3);
        for ($pnt = 0; $pnt < 15; $pnt ++) {
            $tmp_txt = substr($inhalt[$pnt], 0, - 2);
            $info_text .= "<tr><td class=th_1>" . htmlentities($tmp_txt) . "</td></tr>";
        }
        $info_text .= "</table></div>";
        $renderedTable .= <<<EOT
									<tr>
										<td class=td_1><a href="{$fileUrl}" onMouseover="showtip('{$info_text}')" onMouseout="hidetip()">{$fileName}</a></td>
										<td class=td_1_c>{$item['zeit']}</td>
										<td class=td_1_c>{$item['id']}</td>
										<td class=td_1_c>{$tmp_id}</td>
									</tr>
EOT;
        $cnt ++;
    }
}
$renderedTable .= finishTable();

$renderedTable = encodeToUtf8($renderedTable);

$errorMsgBlock = ($errorMsg != '') ? encodeToUtf8("<div class=\"td_e\">{$errorMsg}</div>") : ('');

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
		</style>
		<script type="text/javascript" src="../../include/helpers.js"></script>
	</head>
	<body onload="redirect('igc_download.php', 30000)">
{$errorMsgBlock}
		<div class=main_block>
			<div class=rm_h1>IGC Dateien f&uuml;r Fl&uuml;ge von {$formattedCompetitionDate}</div>
			<div class=big_col_block>
				<table width ="100%">
					<colgroup>
						<col width="50%">
						<col width="50%">
					</colgroup>
					<tr>
						<td valign=top>
{$renderedTable}
						</td>
					</tr>
				</table>
			<div id="dhtmltooltip"></div>
			<script type="text/javascript" src="../../include/tooltips.js"></script>
			</div>
			<div class="rm_end"></div>
			<div class="rm_sponsor"></div>
		</div>

	</body>
</html>
EOT;



