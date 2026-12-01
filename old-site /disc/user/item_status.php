<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/disc/site.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Inventory Status</title>
</head>

<body>
<?php 
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>
<!--<h1>Item Wait List</h1>
<h4>If the item that you want is already checked out, you may add yourself to the wait list.</h4>-->
<!-- Used for item tips -->
<!--<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/disc/tooltip.js"></script>

<?php
	// Performing SQL query
	//$query = "SELECT *  FROM waitlist ORDER BY `key` ASC";
	//include("wl_query.php");
?>
<p>
	<a href="wl_form.php">Add to waitlist</a>
</p>-->

<h1>Inventory Status</h1>
<!-- Used for item tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/disc/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT item_num, status, item_name, out_by_id, out_by, out_date, item_desc  FROM inventory WHERE status <> 'NA' ORDER BY item_num";
	include("item_query.php");
?>
<p>
<a href="/disc/admin/add_item.php">Add item</a>
</p>
</body>
</html>
