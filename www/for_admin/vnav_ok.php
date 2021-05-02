<?php
require_once ('inc.php');
require_once ('functions.php');


// --- prepare for evaluation ---
// set today's date as the tentative competition day.

$compDateStr = getRequestOrInit('date', '');

// if we're still in morning (before 11:00), set yesterday as tentative competition day.
if ($compDateStr == '') {
    if (date('G') <= 11) {
        $compDateStr = strftime("%Y-%m-%d", strtotime("-1 days"));
    } else {
        $compDateStr = strftime("%Y-%m-%d", strtotime("today"));
    }
}

// if our date is indeed a competition day, return it.
if (in_array($compDateStr, $rm_dates)) {
    $competitionDate = $compDateStr;
}  // if not, return the last competition date that is less than or equal to the tentative date.
else {
    $competitionDate = $rm_dates[0];
    $compDate = strtotime($compDateStr);
    foreach ($rm_dates as $compDayStr) { // neither elegant nor minimal - but it works.
        if (strtotime($compDayStr) <= $compDate) {
            $competitionDate = $compDayStr;
        }
    }
}
$evalhnav = 'auswertung/igc_download_hnav.php';
$evalpage = "auswertung/igc_download.php?date={$competitionDate}";
$trackinghnav = 'auswertung/tracking_hnav.php';

$pageStart .= <<<EOT
    <base target="hnav">
    
EOT;

// --- prepare for news ---

$newsItem = new NewsItems();
$lastNewsDate = $newsItem->getLastNewsEntryDate();
if ($lastNewsDate) {
    if ($lastNewsDate < $rm_dates[0]) {
        $lastNewsDate = $rm_new_year;
    }
    $newspage = "news.php?datum=" . $lastNewsDate;
} else {
    $newspage = "news.php?datum=" . $rm_new_year;   
}
$newsadmpath = 'news_admin';
$fotoadmpath = 'foto_upload';

$renderedHTML = <<<EOT
     <div class="rm_logo"><a class="non" href="/index.php" target="_top"><img border="0" src="{$rm_logo_url}" width="120"></a></div>

	<div class="sidebar">Kommunikation</div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav=news_admin/news_admin_hnav.php&page=news_admin/{$newspage}">News</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav=../for_everybody/empty_hnav.php&page=teilnehmer_email.php">Mail --&gt; Piloten</a></div>
	
	<div class="sidebar">Social Media</div>
	<div class="sidebarlink"><a href="{$rm_whatsapp_url}" target="_blank">WhatsApp beitreten</a></div>

	<div class="sidebar">Verwaltung</div>
	<div class="sidebarlink"><a	href="frame_ok.php?hnav=checks_hnav.php&page=foto_upload/picture_list.php">Foto Check</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav=checks_hnav.php&page=teilnehmer_check.php">Admin Check</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav=checks_hnav.php&page=auswertung/teilnehmerdaten.php">ID Check</a></div>
	<div class="sidebarlink"><a href="teilnehmer_pdf.php" target=_blank>Teilnehmer-PDF</a></div>
	<div class="sidebarlink"><a href="teilnehmer_csv.php" target=_blank>Teilnehmer-CSV</a></div>
	<div class="sidebarlink"><a href="nichtteilnehmerdaten.php" target=_blank>Ehemalige</a></div>

	<div class="sidebar">Auswertung</div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav={$evalhnav}&page={$evalpage}">IGC Download</a></div>
	<div class="sidebarlink"><a href="auswertung/CUC-csv.php" target=_blank>CUC Pilotenliste</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav={$trackinghnav}&page=auswertung/tracking_generate_class_lists.php">Tracking: Teilnehmer</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav={$trackinghnav}&page=auswertung/tracking_generate_tasks.php">Tracking: Aufgaben</a></div>
	<div class="sidebarlink"><a href="frame_ok.php?hnav={$trackinghnav}&page=auswertung/tracking_glide_and_seek_classes.php">Tracking: Glide &amp; Seek</a></div>

EOT;

if ($rm_use_startliste) {
    // 	VIP-Uebernahme ist eine CSV-Datei welche fuer das Startlistenprogramm startlist.de von Christian Thomann/SFB benoetigt wird.
    //  Das DB-transfer.php darf nicht veraendert werden.
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="DB-transfer.php" title="nur f&uuml;r Daten&uuml;bernahme&#10;ins Startistenprogramm&#10;von Chregel">VIP-&Uuml;bernahme</a></div>

EOT;
} 
if ($rm_use_helfer) {
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="helfer_liste.php">Helferliste</a></div>
EOT;
}

$renderedHTML .= <<<EOT
    <div class="sidebar">Web-Master</div>
	<div class="sidebarlink"><a href="adminaccess.php" target=_blank>Admin</a></div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Admin vNav', 'vnav', $renderedHTML, $pageStart);

?>
