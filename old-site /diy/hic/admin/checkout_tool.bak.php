<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Checkout Tool</title>
</head>
<?php
// Get tool number from URL and return/checkout
$tool_num = $_GET['tool_num'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT *  FROM `hic-tools` WHERE tool_num='$tool_num'";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Make sure result is unique
$num = mysqli_num_rows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}
$i = $num;

// Get results from query
$row = mysqli_fetch_assoc($result);

$tool_num = $row["tool_num"];
$tool_name = $row["tool_name"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$tool_desc = $row["tool_desc"];

// Get paid members list
$query = "SELECT dispname FROM members WHERE status='Paid' ORDER BY dispname";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Get today's date
$today = date("Y-m-d");

// Get the page we came from, we will return to that one
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<body>
<?php // Include Menu
    ini_set("include_path", ".:../:./include:../include:../../");
    include("menu.php");
?>

<h1>Tool Checkout</h1>
<hr /><br />
<form action="update_tool.php" method="post">
	<input type="hidden" name="ud_ret_page" value="<?php echo"$ret_page" ?>" />
  	<input type="hidden" name="ud_is_update" value="2" /> <!--Set to: 2 for checkout_tool.php, 1 for edit_tool.php, 0 for add_tool.php-->
	<input type="hidden" name="ud_tool_num" value="<?php echo"$tool_num"?>" />
	<input type="hidden" name="ud_tool_name" value="<?php echo"$tool_name"?>" />
	<input type="hidden" name="ud_tool_desc" value="<?php echo"$tool_desc"?>" />
	<input type="hidden" name="ud_status" value="Checked Out"/>
	
  <table width="750" border="0" cellpadding="0">
     <tr>
      <th width="150" scope="row"><div align="left">Tool Number: </div></th>
      <td><?php echo "$tool_num"; ?></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Tool Name: </div></th>
      <td><?php echo "$tool_name"; ?></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Checked Out By: </div></th>
      <td><select name="ud_out_by"><?php
	  	while($row = mysqli_fetch_array($result)){
			echo "<option value='$row[0]'>$row[0]</option>";
		}		
	  ?></select></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Checkout Date: </div></th>
      <td><input name="ud_out_date" type="text" value="<?php echo "$today";?>" /> yyyy-mm-dd</td>
    </tr>
  </table>
	<p>
    <input name="Submit" type="Submit" value="Submit" />
	</p>
</form>

<?php
// Free resultset
//mysql_free_result($result); 

// Closing connection
mysqli_close($dbconn);
?>

</body>
</html>
