
<?php
//	$uid=$_GET['uid'];
//	$inv_num=$_GET['inv_num'];
//	$ret_page=$_GET['ret_page'];
//	
//	$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc_db', 'g4ming*science') or die('Could not connect: ' . mysql_error());
//	mysql_select_db('aeagc_db') or die('Could not select database');
//
//	// Game Name
//	// Get game name from ID9	
//	$query2 = "SELECT inv_name from inventory WHERE inv_num = '$inv_num'";
//	$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
//	// Get results from query
//	$row2 = mysql_fetch_assoc($result2);
//	$inv_name = $row2["inv_name"];
//	
//	// Requestor Name
//	// Get user ID for display name
//	$query2 = "SELECT dispname, email FROM members WHERE uid = '$uid'";
//	$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
//	// Get results from query
//	$row2 = mysql_fetch_assoc($result2);
//	$mem_disp_name = $row2["dispname"];
//	$mem_email = $row2['email'];

	//define the body of the message.
	ob_start(); //Turn on output buffering
?>
Content-Type: text/html; charset="iso-8859-1"
Content-Transfer-Encoding: 7bit

<table>
	<tr>
		<th>Days Out</th>
		<th>Out By</th>
		<th>Game</th>
	</tr>
	<tr>
		<td>5</td>
		<td>Jeff</td>
		<td>Wii Game</td>
	</tr>
</table>
<?php
	//copy current buffer contents into $message variable and delete current output buffer
	$message = ob_get_clean();

	$fd = popen("/usr/sbin/sendmail -t","w") or die("Couldn't Open Sendmail");
	fputs($fd, "To: jeffrey.a.lang@aero.org, daniel.a.nigg@aero.org \n");
	fputs($fd, "From: Wii Website \n");
	fputs($fd, "Subject: Cron Email\n");
	fputs($fd, "X-Mailer: PHP3 \n\n");
	fputs($fd, "$message");
	pclose($fd); 
	
	echo "Email sent...";
	
//	if ($ret_page==''){$ret_page = '/aeagc/user/wl_status.php';}
//	
//	echo "<head>
//		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ret_page'>
//	</head>"
	
?>