<?php
require_once ('inc.php');
require_once ('functions.php');
// TODO unify column framsets into one with session attribute control

$frameset = <<<EOT
<frameset cols="125,*" framespacing="2" border="0" frameborder="no"	bordercolor="#ffffff">
	<frame name="vnav"  marginwidth="2" marginheight="2" scrolling="auto" src="for_everybody/vnav_public.php" noresize />
	<frame name="frameset" marginwidth="2" marginheight="2" scrolling="auto" src="for_everybody/frame.php" />
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

$rm_displayFrameset($frameset);
?>
