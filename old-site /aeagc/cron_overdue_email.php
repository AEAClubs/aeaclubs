<!-- The code on this page will query the database for games that have been out for more than 7 days, if any are found the
wait list is then queried to see if some one is waiting for the game.  If someone is waiting for the game then it is considered
overdue.  If no one is waiting for the game, it is not considered overdue until it has been out for more than 30 days.  The overdue
games are added to a list and an email is sent to everyone on the list.-->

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
		th {background-color:#2DB6E0;color:#FFFFFF; padding-left:10px; padding-right:10px; padding-top:2px; padding-bottom:2px}
		td {padding-left:10px; padding-right:10px; padding-top:2px; padding-bottom:2px}
		table {border:thin}
	</style>
</head>
<body>
	<h3>The following item is overdue. Please arrange for its return so that club members on the waitlist have an opportunity to enjoy it!</h3>
	
	<table>
		<tr>
			<th>Days Out</th>
			<th>Out By</th>
			<th>Game</th>
		</tr>
<?php
	$send_email=0;
	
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
				$send_email=1;  # The email should not be sent if there are no games overdue
				
				$out_by=$line['out_by'];
				$inv_name=$line['inv_name'];
				$inv_num=$line['inv_num'];
				
				// Get email for out by person
				$query3 = "SELECT email FROM members WHERE uid = '$out_by_id'";
				$result3 = mysql_query($query3) or die('Query failed: ' . mysql_error());
				// Get results from query
				$row = mysql_fetch_assoc($result3);
				$out_by_email = $row["email"];
									
				// Game is overdue, check to see if someone is on the wait list
				$query2 = "SELECT * FROM waitlist WHERE GameID = '$inv_num'";
				$result2 = mysql_query($query2) or die('Query failed: ' . mysql_error());
				$num_res = mysql_numrows($result2);
				
				if ($num_res != 0) { # Someone is on the wait list and it has been out more than 7 days
					$to=$to.","."$out_by_email";
					echo "<tr>\n";
					echo "<td align='center'>$delta_date</td>\n";
					echo "\t<td>$out_by</td>\n";
					echo "\t<td>$inv_name</td>\n";
					echo "</tr>\n";
				}elseif($delta_date>30){ # The game is more than 30 days out, does not matter if anyone is on the wait list
					$to=$to.","."$out_by_email";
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
	<p>Note: Games are considered overdue if:
	<ul><li>they have been checked out for more than 7 days and someone is on the wait list</li>
	<li>they have been checked out for more than 30 days</li></ul></p>
</body>
</html>
--PHP-alt-<?php echo $random_hash; ?>--
<?php
	if ($send_email==1){  # Dont send the email if there are no overdue games
		// Check what day it is, if it is Fri, Sat, Sun then don't send email
		$day_o_week=date('D');
		if ($day_o_week=='Fri' or $day_o_week=='Sat' or $day_o_week=='Sun'){
			echo "Mail not sent, today is $day_o_week.";
		}else{
			// Copy current buffer contents into $message variable and delete current output buffer
			$message = ob_get_clean();
			// Send the email
			$mail_sent = @mail( $to, $subject, $message, $headers );
			// If the message is sent successfully print "Mail sent". Otherwise print "Mail failed" 
			echo $mail_sent ? "Email sent" : "Email failed";
		}
	}
	// Free resultset
	mysql_free_result($result);
	// Closing connection
	mysql_close($dbconn);
?>
