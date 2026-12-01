<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Checkout Book</title>
</head>
<?php
// Get item number from URL and return/checkout
$item_num = $_GET['item_num'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT *  FROM books WHERE item_num='$item_num'";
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

$item_num = $row["item_num"];
$item_name = $row["item_name"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$item_desc = $row["item_desc"];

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

<h1>Book Checkout</h1>
<hr /><br />
<form action="update_book.php" method="post">
	<input type="hidden" name="ud_ret_page" value="<?php echo"$ret_page" ?>" />
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_item_num" value="<?php echo"$item_num"?>" />
	<input type="hidden" name="ud_item_name" value="<?php echo"$item_name"?>" />
	<input type="hidden" name="ud_item_desc" value="<?php echo"$item_desc"?>" />
	<input type="hidden" name="ud_status" value="Checked Out"/>
	
  <table width="750" border="0" cellpadding="0">
     <tr>
      <th width="150" scope="row"><div align="left">Item Number: </div></th>
      <td><?php echo "$item_num"; ?></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Item Name: </div></th>
      <td><?php echo "$item_name"; ?></td>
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
