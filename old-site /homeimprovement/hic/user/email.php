<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Send Email</title>
</head>

<body>
<?php

	$name = $_POST['ud_name'];
	$email = $_POST['ud_email'];
	$date = $_POST['ud_date'];
	$notes = $_POST['ud_notes'];
	
	
	echo "Sending email...<br>";

	$fd = popen("/usr/sbin/sendmail -t","w") or die("Couldn't Open Sendmail");
	fputs($fd, "To: Leon.Gurevich@aero.org, Marco.Bacaloni@aero.org, Scott.D.Szogas@aero.org, Jeffrey.A.Lang@aero.org, $email \n");
	fputs($fd, "From: hic@aeaclubs.org \n");
	fputs($fd, "Reply-To: $email \n");
	fputs($fd, "Subject: Tool Attendant Request \n");
	fputs($fd, "X-Mailer: PHP3 \n\n");
	fputs($fd, "$name ($email) is requesting a tool room attendant for $date. \n\n");
	fputs($fd, "Notes:\n$notes\n");
	pclose($fd); 
	
	echo "Request sent...<br><br>";
	echo '<a href="/homeimprovement/hic">Return to Home</a>';
	
//	echo "<head>
//		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=https://aeaclubs.ipower.com/homeimprovement/hic/'>
//	</head>"
	
?>
</body>