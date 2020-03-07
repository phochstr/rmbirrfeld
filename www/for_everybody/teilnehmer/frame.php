<?php
require_once ('inc.php');
require_once ('functions.php');

$hnav = getRequestOrInit('hnav', '');
$page = getRequestOrInit('main', '');

$frameset = <<<EOT
<frameset rows="60,*" framespacing="2" frameborder="0">
	<frame name="hnav"  marginwidth="5" marginheight="2" scrolling="no"   src="{$hnav}" noresize>
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto" src="{$page}" noresize>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrameset('teilnehmer hFrame', $frameset);
?>
