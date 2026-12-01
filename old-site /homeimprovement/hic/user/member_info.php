<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/hic/hic.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>Member Info</title>
</head>
<?php
ini_set("include_path", ".:../:./include:../include:./hic");
include("menu.php");
?>
<body>
<!-- Used for tool tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/homeimprovement/hic/tooltip.js"></script>

<h1>Member Info</h1>
<?php

$uid=$_GET['uid'];
$query = "SELECT * FROM members WHERE uid='$uid'";
include("member_query.php");
?>

<br />
<h1>Tools Out</h1>
<?php
$query = "SELECT tool_num, status, tool_name, out_by_id, out_by, out_date, tool_desc  FROM tools WHERE out_by_id='$uid'";
include("tool_query.php");
?>
</body>
</html>
