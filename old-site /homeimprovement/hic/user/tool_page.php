<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">

<?php
// Include Menu
ini_set("include_path", ".:../:./include:../include:./hic");
include("menu.php");

$tool_num = $_GET['tool_num'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('clubtool_hic_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT tool_num, tool_name, tool_desc FROM tools WHERE tool_num='$tool_num'";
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
$tool_id = str_repeat('0',3-strlen($row['tool_num'])).$row['tool_num'];
$img_name = $tool_id.".jpg";
?>


<title><?php echo"$tool_name"?></title>
</head>
<body>
<table width="700" align="center">
	<tr align="center"><th><?php echo $row['tool_name']." ($img_name)";?></th></tr>
	<tr align="center"><td><img src="/homeimprovement/hic/images/<?php echo"$img_name"?>" alt="No Image Available" /><td></tr>
	<tr align="left"><td><?php echo $tool_desc = $row['tool_desc'];?></td></tr>
</table>
</body>
</html>
