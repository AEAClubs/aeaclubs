
<?php
	$uid=$_GET['uid'];
	$item_num=$_GET['item_num'];
	$ret_page=$_GET['ret_page'];
	
	$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'discgolf_php', 'php') or die('Could not connect: ' . mysql_error());
	mysql_select_db('discgolf_db') or die('Could not select database');

	// item Name
	// Get item name from ID9	
	$query2 = "SELECT item_name FROM inventory WHERE item_num = '$item_num'";
	$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
	// Get results from query
	$row2 = mysql_fetch_assoc($result2);
	$item_name = $row2["item_name"];
	
	// Requestor Name
	// Get user ID for display name
	$query2 = "SELECT dispname, email FROM members WHERE uid = '$uid'";
	$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
	// Get results from query
	$row2 = mysql_fetch_assoc($result2);
	$mem_disp_name = $row2["dispname"];
	$mem_email = $row2['email'];

	$fd = popen("/usr/sbin/sendmail -t","w") or die("Couldn't Open Sendmail");
	fputs($fd, "To: $mem_email, jeffrey.a.lang@aero.org \n");
	fputs($fd, "From: Wii Website \n");
	fputs($fd, "Subject: Wait List\n");
	fputs($fd, "X-Mailer: PHP3 \n\n");
	fputs($fd, "$item_name has been returned.  You ($mem_disp_name) are next on the wait list for this item.  Please reply to all on this email and arrange for a pickup or let us know if we should pass it on to the next person.\n\n\nRequestor: $mem_disp_name ($mem_email)\nitem: $item_name");
	pclose($fd); 
	
	echo "Email sent...";
	
	if ($ret_page==''){$ret_page = '/disc/user/wl_status.php';}
	
	echo "<head>
		<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ret_page'>
	</head>"
	
?>