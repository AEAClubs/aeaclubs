<?php

// Get data from URL
$ud_tool_num=$_GET['tool_num'];

// Get page to retun to
$ud_ret_page=$_SERVER['HTTP_REFERER'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Get current history
$query = "SELECT out_by_id, out_by, out_date, history FROM `hic-tools` WHERE tool_num='$ud_tool_num'";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Make sure result is unique
$num = mysqli_num_rows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}

// Get results from query and update
$row = mysqli_fetch_assoc($result);
$history = $row["out_by"]."(".$row["out_by_id"]."),".$row["out_date"].",".date("Y-m-d").";".$row["history"];

// Use "Update" SQL query for existing record
$query = "UPDATE `hic-tools` SET out_by_id='', out_by='', out_date='', status='Available', history='$history' WHERE tool_num='$ud_tool_num'";
	
echo "<br>$query";
echo "<hr>";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

echo "<p>Record Updated ...";

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysqli_close($dbconn);

echo "<head>
		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ud_ret_page'>
	</head>"
?>
<!--<head>
	<META HTTP-EQUIV="REFRESH" CONTENT="2;URL=<?php //echo"$ud_ret_page"?>">
</head>-->