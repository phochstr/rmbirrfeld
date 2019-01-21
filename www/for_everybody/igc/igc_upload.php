<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/classes.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/rm.class.upload.php");
error_reporting(E_ALL);

/*
 * Hochladen der IGC Dateien fuer die RM Birrfeld.
 * Der Pilot laedt die Datei hoch - einfach nur Datei auf lokalem System waehlen, dann wird sie hochgeladen.
 * Hochgeladen wird in 1 Verzeichnis pro Jahr: .... /resources/igc/<rm-jahr>
 * Es wird gecheckt, ob
 * - die Datei an einem Wettbewerbstag erstellt wurde
 * - die Datei wahrscheinlich aus dem Wettbewerbsjahr stammt (10 Jahre wrap around)
 * Es werden keine hochgeladenen Dateien angezeigt.
 */

$folder = $rm_igc;

// all set - user pressed "Datei uebertragen".
if (isset($_REQUEST['submitted'])) {
    $myfile = $_FILES['userfile'];

    // print_r($myfile);

    // upload of the file specified in field "userfile" using german messages
    $handle = new rm_upload($myfile, 'de_DE');
    $handle->mime_check = false;
    $handle->mime_file = false;
    $handle->mime_fileinfo = false;
    $handle->mime_magic = false;
    if ($handle->uploaded) {
        $handle->check_and_save_igc_file($folder);
    }
    if ($handle->error) {
        echo "<body onLoad=\"redirect('igc_upload.php', 15000)\"><div width=\"100%\" class=\"td_e\">Es trat folgender Fehler auf:<br>$handle->error</div>";
    } else {
        echo "<body onLoad=\"redirect('igc_upload.php', 15000)\"><div width=\"100%\" class=\"td_o\">Alles OK - Datei hochgeladen</div>";
    }
    // remove the uploaded source file.
    $handle->clean();
}

$files = filelist($folder, "/.igc/i");
sort($files);
$teilnehmerListe = new Teilnehmer();
$newest_file = "2000-01-01 00:00:00";
$renderedTable = '';

if (count($files) != 0) {
    foreach ($files as $file) {
        $timestamp = date("Y-m-d H:i:s", filemtime($folder . "/" . $file));
        if ($newest_file < $timestamp) {
            $newest_file = $timestamp;
        }
        $lines = file($folder . "/" . $file);
        $line_count = count($lines);
        $file_size = round(filesize($folder . "/" . $file) / 1000, 0);
        $one = strtoupper(substr($file, 3, 4));

        $teilnehmer = $teilnehmerListe->item_by_loggerid($one);
        $file = strtoupper($file);

        if ($teilnehmer['klasse'] != '') {
            $className = $class_name[$teilnehmer['klasse']];
        }

        $renderedTable .= <<<EOT
				<tr>
					<td class=td_1>{$file}</td>
					<td class=td_1>{$timestamp}</td>
					<td class=td_1 align=right>{$line_count}</td>
					<td class=td_1 align=right>{$file_size} kB</td>
					<td class=td_1>{$one}</td>
					<td class=td_1>{$teilnehmer['wk']}</td>
					<td class=td_1>{$teilnehmer['vorname']} {$teilnehmer['name']}</td>
					<td class=td_1>{$className}</td>
				</tr>
EOT;
    }
}

$renderedTable = encodeToUtf8($renderedTable);
// Tabelle wird nicht dargestellt.
// <table>
// <tr>
// <th class=th_1>Datei</th>
// <th class=th_1>hochgeladen</th>
// <th class=th_1>Zeilen</th>
// <th class=th_1>Gr&ouml;sse</th>
// <th class=th_1>Logger</th>
// <th class=th_1>WK</th>
// <th class=th_1>PilotIn</th>
// <th class=th_1>Klasse</th>
// </tr>
// {$renderedTable}
// </table>

header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css">
		<!--
		@import url(../../css/rm.css);
		-->
		</style>
		<script type="text/javascript" src="../../../include/helpers.js"></script>
		<title>IGC Uploads - RM Birrfeld</title>
	</head>
	<body>
		<div class=main_block>
	<body>
		<div class=main_block>
		<div class=rm_h1>IGC Dateien hochladen f&uuml;r Fl&uuml;ge an der {$rm_name_lang}</div>
		<div class=big_col_block>
			<div class=rm_h3>Datei ausw&auml;hlen</div>
			<div>
				<form enctype="multipart/form-data" action="igc_upload.php" method="POST">
					<table cellspacing="5">
						<tr>
							<td><input type="file" name="userfile"></td>
							<td><input type="submit" value="Datei &uuml;bertragen"></td>
						</tr>
					</table>
					<input type="hidden" name="submitted" value="true">
				</form>
			</div>
			<div class=rm_end></div>
EOT;

include ('../sponsoren/sponsorenblock.txt');
echo <<<EOT
	</body>
</html>
EOT;

?>