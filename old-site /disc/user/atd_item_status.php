<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/disc/site.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>item Status</title>
</head>

<body>
<!-- Used for item tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/disc/tooltip.js"></script>

<?php 
// Get item room status (include will not work)	
// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'discgolf_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('discgolf_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT status, date  FROM itemroom";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Make sure result is unique
$num = mysql_numrows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}

// Get results from query
$row = mysql_fetch_assoc($result);

$room_status = $row["status"];
$date_stamp = $row["date"];

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);

// Include Menu
$domain=$_SERVER['HTTP_HOST'];
include("http://$domain/disc/menu.php?menu=atd");
?>

<h1>item Status</h1>

<? if ($room_status=='Open'){
	echo "<h2 style='color:green'>The item room is OPEN ($date_stamp)</h2>";
  }else{
	echo "<h2 style='color:red'>The item room is CLOSED</h2>";
}?>

<?php
// Change to attendant type item query
$disptype = 'atd';

// Performing SQL query
$query = "SELECT item_num, status, item_name, out_by, out_date, item_desc  FROM inventory WHERE status <> 'NA'";
include("item_query.php");
?>

</body>
</html>
