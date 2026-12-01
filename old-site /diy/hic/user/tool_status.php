<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/diy/CSS/diy.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Home Tools Status</title>
    <!-- Used for tool tips -->
    <div id="dhtmltooltip"></div>
    <script type="text/javascript" src="/diy/javascript/tooltip.js"></script>
</head>

<body>

<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>
<h1>Home Tools Status</h1>

<?php
	// Performing SQL query
	$query = "SELECT tool_num, status, tool_name, out_by_id, out_by, out_date, tool_desc  FROM `hic-tools` WHERE status <> 'NA' ORDER BY tool_num";
	include("tool_query.php");
?>

</body>
</html>
