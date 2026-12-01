<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Add Home Tool</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>
<h1>Add Tool</h1>
<hr /><br />
<form action="update_tool.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="0" /> <!--Set to: 2 for checkout_tool.php, 1 for edit_tool.php, 0 for add_tool.php-->
  </p>
  <table width="750" border="0" cellpadding="0">
	<tr>
      <th width="165" scope="row"><div align="left">Tool Name: </div></th>
      <td><input name="ud_tool_name" size="50"></td>
    </tr>
    <tr>
      <th align="left" valign="top" scope="row"><div align="left">Tool Description:</div></th>
      <td><textarea name="ud_tool_desc" cols="80" rows="10"></textarea></td>
    </tr>
    <tr>
      <th align="left" valign="top" scope="row"><div align="left">Notes:</div></th>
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
	<li>Tool Name - This will be the name of the tool in the database </li>
	<li>Tool Description - This will be the description of the tool in the database
	  <ul>
	    <li>This will be shown in the tools table and on the individual tool page</li>
      </ul>
	</li>
</ul>
<h4>Comments:</h4>
<ul>
	<li>The new tool will automatically take on the next available number in the database</li>
    <li>An image can be added with the edit tool page </li>
</ul>
</p>
</body>
</html>
