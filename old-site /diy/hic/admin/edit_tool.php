<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Edit Tool</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>

<h1>Edit Tool</h1>
<?php
// Get tool number
$tool_num=$_GET['tool_num'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * FROM `hic-tools` WHERE tool_num='$tool_num'";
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
$tool_status = $row["status"];
$tool_name = $row["tool_name"];
$out_by_id = $row["out_by_id"];
$out_by = $row["out_by"];
$out_date = $row["out_date"];
$tool_desc = $row["tool_desc"];
$notes = $row["notes"];

// Get paid members list
$query = "SELECT dispname, uid FROM members WHERE status='Paid'";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

// Define page to return to
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<hr /><br />
<form enctype="multipart/form-data" action="update_tool.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to: 2 for checkout_tool.php, 1 for edit_tool.php, 0 for add_tool.php-->
	<input type="hidden" name="ud_tool_num" value="<?php echo "$tool_num";?>" />
	<input type="hidden" name="ud_ret_page" value="<?php echo "$ret_page";?>" />
	<input type="hidden" name="ud_tool_name" value="<?php echo "$tool_name";?>" />
  </p>
  <table width="714" border="0" cellpadding="0">
	<tr>
      <th width="165" scope="row"><div align="left">Tool Number:</div></th>
      <td ><?php echo "$tool_num";?> </td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Tool Name:</div></th>
      <td ><?php echo "$tool_name";?></td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Status: </div></th>
      <td><select name="ud_status" >
	  	<option value="Available" <?php if ($tool_status=='Available'){echo 'selected';} ?> >Available</option>
		<option value="Checked Out" <?php if ($tool_status=='Checked Out'){echo 'selected';} ?> >Checked Out</option>
		<option value="NA" <?php if ($tool_status=='NA'){echo 'selected';} ?> >NA</option>
	  </select> *Set to NA for tools no longer available</td>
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
      <th align="left" valign="top" scope="row"><div align="left">Tool Description:</div></th>
      <td><textarea name="ud_tool_desc" cols="80" size="1000" rows="10"><?php echo "$tool_desc";?></textarea></td>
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
	<li>Tool Number - This is the unique identifier of this tool (If you change this it will move the data to this number, overwriting what is currently there) </li>
	<li>Tool Name - This will be the name of the tool in the database </li>
	<li>Tool Status - Indicates if the tool is checked out, available for checkout, or no longer available (ie. lost or stolen)</li>
	<li>Checked Out By - The person who currently has the tool checked out (blank if not checked out)</li>
	<li>Check Out Date - This is the date that the tool was checked out (blank if not checked out)   </li>
	<li>Tool Description - This will be the description of the tool in the database
	  <ul>
	    <li>This will be shown in the tools table and on the individual tool page</li>
      </ul>
	</li>
    <li>Notes - Use this section for notes about the tool, does not display anywhere else on website </li>
    <li>Upload Image File - Upload an image to show with the tool detials </li>
</ul>
</p>
</body>
</html>
