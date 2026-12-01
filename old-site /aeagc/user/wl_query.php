<?php
$admin_user='wiiadmin';
// $user=$REMOTE_USER;
$user=$_SERVER['REMOTE_USER'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

echo "You are logged in as $user (Log in as <a href='/aeagc/admin/force_login.php'>admin</a> for advanced features)";

?>

<!-- Setup table and headers -->
<table border=1 cellpadding=5>
<tr>
	<th>Delete</th>
	<th>Image</th>
	<th>Game</th>
	<th>Member</th>
	<th>Date Stamp</th>
	<th>Notify</th>
</tr>
<?php
// Print table body
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
echo "\t<tr>\n";
		// Game Number
		$inv_num = $line["GameID"];

		// Remove
		$key = $line["key"];
		echo "\t\t<td align='center'><a href='wl_update.php?ud_del_key=$key' onMouseover=\"showtip('Remove','','60')\" onMouseout=\"hidetip()\"><img width=25px height=25px src='/aeagc/images/600px-Red_x.png' /></a></td>\n";
		
		// Game Image
		// Find image number in format images/001.jpg, show tool image
		$game_id = str_repeat('0',3-strlen($inv_num)).$inv_num;
		$img_name = $game_id.".jpg";
		echo "\t\t<td align='Center'><img width='100' src='/aeagc/images/$img_name' alt='No Image Available' /></td>\n";

		// Game Name
		// Get game name from ID9	
		$query2 = "SELECT inv_name FROM inventory WHERE inv_num = '$inv_num'";
		$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
		// Get results from query
		$row2 = mysql_fetch_assoc($result2);
		$col_value = $row2["inv_name"];
		echo "\t\t<td align='center'><a href='inv_page.php?inv_num=$inv_num' onMouseover=\"showtip('Game Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
		// Requestor Name
		// Get user ID for display name
		$uid = $line["MemberID"];
		$query2 = "SELECT dispname FROM members WHERE uid = '$uid'";
		$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
		// Get results from query
		$row2 = mysql_fetch_assoc($result2);
		$col_value = $row2["dispname"];
		echo "\t\t<td align='center'><a href='member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
		// Entered on..
		$col_value = $line["DateTimeStamp"];
		if ($col_value== '0000-00-00' or $col_value==null){ // Fix IE blank cells
			echo "\t\t<td align='center'>-</td>\n";
		} else {
			echo "\t\t<td align='center'>$col_value</td>\n";
		}
		
		// Notify
		if ($user==$admin_user){
			echo "\t\t<td align='center'><a href='/aeagc/admin/wl_email.php?inv_num=$inv_num&uid=$uid' onMouseover=\"showtip('Notify Requestor','','80')\" onMouseout=\"hidetip()\"><img width=25px height=25px src='/aeagc/images/letter-icon.jpg' /></a></td>\n";
		}
   echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);
?>
