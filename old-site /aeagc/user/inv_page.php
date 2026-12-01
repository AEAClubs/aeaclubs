<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">

<?php
// Include Menu
ini_set("include_path", ".:../:./include:../include:./wii_dev");
include("menu.php");

$inv_num = $_GET['inv_num'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT inv_num, inv_name, inv_desc FROM inventory WHERE inv_num='$inv_num'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Make sure result is unique
$num = mysql_numrows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	die();
}

// Read results
$row = mysql_fetch_array($result, MYSQL_ASSOC);

// Find image number in format images/001.jpg
$game_id = str_repeat('0',3-strlen($row['inv_num'])).$row['inv_num'];
$img_name = $game_id.".jpg";
?>


<title><?php echo"$inv_name"?></title>
</head>
<body>
<table width="700" align="center">
	<tr align="center"><td><h2><?php echo $row['inv_name']." ($img_name)";?></h2></td></tr>
	<tr align="center"><td><img src="/aeagc/images/<?php echo"$img_name"?>" alt="No Image Available" /><td></tr>
	<tr align="left"><td><?php echo $inv_desc = $row['inv_desc'];?></td></tr>
</table>
</body>
</html>
