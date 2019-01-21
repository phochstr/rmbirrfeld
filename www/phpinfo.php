<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
<title>Untitled</title>
</head>
<body>
<?php
require_once ("../include/inc.php");
echo ini_get('upload_tmp_dir') . "<br>";
echo ini_set('upload_tmp_dir', $rm_root . '/tmp') . "<br>";
echo ini_get('upload_tmp_dir') . "<br>";
phpinfo();

?>
</body>
</html>
