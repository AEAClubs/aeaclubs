<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
<title>Custom Query</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>

<?php
	$query = $_POST['query'] ?? '';
	$query = stripslashes($query);
	?>

<h1>Custom Query</h1>

<form method="post">
	<table width="780">
		<tr><td colspan="3">Used to perform custom queries on the database (tables: members, tools, toolroom).  For usage see the following link: <a href="http://www.w3schools.com/sql/default.asp">http://www.w3schools.com/sql/default.asp</a>.  <font color="red">WARNING - This is very powerful and can not be undone, use with caution.</font>
		
		</td></tr>
		<tr>
			<th align="left" width="50"><label for="query">Query:</label></th>
			<td width="650">
				<input name="query" type="text" value="<?php echo htmlspecialchars($query, ENT_QUOTES); ?>" size="105"/>
			<td>
			<td><input type="submit" value="Execute" /></td>
		<tr>
	</table>
</form>
<hr />
<?php // Only perform the query if there is a query string
if ($query==''){
}else{
	//echo "Query: $query";
	
	// Connecting, selecting database
	$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
	//mysql_select_db('diy_club_db') or die('Could not select database');
	
	// Performing SQL query
	$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
	echo "$result";
	
	// Build table
	echo "<table border='1' cellpadding='10'>\n";
	echo "\t<tr>\n";
	
	// Get field information
	$i=0;
	while($i < mysqli_num_fields($result)){
		$meta = mysqli_fetch_field($result,$i);
		echo "\t\t<th bgcolor='#FFFF66'>$meta->name</th>\n";
		$i++;
	}
	echo "\t</tr>\n";
	while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
		echo "\t<tr>\n";
		foreach ($line as $col_value){
			echo "\t\t<td>$col_value</td>\n";
		}
		echo "\t</tr>\n";
	}
	echo "</table>";
}
?>
</body>
</html>
