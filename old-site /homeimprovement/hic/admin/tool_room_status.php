<?php
// This page can be used either to toggle the status of the tool room or to display the status of the tool room.
// The variable 'toggle' is used to indicate the difference if '0' then status is shown, if '1' then status is changed.

// Get value of 'toggle'
$toggle = $_GET['toggle'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('clubtool_hic_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT status, date  FROM toolroom";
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
$date_stamp = date("Y-m-d G:i:s",$row["date"]);

if ($toggle == 1){
	// Toggle room status
	if ($room_status == 'Closed'){
		$room_status = 'Open';
	}else{
		$room_status = 'Closed';
	}
	
	// Get date in PST
	$date_stamp = date("Y-m-d G:i:s", time()-(0*60*60));
	
	// Set room status
	$query = "UPDATE toolroom SET status='$room_status', date='$date_stamp'";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
}

// Free resultset
////mysql_free_result($result); 

// Closing connection
mysql_close($dbconn);

// Go back
if ($toggle == 1){
	$url = $_SERVER['HTTP_REFERER'];  //page that we came from
	header("Location: $url");  // There can not be any text sent to the browser before this
}
?>