<?php
require_once ('../../include/functions.php');

$frameset = <<<EOT
<frameset cols="125,*" framespacing="2" border="0" frameborder="no"	bordercolor="#ffffff">
	<frame name="menu" noresize src="for_everybody/menu_ok.php" marginwidth="2" marginheight="2" scrolling="auto" />
	<frame name="frameset" src="for_admin/news_admin/news_frame.php" marginwidth="2" marginheight="2" scrolling="auto" />
	<noframes></noframes>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
