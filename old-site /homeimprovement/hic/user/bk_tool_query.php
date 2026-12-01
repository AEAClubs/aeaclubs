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
	<th width="50" bgcolor='#FFFF66'>Tool Number</th>
	<th width="80" bgcolor='#FFFF66'>Availability</th>
	<th bgcolor='#FFFF66'>Tool Name</th>
	<th bgcolor='#FFFF66'>Checked Out By</th>
	<th width="80" bgcolor='#FFFF66'>Checked Out On</th>
	<th bgcolor='#FFFF66'>Tool Description</th>
</tr>

<?php
// Print table body
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
$i = 0;
echo "\t<tr>\n";
   foreach ($line as $col_value) {
   		$tool_num = $line["tool_num"];
   		$i += 1;
		switch ($i){
			// Tool ID
			case 1:
				echo "\t\t<td align='Center'><a href='/homeimprovement/hic/admin/edit_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Edit Tool','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
				break;
			// Tool status
			case 2:
				if ($col_value == "Available") {
					echo "\t\t<td style='color:green' align='Center'><a href='/homeimprovement/hic/admin/checkout_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Check Out','','70')\" onMouseout=\"hidetip()\">In</a></td>\n"; // Green
				} elseif ($col_value == "Checked Out") {
					echo "\t\t<td style='color:red' align='Center'><a href='/homeimprovement/hic/admin/return_tool.php?tool_num=$tool_num' onMouseover=\"showtip('Check In','','60')\" onMouseout=\"hidetip()\">Out</a></td>\n"; // Red
				} else{
					echo "\t\t<td>$col_value</td>\n";
				}
				break;
			// Tool Name
			case 3:
				echo "\t\t<td align='Center'><a href='tool_page.php?tool_num=$tool_num' onMouseover=\"showtip('Tool Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
				break;
			// Checked out by
			case 4:
				if ($col_value==null){ // Fix IE blank cells
					echo "\t\t<td align='Center'>-</td>\n";
				}else{
					// When in the tool room dont allow personal data
					if ($disptype == 'atd'){
						echo "\t\t<td align='Center'>$col_value</td>\n";
					}else{
						echo "\t\t<td align='Center'><a href='member_info.php?name=$col_value' onMouseover=\"showtip('Member Details','','70')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
					}
				}
				break;
			// Checked out on
			case 5:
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
				break;
			// Tool Desc.
			case 6:
				echo "\t\t<td align='Center'>$col_value</td>\n";
				break;
			// Notes (Don't show)
			case 7:
				break;
			// All others
			default:
				echo "\t\t<td align='Center'>$col_value</td>\n";
		}
   }
   echo "\t</tr>\n";
}
echo "</table>\n";

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysql_close($dbconn);
?>
