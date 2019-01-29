<?php
require_once ('../include/inc.php');

// mittel http://www.htpasswdgenerator.net ein Login und Passwort erstellen
// das Passwort wird zusammen mit dem Login:passwort erzeugt, getrennt mit Doppelpunkt
// dies Zeile kann dann im .htpasswd eingetragen werden.
// zum Schluss im Browser das http://www.rmbirrfeld.ch/security/securitysetup.php ausf�hren
function getFilenameAndPermsString($filename)
{
    return "{$filename} (" . substr(sprintf('%o', fileperms($filename)), - 4) . ")";
}

function message($msg, $success = true)
{
    if ($success) {
        echo "<br><span style=\"background-color: #00ffdd; \"><b>{$msg}</b>";
    } else {
        echo "<br><span style=\"background-color: #ffbb00; \"><b>{$msg}</b>";
    }
}

// construct the access management for this site
function createHtaccess($relpath, $websiteroot, $contents)
{
    echo "<p><hr><p><b>createHtAccess( " . $relpath . ", " . $websiteroot . ")</b><br>";
    $dirname = $websiteroot . "/" . $relpath;
    $filename = $dirname . '/.htaccess';
    $file = false;
    
    if (! is_dir($dirname)) {
        message('Verzeichnis ' . $dirname . ' existiert nicht!', false);
        return false;
    }
    
    if (! is_writable($dirname)) {
        message("Verzeichnis nicht beschreibbar: " . getFilenameAndPermsString($dirname) . ")", false);
        return false;
    }
    
    if ((is_file($filename) && is_writable($filename)) or (! is_file($filename))) {
        $file = fopen($filename, 'w+');
        if (! $file) {
            message("Datei nicht zu &ouml;ffnen: </b> " . getFilenameAndPermsString($filename) . "<b>)", false);
            return false;
        }
    }
    
    $flength = fwrite($file, str_replace('\n', chr(10), $contents));
    if (! $flength) {
        message("Datei nicht beschreibbar: </b>" . getFilenameAndPermsString($filename) . "<b>)", false);
        fclose($file);
        return false;
    } else {
        echo "<br>habe " . $flength . " bytes in Datei " . $filename . " geschrieben:<br>";
        echo (str_replace("\n", "<br>", htmlspecialchars($contents)) . "</p>");
    }
    if (fclose($file)) {
        message("Habe erstellt: " . $filename);
        return true;
    } else {
        message("Datei konnte nicht geschlossen werden: </b> " . getFilenameAndPermsString($filename) . "<b>)", false);
        return false;
    }
}

$pos = strrpos($_SERVER['SCRIPT_FILENAME'], '/');
$mypath = substr($_SERVER['SCRIPT_FILENAME'], 0, $pos + 1); // include trailing "/"

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');
echo <<<EOT
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<style type="text/css">
	<!--
	@import url(../www/css/rm.css);
	-->
	</style>
</head>
<body>
	<h1>Security Verzeichnis Pfad: {$mypath}</h1>

EOT;

// three files, same contents - prevent directory listing of those directories.
$authfilecontents = <<<EOT
Options -Indexes
EOT;

createHtaccess('../security', $rm_root, $authfilecontents); // security directory
createHtaccess('../include', $rm_root, $authfilecontents);	// libraries, configurations, includes
createHtaccess('../ok', $rm_root, $authfilecontents);		// login redirect for admin/auswertung
createHtaccess('../trk', $rm_root, $authfilecontents);		// tracking files
createHtaccess('..', $rm_root, $authfilecontents);			// root directory
createHtaccess('.', $rm_root, $authfilecontents);			// everything else - www

$authfilecontents = <<<EOT
Authname "RM Birrfeld Admin"
AuthUserFile {$mypath}.htpasswd
AuthGroupFile {$mypath}.htgroup
AuthType Basic
<Limit GET POST>
	require valid-user
#	require group admin
</Limit>
<Files adminaccess.php>
	require valid-user
#	require group webadmin
</Files>
EOT;
createHtaccess('for_admin', $rm_root, $authfilecontents);	// general admin things and webmaster

$authfilecontents = <<<EOT
Authname "RM Birrfeld Admin"
AuthUserFile {$mypath}.htpasswd
AuthGroupFile {$mypath}.htgroup
AuthType Basic
<Limit GET POST>
	require valid-user
#	require group medien
</Limit>
EOT;
createHtaccess('for_admin/foto_upload', $rm_root, $authfilecontents);	// participant photo management
createHtaccess('for_admin/news_admin', $rm_root, $authfilecontents);	// news management

$authfilecontents = <<<EOT
Authname "RM Birrfeld Admin"
AuthUserFile {$mypath}.htpasswd
AuthGroupFile {$mypath}.htgroup
AuthType Basic
<Limit GET POST>
	require valid-user
#	require group auswertung
</Limit>
EOT;
createHtaccess('for_auswertung', $rm_root, $authfilecontents);			// evaluation management

echo <<<EOT
</body>
</html>
EOT;

?>
