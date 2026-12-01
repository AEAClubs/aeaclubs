<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/cc/cc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>AEA Home Improvement Club</title>
</head>
<? 
//include("admin/tool_room_status.php"); 
// Get tool room status (include will not work)	
// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('clubtool_cc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT *  FROM toolroom";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Make sure result is unique
$num = mysql_numrows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}

// Get results from query
$row = mysql_fetch_assoc($result);

$room_status = $row["status"];
$date_stamp = $row["date"];
$banner = $row["banner"];

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysql_close($dbconn);
?>

<body>
	<!-- Used for tool tips -->
	<div id="dhtmltooltip"></div>
	<script type="text/javascript" src="/homeimprovement/cc/tooltip.js"></script>
	
	<h1>AEA Home Improvement Club</h1>
	<? echo "<h2 style='color:blue'>$banner</h2>"?>
	<? if ($room_status=='Open'){
		echo "<h2 style='color:green'>The tool room is OPEN ($date_stamp)</h2>";
	  }else{
		echo "<h2 style='color:red'>The tool room is CLOSED</h2>";
	}?>
	<p><strong>The tool room is normally open Tuesdays and Thursdays from 11:30 - 12:15.  Members may refer to the "Tool Status" page below to see if a tool is available</strong></p>
	<h3>Members Area</h3>
	<ul>
		<li><a href="/homeimprovement/cc/user/request_attendant.php">Request Attendant </a></li>
		<li><a href="/homeimprovement/cc/user/tool_status.php">Tool Status</a></li>
		<li><a href="/homeimprovement/cc/user/member_list.php">Member List</a></li>
	</ul>
	<h3>Attendant Area</h3>
	<ul>
		<? 
		if ($room_status=='Open'){
			echo "<li><a href='/homeimprovement/cc/admin/tool_room_status.php?toggle=1'>Close Tool Room</a></li>";
		}else{
			echo "<li><a href='/homeimprovement/cc/admin/tool_room_status.php?toggle=1'>Open Tool Room</a></li>";
		}
		?>
	</ul>
	<h3>Admin Area</h3>
	<ul>
		<li><a href="/homeimprovement/cc/admin/update_banner.php">Add/Update Site Banner</a></li>
		<li><a href="/homeimprovement/cc/admin/add_tool.php">Add New Tool</a></li>
		<li><a href="/homeimprovement/cc/admin/add_member.php">Add New Member</a></li>
		<li><a href="/homeimprovement/cc/admin/tool_history.php">Show Tool History</a></li>
		<li><a href="/homeimprovement/cc/admin/custom_query.php">Custom Query</a></li>
	</ul>		
</body>
</html>
