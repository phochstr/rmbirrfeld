<?php 
// TODO - check if still in use
php?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script type="text/javascript"">
	var delay = 500;
	var lastImage = 4;
	var frame = 1;
	var timeout_id = null;

	imageArray = new Array(4);

	for (i = lastImage; i >= 1; i--) {
		imageArray['i'] = new Image();
		imageArray['i'].src = "http://meteoschweiz.nzz.ch/meteoschweiz/images/Ir"
				+ i + ".GIF";
	}

	function anim() {
		document.animation.src = imageArray['frame'].src;
		frame = (frame - 1);
		if (frame == 3) {
			delay = 500
		}
		;
		if (frame < 1) {
			frame = 4;
			delay = 2000
		}
		;
		timeout_id = setTimeout("anim()", delay);
	};

	function start() {
		if (timeout_id == null) {
			anim()
		}
		;
	};

	function stop() {
		if (timeout_id) {
			clearTimeout(timeout_id);
			timeout_id = null;
		}
		;
	};
</script>



<style type="text/css">
<!--
@import url(../../css/rm.css);
-->
</style>

</head>

<body onload="anim()">

	<div class=rm_h1>Wetter</div>
	<table border="0" width="100%">
		<tr>
			<td align="center" valign="middle"><a
				href="http://www.meteoschweiz.ch/de/Beruf/Aviatik/radar_anim.gif"><img
					src="http://www.meteoschweiz.ch/de/Beruf/Aviatik/radar_anim.gif"
					width="420"></a></td>
			<td align="center" valign="middle"><a
				href="http://www.meteoschweiz.ch/de/Beruf/Aviatik/alptherm.shtml"> <img
					src="http://www.meteoschweiz.ch/data/datapool/aviatik/distanz.gif"
					width="420">
			</a></td>
		</tr>
		<tr>
			<td align=center valign=middle><img height="244" width="330"
				name="animation"
				src="http://meteoschweiz.nzz.ch/meteoschweiz/images/Ir4.GIF"></td>
			<td align="center" valign="middle"><img
				src="http://meteoschweiz.nzz.ch/meteoschweiz/images/isobarenkarte.GIF"></td>
		</tr>
	</table>
	<div class=rm_end></div>
	<div class=rm_footer>Quelle: MeteoSchweiz</div>

</body>
</html>
