<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Wii Club Members</title>
</head>


<body>
<!-- Used for game tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/aeagc/tooltip.js"></script>

<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>
<h1>Member List</h1>
<?php
// Get order_by
$order_by=$_GET['order_by'];
if ($order_by==''){
	$order_by='name';
	}

// Performing SQL query
$query = "SELECT *  FROM members ORDER BY $order_by";
include("member_query.php");
?>
<p>
<a href="/aeagc/admin/add_member.php">Add Member</a>
</p>
</body>
</html>
