<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Edit item</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>

<h1>Edit item</h1>
<?php
// Get item number
$item_num=$_GET['item_num'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * FROM books WHERE item_num='$item_num'";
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
$item_status = $row["status"];
$item_name = $row["item_name"];
$out_by_id = $row["out_by_id"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$item_desc = $row["item_desc"];
$notes = $row["notes"];

// Get paid members list
$query = "SELECT dispname, uid FROM members WHERE status='Paid'";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Define page to return to
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<hr /><br />
<form enctype="multipart/form-data" action="update_book.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_item_num" value="<?php echo "$item_num";?>" />
	<input type="hidden" name="ud_ret_page" value="<?php echo "$ret_page";?>" />
	<input type="hidden" name="ud_item_name" value="<?php echo "$item_name";?>" />
  </p>
  <table width="714" border="0" cellpadding="0">
	<tr>
      <th width="165" scope="row"><div align="left">Book Number:</div></th>
      <td ><?php echo "$item_num";?> </td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Book Name:</div></th>
      <td ><?php echo "$item_name";?></td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Status: </div></th>
      <td><select name="ud_status" >
	  	<option value="Available" <?php if ($item_status=='Available'){echo 'selected';} ?> >Available</option>
		<option value="Checked Out" <?php if ($item_status=='Checked Out'){echo 'selected';} ?> >Checked Out</option>
		<option value="NA" <?php if ($item_status=='NA'){echo 'selected';} ?> >NA</option>
	  </select> *Set to NA for items no longer available</td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Checked Out By: </div></th>
      <td><select name="ud_out_by">
		  <option value=""></option>
		  <?php
			while($row = mysqli_fetch_array($result)){
				if ($out_by_id==$row[1]){
					echo "<option value='$row[0]' selected >$row[0]</option>";
				}else{
					echo "<option value='$row[0]'>$row[0]</option>";
				}
			}		
		  ?></select>
	  </td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Check Out Date: </div></th>
      <td><input type="text" name="ud_out_date" value="<?php echo "$out_date";?>" /> (yyyy-mm-dd)</td>
    </tr>
    <tr>
      <th align="left" valign="top" scope="row"><div align="left">Item Description:</div></th>
      <td><textarea name="ud_item_desc" cols="80" size="1000" rows="10"><?php echo "$item_desc";?></textarea></td>
    </tr>
    <tr>
      <th align="left" valign="top" scope="row"><div align="left">Notes:</div></th>
      <td><textarea name="ud_notes" cols="80" size="1000" rows="8"><?php echo "$notes";?></textarea></td>
    </tr>
  </table>
  <p>
  	<input type="hidden" name="MAX_FILE_SIZE" value="100000" />
	Upload Image File: 
	<input name="ud_image_file" type="file" size="80" />
  </p>
  <p>
    <input name="Submit" type="Submit" value="Update">
    <input type="reset" value="Cancel">
  </p>
  </p>
</form>
<p>
<h4>Instructions:</h4>
<ul>
	<li>Item Number - This is the unique identifier of this item (If you change this it will move the data to this number, overwriting what is currently there) </li>
	<li>Item Name - This will be the name of the item in the database </li>
	<li>Item Status - Indicates if the item is checked out, available for checkout, or no longer available (ie. lost or stolen)</li>
	<li>Checked Out By - The person who currently has the item checked out (blank if not checked out)</li>
	<li>Check Out Date - This is the date that the item was checked out (blank if not checked out)   </li>
	<li>Item Description - This will be the description of the item in the database
	  <ul>
	    <li>This will be shown in the items table and on the individual item page</li>
      </ul>
	</li>
    <li>Notes - Use this section for notes about the item, does not display anywhere else on website </li>
    <li>Upload Image File - Upload an image to show with the item detials </li>
</ul>
</p>
</body>
</html>
