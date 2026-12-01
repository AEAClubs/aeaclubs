<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Edit Member</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:./wii_dev");
	include("menu.php");
?>

<h1>Edit Member</h1>
<?php
// Get game number
$uid=$_GET['uid'];

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * FROM members WHERE uid='$uid'";
//echo "$query<br>";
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

$name = $row["name"];
$dispname = $row["dispname"];
$wii_code = $row["wii_code"];
$email = $row["email"];
$phone = $row["phone"];
$status = $row["status"];
?>

<hr /><br />
<form action="update_member.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_uid" value="<?php echo "$uid";?>"/>
  </p>
  <table widtd="714" border="0" cellpadding="0">
	<tr>
      <th class="form" width="105" scope="row"><b><div align="left">Name:</div></b></td>
      <td widtd="592" ><input name="ud_name" type="text" value="<?php echo "$name";?>" size="50" /></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Display Name:</div></b></td>
      <td ><input name="ud_dispname" type="text" value="<?php echo "$dispname";?>" size="50" /></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Wii Code:</div></b></td>
      <td ><input name="ud_wiicode" type="text" value="<?php echo "$wii_code";?>" size="50" /></td>
    </tr>
    <tr>
      <th class="form" scope="row"><b><div align="left">Email:</div></b></td>
      <td ><input name="ud_email" type="text" value="<?php echo "$email";?>" size="50" /></td>
    </tr>
	<tr>
      <th class="form" scope="row"><b><div align="left">Phone:</div></b></td>
      <td ><input name="ud_phone" type="text" value="<?php echo "$phone";?>" size="50" /></td>
    </tr>

    <tr>
      <th class="form" scope="row"><b><div align="left">Status:</div></b></td>
      <td><select name="ud_status" >
	  	<option value="Paid">Paid</option>
		<option value="Unpaid">Unpaid</option>
	  </select></td>
    </tr>
	<tr>
      <th class="form" align="left" valign="top" scope="row"><b><div align="left">Notes:</div></b></td>
      <td><textarea name="ud_notes" cols="80" size="1000" rows="8"><?php echo "$notes";?></textarea></td>
    </tr>

  </table>
  <p>
    <input name="Submit" type="Submit" value="Update">
    <input type="reset" value="Cancel">
  </p>
  </p>
</form>
<p>
<h4>Instructions:</h4>
<ul>
  <li>Name - Member name witd last name first, a space seperation, and first name, botd witd first letter capitalized (Last First) </li>
  <li>Email - Email address of user</li>
  <li>Phone - Phone number of user, format witd areacode and number (xxx-xxx-xxxx)</li>
  <li>Status - Membership paid status, eitder &quot;Paid&quot; or &quot;Unpaid&quot;
    </p>
</li>
</ul>
</body>
</html>
