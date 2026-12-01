<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Add Item</title>
</head>


<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>
<h1>Add Game </h1>
<hr /><br />
<form action="update_inv.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="0" /> <!--Set to 1 for update, 0 for insert-->
  </p>
  <table width="750" border="0" cellpadding="0">
	<tr>
      <th class="form" width="165" scope="row"><div align="left">Item Name: </div></th>
      <td><input name="ud_inv_name" size="50"></td>
    </tr>
    <tr>
      <th class="form" align="left" valign="top" scope="row"><div align="left">Item Description:</div></th>
      <td><textarea name="ud_inv_desc" cols="80" rows="10"></textarea></td>
    </tr>
    <tr>
      <th class="form" align="left" valign="top" scope="row"><div align="left">Notes:</div></th>
      <td><textarea name="ud_notes" cols="80" size="1000" rows="8"><?php echo "$notes";?></textarea></td>
    </tr>
  </table>
<!--  <p>
  	<input type="hidden" name="MAX_FILE_SIZE" value="100000" />
	Upload Image File: 
	<input name="ud_image_file" type="file" size="80" />
  </p>
-->  
  <p>
    <input name="Submit" type="Submit" value="Add New">
    <input type="reset" value="Cancel">
  </p>
</form>
<p>
<h4>Instructions:</h4>
<ul>
	<li>Item Name - This will be the name of the item in the database </li>
	<li>Item Description - This will be the description of the item in the database
	  <ul>
	    <li>This will be shown in the item table and on the individual item inventory page</li>
      </ul>
	</li>
</ul>
<h4>Comments:</h4>
<ul>
	<li>The new item will automatically take on the next available number in the database</li>
    <li>An image can be added with the edit item page </li>
</ul>
</p>
</body>
</html>
