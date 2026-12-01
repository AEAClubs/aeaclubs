<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Information Submitted!</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>


<?php

$user = $_POST['Name'];
$email = $_POST['Email'];
$comments = ucwords($_POST['Comments']);
$address = $_POST['Address'];
$phone = $_POST['Phone'];
$memtype = $_POST['memship'];
$memtype2 = $_POST['memtype'];
$payt= $_POST['paytype'];


$chkref = array($user,$email,$comments,$address,$phone,$memtype,$memtype2,$payt);

for ($i=0;$i<=7;$i++) {
	
		if ($chkref[$i] <> "") {
		$chk= "FULL";
		
		}
		
	}
	
if ($chk <> "FULL") {
echo ("<a href='http://www.aeaclubs.org/labview/'> Go back to the Main Page</a><br><br>");
exit;
}


echo("<title>Thank you for your submission!</title>");

$tdate = getdate();
$tmonth = $tdate['mon'];

switch ($tmonth) {
	case "1":
	$itnu = 5;
	$amt =10.00;
	break;
	case "2":
	$itnu = 6;
	$amt =10.00;
	break;
	case "3":
	$itnu = 7;
	$amt =10.00;
	break;
	case "4":
	$itnu = 8;
	$amt =9.00;
	break;
	case "5":
	$itnu = 9;
	$amt =8.00;
	break;
	case "6":
	$itnu = 10;
	$amt =7.00;
	break;
	case "7":
	$itnu = 1;
	$amt =6.00;
	break;
	case "8":
	$itnu = 1;
	$amt =5.00;
	break;
	case "9":
	$itnu = 1;
	$amt =14.00;
	break;
	case "10":
	$itnu = 2;
	$amt =13.00;
	break;
	case "11":
	$itnu = 3;
	$amt =12.00;
	break;
	case "12":
	$itnu = 4;
	$amt =11.00;
	break;
	
	}

if (($payt<> "Paypal") and ($payt<>"check") and ($payt<>"cash")) {
echo ("There has been an error! Please go back to the previous page and re-enter your information!");
exit;
} 


if ($payt == "Paypal") {

echo ("

<br>
<br>
<u>Submitted information:</u><br>
Name: $user ($email) <br>
Mailstop/Address: $address<br>
Phone: $phone <br>
Membership Type: $memtype ($memtype2) </font></em>
<br><br>
To pay, click add to cart! <br><br>
<form target='paypal' action='https://www.paypal.com/cgi-bin/webscr' method='post'>
<input type='image' src='https://www.paypal.com/en_US/i/btn/x-click-but22.gif' border='0' name='submit' alt='Make payments with PayPal - it's fast, free and secure!'>
<img alt='' border='0' src='https://www.paypal.com/en_US/i/scr/pixel.gif' width='1' height='1'>
<input type='hidden' name='add' value='1'>
<input type='hidden' name='cmd' value='_cart'>
<input type='hidden' name='business' value='aerolvug@gmail.com'>
<input type='hidden' name='item_name' value='AEA LVUG Membership'>
<input type='hidden' name='item_number' value='".$itnu."'>
<input type='hidden' name='amount' value='".$amt."'>
<input type='hidden' name='no_shipping' value='2'>
<input type='hidden' name='no_note' value='1'>
<input type='hidden' name='currency_code' value='USD'>
<input type='hidden' name='lc' value='US'>
<input type='hidden' name='bn' value='PP-ShopCartBF'>
</form>

");  

  } elseif (($payt == "cash") or ($payt="check")) {

echo ("Thank you for completing the ALVUG Membership Form! Please be sure to <u><b>print this page</b></u> and send it with your payment to:<br><br>
<b>
Trishana Prater<br>
Mailstop: M2-266
</b>
<br>
<br>
<u>Submitted information:</u><br>
Name: $user ($email) <br>
Mailstop/Address: $address<br>
Phone: $phone <br>
Membership Type: $memtype ($memtype2) </font></em>

<br><br><br>
<a href='http://www.aeaclubs.org/labview/'> Go back to the Main Page</a>
<br><br>");



} 








$recipient = 'aerolvug@gmail.com';
//$recipient = 'karlyl@gmail.com';
$subject = 'Submitted AEA LabVIEW User Group Feedback Form';
$msg = "submitter: ".$user." \n e-mail: ".$email."\n address: $address\n phone: $phone\n Comments: $comments\n Membership: $memtype\n Membership Type: $memtype2\n";
$header = 'From: ' . $user . '<' . $email . '>\n';
mail($recipient, $subject, $msg, $header);



?>


</body>
</html>
