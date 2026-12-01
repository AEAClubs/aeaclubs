<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Edit Member</title>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>

<h1>Edit Member</h1>
<?php
// Get tool number
$uid=$_GET['uid'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * FROM members WHERE uid='$uid'";
//echo "$query<br>";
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

$name = $row["name"];
$dispname = $row["dispname"];
$email = $row["email"];
$phone = $row["phone"];
$status = $row["status"];

?>


<hr /><br />
<form action="update_member.php" method="post">
  <p>
  	<input type="hidden" name="ud_is_update" value="1" /> <!--Set to 1 for update, 0 for insert-->
	<input type="hidden" name="ud_uid" value="<?php echo "$uid";?>"
  </p>
  <table width="714" border="0" cellpadding="0">
	<tr>
      <th width="115" scope="row"><div align="left">Name:</div></th>
      <td width="592" ><input name="ud_name" type="text" value="<?php echo "$name";?>" size="50" /></td>
    </tr>
	<tr>
      <th width="116" scope="row"><div align="left">Display Name:</div></th>
      <td ><input name="ud_dispname" type="text" value="<?php echo "$dispname";?>" size="50" /></td>
    </tr>
    <tr>
      <th scope="row"><div align="left">Email:</div></th>
      <td ><input name="ud_email" type="text" value="<?php echo "$email";?>" size="50" /></td>
    </tr>
	<tr>
      <th scope="row"><div align="left">Phone:</div></th>
      <td ><input name="ud_phone" type="text" value="<?php echo "$phone";?>" size="50" /></td>
    </tr>

    <tr>
      <th scope="row"><div align="left">Status: </div></th>
      <td><select name="ud_status" >
	  	<option value="Paid">Paid</option>
		<option value="Unpaid">Unpaid</option>
	  </select></td>
    </tr>
	<tr>
      <th align="left" valign="top" scope="row"><div align="left">Notes:</div></th>
      <td><textarea name="ud_notes" cols="80" size="1000" rows="8"><?php echo isset($row['notes']) ? htmlspecialchars($row['notes']) : ''; ?></textarea></td>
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
  <li>Name - Member name with last name first, a space seperation, and first name, both with first letter capitalized (Last First) </li>
  <li>Email - Email address of user</li>
  <li>Phone - Phone number of user, format with area code and number xxx-xxx-xxxx (do not use parenthesis)</li>
  <li>Status - Membership paid status, either &quot;Paid&quot; or &quot;Unpaid&quot;
    </p>
</li>
</ul>
</body>
</html>
