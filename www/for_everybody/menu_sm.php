<?php
require_once ('../../include/inc.php');

$renderedHTML = <<<EOT
<html>
<head>
<style type="text/css">
<!--
@import url(../css/rm.css);
-->
</style>
<title>RM Birrfeld</title>
<base target="start">
</head>

<body class=menu_body>
    <div align="center"><img border="0" src="{$rm_logo_small_url}" width="120"></div>

	<div class="sidebar">Allgemein</div>
	<div class="sidebarlink"><a href="../index.php" target="_top">News</a></div>
	<div class="sidebarlink"><a href="frame.php?main=sponsoren/sponsoren.php">Sponsoren</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=organisation/kontakte.php">Das OK</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=woistwas/uebersicht.php">Lageplan</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=restaurant/einleitung.php">Restaurant</a></div>
	<!--div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=program/program.php">Programm</a></div-->
    <div class="sidebarlink"><a href="http://piwigo.rmbirrfeld.ch" target="_blank">Fotos</a></div>

	<div class="sidebar">Anmelden</div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=teilnehmer/anmeld-start.php">Piloten</a></div>
EOT;

if ($rm_use_helfer) 
{
    $renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="frame.php?menu=helfer/menu.html&main=helfer/einsatzplan_sm.php">Helfer</a></div>
EOT;
}

$renderedHTML .= <<<EOT
	<div class="sidebar">Briefing</div>
	<div class="sidebarlink"><a	href="https://www.skybriefing.com/portal/de" target="_blank">DABS</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/switzerlandmap" target="_blank">Notam CH</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/germanymap" target="_blank">Notam D</a></div>
	<div class="sidebarlink"><a	href="http://notaminfo.com/francemap" target="_blank">Notam F</a></div>
	<div class="sidebarlink"><a	href="https://www.sia.aviation-civile.gouv.fr/schedules" target="_blank">Tieflugstrecken F</a></div>

	<div class="sidebar">Informationen</div>
	<div class="sidebarlink"><a	href="frame.php?menu=teilnehmer/teilnehmer_menu.php&main=teilnehmer/einleitung.php">f&uuml;r Teilnehmer</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=besucher/einleitung.php">f&uuml;r Besucher</a></div>

	<div class="sidebar">Wettbewerb</div>
	<div class="sidebarlink"><a href="teilnehmer/frame.php?menu=teilnehmerlist_menu.php&main=teilnehmerlist.php">Teilnehmer</a></div>

    <div class="sidebarlink"><a href="resultate/frame.php">Aufgaben</a></div>
    <div class="sidebarlink"><a href="resultate/frame.php">Resultate</a></div>
    <div class="sidebarlink"><a href="tracking/frame.php">Tracking</a></div>
	<div class="sidebarlink"><a href="igc/igc_upload.php" target="_blank">IGC Upload</a></div>

	<div class="sidebar">Social Media</div>
	<div class="sidebarlink"><a href="https://chat.whatsapp.com/DCewSJHPtjBBZsrcQEjT9k" target="_blank" title="firefox geht nicht">whatsapp beitreten</a></div>

EOT;

header('Content-Type: text/html; charset=UTF-8');
echo $renderedHTML;
?>
