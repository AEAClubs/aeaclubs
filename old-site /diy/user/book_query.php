<?php

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_connect_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error($dbconn));
// Read display type from request (controls privacy in item room)
$disptype = isset($_GET['disptype']) ? $_GET['disptype'] : (isset($_POST['disptype']) ? $_POST['disptype'] : '');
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
while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
echo "\t<tr>\n";
		// Item Number
		$item_num = $line["item_num"];
		echo "\t\t<td align='Center'><a href='/diy/admin/edit_book.php?item_num=$item_num' onMouseover=\"showtip('Edit Item','','60')\" onMouseout=\"hidetip()\">$item_num</a></td>\n";
		
		// Find image number in format images/001.jpg, show item image
		$item_id = str_repeat('0',3-strlen($item_num)).$item_num;
        $img_name = $item_id."_sm.gif";
		echo "\t\t<td align='Center'><img width='50' height='50' src='/diy/books/book_images/gif/$img_name' alt='No Image Available' /></td>\n";

		// Item Status
		$col_value = $line["status"];
		if ($col_value == "Available") {
			echo "\t\t<td style='color:green' align='Center'><a href='/diy/admin/checkout_book.php?item_num=$item_num' onMouseover=\"showtip('Check Out','','70')\" onMouseout=\"hidetip()\">In</a></td>\n"; // Green
		} elseif ($col_value == "Checked Out") {
			echo "\t\t<td style='color:red' align='Center'><a href='/diy/admin/return_book.php?item_num=$item_num' onMouseover=\"showtip('Check In','','60')\" onMouseout=\"hidetip()\">Out</a></td>\n"; // Red
		} else{
			echo "\t\t<td>$col_value</td>\n";
		}
		
		// Item Name
		$col_value = $line["item_name"];
		echo "\t\t<td align='Center'><a href='book_page.php?item_num=$item_num' onMouseover=\"showtip('Item Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
		// Checked Out By
		// Get user ID for display name
        // Checked Out By
        // Get user ID for display name
        $uid = isset($line['out_by_id']) ? (int)$line['out_by_id'] : 0;
        $query2 = "SELECT dispname FROM members WHERE uid = $uid";
        $result2 = mysqli_query($dbconn, $query2) or die('Query failed: ' . mysqli_error($dbconn));
        // Get results from query (can be null if no row)
        $row2 = ($result2 !== false) ? mysqli_fetch_assoc($result2) : null;
        $col_value = isset($row2['dispname']) ? $row2['dispname'] : '';
        //$col_value = $line["out_by"];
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
mysqli_close($dbconn);
?>