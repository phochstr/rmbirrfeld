<?php
require_once ('../../../include/functions.php');

$menu = getRequestOrInit('menu', '');
$main = getRequestOrInit('main', '');

header('Content-Type: text/html; charset=UTF-8');
?>
<html>

<frameset rows="60,*" border="0" frameborder=no framespacing="2">
	<frame name="nav" src="<?php
echo "$menu";
?>" marginwidth="5"
		marginheight="2" scrolling="no" noresize>
	<frame name="page" marginwidth="5" marginheight="2" scrolling="auto"
		src="<?php
echo "$main";
?>" noresize>
</frameset>

</html>
