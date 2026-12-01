<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<LINK REL=stylesheet HREF="/disc/site.css" TYPE="text/css">

<title>item History</title>
</head>

<body>
<!-- Used for item tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/disc/tooltip.js"></script>

<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
	
	// See if item is selected
	$ud_item_id=$_POST['ud_item_id'];
?>

<h1>item History</h1>

<?php
// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'discgolf_php', 'php') or die('Could not connect: ' . mysql_error());
mysql_select_db('discgolf_db') or die('Could not select database');

if ($ud_item_id==""){
	// Get list of inventory	
	
	// Performing SQL query
	$query = "SELECT item_num, item_name FROM inventory";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	?>
	
	<form  method="post">
		
	  <table width="750" border="0" cellpadding="0">
		<tr>
		  <th width="150" scope="row"><div align="left">Checked Out By: </div></th>
		  <td><select name="ud_item_id"><?php
			while($row = mysql_fetch_array($result)){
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
	$query = "SELECT item_name, history FROM inventory WHERE item_num=$ud_item_id";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	
	// Make sure result is unique
	$num = mysql_numrows($result);
	if ($num != 1){
		echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
		echo $query;
		}
	
	// Get results from query
	$data = mysql_fetch_assoc($result);
	
	$item_name = $data["item_name"];
	echo "<h3>$item_name</h3>";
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
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);
?>
</body>
</html>
