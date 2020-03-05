<?php
require_once ('../include/inc.php');

$frameset = <<<EOT
<frameset cols="125,*" framespacing="2" border="0" frameborder="no"	bordercolor="#ffffff">
	<frame name="menu"  marginwidth="2" marginheight="2" scrolling="auto" src="for_everybody/menu.php" noresize />
	<frame name="start" marginwidth="2" marginheight="2" scrolling="auto" src="for_everybody/start/frame.php" />
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
