<?php

// Get data from form
$ud_is_update=$_POST['ud_is_update'];
$ud_uid=$_POST['ud_uid'];

if ($ud_is_update==1){
	$ud_name=$_POST['ud_name'];
	$ud_dispname=$_POST['ud_dispname'];
}elseif($ud_is_update==0){
	$ud_name=$_POST['ud_last_name'].' '.$_POST['ud_first_name'];
	$ud_dispname=$_POST['ud_first_name'].' '.$_POST['ud_last_name'];
}
$ud_wiicode=$_POST['ud_wiicode'];
$ud_email=$_POST['ud_email'];
$ud_phone=$_POST['ud_phone'];
$ud_status=$_POST['ud_status'];
$ud_notes=$_POST['ud_notes'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing Insert/Update
echo "ud_is_update: $ud_is_update";

if ($ud_is_update == ''){
	die("Error, post not recognized.  Nothing done.");
}elseif ($ud_is_update == 1){

	// Use "Update" SQL query for existing record
	$query = "UPDATE members SET name='$ud_name', dispname='$ud_dispname', wii_code='$ud_wiicode', email='$ud_email', phone='$ud_phone', status='$ud_status', notes='$ud_notes' WHERE uid='$ud_uid'";
	echo "<br>$query";
	echo "<hr>";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
} elseif ($ud_is_update == 0) {

	// Don't fill out_by and out_date when insterting record
	$ud_out_by = "";
	$ud_out_date = "";
	
	// Use "Insert" SQL query for new record
	$query = "INSERT INTO members ( name, dispname, wii_code, email, phone, status, notes) VALUES ( '$ud_name', '$ud_dispname', '$ud_wiicode', '$ud_email', '$ud_phone', '$ud_status', '$ud_notes')";
	echo "<br>$query";
	echo "<hr>";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	
// This is only for use when we need the ID in the display name, if it is used make sure to edit where it is currently set above	
//	// Now update the display name
//	$query = "SELECT * FROM members WHERE name = '$ud_name'";
//	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
//	$row = mysql_fetch_assoc($result);
//	$ud_uid = $row["uid"];
//	$ud_dispname = $ud_first_name." (".$ud_uid.")";
//	$query = "UPDATE members SET dispname='$ud_dispname' WHERE uid='$ud_uid'";
//	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
 } else {
	die('Error: ' . pg_last_error());
}

echo "<p>Record Updated ... <a href='/aeagc/user/member_list.php'>Member List</a>";

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);

echo "<head>
		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=https://aeaclubs.ipower.com/aeagc/user/member_list.php'>
	</head>"
?>
