<?php
	// Connect to database
	$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc_db', 'g4ming*science') or die('Could not connect: ' . mysql_error());
	mysql_select_db('aeagc_db') or die('Could not select database');
	
	// Query for games
	$query = "SELECT inv_name, inv_num, out_by, out_by_id, out_date from inventory";
	$result = mysql_query($query) or die('Query failed: ' . mysql_error());

	// Define the receiver of the email
	$to = 'jeffrey.a.lang@aero.org, daniel.a.nigg@aero.org';
	// Define the subject of the email
	$subject = 'Wii Game Overdue';
	// Create a boundary string. It must be unique so we use the MD5 algorithm to generate a random hash
	$random_hash = md5(date('r', time()));
	// Define the headers we want passed. Note that they are separated with \r\n
	$headers = "From: wii@aeaclubs.org";
	// Add boundary string and mime type specification
	$headers .= "\r\nContent-Type: multipart/alternative; boundary=\"PHP-alt-".$random_hash."\"";
	// Define the body of the message.
	ob_start(); //Turn on output buffering
?>
--PHP-alt-<?php echo $random_hash; ?> 
Content-Type: text/html; charset="iso-8859-1"
Content-Transfer-Encoding: 7bit

<head>
	<style type="text/css">
		th {background-color:#2DB6E0;color:#FFFFFF; padding:4px}
		td {padding:4px}
		table {border:thin}
	</style>
</head>
<body>
	<h3>The following games are overdue, someone is on the wait list and it has been checked out for more than 7 days.</h3>
	
	<table>
		<tr>
			<th>Days Out</th>
			<th>Out By</th>
			<th>Game</th>
		</tr>
<?php
	// Check for overdue games
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		
  		// Checked Out On
		$out_date = $line["out_date"];
		$out_by_id = $line['out_by_id'];
		
		if ($out_by_id != 0){ 
			$m = substr($out_date,-5,2);
			$d = substr($out_date,-2);
			$y = substr($out_date,-10,4);
			$delta_date = round((mktime(0,0,0,date('m'),date('d'),date('y')) - mktime(0,0,0,$m,$d,$y))/86400,0);
			if ($delta_date>7){
				$out_by=$line['out_by'];
				$inv_name=$line['inv_name'];
				$inv_num=$line['inv_num'];
				
				// Game is overdue, check to see if someone is on the wait list
				$query2 = "SELECT * FROM waitlist WHERE GameID = '$inv_num'";
				$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
				$num_res = mysql_numrows($result2);
				
				if ($num_res != 0) {
					echo "<tr>\n";
					echo "<td align='center'>$delta_date</td>\n";
					echo "\t<td>$out_by</td>\n";
					echo "\t<td>$inv_name</td>\n";
					echo "</tr>\n";
				}
			}
		}
	}	
?>
	</table>
</body>
</html>
--PHP-alt-<?php echo $random_hash; ?>--
<?php
	// Copy current buffer contents into $message variable and delete current output buffer
	$message = ob_get_clean();
	// Send the email
	$mail_sent = @mail( $to, $subject, $message, $headers );
	// If the message is sent successfully print "Mail sent". Otherwise print "Mail failed" 
	echo $mail_sent ? "Email sent" : "Email failed";
	
	// Free resultset
	mysql_free_result($result);
	// Closing connection
	mysql_close($dbconn);
?>
