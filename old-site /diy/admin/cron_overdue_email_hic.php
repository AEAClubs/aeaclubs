<!-- The code on this page will query the database for tools that have been out for more than 7 days, if any are found the
wait list is then queried to see if some one is waiting for the tool.  If someone is waiting for the tool then it is considered
overdue.  If no one is waiting for the tool, it is not considered overdue until it has been out for more than 30 days.  The overdue
tools are added to a list and an email is sent to everyone on the list.-->

<?php
	// Connecting, selecting database
	$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
	// Query for tools
	$query = "SELECT tool_name, tool_num, out_by, out_by_id, out_date FROM `hic-tools` ORDER BY out_by";
	
	// Performing SQL query
	$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
	$to = "Marco.Bacaloni@aero.org, Leon.Gurevich@aero.org, Scott.D.Szogas@aero.org";
	$subject = "DIY - Home Tools Overdue Notice";


// It is mandatory to set the content-type when sending HTML email
	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers. From is required, rest other headers are optional
	$headers .= 'From: diy@aeaclubs.org' . "\r\n";

	ob_start(); //Turn on output buffering
	$day_o_week=date('D');

	$max_number_of_days = 50;

?>
<?php echo $random_hash; ?> 

<head>
	<style type="text/css">
		h1 {color:#FF0000;}
		th {background-color:#FFFF99;color:#000000; padding-left:10px; padding-right:10px; padding-top:2px; padding-bottom:2px}
		td {padding-left:10px; padding-right:10px; padding-top:2px; padding-bottom:2px}
		table {border:thin}
	</style>
</head>
<body>
	<h1>If you received this e-mail you have one or more "Home tool" that is overdue.</h1>
	<p>Note: tools are considered overdue if they have been checked out for more than <?php echo $max_number_of_days; ?>  days.</p>
	<h3>Please arrange for its return so that club members have an opportunity to check it out!</h3>
	
	<table>
		<tr>
			<th>Days Out</th>
			<th>Out By</th>
			<th>Tool</th>
		</tr>
<?php
	$send_email=0;
	// Check for overdue tools
	while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
  		// Checked Out On
		$out_date = $line["out_date"];
		$out_by_id = $line['out_by_id'];

		if ($out_by_id != 0){ 
			$m = substr($out_date,-5,2);
			$d = substr($out_date,-2);
			$y = substr($out_date,-10,4);
			$delta_date = round((mktime(0,0,0,date('m'),date('d'),date('y')) - mktime(0,0,0,$m,$d,$y))/86400,0);
			if ($delta_date>=$max_number_of_days){
				$send_email=1;  # The email should not be sent if there are no tools overdue
				
				$out_by=$line['out_by'];
				$tool_name=$line['tool_name'];
				$tool_num=$line['tool_num'];
				
				// Get email for out by person
				$query3 = "SELECT email FROM members WHERE uid = '$out_by_id'";
				$result3 = mysqli_query($dbconn, $query3) or die('Query failed: ' . mysqli_error());
				// Get results from query
				$row = mysqli_fetch_assoc($result3);
				$out_by_email = $row["email"];
				// Build email, not adding duplicate
				$pos = strpos($to, $out_by_email);			    
				if ($pos === false) {
					$to=$to.","."$out_by_email";
				}
				echo "<tr>\n";
				echo "<td align='center'>$delta_date</td>\n";
				echo "\t<td>$out_by</td>\n";
				echo "\t<td>$tool_name</td>\n";
				echo "</tr>\n";
			}
		}
	}	
?>
	</table>
</body>
</html>
<?php echo $random_hash; ?>
<?php
	if ($send_email==1){  # Dont send the email if there are no overdue tools
		// Check what day it is, if it is Fri, Sat, Sun then don't send email
		if ($day_o_week=='Fri' or $day_o_week=='Sat' or $day_o_week=='Sun'){
			echo "Mail not sent, today is $day_o_week.";
		}else{
			// Copy current buffer contents into $message variable and delete current output buffer
			$message = ob_get_clean();
			// Send the email
			$mail_sent = @mail( $to, $subject, $message, $headers );
			// If the message is sent successfully print "Mail sent". Otherwise print "Mail failed" 
			//echo $mail_sent ? "Email sent" : "Email failed";
		}
	}
	// Free resultset
	mysqli_free_result($result);
	// Closing connection
	mysqli_close($dbconn);
?>
