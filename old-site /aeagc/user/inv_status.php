<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Game Status</title>
</head>

<body>
<?php 
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>
<h1>Game Wait List</h1>
<h4>If the game that you want is already checked out, you may add yourself to the wait list.</h4>
<!-- Used for game tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/aeagc/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT *  FROM waitlist ORDER BY `key` ASC";
	include("wl_query.php");
?>
<p>
	<a href="wl_form.php">Add to waitlist</a>
</p>

<h1>Game Status</h1>
<!-- Used for game tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/aeagc/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT inv_num, status, inv_name, out_by_id, out_by, out_date, inv_desc  FROM inventory WHERE status <> 'NA' ORDER BY inv_num";
	include("inv_query.php");
?>
<p>
<a href="/aeagc/admin/add_inv.php">Add Game</a>
</p>
</body>
</html>
