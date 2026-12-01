<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/disc/site.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>item Wait List</title>
</head>

<body>
<?php 
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev:/wii");
	include("menu.php");
?>
<h1>item Wait List</h1>

<!-- Used for item tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/disc/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT *  FROM waitlist ORDER BY `key` ASC";
	include("wl_query.php");
?>
<p>
	<a href="wl_form.php">Add to waitlist</a>
</p>
</body>
</html>
