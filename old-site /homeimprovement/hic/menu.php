<?
//	//Get tool room status
//	$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
//	mysql_select_db('clubtool_hic_db') or die('Could not select database');
//	
//	// Performing SQL query
//	$query = "SELECT *  FROM toolroom";
//	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
//	
//	// Make sure result is unique
//	$num = mysql_numrows($result);
//	if ($num != 1){
//		echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
//		echo $query;
//		}
//	
//	// Get results from query
//	$row = mysql_fetch_assoc($result);
//	
//	$room_status = $row["status"];
//	$date_stamp = $row["date"];
//	$banner = $row["banner"];
//	
//	// Free resultset
//	//mysql_free_result($result); 
//	
//	// Closing connection
//	mysql_close($dbconn);
?>
<? //echo "<h3 style='color:blue'>$banner</h2>"?>
<table>
	<tr>
		<td width="100" align="center"><a style="text-decoration:none" href="/homeimprovement/hic/index.php">Home</a></td>
		<td>|</td>
		<td width="100" align="center"><a style="text-decoration:none" href="/homeimprovement/hic/user/tool_status.php">Tool List</a></td>
		<td>|</td>
		<td width="100" align="center"><a style="text-decoration:none" href="/homeimprovement/hic/user/book_status.php">Library</a></td>
		<td>|</td>
		<td width="100" align="center"><a style="text-decoration:none" href="/homeimprovement/hic/user/member_list.php">Member List</a></td>
<!--		<td>|</td>
		<td width="150" align="center">
			<? 
			//if ($room_status=='Open'){
//				echo "<a style='text-decoration:none' href='/homeimprovement/hic/admin/tool_room_status.php?toggle=1'>Close Tool Room</a>";
//			}else{
//				echo "<a style='text-decoration:none'href='/homeimprovement/hic/admin/tool_room_status.php?toggle=1'>Open Tool Room</a>";
//			}
			?>
		</td>
		<td>|</td>
		<td width="400" align="center">
			<? //if ($room_status=='Open'){
//			echo "<b style='color:green'>The tool room is OPEN ($date_stamp)</b>";
//			}else{
//			echo "<b style='color:red'>The tool room is CLOSED</b>";
//			}?>
		</td>-->
	</tr>
</table>
