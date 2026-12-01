<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Security Redirect</title>
<!--Redirect the viewers to the secure page-->
<!--<META HTTP-EQUIV='REFRESH' CONTENT='0;URL=https://clubtool.startlogic.com/hic/index.php'>-->
</head>


<body>

<?php

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysqli_select_db('diy_club_db') or die('Could not select database');


$query = "SET SESSION group_concat_max_len = 5000";
mysqli_query($dbconn, $query);

$query = "SELECT LOWER(GROUP_CONCAT(email SEPARATOR ';')) FROM `members` WHERE  status='Paid'";

$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
$rows = array();

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    printf($row[0]);  
}
?>

</body>
</html>

