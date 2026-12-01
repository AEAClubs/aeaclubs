<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Add Member</title>
</head>


<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>
<h1>Add Member</h1>
<hr /><br />
<form action="update_member.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="0" /> <!--Set to 1 for update, 0 for insert-->
  </p>
  <table width="750" border="0" cellpadding="0">
	<tr>
      <th class="form" width="110" scope="row"><b><div align="left">First Name:</div></b></td>
      <td><input name="ud_first_name" size="50"></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Last Name:</div></b></td>
      <td><input name="ud_last_name" size="50"></td>
    </tr>
	<!--
	<tr>
      <th class="form" scope="row"><b><div align="left">Wii Code:</div></b></td>
      <td><input name="ud_wiicode" size="50"></td>
    </tr>
	-->
	<tr>
      <th class="form" scope="row"><b><div align="left">Email:</div></b></td>
      <td><input name="ud_email" size="50"></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Phone:</div></b></td>
      <td><input name="ud_phone" size="50"></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Status:</div></b></td>
      <td><select name="ud_status">
	  	<option value="Paid">Paid</option>
		<option value="Unpaid">Unpaid</option>
	  </select></td>
    </tr>
  </table>
  <p>
    <input name="Submit" type="Submit" value="Add New">
    <input type="reset" value="Cancel">
  </p>
</form>
<p>
<h4>Instructions:</h4>
<ul>
	<li>First Name - First name of user, format with first letter capitalized and the rest lowercase </li>
	<li>Last Name - Last name of user, format with first letter capitalized and the rest lowercase </li>
	<!--
	<li>Wii Code - Used for networking wii console over tde internet
	-->
	<li>Email - Email address of user</li>
    <li>Phone - Phone number of user, format with areacode and number (xxx-xxx-xxxx)</li>
    <li>Status - Membership paid status, either &quot;Paid&quot; or &quot;Unpaid&quot; </li>
</ul>
<h4>Comments:</h4>
<ul>
	<li>this will create a new user in the database</li>
    <li>If you want to edit the contents of an existing user, use the edit user form instead </li>
</ul>
</p>
</body>
</html>
