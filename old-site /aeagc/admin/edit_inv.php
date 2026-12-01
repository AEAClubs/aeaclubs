<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Edit Item</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>

<h1>Edit Item </h1>
<?php
// Get game number
$inv_num=$_GET['inv_num'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * from inventory WHERE inv_num='$inv_num'";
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
$inv_status = $row["status"];
$inv_name = $row["inv_name"];
$out_by_id = $row["out_by_id"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$inv_desc = $row["inv_desc"];
$notes = $row["notes"];

// Get paid members list
$query = "SELECT dispname, uid FROM members WHERE status='Paid'";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Define page to return to
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<hr /><br />
<form enctype="multipart/form-data" action="update_inv.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_inv_num" value="<?php echo "$inv_num";?>" />
	<input type="hidden" name="ud_ret_page" value="<?php echo "$ret_page";?>" />
	<input type="hidden" name="ud_inv_name" value="<?php echo "$inv_name";?>" />
  </p>
  <table width="714" border="0" cellpadding="0">
	<tr>
      <th class="form" width="165" scope="row"><div align="left">Item Number:</div></th>
      <td ><?php echo "$inv_num";?> </td>
    </tr>
    <tr>
      <th class="form" scope="row"><div align="left">Item Name:</div></th>
      <td ><?php echo "$inv_name";?></td>
    </tr>
    <tr>
      <th class="form" scope="row"><div align="left">Status: </div></th>
      <td><select name="ud_status" >
	  	<option value="Available" <?php if ($inv_status=='Available'){echo 'selected';} ?> >Available</option>
		<option value="Checked Out" <?php if ($inv_status=='Checked Out'){echo 'selected';} ?> >Checked Out</option>
		<option value="NA" <?php if ($inv_status=='NA'){echo 'selected';} ?> >NA</option>
	  </select> 
      *Set to NA for game no longer available</td>
    </tr>
    <tr>
      <th class="form" scope="row"><div align="left">Checked Out By: </div></th>
      <td><select name="ud_out_by">
		  <option value=""></option>
		  <?php
			while($row = mysql_fetch_array($result)){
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
      <th class="form" scope="row"><div align="left">Check Out Date: </div></th>
      <td><input type="text" name="ud_out_date" value="<?php echo "$out_date";?>" /> (yyyy-mm-dd)</td>
    </tr>
    <tr>
      <th class="form" align="left" valign="top" scope="row"><div align="left">Tool Description:</div></th>
      <td><textarea name="ud_inv_desc" cols="80" size="1000" rows="10"><?php echo "$inv_desc";?></textarea></td>
    </tr>
    <tr>
      <th class="form" align="left" valign="top" scope="row"><div align="left">Notes:</div></th>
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
	<li>Item Status - Indicates if the item is checked out, available for checkout, or no longer available (ie. lost or damaged)</li>
	<li>Checked Out By - The person who currently has the item checked out (blank if not checked out)</li>
	<li>Check Out Date - This is the date that the item was checked out (blank if not checked out)   </li>
	<li>Item Description - This will be the description of the item in the database
	  <ul>
	    <li>This will be shown in the games table and on the individual game page</li>
      </ul>
	</li>
    <li>Notes - Use this section for notes about the game, does not display anywhere else on website </li>
    <li>Upload Image File - Upload an image to show with the game detials </li>
</ul>
</p>
</body>
</html>
