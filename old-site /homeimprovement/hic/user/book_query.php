<?php

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('clubtool_hic_db') or die('Could not select database');

// Performing SQL query
$result = mysql_query($query) or die('Query failed: ' . mysql_error());
?>

<!-- Setup table and headers -->
<table border=1 cellpadding=5>
<tr>
	<th width="50" bgcolor='#FFFF66'>Item Number</th>
	<th width="50" bgcolor='#FFFF66'>Image</th>
	<th width="80" bgcolor='#FFFF66'>Availability</th>
	<th bgcolor='#FFFF66'>Item Name</th>
	<th bgcolor='#FFFF66'>Checked Out By</th>
	<th width="80" bgcolor='#FFFF66'>Checked Out On</th>
	<th bgcolor='#FFFF66'>Item Description</th>
</tr>

<?php
// Print table body
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
echo "\t<tr>\n";
		// Item Number
		$item_num = $line["item_num"];
		echo "\t\t<td align='Center'><a href='/homeimprovement/hic/admin/edit_book.php?item_num=$item_num' onMouseover=\"showtip('Edit Item','','60')\" onMouseout=\"hidetip()\">$item_num</a></td>\n";
		
		// Find image number in format images/001.jpg, show item image
		$item_id = str_repeat('0',3-strlen($item_num)).$item_num;
		$img_name = $item_id.".jpg";
		echo "\t\t<td align='Center'><img width='50' height='50' src='/homeimprovement/hic/book_images/$img_name' alt='No Image Available' /></td>\n";

		// Item Status
		$col_value = $line["status"];
		if ($col_value == "Available") {
			echo "\t\t<td style='color:green' align='Center'><a href='/homeimprovement/hic/admin/checkout_book.php?item_num=$item_num' onMouseover=\"showtip('Check Out','','70')\" onMouseout=\"hidetip()\">In</a></td>\n"; // Green
		} elseif ($col_value == "Checked Out") {
			echo "\t\t<td style='color:red' align='Center'><a href='/homeimprovement/hic/admin/return_book.php?item_num=$item_num' onMouseover=\"showtip('Check In','','60')\" onMouseout=\"hidetip()\">Out</a></td>\n"; // Red
		} else{
			echo "\t\t<td>$col_value</td>\n";
		}
		
		// Item Name
		$col_value = $line["item_name"];
		echo "\t\t<td align='Center'><a href='book_page.php?item_num=$item_num' onMouseover=\"showtip('Item Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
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
			echo "\t\t<td align='Center'>-</td>\n";
		}else{
			// When in the item room dont allow personal data
			if ($disptype == 'atd'){
				echo "\t\t<td align='Center'>$col_value</td>\n";
			}else{
				echo "\t\t<td align='Center'><a href='member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
			}
		}
		
		// Checked Out On
		$col_value = $line["out_date"];
		if ($col_value== '0000-00-00'){ // Fix IE blank cells
			echo "\t\t<td align='Center'>-</td>\n";
		} else {
			$m = substr($col_value,-5,2);
			$d = substr($col_value,-2);
			$y = substr($col_value,-10,4);
			$delta_date = round((mktime(0,0,0,date('m'),date('d'),date('y')) - mktime(0,0,0,$m,$d,$y))/86400,0);
			if ($delta_date>30){
				echo "\t\t<td style='color:red' align='Center'>$col_value<br>($delta_date days)</td>\n";
			}else{
				echo "\t\t<td align='Center'>$col_value<br>($delta_date days)</td>\n";
			}
		}
		
		// Item Desc
		$col_value = $line["item_desc"];
		echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysql_close($dbconn);
?>
