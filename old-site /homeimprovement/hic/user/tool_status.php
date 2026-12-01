<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/hic/hic.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Tool Status</title>
</head>

<body>
<?php 
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:./hic");
	include("menu.php");
?>
<h1>Tool Status</h1>

<!-- Used for tool tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/homeimprovement/hic/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT tool_num, status, tool_name, out_by_id, out_by, out_date, tool_desc  FROM tools WHERE status <> 'NA' ORDER BY tool_num";
	include("tool_query.php");
?>

</body>
</html>
