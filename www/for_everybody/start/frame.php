<?php
require_once ("../../../include/inc.php");
$frameset = <<<EOT
<frameset cols="*,2" framespacing=2 frameborder=no>
	<frame name="frameset" src=../news/news_frame.php scrolling="no" noresize marginwidth=5	marginheight=5>
</frameset>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayFrame($frameset);
?>
