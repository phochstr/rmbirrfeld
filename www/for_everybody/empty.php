<?php
require_once ("../../include/inc.php");
$renderedHTML = <<<EOT
<html>
<head>
<style type="text/css">
<!--
@import url(../css/rm.css);
-->
</style>
<title>leeres Menu RM Birrfeld {$rm_year}</title>
</head>

<body>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML);

?>
