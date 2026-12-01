<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">

<?php
// Include Menu
ini_set("include_path", ".:../:./include:../include:../../");
include("menu.php");

$item_num = $_GET['item_num'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT item_num, item_name, item_desc FROM books WHERE item_num='$item_num'";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Make sure result is unique
$num = mysqli_num_rows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	die();
}

// Read results
$row = mysqli_fetch_array($result, MYSQLI_ASSOC);

// Find image number in format images/001.jpg
$item_id = str_repeat('0',3-strlen($row['item_num'])).$row['item_num'];
$img_name = $item_id.".jpg";
?>


<title><?php echo"$item_name"?></title>
</head>
<body>
<table width="700" align="center">
	<tr align="center"><th><?php echo $row['item_name'];?></th></tr>
	<tr align="center"><td><img src="/diy/books/book_images/<?php echo"$img_name"?>" alt="No Image Available" /><td></tr>
	<tr align="left"><td><?php echo $item_desc = $row['item_desc'];?></td></tr>
</table>
</body>
</html>
