<?php
require_once ("../../../include/inc.php");
$renderedTable = <<<EOT
<html>
<head>
<style type="text/css">
<!--
@import url(../css/rm.css);
-->
</style>
<title>leeres Menu RM{$rm_year}</title>
</head>

<body>
EOT;

// ------------------------------------------------------------------------------------------------
// HTML Output starts here
// ------------------------------------------------------------------------------------------------

header('Content-Type: text/html; charset=UTF-8');

echo $renderedTable;

include '../sponsoren/sponsorenblock.txt';
echo <<<EOT
	</div>
	
</body>
</html>
EOT;
?>
