<?php

$admin_user='wiiadmin';
// $user=$REMOTE_USER;
$user=$_SERVER['REMOTE_USER'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Printing results in HTML
echo "You are logged in as $user (Log in as <a href='/aeagc/admin/force_login.php'>admin</a> for advanced features)";
echo "<table border=1 cellpadding=5>\n";
echo "<tr>\n";
if ($user==$admin_user){echo "\t<th><a class='head' href='/aeagc/user/member_list.php?order_by=uid'>Member ID</a></th>\n";}
echo "\t<th><a class='head' href='/aeagc/user/member_list.php?order_by=name'>Member Name (Last First)</a></th>\n";
echo "\t<th><a class='head' href='/aeagc/user/member_list.php?order_by=dispname'>Display Name</a></th>\n";
echo "\t<th>Wii Code</th>\n";
echo "\t<th>Email Address</th>\n";
echo "\t<th>Phone Number</th>\n";
if ($user==$admin_user){echo "\t<th>Status</th>\n";}
if ($user==$admin_user){echo "\t<th>Notes</th>\n";}
echo "</tr>\n";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
  	echo "\t<tr>\n";
	
	// User ID (only show edit to admin user)
	$uid=$line["uid"];
	if ($user==$admin_user){echo "\t\t<td align='Center'><a href='/aeagc/admin/edit_member.php?uid=$uid' onMouseover=\"showtip('Edit Member','','80')\" onMouseout=\"hidetip()\">$uid</a></td>\n";}
	
	// Name
	$col_value=$line["name"];
	echo "\t\t<td align='Center'>$col_value</td>\n";

	// Display Name
	$col_value=$line["dispname"];
	echo "\t\t<td align='Center'><a href='member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
	
	// Wii Code
	$col_value=$line["aeagc_code"];
	if ($col_value==null){ // Fix IE blank cells
			echo "\t\t<td align='Center'>-</td>\n";
		}else{
			echo "\t\t<td align='Center'>$col_value</td>\n";
		}
	
	// Email
	$col_value=$line["email"];
	echo "\t\t<td align='Center'>$col_value</td>\n";
	
	// Phone
	$col_value=$line["phone"];
	echo "\t\t<td align='Center'>$col_value</td>\n";

	// Status (only show the pay status to the admin user)
	$col_value=$line["status"];
	if ($user==$admin_user){
		echo "\t\t<td align='Center'>$col_value</td>\n";
	}
	
	// Notes (only show the pay status to the admin user)
	$col_value=$line["notes"];
	if ($user==$admin_user){
		echo "\t\t<td align='Center'>$col_value</td>\n";
	}

  	echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);

?>
