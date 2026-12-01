<html>
<head>
   <title>AEA Macintosh User Group - Membership Form</title>
</head>

<body> 

<p><strong><font size="4" face="Verdana, Arial, Helvetica, sans-serif">AEA Macintosh User Group - Membership Form</font></strong></p>

<?php
$user = $_POST["Name"];
$email = $_POST["Email"];
$address = $_POST["Address"];
$phone = $_POST["Phone"];
$comments_meet = ucwords($_POST["Comments_Meeting"]);
$comments_lib = ucwords($_POST["Comments_Library"]);
$checkbox1 = $_POST["checkbox1"];
$checkbox2 = $_POST["checkbox2"];
$checkbox_aero_e= $_POST["checkbox_aero_e"];
$checkbox_aero_r= $_POST["checkbox_aero_r"];
$checkbox_smc= $_POST["checkbox_smc"];
$checkbox_assoc_1= $_POST["checkbox_assoc_1"];
$checkbox_assoc_2= $_POST["checkbox_assoc_2"];
$verify_data= $_POST["verify_data"];
?>



<!-- SEND DATA -->

<p style="margin-top: 0;">
  <?php
  
 //verify that user put in correct verification number 

if ($verify_data == 19) {
  
  
$recipient = "amug.membership@gmail.com";
$subject = "Submitted AEA Mac User Group Membership Form - Aero";
$msg = "submitter: $user\n e-mail: $email\n address: $address\n phone: $phone\n Comments_Meetings: $comments_meet\n Comments_Library: $comments_lib\n Membership: $checkbox_aero_e $checkbox_aero_r $checkbox_smc $checkbox_assoc_1 $checkbox_assoc_2 \nMembership Type: $checkbox1 $checkbox2\n";
$header = "From: " . $user . "<" . $email . ">\n";
mail($recipient, $subject, $msg, $header);

//Print the information to the screen so the user knows what was sent
echo ("<font face = 'Arial, Helvetica'>
<u><em>You have submit the following:</u><br> <br>
Name: $user ($email) <br>
Mailstop/Address: $address<br>
Phone: $phone <br>
Membership Type: $itnm ($rtype) </font></em>");

} else {

echo ("Sorry, there was an error in the form! Please check your Membership submission and try again!");
}



if ($checkbox1 <> "") {
$rtype = 'New Membership';
} elseif ($checkbox2 <> "") {
$rtype = 'Renewal Membership';
} else {
echo ("problem, no membership type identified...");
}

$tdate = getdate();
//print_r ($tdate);
$tmonth = $tdate["mon"];
//echo ("<br>This is the current month: ".$tmonth." <br>");
$type_a = array($checkbox_aero_e, $checkbox_aero_r,$checkbox_smc,$checkbox_assoc_1,$checkbox_assoc_2);
	
	for ($i=0;$i<=4;$i++) {
	
		if ($type_a[$i] <> "") {
		$itnm = $type_a[$i];
		$chk = $i;
		}
		
		}
		
		//determine if aero employee or not
		switch ($chk) {
		case "0":
		$whc = 1;
		break;
		case "1" :
		$whc = 1;
		break;
		case "2":
		$whc = 2;
		break;
		case "3":
		$whc = 2;
		break;
		case "4":
		$whc = 2;
		break;
		}

if ($whc == 1) {
switch ($tmonth) {
	case "1":
	$itnu = 1;
	$amt =10.00;
	break;
	case "2":
	$itnu = 1;
	$amt =10.00;
	break;
	case 3:
	$itnu = "1";
	$amt =10.00;
	break;
	case "4":
	$itnu = 2;
	$amt =9.00;
	break;
	case "5":
	$itnu = 3;
	$amt =8.00;
	break;
	case "6":
	$itnu = 4;
	$amt =7.00;
	break;
	case "7":
	$itnu = 5;
	$amt =6.00;
	break;
	case "8":
	$itnu = 6;
	$amt =5.00;
	break;
	case "9":
	$itnu = 7;
	$amt =14.00;
	break;
	case "10":
	$itnu = 8;
	$amt =13.00;
	break;
	case "11":
	$itnu = 9;
	$amt =12.00;
	break;
	case "12":
	$itnu = 10;
	$amt =11.00;
	break;
	}
	
	} elseif ($whc ==2) {
	
	switch ($tmonth) {
	case "1":
	$itnu = 11;
	$amt =13.00;
	break;
	case "2":
	$itnu = 11;
	$amt =13.00;
	break;
	case "3":
	$itnu = 11;
	$amt =13.00;
	break;
	case "4":
	$itnu = 12;
	$amt =12.00;
	break;
	case "5":
	$itnu = 13;
	$amt =11.00;
	break;
	case "6":
	$itnu = 14;
	$amt =10.00;
	break;
	case "7":
	$itnu = 15;
	$amt =9.00;
	break;
	case "8":
	$itnu = 16;
	$amt =8.00;
	break;
	case "9":
	$itnu = 17;
	$amt =17.00;
	break;
	case "10":
	$itnu = 18;
	$amt =16.00;
	break;
	case "11":
	$itnu = 19;
	$amt =15.00;
	break;
	case "12":
	$itnu = 20;
	$amt =16.00;
	break;
	
	}
	
	} else {
	
	echo ("Bad variables! Contact Webmaster.");
	}
	
	//echo ("these are the variables:<br> $itnm<br>$itnu<br>$amt");





?>


</p>
<p><em><font face="Verdana, Arial, Helvetica, sans-serif">Thank 
  you for completing the AMUG Membership Form.<br>
  To pay, click add to cart.
  </font></em></p>
 
<p>
<form target="paypal" action="https://www.paypal.com/cgi-bin/webscr" method="post">
<input type="image" src="https://www.paypal.com//en_US/i/btn/x-click-but22.gif" border="0" name="submit" alt="Make payments with PayPal - it's fast, free and secure!">
<input type="hidden" name="add" value="1">
<input type="hidden" name="cmd" value="_cart">
<input type="hidden" name="business" value="amug.membership@gmail.com">
<input type="hidden" name="item_name" value="<?php echo ($itnm); ?>">
<input type="hidden" name="item_number" value="<?php echo ($itnu); ?>">
<input type="hidden" name="amount" value="<?php echo ($amt); ?>">
<input type="hidden" name="no_note" value="1">
<input type="hidden" name="currency_code" value="USD">
<input type="hidden" name="lc" value="US">
<input type="hidden" name="bn" value="PP-ShopCartBF">
</form>
</p>
<font face="Verdana, Arial, Helvetica, sans-serif"><a href="http://www.aeaclubs.org/amug">Cancel and return to AMUG website</a>
  </font>
<p>

</p>
</body>
</html>
