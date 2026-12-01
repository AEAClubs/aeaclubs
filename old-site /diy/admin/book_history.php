<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<LINK REL=stylesheet HREF="/diy/CSS/diy.css" TYPE="text/css">

<title>Book History</title>
</head>

<body>
<!-- Used for tool tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/diy/javascript/tooltip.js"></script>

<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
	
	// See if tool is selected
	$ud_tool_id = isset($_POST['ud_tool_id']) ? $_POST['ud_tool_id'] : '';
?>

<h1>Book History</h1>

<?php
// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

if ($ud_tool_id==""){
	// Get list of tools	
	
	// Performing SQL query
	$query = "SELECT item_num, item_name FROM books";
	$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
	?>
	
	<form  method="post">
		
	  <table width="750" border="0" cellpadding="0">
		<tr>
		  <th width="150" scope="row"><div align="left">Checked Out By: </div></th>
		  <td><select name="ud_tool_id"><?php
			while($row = mysqli_fetch_array($result)){
				echo "<option value='$row[0]'>$row[0] - $row[1]</option>";
			}		
		  ?></select></td>
		</tr>
	  </table>
		<p>
		<input name="Submit" type="Submit" value="Submit" />
		</p>
	</form>
<?php }else{
	$query = "SELECT item_name, history FROM books WHERE item_num=$ud_tool_id";
	$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
	
	// Make sure result is unique
	$num = mysqli_num_rows($result);
	if ($num != 1){
		echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
		echo $query;
		}
	
	// Get results from query
	$data = mysqli_fetch_assoc($result);
	
	$tool_name = $data["item_name"];
	echo "<h3>$tool_name</h3>";
	?>
	
<table border=1 cellpadding=5>
<tr>
	<th bgcolor='#FFFF66'>Member</th>
	<th bgcolor='#FFFF66'>Date Out</th>
	<th bgcolor='#FFFF66'>Date In</th>
	<th bgcolor='#FFFF66'>Time Out (Days)</th>
</tr>
	<?php
	
	// Parse results and display in table form
	$rows = explode(";", $data["history"]);
	foreach($rows as $row){
		if ($row!=""){
			echo "<tr>\n";
			$col_value = explode(",",$row);
			echo "\t<td>$col_value[0]</td>\n";  // Member
			echo "\t<td>$col_value[1]</td>\n";  // Date Out
			echo "\t<td>$col_value[2]</td>\n";  // Date In
			// Get date difference
			$out_m = substr($col_value[2],-5,2);
			$out_d = substr($col_value[2],-2);
			$out_y = substr($col_value[2],-10,4);
			$in_m = substr($col_value[2],-5,2);
			$in_d = substr($col_value[2],-2);
			$in_y = substr($col_value[2],-10,4);
			$delta_date = round((mktime(0,0,0,$in_m,$in_d,$in_y) - mktime(0,0,0,$out_m,$out_d,$out_y))/86400,0);
			echo "\t<td align='center'>$delta_date</td>\n";  // Date In
			echo "</tr>\n";
		}
	}?>
</table>
<?php
}
	
// Free resultset
//mysql_free_result($result); 

// Closing connection
mysqli_close($dbconn);
?>
</body>
</html>
