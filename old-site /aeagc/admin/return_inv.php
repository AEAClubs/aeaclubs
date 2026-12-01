<?php

// Get data from URL
$ud_inv_num=$_GET['inv_num'];

// Get page to retun to
$ud_ret_page=$_SERVER['HTTP_REFERER'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Get current history
$query = "SELECT out_by_id, out_by, out_date, history from inventory WHERE inv_num='$ud_inv_num'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Make sure result is unique
$num = mysql_numrows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}

// Get results from query and update
$row = mysql_fetch_assoc($result);
$history = $row["out_by"]."(".$row["out_by_id"]."),".$row["out_date"].",".date("Y-m-d").";".$row["history"];

// Use "Update" SQL query for existing record
$query = "UPDATE inventory SET out_by_id='', out_by='', out_date='', status='Available', history='$history' WHERE inv_num='$ud_inv_num'";
	
echo "<br>$query";
echo "<hr>";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

echo "<p>Record Updated ...";

// Check to see if someone is on the wait list
$query = "SELECT MemberID, InvID FROM waitlist WHERE InvID='$ud_inv_num'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());
$num_res = mysql_numrows($result);
if ($num_res != 0){
	$row = mysql_fetch_assoc($result);
	$ud_ret_page="/aeagc/admin/wl_email.php?uid=".$row["MemberID"]."&inv_num=".$row["InvID"]."&ret_page=$ud_ret_page";
}

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);

echo "<head>
		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ud_ret_page'>
	</head>";

?>