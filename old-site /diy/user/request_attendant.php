<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Request Attendant</title>
<!--<SCRIPT LANGUAGE="JavaScript" SRC="http://www.mattkruse.com/javascript/calendarpopup/combined-compact/CalendarPopup.js"></SCRIPT>-->
<SCRIPT LANGUAGE="JavaScript" SRC="/diy/javascript/CalendarPopup.js"></SCRIPT>
<SCRIPT LANGUAGE="JavaScript">
	var now = new Date();
	var cal = new CalendarPopup();
	cal.addDisabledDates(null,formatDate(now,"yyyy-MM-dd"));
	cal.setDisabledWeekDays(0,1,3,5,6);
	
	function validateForm()
	{
	var x=document.forms["atd"]["ud_name"].value;
	if (x==null || x=="")
	  {
	  alert("Name must be filled out");
	  return false;
	  }
	var x=document.forms["atd"]["ud_email"].value;
	var atpos=x.indexOf("@");
	var dotpos=x.lastIndexOf(".");
	if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
	  {
	  alert("Not a valid e-mail address");
	  return false;
	  }
	var x=document.forms["atd"]["ud_date"].value;
	if (x==null || x=="")
	  {
	  alert("Date must be filled out");
	  return false;
	  }
	}
</SCRIPT>
</head>

<body>
<?php // Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
// Connecting, selecting database
	$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or 	die('Could not connect: ' . mysqli_error());
// Get paid members list
$query = "SELECT dispname FROM members WHERE status='Paid' ORDER BY dispname";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

?>
<h1>Request Tool Room Attendant (Beta)</h1>
<hr /><br />
<form name="atd" action="email.php" onsubmit="return validateForm()" method="post">
  <table border="0" cellpadding="0">
	<tr>
      <td width="110" scope="row"><b><div align="left">Name:</div></b></td>
      <td><select name="ud_out_by" required><option disabled selected value> -- select a member -- </option><?php
	  	while($row = mysqli_fetch_array($result)){
			echo "<option value='$row[0]'>$row[0]</option>";
		}		
	  ?></select></td>
    </tr>
	<tr>
      <td width="110" scope="row"><b><div align="left">Email:</div></b></td>
      <td colspan="2"><input type="text" name="ud_email" required size="50"></td>
    </tr>
	<tr>
      <td scope="row"><b><div align="left">Date:</div></b></td>
      <td width="151" ><input readonly="readonly" type="text" name="ud_date" value="" size="25"></td>
	  <td width="360" align="left"><a href="#" onClick="cal.select(document.forms['atd'].ud_date,'anchor1','MM/dd/yyyy'); return false;" name="anchor1" ID="anchor1">Select Date</a> (Must be before 4:00pm the previous day)</td>
    </tr>
	<tr>
      <td width="110" scope="row"><b><div align="left">Notes:</div></b></td>
      <td colspan="2"><textarea name="ud_notes" rows="3" cols="39"></textarea></td>
    </tr>    
 </table>
  <p>
    <input name="Submit" type="Submit" value="Send Request">
    <input type="reset" value="Cancel">
  </p>
</form>
<p>
<h4>Instructions:</h4>
	<ul>
		<li>Please fill out the form above and choose a date that you would like to meet a toolroom attendant.  The attendant will be at the room from 11:30 - 12:15 to meet you.
		<li>Make sure that you make the request before 4:00 the day before  you are requesting so that the attendant has time to see the request and meet you.
	</ul>
</p>

</body>
</html>
