<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Checkout Item</title>
</head>
<?php
// Get game number from URL and return/checkout
$inv_num = $_GET['inv_num'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT *  from inventory WHERE inv_num='$inv_num'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Make sure result is unique
$num = mysql_numrows($result);
if ($num != 1){
	echo "<b>Error, result not unique or no result found<br>Number of results: $num</b><br>";
	echo $query;
	}
$i = $num;

// Get results from query
$row = mysql_fetch_assoc($result);

$inv_num = $row["inv_num"];
$inv_name = $row["inv_name"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$inv_desc = $row["inv_desc"];

// Get paid members list
$query = "SELECT dispname FROM members WHERE status='Paid'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Get today's date
$today = date("Y-m-d");

// Get the page we came from, we will return to that one
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<body>
<h1>Game Checkout</h1>
<hr /><br />
<form action="update_inv.php" method="post">
	<input type="hidden" name="ud_ret_page" value="<?php echo"$ret_page" ?>" />
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_inv_num" value="<?php echo"$inv_num"?>" />
	<input type="hidden" name="ud_inv_name" value="<?php echo"$inv_name"?>" />
	<input type="hidden" name="ud_inv_desc" value="<?php echo"$inv_desc"?>" />
	<input type="hidden" name="ud_status" value="Checked Out"/>
	
  <table width="750" border="0" cellpadding="0">
     <tr>
      <th width="150" scope="row"><div align="left">Tool Number: </div></th>
      <td><?php echo "$inv_num"; ?></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Tool Name: </div></th>
      <td><?php echo "$inv_name"; ?></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Checked Out By: </div></th>
      <td><select name="ud_out_by"><?php
	  	while($row = mysql_fetch_array($result)){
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
mysql_free_result($result);

// Closing connection
mysql_close($dbconn);
?>

</body>
</html>
