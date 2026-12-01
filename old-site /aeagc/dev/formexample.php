<?php
$Fname = $_POST["Fname"];
$Lname = $_POST["Lname"];
$Uname = $_POST["Uname"];
$WiiFriendCode = $_POST["WiiFriendCode"];
$about = $_POST["about"];
if (!isset($_POST['submit'])) { // if page is not submitted to itself echo the form
?>
<html>
<head>
<title>Member Info</title>
</head>
<body>
<form method="post" action="<?php $fh = fopen($myfile . ".php", "w");?>">
First Name:<input type="text" size="12" maxlength="12" name="Fname"><br />
Last Name:<input type="text" size="12" maxlength="36" name="Lname"><br />
User Name:<input type="text" size="12" maxlength="36" name="Uname"><br />
Wii Friend Code:<input type="text" size="12" maxlength="36" name="WiiFriendCode"><br />
About Me:<textarea rows="5" cols="20" name="about" wrap="physical"></textarea><br />
<?php $myfile = Uname;?>
<input type="submit" value="submit" name="submit">
</form>
header("Location: " . $myfile . ".php");
