<?php
/*
 * inc.php - definition of various technical and application specific settings
 *
 * All helfer relevant parts have been moved to helfer_inc.php in the include directory.
 */

// some more or less static texts:

// Austragungsjahr
// TODO: möglichst grosse Teile der Konfiguration in die DB verlegen
$rm_year = "2019";
// für Vorbereitungs-News
$rm_new_year = $rm_year . '-01-01';
// Daten als Text-String
$rm_datum = "11./12. und 18./19.Mai " . $rm_year;

// Wettbewerbstage als einzelne Daten der Form "JJJJ-mm-dd", wobei das Jahr aus der Konfig oben genommen wird.
$rm_dates = array (
		$rm_year . "-05-11",
		$rm_year . "-05-12",
		$rm_year . "-05-18",
		$rm_year . "-05-19"
);

//
// Konfiguration der Modul-Nutzung
//
// Statt die Module an verschiedensten Stellen ein- und ausblenden zu müssen, wird hier definiert, ob sie verwendet werden oder nicht.
//
// Verwendung von Startliste Programm - wenn ja wird das entsprechende File generiert, sonst eine normale CSV-Liste, die in Excel eingelesen und ausgedruckt werden kann.
$rm_use_startliste = FALSE;

// Verwendung der Helfer-Verwaltung - wenn nein, so werden alle entsprechenden Links und Seiten eingebaut, sonst fehlen sie.
$rm_use_helfer = false;

$rm_logo_file = 'RM_' . $rm_year . '_Logo_Blank.jpg';
$rm_logo_file_small = 'RM_' . $rm_year . '_Logo_Blank_small.png';

// diese URL liefert SoaringSpot als PermaLink. Bitte checken dass der Wettbewerb entsprechend benannt wird - oder URL unten eintragen.
// zur Zeit unterstützt Soaringspot SSL noch nicht.
$rm_soaringspot_url = "https://www.soaringspot.com/de/regionale-meisterschaften-2019-birrfeld-" . $rm_year;

// definieren des Ausrichters, damit die Listen unten richtig gesetzt werden.
// TODO: Verlegen der OK-Ämter in die DB, und Konfiguration via Datenbank.

// $rm_ausrichter = "AFG";
$rm_ausrichter = "SFB";
// $rm_ausrichter = "Lenzburg";

$msgSelect = "Bitte w&auml;hle aus...";
// Klassen name und keys -- Hier bestimmst Du die Klassennamen, und nirgends sonst -- in der DB wird nur eine Zahl abgelegt.
// Achtung: Alle Klassen aus $class_name, die mit Index gewertet werden, müssen in $class_indexed eine 1 gesetzt haben!
// nicht verwendete Klassen bitte nur auskommentieren! 
$class_name = array (
	  "0" => $msgSelect
	, "1" => "Offene"
//	, "2" => "mixed Offene"
	, "3" => "20m-Doppelsitzer"
	, "4" => "18m"
	, "5" => "15m"
//	, "6" => "mixed 15m"
	, "7" => "Standard"
//	, "8" => "Team"
//	, "9" => "Club"
//	,"10" => "JSM"
);
// mit den nächsten zwei Variablen wird die Teamklasse definiert.
$rm_TeamClass = false;
$rm_TeamClassIndex = 8;

// Doppelwettbewerb (RM/SM) oder nur ein Wettbewerb (RM oder SM)?
$rm_RMSM = false;

$class_indexed = array (
	"0" => "0"
	,"1" => "1"
	,"2" => "1"
	,"3" => "0"
	,"4" => "0"
	,"5" => "0"
	,"6" => "1"
	,"7" => "0"
	,"8" => "0"
	,"9" => "0"
	,"10" => "0"
);

$class_bgcolor = array (
	"0" => "0"
	,"1" => "LightSalmon"
	,"2" => "LightSalmon"
	,"3" => "Plum"
	,"4" => "PaleTurquoise"
	,"5" => "lightblue"
	,"6" => "lightblue"
	,"7" => "PaleGreen"
	,"8" => "blue"
	,"9" => "red"
	,"10" => "yellow"
);

 $class_tracking_name = array(
 		"0" => $msgSelect
 		,"1" => "offene"
 		,"2" => "mix_offen"
 		,"3" => "20m-ds"
 		,"4" => "18m"
 		,"5" => "15m"
 		,"6" => "mix_15m"
 		,"7" => "std"
 		,"8" => "team"
 		,"9" => "club"
 		,"10" => "jsm" 		
 );

if ($rm_TeamClass) {
	$rm_TeamClassname = $class_name [$rm_TeamClassIndex];
} else {
	unset ( $class_name [$rm_TeamClassIndex] );
	unset ( $class_bgcolor [$rm_TeamClassIndex] );
	unset ( $class_indexed [$rm_TeamClassIndex] );
	$rm_TeamClassname = "";
}

$class_key = array_flip ( $class_name );

switch ($rm_ausrichter) {
	case "AFG" :
		// AFG - Mailers
		// recipients of registration mails. Separate multiple recipients with ', ' (comma space)
		$mailto_list = 'peter.hochstrasser@gmx.net, clemente.dalmagro@acm.org';
		
		// recipients of participant CSV files for tracking
		$mailto_list_tracking = array(
				'0' => 'peter.hochstrasser@gmx.net'
				,'1' => 'peter@hochstrasser.net'
		);
		
		// members of organisation comittee.
		$mailto_list_ok =         'peter.hochstrasser@gmx.net'; // Peter Hochstrasser
		$mailto_list_ok .= ', ' . 'clemente.dalmagro@acm.org'; // Clemente dal Magro
		$mailto_list_ok .= ', ' . 'OlivierLiechtiAuK@compuserve.com'; // Olivier Liechti
		$mailto_list_ok .= ', ' . 'ziraphae@gmail.com'; // Raphael Zimmermann
		$mailto_list_ok .= ', ' . 'tobias@graemer.net'; // Tobias Grämer
		$mailto_list_ok .= ', ' . 'pascal.schneider@hotmail.com'; // Pascal Schneider
		$mailto_list_ok .= ', ' . 'daniel.schoeneck@hb-536.ch'; // Daniel Schoeneck
		$mailto_list_ok .= ', ' . 'max.humbel@hispeed.ch'; // Max Humbel
		$mailto_list_ok .= ', ' . 'sfschlepp@swissonline.ch'; // Guido Pellicioli / Schleppchef
		$mailto_list_ok .= ', ' . 'u_pzi@bluewin.ch'; // Urs Pestalozzi

		/*
		 * Template, for extending the list above
		 * $mailto_list_ok .= ', ' . ''; //
		 */
		// recipient list of test news etc.
		$mailto_list_test = 'peter.hochstrasser@gmx.net, clemente.dalmagro@acm.org';

		// AFG - SMS Empfaenger Bitte inaktive Gruppenlisten nicht loeschen, sondern nur auskommentieren mit /* ... */ oder //
		$smsto_list_ok = '+41794133023@sms.ecall.ch'; // Peter Hochstrasser
		$smsto_list_ok .= ', +41796613515@sms.ecall.ch'; // Clemente dal Magro
		$smsto_list_ok .= ', +41797899486@sms.ecall.ch'; // Olivier Liechti
		$smsto_list_ok .= ', +41796207882@sms.ecall.ch'; // Raphael Zimmermann
		$smsto_list_ok .= ', +41797289210@sms.ecall.ch'; // Tobias Grämer
		$smsto_list_ok .= ', +41798258263@sms.ecall.ch'; // Pascal Schneider
		$smsto_list_ok .= ', +41794264675@sms.ecall.ch'; // Daniel Schoeneck
		$smsto_list_ok .= ', +41794318145@sms.ecall.ch'; // Max Humbel
		$smsto_list_ok .= ', +41792902936@sms.ecall.ch'; // Bruno Guidi / Schleppchef
		$smsto_list_ok .= ', +41795419881@sms.ecall.ch'; // Urs Pestalozzi

		/*
		 * template for extending list above
		 * $smsto_list_ok .= ', +41@sms.ecall.ch'; //
		 */
		$smsto_list_test = '+41794133023@sms.ecall.ch';

		break;

	case "SFB" :
		// SFB - Mailers
		$mailto_list = '';
		
		// recipients of participant CSV files for tracking
		$mailto_list_tracking = array(
				'0' => 'peter.hochstrasser@gmx.net'
				,'1' => 'peter@hochstrasser.net'
				,'2' => 'marcelsigner@hotmail.com'
		);
		
		// recipients of registration mails. Separate multiple recipients with ', ' (comma space)
		$mailto_list_ok  = 'marcelsigner@hotmail.com';
		$mailto_list_ok .= ', andreas.hofer@psi.ch';
		$mailto_list_ok .= ', markus.berner@mht.ch';
		$mailto_list_ok .= ', hunzikerrene@bluewin.ch';
		$mailto_list_ok .= ', waspa@bluewin.ch';
		$mailto_list_ok .= ', rudolf_hanni.bieri@bluewin.ch';
		$mailto_list_ok .= ', pascalwenker@gmail.com';
//		$mailto_list_ok .= ', luca.scheuchzer@hispeed.ch';
		$mailto_list_ok .= ', koswald@bluewin.ch';
		$mailto_list_ok .= ', schoetti@gmx.ch';
		$mailto_list_ok .= ', rmarley@hispeed.ch';
//		$mailto_list_ok .= ', peter.keller.sgl@gmx.ch';
		$mailto_list_ok .= ', kneuss.e@bluewin.ch';
		$mailto_list_ok .= ', sfschlepp@swissonline.ch';
		
		$mailto_list_test = 'marcelsigner@hotmail.com';
		$mailto_list_test .= ', peter@hochstrasser.net';		
				
		// SFB - SMS Empfaenger Bitte inaktive Gruppenlisten nicht loeschen, sondern nur auskommentieren mit /* ... */
		$smsto_list_ok = '+41793238504@sms.ecall.ch'; // Andi Hofer
// 		$smsto_list_ok .= ', +41793328557@sms.ecall.ch'; // Chregel Thomannn
		$smsto_list_ok .= ', +41786080911@sms.ecall.ch'; // Marcel Signer
		$smsto_list_ok .= ', +41797537634@sms.ecall.ch'; // Markus Berner
		$smsto_list_ok .= ', +41796967242@sms.ecall.ch'; // René Hunziker
//		$smsto_list_ok .= ', +41798303077@sms.ecall.ch'; // Beat Marfurt
		$smsto_list_ok .= ', +41792000130@sms.ecall.ch'; // Walter Spatny
		$smsto_list_ok .= ', +41794319424@sms.ecall.ch'; // Ruedi Bieri
		$smsto_list_ok .= ', +41786185457@sms.ecall.ch'; // Pascal Wenker
//		$smsto_list_ok .= ', +41763835641@sms.ecall.ch'; // Luca Scheuchzer
		$smsto_list_ok .= ', +41793400781@sms.ecall.ch'; // Kurt Oswald
		$smsto_list_ok .= ', +41792902936@sms.ecall.ch'; // Bruno Guidi
		$smsto_list_ok .= ', +41794218073@sms.ecall.ch'; // Markus Dietiker
		$smsto_list_ok .= ', +41793707131@sms.ecall.ch'; // Remo Marley
		$smsto_list_ok .= ', +41795015760@sms.ecall.ch'; // Ernst Kneuss
		

		$smsto_list_test = '+41786080911@sms.ecall.ch';
		break;

	case "Lenzburg" :
		// SGL - Mailers
		// recipients of registration mails. Separate multiple recipients with ', ' (comma space)
		$mailto_list = 'rihaechler@bluewin.ch';

		// recipients of participant CSV files for tracking
		$mailto_list_tracking = array( 
				'0' => 'peter.hochstrasser@gmx.net'
				,'1' => 'peter@hochstrasser.net'
		);
		
		$mailto_list_ok = ' thomas.schiesser@toschi-academy.ch';
		$mailto_list_ok .= ',rihaechler@bluewin.ch';
		$mailto_list_ok .= ',olivierliechtiauk@compuserve.com';
		$mailto_list_ok .= ',bdmueller@swissonline.ch';
		$mailto_list_ok .= ',koswald@bluewin.ch';
		$mailto_list_ok .= ',michael.wegmann@hispeed.ch';
		$mailto_list_ok .= ',rmarley@hispeed.ch';
		$mailto_list_ok .= ',koswald@bluewin.ch';
		$mailto_list_ok .= ',markus.romer@greenmail.ch';
		$mailto_list_ok .= ',sfschlepp@swissonline.ch';
		$mailto_list_ok .= ',joerg.muff@swissonline.ch';
		$mailto_list_ok .= ',chris.mayer@silentwings.us';
		$mailto_list_ok .= ',th.naegeli@gmx.ch';
		$mailto_list_ok .= ',mark.kaeppeli@rothpletz.ch';
		$mailto_list_ok .= ',mpanholzer@vmware.com';
		$mailto_list_ok .= ',paul.a.keller@bluewin.ch';
		$mailto_list_ok .= ',waspa@bluewin.ch';
		$mailto_list_ok .= ',kneuss.e@bluewin.ch';
		$mailto_list_ok .= ',kathrin.keller@aikq.org';
		$mailto_list_ok .= ',kaschafroth@bluewin.ch';

		$mailto_list_test = 'rihaechler@bluewin.ch';

		/* SGL - SMS Empfaenger Bitte inaktive Gruppenlisten nicht loeschen, sondern nur auskommentieren mit /* ... */
		$smsto_list_ok = ' +41794816729@sms.ecall.ch'; // Thomas Schiesser
		$smsto_list_ok .= ',+41797867731@sms.ecall.ch'; // Richi Hächler
		$smsto_list_ok .= ',+41797899486@sms.ecall.ch'; // Olivier Lichti
		$smsto_list_ok .= ',+41792333052@sms.ecall.ch'; // Michi Wegmann
		$smsto_list_ok .= ',+41793707131@sms.ecall.ch'; // Remo Marley
		$smsto_list_ok .= ',+41793400781@sms.ecall.ch'; // Kurt Oswald
		$smsto_list_ok .= ',+41788005089@sms.ecall.ch'; // Markus Romer
		$smsto_list_ok .= ',+41792902936@sms.ecall.ch'; // Bruno Guidi
		$smsto_list_ok .= ',+41787317422@sms.ecall.ch'; // Jörg Muff
		$smsto_list_ok .= ',+41792448420@sms.ecall.ch'; // Chris Mayer
		$smsto_list_ok .= ',+41794681984@sms.ecall.ch'; // Thomas Naegeli
		$smsto_list_ok .= ',+41796790438@sms.ecall.ch'; // Mark Käppeli
		$smsto_list_ok .= ',+41794018219@sms.ecall.ch'; // Marcel Panholzer
		$smsto_list_ok .= ',+41794369271@sms.ecall.ch'; // Paul Keller
		$smsto_list_ok .= ',+41792000130@sms.ecall.ch'; // Walter Spatny
		$smsto_list_ok .= ',+41795015760@sms.ecall.ch'; // Ernst Kneuss
		$smsto_list_ok .= ',+41792358673@sms.ecall.ch'; // Katrin Keller
		$smsto_list_ok .= ',+41797414308@sms.ecall.ch'; // Katharina Schafroth
		$smsto_list_ok .= ',+41787317422@sms.ecall.ch'; // Jörg Muff
// 		$smsto_list_ok .= ',+41793268485@sms.ecall.ch'; // Patrick Meyer
// 		$smsto_list_ok .= ',+41793262605@sms.ecall.ch'; // Ruedi Gautschi
// 		$smsto_list_ok .= ',+41794356518@sms.ecall.ch'; // Roland Rebmann

		$smsto_list_test = '+41797867731@sms.ecall.ch'; // Richi Hächler

		break;
}

// Database Table Names
$rm_tbl_teilnehmer = 'teilnehmer';
$rm_tbl_prelres = 'preliminary_results';
$rm_tbl_emails = 'emails';
$rm_tbl_newsDates = 'news';
$rm_tbl_newsItem = 'newsline';
$rm_tbl_helfer = 'helfer';
$rm_tbl_einsaetze = 'einsaetze';
$rm_tbl_smses = 'sms';
$rm_tbl_ok = 'ok';

// sender address for mails from rmbirrfeld.ch
$rm_mail_sender = "noreply@rmbirrfeld.ch";

/*
 * Web site structure constants:
 * site structure is:
 * www/ = $rm_root (where the main index.php is located)
 * include/ = this directory (__DIR__)
 * security/ = contains all the security definitions of the site.
 * ok/ = contains the index.php that fowards to the admin UI of the site. 
 * 		 So, admin users (OK, Auswertung, Webmaster) just open 
 * 			https://rmbirrfeld.ch/ok 
 * 		 to open the admin pages and log in.
 * 		 Access requires a uid:password line stored in security/.htpasswd 
 */
$rm_https = ! (empty ( $_SERVER ['HTTPS'] ) || $_SERVER ['HTTPS'] == 'off');
$rm_port = $_SERVER ['SERVER_PORT'];

$base = $_SERVER ['DOCUMENT_ROOT'];
$rm_server_name = $_SERVER ['SERVER_NAME'];
$rm_web_url = $_SERVER ['SERVER_NAME'] . (($rm_port == '80') ? "" : (":" . $rm_port));

$rm_web_offset = '';

switch ($rm_web_url) { // test domain
	case 'rmbirrfeld.ch:443' :
	case 'rmbirrfeld.ch' :
		$rm_web_url = 'www.' . $rm_web_url; // for the shortcut fanatics...
	case 'www.rmbirrfeld.ch:443' :
	case 'www.rmbirrfeld.ch' :
		{ // "the real thing"
			$rm_server = 'localhost';
			$rm_db = 'rmbirrfeld_prod';
			$rm_user = 'rm_prg';
			$rm_password = 'fly4ls4';

			$mailto_list = 'peter@hochstrasser.net'; // recipients of registration mails. Separate multiple recipients with ', ' (comma space)
			$rm_webadmin_url = "https://rmbirrfeld.ch:8443";
			$rm_web_offset = '/www';
			$rm_pfbc_jsIncludesPath = '/include/includes';

			break;
		}

	case 'smbirrfeld.ch:443' :
	case 'smbirrfeld.ch' :
		$rm_web_url = 'www.' . $rm_web_url; // for the shortcut fanatics...
	case 'www.smbirrfeld.ch:443' :
	case 'www.smbirrfeld.ch' :
		{ // "the real thing"
			$rm_server = 'localhost';
			$rm_db = 'smbirrfeld_prod';
			$rm_user = 'sm_prg';
			$rm_password = 'Fwfc59~0';

			$mailto_list = 'peter@hochstrasser.net'; // recipients of registration mails. Separate multiple recipients with ', ' (comma space)
			$rm_webadmin_url = "https://smbirrfeld.ch:8443";
			$rm_web_offset = '/www';
			$rm_pfbc_jsIncludesPath = '/include/includes';

			break;
		}

	case 'rm.hochstrasser.net:443' :
	case 'rm.hochstrasser.net' :
		{
			$rm_server = 'localhost';
			$rm_db = 'rmbirrfeld_test';
			$rm_user = 'rm_prg_test';
			$rm_password = 'Yck9y4!5';

			$mailto_list = 'peter@hochstrasser.net'; // recipients of registration mails. Separate multiple recipients with ', ' (comma space)
			$rm_webadmin_url = "https://hochstrasser.net:8443";
			$rm_web_offset = '/www';
			$rm_pfbc_jsIncludesPath = '/include/includes';

			break;
		}

	case 'sm.hochstrasser.net:443' :
	case 'sm.hochstrasser.net' :
		{
			$rm_server = 'localhost';
			$rm_db = 'smbirrfeld_test';
			$rm_user = 'sm_prg_test';
			$rm_password = 'Yt4pf7$9';

			$mailto_list = 'peter@hochstrasser.net'; // recipients of registration mails. Separate multiple recipients with ', ' (comma space)
			$rm_webadmin_url = "https://hochstrasser.net:8443";
			$rm_web_offset = '/www';
			$rm_pfbc_jsIncludesPath = '/include/includes';

			break;
		}

	case 'rm' :
	case 'rm.local' :
	case '127.0.0.1' :
	case 'localhost' :
		{
			// on XAMPP on my Machine at home
			$rm_server = 'localhost';
			$rm_db = 'rmbirrfeld_dev';
			$rm_user = 'rmbirrfeld_prg';
			$rm_password = 'fly4ls4';

			$mailto_list = 'peter@hochstrasser.net, webmaster@rmbirrfeld.ch'; // recipients of registration mails. Separate multiple recipients with ', ' (comma space)
			$rm_webadmin_url = "http://127.0.0.1:10081/phpmyadmin";
			$rm_web_offset = '/www';
			$rm_pfbc_jsIncludesPath = '/include/includes';

			break;
		}
	default :
		{
			echo 'please define site and database parameters for host "' . $rm_web_url . '" in inc.php.';
		}
}
$rm_name_kurz = "RM " . $rm_year;
$rm_name_lang = "RM Birrfeld " . $rm_year;

$rm_protocol = ($rm_https) ? 'https://' : 'http://';
$rm_root = $base . $rm_web_offset;
$base = substr ( $rm_root, 0, strrpos ( $rm_root, "/" ) ); // base is just 1 directory above root.
$rm_root_url = $rm_protocol . $rm_web_url . $rm_web_offset;

$link = null;

$rm_resources = $rm_root . "/resources";
$rm_resources_url = $rm_root_url . "/resources";

$rm_tn_photos = $rm_resources . "/photos/teilnehmer";
$rm_tn_photos_url = $rm_resources_url . "/photos/teilnehmer";

$rm_igc = $rm_resources . "/igc/" . $rm_year;
$rm_igc_url = $rm_resources_url . "/igc/" . $rm_year;

$rm_tracking_dir = $rm_root . '/trk' ; // here we store tracking related files - tasks, participants.

$rm_graphics = $rm_resources . "/graphics";
$rm_graphics_url = $rm_resources_url . "/graphics";
$rm_icon_url = $rm_graphics_url . "/icons";
$rm_logo = $rm_graphics . "/organisation/" . $rm_logo_file;
$rm_logo_url = $rm_graphics_url . "/organisation/" . $rm_logo_file;
$rm_logo_small = $rm_graphics . "/organisation/" . $rm_logo_file_small;
$rm_logo_small_url = $rm_graphics_url . "/organisation/" . $rm_logo_file_small;

$wochentage_long = array (
		"Sonntag",
		"Montag",
		"Dienstag",
		"Mittwoch",
		"Donnerstag",
		"Freitag",
		"Samstag",
		"Karfreitag",
		"Ostermontag",
		"Pfingstmontag",
		"Auffahrt"
);
$monate = array (
		"Januar",
		"Februar",
		"M&auml;rz",
		"April",
		"Mai",
		"Juni",
		"Juli",
		"August",
		"September",
		"Oktober",
		"November",
		"Dezember"
);

?>
