<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/hic/hic.css" TYPE="text/css">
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
mysql_select_db('clubtool_hic_db') or die('Could not select database');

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
	<script type="text/javascript" src="/homeimprovement/hic/tooltip.js"></script>
	
	<h1>AEA Home Improvement Club</h1>
	<h4>The tool collection is stored in the D8 parking lot at the north end where the moving trucks are parked. </h4>
	<h4>It is open on Tuesdays and Thursdays from 11:30 to 12:15 BY APPOINTMENT. Appointments must be requested by 4pm the day prior. </h4>
	<? if ($banner != ""){echo "<h2><font color='red'>$banner</font></h2>";} ?>
	<h3>Members Area</h3>
	<ul>
		<li><a href="/homeimprovement/hic/user/phpBB3/">Bulletin Board</a></li>
		<li><a href="/homeimprovement/hic/user/request_attendant.php">Request Attendant </a></li>
		<li><a href="/homeimprovement/hic/user/tool_status.php">Tool Status</a></li>
		<li><a href="/homeimprovement/hic/user/book_status.php">Library</a></li>
		<li><a href="/homeimprovement/hic/user/member_list.php">Member List</a></li>
</ul>
	<h3>Admin Area</h3>
	<ul>
		<li><a href="/homeimprovement/hic/admin/update_banner.php">Add/Update Site Banner</a></li>
		<li><a href="/homeimprovement/hic/admin/add_tool.php">Add New Tool</a></li>
		<li><a href="/homeimprovement/hic/admin/add_book.php">Add New Book</a></li>
		<li><a href="/homeimprovement/hic/admin/add_member.php">Add New Member</a></li>
		<li><a href="/homeimprovement/hic/admin/tool_history.php">Show Tool History</a></li>
		<li><a href="/homeimprovement/hic/admin/book_history.php">Show Book History</a></li>
		<li><a href="/homeimprovement/hic/admin/custom_query.php">Custom Query</a></li>
	</ul>		
</body>
</html>
