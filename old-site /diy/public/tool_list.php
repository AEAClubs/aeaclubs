<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/hic/hic.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>Tool List</title>
</head>
<?php
ini_set("include_path", ".  :../:./include:../include:../../");
include("menu.php");
?>
<body>
<!-- Used for tool tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/diy/javascript/tooltip.js"></script>


<?php

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

?>


<h1>Tool List</h1>

<br />
<h2>Home Tools</h1>
<table border=1 cellpadding=5>
<tr>
    <th width="50" bgcolor='#FFFF66'>Tool Number</th>
    <th width="50" bgcolor='#FFFF66'>Image</th>
    <th bgcolor='#FFFF66'>Tool Name</th>
    <th bgcolor='#FFFF66'>Tool Description</th>
</tr>

<?php
$query = "SELECT tool_num, tool_name, tool_desc  FROM `hic-tools` WHERE status <> 'NA' ORDER BY tool_num";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
echo "\t<tr>\n";

        // Tool Number
        $tool_num = $line["tool_num"];
        echo "\t\t<td align='Center'><a>$tool_num</a></td>\n";
        
        // Find image number in format images/gif/001_sm.gif, show tool image
        $tool_id = str_repeat('0',3-strlen($tool_num)).$tool_num;
        $img_name = $tool_id."_sm.gif";
        echo "\t\t<td align='Center'><img width='50' height='50' src='/diy/hic/images/gif/$img_name' alt='No Image Available' /></td>\n";
        
        // Tool Name
        $col_value = $line["tool_name"];
        echo "\t\t<td align='Center'><a href='/diy/public/tool_page_hic.php?tool_num=$tool_num' onMouseover=\"showtip('Tool Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
        
        // Tool Desc
        $col_value = $line["tool_desc"];
        echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";
?>

<h2>Car Tools</h1>
<table border=1 cellpadding=5>
<tr>
    <th width="50" bgcolor='#FFFF66'>Tool Number</th>
    <th width="50" bgcolor='#FFFF66'>Image</th>
    <th bgcolor='#FFFF66'>Tool Name</th>
    <th bgcolor='#FFFF66'>Tool Description</th>
</tr>

<?php

$query = "SELECT tool_num, tool_name, tool_desc  FROM `cc-tools` WHERE status <> 'NA' ORDER BY tool_num";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
echo "\t<tr>\n";

        // Tool Number
        $tool_num = $line["tool_num"];
        echo "\t\t<td align='Center'><a>$tool_num</a></td>\n";
        
        // Find image number in format images/gif/001_sm.gif, show tool image
        $tool_id = str_repeat('0',3-strlen($tool_num)).$tool_num;
        $img_name = $tool_id."_sm.gif";
        echo "\t\t<td align='Center'><img width='50' height='50' src='/diy/cc/images/gif/$img_name' alt='No Image Available' /></td>\n";
        
        // Tool Name
        $col_value = $line["tool_name"];
        echo "\t\t<td align='Center'><a href='/diy/public/tool_page_cc.php?tool_num=$tool_num' onMouseover=\"showtip('Tool Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
        
        // Tool Desc
        $col_value = $line["tool_desc"];
        echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";
?>

<h2>Books</h1>
<table border=1 cellpadding=5>
<tr>
    <th width="50" bgcolor='#FFFF66'>Book Number</th>
    <th width="50" bgcolor='#FFFF66'>Image</th>
    <th bgcolor='#FFFF66'>Book Name</th>
    <th bgcolor='#FFFF66'>Book Description</th>
</tr>


<?php

$query = "SELECT item_num, item_name, item_desc  FROM books";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

while ($line = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
echo "\t<tr>\n";
        // Item Number
        $item_num = $line["item_num"];
        echo "\t\t<td align='Center'><a>$item_num</a></td>\n";
        
        // Find image number in format images/gif/001_sm.gif, show tool image
        $item_id = str_repeat('0',3-strlen($item_num)).$item_num;
        $img_name = $item_id."_sm.gif";
        echo "\t\t<td align='Center'><img width='50' height='50' src='/diy/books/book_images/gif/$img_name' alt='No Image Available' /></td>\n";

        // Book Name
        $col_value = $line["item_name"];
        echo "\t\t<td align='Center'><a href='/diy/public/book_page.php?item_num=$item_num' onMouseover=\"showtip('Item Info','','60')\" onMouseout=\"hidetip()\">$col_value</a></td>\n";
        
        // Item Desc
        $col_value = $line["item_desc"];
        echo "\t\t<td align='left'>$col_value</td>\n";
   echo "\t</tr>\n";
}
echo "</table>\n";
?>

</body>
</html>

