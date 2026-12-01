<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<LINK REL=stylesheet HREF="/homeimprovement/hic/hic.css" TYPE="text/css">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<META HTTP-EQUIV="PRAGMA" CONTENT="NO-CACHE">
	<META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
	<title>Book Status</title>
</head>

<body>
<?php 
	// Include Menu
	ini_set("include_path", ".:../:./include:../include:../../");
	include("menu.php");
?>
<h1>Book Status</h1>

<!-- Used for tool tips -->
<div id="dhtmltooltip"></div>
<script type="text/javascript" src="/diy/javascript/tooltip.js"></script>

<?php
	// Performing SQL query
	$query = "SELECT item_num, status, item_name, out_by_id, out_by, out_date, item_desc  FROM books WHERE status <> 'NA' ORDER BY item_num";
	include("book_query.php");
?>

<h1>eBooks (Restricted to DIY members - DO NOT DISTRIBUTE)</h3>
<ul>
    <li><a href="/diy/books/eBooks/CalChanges_Ebook.pdf">California Code Changes 3rd Edition</a></li>
    <li><a href="/diy/books/eBooks/CCBuilding3eBook.pdf">Code Check Building 3rd Edition</a></li>
    <li><a href="/diy/books/eBooks/CCElectrical6_eBook.pdf">Code Check Electrical 6th Edition</a></li>
    <li><a href="/diy/books/eBooks/CCMechanical4_eBook.pdf">Code Check Mechanical 4th Edition</a></li>
    <li><a href="/diy/books/eBooks/CCPlumbing4eBook.pdf">Code Check Plumbing 4th Edition</a></li>
</ul>
</body>
</html>