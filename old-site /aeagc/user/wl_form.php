<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/aeagc/aeagc.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Wait List Form</title>
</head>

<?php
// Include Menu
ini_set("include_path", ".:../:./include:../include:./wii_dev:/wii");
include("menu.php");

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Get game list
$query = "SELECT inv_num, inv_name FROM inventory";
$inventory = mysql_query($query) or die('Query failed: ' . mysql_error());

// Get paid members list
$query = "SELECT uid, dispname FROM members WHERE status='Paid'";
$members = mysql_query($query) or die('Query failed: ' . mysql_error());

// Get today's date
$today = date('Y-m-d H:m:s');

// Get the page we came from, we will return to that one
$ret_page = $_SERVER['HTTP_REFERER'];
?>

<body>
<h1>Wait List</h1>
<hr /><br />
<form action="wl_update.php" method="post">
	<input type="hidden" name="ud_is_update" value=1 />
	<input type="hidden" name="ud_ret_page" value="<?php echo"$ret_page" ?>" />
	<input type="hidden" name="ud_req_date" value="<?php echo "$today"; ?>" />
	
  <table width="750" border="0" cellpadding="0">
	<tr>
      <th class="form" scope="row"><div align="left">Game: </div></th>
      <td><select name="ud_req_game"><?php
	  	while($row = mysql_fetch_array($inventory)){
			echo "<option value='$row[0]'>$row[1]</option>";
		}		
	  ?></select></td>
    </tr>
	<tr>
      <th class="form" scope="row"><div align="left">Requested By: </div></th>
      <td><select name="ud_req_by"><?php
	  	while($row = mysql_fetch_array($members)){
			echo "<option value='$row[0]'>$row[1]</option>";
		}		
	  ?></select></td>
    </tr>
	<tr>
      <th class="form" width="150" scope="row"><div align="left">Submittion Date: </div></th>
      <td><?php echo "$today"; ?></td>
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
