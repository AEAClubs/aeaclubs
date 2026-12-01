<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN"
"http://www.w3.org/TR/html4/strict.dtd">
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html;charset=utf-8">
		<title>AEA Wii Club Home</title>
		<link rel="stylesheet" type="text/css" href="pagestyle.css">
	</head>
	<body>
		<div class="main">
			<div class="cell_banner">
				<?php
					include 'banner.php';
				?>
			</div>
			<div class="cell_navmenu">
				<?php
					include 'navmenu.php';
				?>
			</div>
			<div class="cell_body">
				<!-- this is where the php "include" command goes in order to get "xxx" body content
				<?php
					include 'xxx.php';
				?>
				-->
			</div>
			<div class="cell_footer">
				<?php
					include 'footer.php';
				?>
			</div>
		</div>
		<div id="bottom_fade">
		</div>
	</body>
</html>