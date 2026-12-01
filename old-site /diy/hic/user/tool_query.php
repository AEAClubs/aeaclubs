<?php

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_connect_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error($dbconn));

?>

<!-- Setup table and headers -->
<table border=1 cellpadding=5>
<tr>
	<th width="50" bgcolor='#FFFF66'>Tool Number</th>
	<th width="50" bgcolor='#FFFF66'>Image</th>
	<th width="80" bgcolor='#FFFF66'>Availability</th>
	<th bgcolor='#FFFF66'>Tool Name</th>
	<th bgcolor='#FFFF66'>Checked Out By</th>
	<th width="80" bgcolor='#FFFF66'>Checked Out On</th>
	<th bgcolor='#FFFF66'>Tool Description</th>
</tr>

<?php
// Print table body
while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
echo "\t<tr>\n";
		// Tool Number
		$tool_num = $line["tool_num"];
		$new_tool_num = $tool_num."H";
		echo "\t\t<td align='Center'><a href='/diy/hic/admin/edit_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Edit Tool','','60')\" onMouseout=\"hidetip()\">$new_tool_num</a></td>\n";
		
		// Find image number in format images/001.jpg, show tool image
		$tool_id = str_repeat('0',3-strlen($tool_num)).$tool_num;
        $img_name = $tool_id."_sm.gif";
		echo "\t\t<td align='Center'><img width='50' height='50' src='/diy/hic/images/gif/$img_name' alt='No Image Available' /></td>\n";

		// Tool Status
		$col_value = $line["status"];
		if ($col_value == "Available") {
			echo "\t\t<td style='color:green' align='Center'><a href='/diy/hic/admin/checkout_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Check Out','','70')\" onMouseout=\"hidetip()\">In</a></td>\n"; // Green
		} elseif ($col_value == "Checked Out") {
			echo "\t\t<td style='color:red' align='Center'><a href='/diy/hic/admin/return_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Check In','','60')\" onMouseout=\"hidetip()\">Out</a></td>\n"; // Red
		} else{
			echo "\t\t<td>$col_value</td>\n";
		}
		
		// Tool Name
		$col_value = $line["tool_name"];
		echo "\t\t<td align='Center'><a href='/diy/hic/user/tool_page.php?tool_num=$tool_num' onMouseover=\"showtip('Tool Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		
		// Checked Out By
		// Get user ID for display name
$uid = isset($line['out_by_id']) ? (int)$line['out_by_id'] : 0;
$query2 = "SELECT dispname FROM members WHERE uid = $uid";
        $result2 = mysqli_query($dbconn, $query2) or die('Query failed: ' . mysqli_error($dbconn));
        if ($result2 === false) {
            error_log('Query failed: ' . mysqli_error($dbconn));
            $row2 = null;
        } else {
            // Get results from query
            $row2 = mysqli_fetch_assoc($result2);
        }
        $col_value = isset($row2['dispname']) ? $row2['dispname'] : '';
        //$col_value = $line['out_by'];
		
		echo "\t\t<td align='Center'><a href='/diy/user/member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		// Following if block was commented as some conditions (likely the disptype) crashed the page
		// if ($col_value==null){ // Fix IE blank cells
		// 	echo "\t\t<td align='Center'>-</td>\n";
		// }else{
		// 	// When in the tool room dont allow personal data
		// 	if ($disptype == 'atd'){
		// 		echo "\t\t<td align='Center'>$col_value</td>\n";
		// 	}else{
		// 		echo "\t\t<td align='Center'><a href='/diy/user/member_info.php?uid=$uid' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
		// 	}
		// }
	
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
		
		// Tool Desc
		$col_value = $line["tool_desc"];
		echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysqli_close($dbconn);
?>