<?php 
	// See if update has been defined
	$ud_banner=$_POST['ud_banner'];
	$ud_clear=$_POST['ud_clear'];
	
	// Connecting, selecting database
	$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php') or die('Could not connect: ' . mysql_error());
	mysql_select_db('clubtool_hic_db') or die('Could not select database');

if ($ud_banner=="" && $ud_clear==""){
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:./hic");
	include("menu.php");

	?>
	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
	<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>Update Banner</title>
	</head>
	
	<body>
	<h1>Update Banner</h1>
	<?php
	
	// Get current banner	
	
	// Performing SQL query
	$query = "SELECT banner FROM toolroom";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	
	// Make sure result is unique
	$num = mysql_numrows($result);
	if ($num != 1){
		echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
		echo $query;
	}
	
	// Get results from query
	$banner = mysql_fetch_assoc($result);
	$ud_banner = $banner["banner"];
	?>
	
	<form  method="post">
		
	<table width="750" border="0" cellpadding="0">
	<tr>
		<td><input name="ud_clear" type="checkbox"  /></td>
		<th align="left">Clear Banner</th>
	</tr>
	<tr>
      <th width="120" scope="row"><div align="left">Message:</div></th>
      <td width="592" ><input name="ud_banner" type="text" value="<?php echo "$ud_banner";?>" size="125" /></td>
    </tr>
	</table>
		<p>
		<input name="Submit" type="Submit" value="Submit" />
		</p>
	</form>
<?php }else{
	if ($ud_clear=="on"){$ud_banner = "";}
	$query = "UPDATE toolroom SET banner='$ud_banner'";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());
	$url = "/homeimprovement/hic/index.php";  // Go back to index
	header("Location: $url");  // There can not be any text sent to the browser before this
}
	
// Free resultset
//mysql_free_result($result); 

// Closing connection
mysql_close($dbconn);
?>
</body>
</html>
