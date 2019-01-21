<?php
require_once ("../../../include/functions.php");

$folderUrl = getRequestOrInit('url', '');
$width = getRequestOrInit('width', '');
$height = getRequestOrInit('height', '');
$foto = "<img src=$folderUrl border=0 width=$width height=$height>";

header('Content-Type: text/html; charset=UTF-8');

echo <<<EOT
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script type="text/javascript" src="../../../include/helpers.js"></script>
</head>
<body topmargin=0 leftmargin=0 onLoad="closeWindowAfter(15000)">
{$foto}
</body>
</html>
EOT;

?>
