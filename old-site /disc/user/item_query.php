<?php

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'discgolf_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('discgolf_db') or die('Could not select database');

// Performing SQL query
$result = mysql_query($query) or die('Query failed: ' . mysql_error());
?>

<!-- Setup table and headers -->
<table border=1 cellpadding=5>
<tr>
	<th width="50">Item Number</th>
	<th width="100">Image</th>
	<th width="80">Availability</th>
	<th>Item Name</th>
	<th>Checked Out By</th>
	<th width="80">Checked Out On</th>
	<th>item Description</th>
</tr>

<?php
// Print table body
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
echo "\t<tr>\n";
		// item Number
		$item_num = $line["item_num"];
		echo "\t\t<td align='center'><a href='/disc/admin/edit_item.php?item_num=$item_num' onMouseover=\"showtip('Edit item','','60')\" onMouseout=\"hidetip()\">$item_num</a></td>\n";
		
		// item Image
		// Find image number in format images/001.jpg, show tool image
		$item_id = str_repeat('0',3-strlen($item_num)).$item_num;
		$img_name = $item_id.".jpg";
		echo "\t\t<td align='Center'><img width='100' src='/disc/images/$img_name' alt='No Image Available' /></td>\n";

		// item Status
		$col_value = $line["status"];
		if ($col_value == "Available") {
			echo "\t\t<td id='available' align='center'><a href='/disc/admin/checkout_item.php?item_num=$item_num' onMouseover=\"showtip('Check Out','','70')\" onMouseout=\"hidetip()\">In</a></td>\n"; // Green
		} elseif ($col_value == "Checked Out") {
			echo "\t\t<td id='not_available' align='center'><a href='/disc/admin/return_item.php?item_num=$item_num' onMouseover=\"showtip('Check In','','60')\" onMouseout=\"hidetip()\">Out</a></td>\n"; // Red
		} else{
			echo "\t\t<td>$col_value</td>\n";
		}
		
		// item Name
		$col_value = $line["item_name"];
		echo "\t\t<td align='center'><a href='item_page.php?item_num=$item_num' onMouseover=\"showtip('item Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
		// Checked Out By
		// Get user ID for display name
		$uid = $line["out_by_id"];
		$query2 = "SELECT dispname FROM members WHERE uid = '$uid'";
		$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
		// Get results from query
		$row2 = mysql_fetch_assoc($result2);
		$col_value = $row2["dispname"];
		//$col_value = $line["out_by"];
		
		if ($col_value==null){ // Fix IE blank cells
			echo "\t\t<td align='center'>-</td>\n";
		}else{
			// When in the item room dont allow personal data
			if ($disptype == 'atd'){
				echo "\t\t<td align='center'>$col_value</td>\n";
			}else{
				echo "\t\t<td align='center'><a href='member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
			}
		}
		
		// Checked Out On
		$col_value = $line["out_date"];
		if ($col_value== '0000-00-00' or $col_value==null){ // Fix IE blank cells
			echo "\t\t<td align='center'>-</td>\n";
		} else {
			$m = substr($col_value,-5,2);
			$d = substr($col_value,-2);
			$y = substr($col_value,-10,4);
			$delta_date = round((mktime(0,0,0,date('m'),date('d'),date('y')) - mktime(0,0,0,$m,$d,$y))/86400,0);
			if ($delta_date>4){
				echo "\t\t<td id='over_due' align='center'>$col_value<br>($delta_date days)</td>\n";
			}else{
				echo "\t\t<td align='center'>$col_value<br>($delta_date days)</td>\n";
			}
		}
		
		// item Desc
		$col_value = $line["item_desc"];
		echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);
?>
