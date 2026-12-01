<?php

// Get data from form

$ud_is_update=$_POST['ud_is_update'];  // Is this an update or a delete record
//$ud_ret_page=$_POST['ud_ret_page'];
$ud_ret_page='item_status.php';

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'discgolf_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('discgolf_db') or die('Could not select database');
	
if ($ud_is_update == 0){
	// Delete record
	$ud_del_key=$_GET['ud_del_key'];
	$query = "DELETE FROM `waitlist` WHERE `key`=$ud_del_key LIMIT 1";
	echo "<br>$query";
	echo "<hr>";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	
	echo "<p>Record Deleted ... <a href=$ud_ret_page>Return</a>";

}elseif ($ud_is_update == 1){
	// Update table	
	$ud_req_by=$_POST['ud_req_by'];
	$ud_req_item=$_POST['ud_req_item'];
	$ud_req_date=$_POST['ud_req_date'];
	
	// Check to see if they are already on the list
	$query = "SELECT * FROM waitlist WHERE MemberID=$ud_req_by";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	$num_res = mysql_numrows($result);
	
	if ($num_res != 0){
		echo "<script>alert('You may only wait for one item at a time.')</script>"; 
		echo "Recort not updated...";
	}else{
		// Performing Insert/Update
		echo "Performing update...";
			
		// Use "Insert" SQL query for new record
		$query = "INSERT INTO waitlist ( MemberID, ItemID, DateTimeStamp) VALUES ( '$ud_req_by', '$ud_req_item', '$ud_req_date')";
		echo "<br>$query";
		echo "<hr>";
		$result = mysql_query($query) or die('Query failed: ' . mysql_error());
		echo "<p>Record Updated ... <a href=$ud_ret_page>Return</a>";
	}
}else{
	die("Error, post not recognized.  Nothing done.");
}

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);

echo "<head>
		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ud_ret_page'>
	</head>"
?>
