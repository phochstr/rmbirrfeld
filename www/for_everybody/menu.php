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
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=organisation/kontakte.php">Das OK</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=woistwas/uebersicht.php">Lageplan</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=restaurant/einleitung.php">Restaurant</a></div>
<!--
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=program/program.php">Programm</a></div>
-->
	<div class="sidebar">Anmelden</div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=teilnehmer/anmeld-start.php">Piloten</a></div>
EOT;

if ($rm_use_helfer) {
    $renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="frame.php?menu=helfer/menu.html&main=helfer/einsatzplan_sm.php">Helfer</a></div>
EOT;
}
$renderedHTML .= <<<EOT
	<div class="sidebar">Informationen</div>
	<div class="sidebarlink"><a	href="frame.php?menu=teilnehmer/teilnehmer_menu.php&main=teilnehmer/einleitung.php">f&uuml;r Teilnehmer</a></div>
	<div class="sidebarlink"><a	href="frame.php?menu=empty.php&main=besucher/einleitung.php">f&uuml;r Besucher</a></div>


    <div class="sidebarlink"><a href="http://piwigo.rmbirrfeld.ch" target="_blank">Foto-Galerie</a></div>
	<div class="sidebarlink"><a href="frame.php?main=sponsoren/sponsoren.php">Sponsoren</a></div>

	<div class="sidebar">Meisterschaft</div>
	<div class="sidebarlink"><a href="frame.php?menu=teilnehmer/teilnehmerlist_menu.php&main=teilnehmer/teilnehmerlist.php">Teilnehmer</a></div>
EOT;
if ($rm_https) {
    $renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="{$rm_soaringspot_url}" target="_blank">Aufgaben,Resultate</a></div>
EOT;
} else {
    $renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="resultate/frame.php">Aufgaben,Resultate</a></div>
EOT;
}
$renderedHTML .= <<<EOT
    <div class="sidebarlink"><a href="http://live.glidernet.org/#c=47.37231,7.82578&z=9" target="_blank">Live Track 2D</a></div>
	<div class="sidebarlink"><a href="igc/igc_upload.php" target="_blank">IGC Upload</a></div>

	<div class="sidebar">Nur Auswertung</div>

	<div class="sidebarlink"><a href="../for_auswertung/frame.php">IGC Download</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/teilnehmerdaten.php">Teilnehmerdaten</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/CUC-csv.php" target=_blank>CUC Pilotenliste</a></div>

	<div class="sidebar">Nur OK</div>
	<div class="sidebarlink"><a href="../for_admin/news_admin/news_frame.php">News</a></div>
	<div class="sidebarlink"><a href="../for_admin/email_teilnehmer.php">Mail &gt; Piloten</a></div>
	<div class="sidebarlink"><a href="../for_admin/sms_teilnehmer.php">SMS &gt; Teilnehmer</a></div>
	<div class="sidebarlink"><a	href="../for_admin/foto_upload/frame.php?menu=menu.php&main=picture_list.php">Foto Upload</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_pdf.php" target=_blank	title="PDF-Form">Teilnehmerliste</a></div>
	<div class="sidebarlink"><a href="../for_admin/fullDB-csv.php" target=_blank>Teilnehmer-CSV</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_check.php">Doku.-kontrolle</a></div>

EOT;
if ($rm_use_startliste) {
    // 	VIP-Uebernahme ist eine CSV-Datei welche fuer das Startlistenprogramm startlist.de von Christian Thomann/SFB benoetigt wird.
    //  Das DB-transfer.php darf nicht veraendert werden.
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="../for_admin/DB-transfer.php" title="nur f&uuml;r Daten&uuml;bernahme&#10;ins Startistenprogramm&#10;von Chregel">VIP-&Uuml;bernahme</a></div>

EOT;
} else {
//	Startliste-CSV.php ist eine einfache CSV-Datei fuer die Erfassung der Landezeiten fuer die FluDiLei.
//  Diese Datei muss nur bei RM-Beginn erstellt werden und kann dann beliebig umsortiert
//	kopiert werden: Nach HB-, WK, Klasse...  Sie muss dann nur noch taeglich wieder leer gedruckt werden -->
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="../for_admin/Startliste-CSV.php" title="zum drucken von Listen&#10;um Landezeiten zu erfassen">Landeliste</a></div>

EOT;
}
if ($rm_use_helfer) {
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="../for_admin/helfer_liste.php">Helferliste</a></div>
EOT;
}
$renderedHTML .= <<<EOT
    <div class="sidebar">Nur Web-Master</div>
	<div class="sidebarlink">
		<a href="../for_admin/adminaccess.php" target=_blank>Admin</a>
	</div>
</body>
EOT;

header('Content-Type: text/html; charset=UTF-8');
echo $renderedHTML;
?>
