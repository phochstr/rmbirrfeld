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
     <div align="center"><a href="../../index.php" target="_top"><img border="0" src="{$rm_logo_small_url}" width="120"></a></div>

	<div class="sidebar">Kommunikation</div>
	<div class="sidebarlink"><a href="../for_admin/news_admin/news_frame.php">News</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_email.php">Mail &gt; Piloten</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_sms.php">SMS &gt; Teilnehmer</a></div>

	<div class="sidebar">Verwaltung</div>
	<div class="sidebarlink"><a	href="../for_admin/foto_upload/frame.php?menu=menu.php&main=picture_list.php">Foto Upload</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_pdf.php" target=_blank	title="PDF-Form">Teilnehmerliste</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_csv.php" target=_blank>Teilnehmer-CSV</a></div>
	<div class="sidebarlink"><a href="../for_admin/teilnehmer_check.php">Doku-Kontrolle</a></div>
	<div class="sidebarlink"><a href="../for_admin/nichtteilnehmerdaten.php">Ehemalige</a></div>

	<div class="sidebar">Auswertung</div>
	<div class="sidebarlink"><a href="../for_auswertung/frame.php">IGC Download</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/teilnehmerdaten.php">Teilnehmerdaten</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/CUC-csv.php" target=_blank>CUC Pilotenliste</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/tracking_generate_class_lists.php">Tracking: Teilnehmer</a></div>
	<div class="sidebarlink"><a href="../for_auswertung/tracking_generate_tasks.php">Tracking: Aufgaben</a></div>
	<div class="sidebarlink"><a href="https://chat.whatsapp.com/LyaB0F4SBMXB3zgetyoRz9" target="_blank" title="firefox geht nicht">whatsapp beitreten</a></div>

https://chat.whatsapp.com/LyaB0F4SBMXB3zgetyoRz9

EOT;
if ($rm_use_startliste) 
{
    // 	VIP-Uebernahme ist eine CSV-Datei welche fuer das Startlistenprogramm startlist.de von Christian Thomann/SFB benoetigt wird.
    //  Das DB-transfer.php darf nicht veraendert werden.
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="../for_admin/DB-transfer.php" title="nur f&uuml;r Daten&uuml;bernahme&#10;ins Startistenprogramm&#10;von Chregel">VIP-&Uuml;bernahme</a></div>

EOT;
} 

if ($rm_use_helfer) {
    $renderedHTML .= <<<EOT
	<div class="sidebarlink"><a href="../for_admin/helfer_liste.php">Helferliste</a></div>
EOT;
}
$renderedHTML .= <<<EOT
    <div class="sidebar">Web-Master</div>
	<div class="sidebarlink"><a href="../for_admin/adminaccess.php" target=_blank>Admin</a>
	</div>
</body>
EOT;

header('Content-Type: text/html; charset=UTF-8');
echo $renderedHTML;
?>
