<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Send Email</title>

<body>
<?php

$raw_name  = $_POST['ud_out_by'] ?? '';
$raw_email = $_POST['ud_email'] ?? '';
$date      = $_POST['ud_date'] ?? '';
$notes     = $_POST['ud_notes'] ?? '';

$name  = str_replace(["\r","\n"], ' ', $raw_name);
$email = str_replace(["\r","\n"], '', $raw_email);

$to = "Marco.Bacaloni@aero.org, Scott.D.Szogas@aero.org, Jeffrey.A.Lang@aero.org";
$subject = "DIY Tool Attendant Request";

$message  = "$name ($email) is requesting a tool room attendant for $date.\r\n\r\n";
$message .= "Notes:\r\n$notes\r\n";

$headers  = "From: diy@aeaclubs.org\r\n";
//$headers .= "Reply-To: $email\r\n";
//$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

if (mail($to, $subject, $message, $headers)) {
    echo "Mail accepted by server.<br>";
} else {
    echo "Mail FAILED to send.<br>";
}

?>

</body>
<meta http-equiv="refresh" content="3;url=https://www.aeaclubs.org/diy/index.html "/>
</head>
