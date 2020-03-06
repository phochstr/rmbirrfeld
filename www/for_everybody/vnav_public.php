<?php
require_once ('inc.php');

$off_site = '<img src="../resources/graphics/icons/arrow_right_blue.png">';

$renderedHTML = <<<EOT
    <div align="center"><a class="non" href="../../index.php" target="_top"><img border="0" src="{$rm_logo_url}" width="120"></a></div>
	<div class="sidebar">Allgemein</div>
	<div class="sidebarlink"><a href="../index.php" target="_top">News</a></div>
	<div class="sidebarlink"><a href="frame.php?main=sponsoren/sponsoren.php">Sponsoren</a></div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=empty_hnav.php&main=organisation/kontakte.php">Das OK</a></div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=empty_hnav.php&main=woistwas/uebersicht.php">Lageplan</a></div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=empty_hnav.php&main=restaurant/einleitung.php">Restaurant</a></div>
	<div class="sidebarlink"><a href="http://piwigo.rmbirrfeld.ch" target="_blank">Fotos{$off_site}</a></div>  
	<div class="sidebar">Anmelden</div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=empty_hnav.php&main=teilnehmer/anmeld-start.php">Piloten</a></div>
EOT;

if ($rm_use_helfer) {
	$renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="frame.php?vnav_public=helfer/vnav_public.html&main=helfer/einsatzplan_sm.php">Helfer</a></div>
EOT;
}

$renderedHTML .= <<<EOT
	<div class="sidebar">Briefing</div>
	<div class="sidebarlink"><a	href="https://www.skybriefing.com/portal/de" target="_blank">DABS{$off_site}</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/switzerlandmap" target="_blank">Notam CH{$off_site}</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/germanymap" target="_blank">Notam D{$off_site}</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/francemap" target="_blank">Notam F{$off_site}</a></div>
	<div class="sidebarlink"><a	href="https://www.sia.aviation-civile.gouv.fr/schedules" target="_blank">Tieflugstrecken F{$off_site}</a></div>
	
	<div class="sidebar">Informationen</div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=teilnehmer/teilnehmer_hnav.php&main=teilnehmer/einleitung.php">f&uuml;r Teilnehmer</a></div>
	<div class="sidebarlink"><a	href="frame.php?vnav_public=empty_hnav.php&main=besucher/einleitung.php">f&uuml;r Besucher</a></div>
	
	<div class="sidebar">Wettbewerb</div>
	<div class="sidebarlink"><a href="teilnehmer/frame.php?vnav_public=teilnehmerlist_hnav.php&main=teilnehmerlist.php">Teilnehmer</a></div>
	
    <div class="sidebarlink"><a href="resultate/frame.php">Aufgaben Resultate</a></div>
    <div class="sidebarlink"><a href="tracking/frame.php">Live Tracking</a></div>
	<div class="sidebarlink"><a href="igc/igc_upload.php" target="_blank">IGC Upload</a></div>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Main Menu', 'vnav', $renderedHTML);

?>
