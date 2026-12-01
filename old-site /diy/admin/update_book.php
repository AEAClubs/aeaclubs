<?php
// Get page to return to
$ud_ret_page=$_POST['ud_ret_page'];

// Get data from form
$ud_is_update=$_POST['ud_is_update'];

$ud_item_num=$_POST['ud_item_num'];
$ud_item_name=$_POST['ud_item_name'];
$ud_item_desc=$_POST['ud_item_desc'];
$ud_notes=$_POST['ud_notes'];
$ud_status=$_POST['ud_status'];

$ud_out_by=$_POST['ud_out_by'];
$ud_out_date=$_POST['ud_out_date'];

// Connecting, selecting database
$dbconn = mysqli_connect('aeaclubs.ipowermysql.com', 'clubtool_php', 'php', 'diy_club_db') or die('Could not connect: ' . mysqli_error());
//mysql_select_db('diy_club_db') or die('Could not select database');

// Get user ID for display name
$query = "SELECT uid FROM members WHERE dispname = '$ud_out_by'";
echo "$query";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());
// Get results from query
$row = mysqli_fetch_assoc($result);
$ud_out_by_id = $row["uid"];

// Performing Insert/Update
echo "Update: $ud_is_update<br>";

// Clean up data being updated or inserted (ie "'")
//$new_ud_tool_desc = mysql_real_escape_string($ud_tool_desc);
//$new_ud_tool_name = mysql_real_escape_string($ud_tool_name);
//
//if ($new_ud_tool_desc != FALSE){
// 	$ud_tool_desc = $new_ud_tool_desc;
//}
//
//if ($new_ud_tool_name != FALSE){
// 	$ud_tool_name = $new_ud_tool_name;
//}
 

//$ud_tool_desc = str_replace('"','\"',$ud_tool_desc);
//$ud_tool_name = str_replace('"','\"',$ud_tool_name);
//
//$ud_tool_desc = str_replace("''","\''",$ud_tool_desc);
//$ud_tool_name = str_replace("''","\''",$ud_tool_name);

//$ud_tool_desc = str_replace("'","''",$ud_tool_desc);
//$ud_tool_name = str_replace("'","''",$ud_tool_name);

if ($ud_is_update == 1){
	// Use "Update" SQL query for existing record
	$query = "UPDATE books SET item_name='$ud_item_name', out_by_id = '$ud_out_by_id', out_by='$ud_out_by', out_date='$ud_out_date', item_desc='$ud_item_desc', notes='$ud_notes', status='$ud_status' WHERE item_num='$ud_item_num'";
	
} elseif ($ud_is_update == 0) {
	// Don't fill out_by and out_date when insterting record
	$ud_out_by = "";
	$ud_out_date = "";
	// Use "Insert" SQL query for new record
	$query = "INSERT INTO books ( status, item_name, out_by_id, out_by, out_date, item_desc, notes) VALUES ( 'Available', '$ud_item_name', '$ud_out_by_id', '$ud_out_by', '$ud_out_date', '$ud_item_desc', '$ud_notes')";
	// Take the user to the item status page
	$ud_ret_page = "/diy/user/book_status.php";
}
echo "$query";
echo "<hr>";
$result = mysqli_query($dbconn, $query) or die('Query failed: ' . mysqli_error());

echo "<p>Record Updated ...</p>";

// Free resultset
//mysql_free_result($result); 

// Closing connection
mysqli_close($dbconn);

// See if a file was defined
if ($ud_image_file <> ""){

	// Check file type
	if (substr(strrchr($_FILES['ud_image_file']['name'], "."), 1)=='jpg'){
	
		// Convert item number to 3 digits and set path to save to
		$image_path = "/home/users/web/b1927/sl.clubtool/public_html/dev/book_images/".str_repeat('0',3-strlen($ud_item_num)).$ud_item_num.".jpg";
		
		echo "Image file: $ud_image_file<br>";
		echo "Image path: $image_path<br>";
		echo $_FILES['ud_image_file']['name'];
		echo $_FILES['ud_image_file']['tmp_name'];
		
		// Uploading image file
		if (move_uploaded_file($_FILES['ud_image_file']['tmp_name'],$image_path)){
			echo "<p>Image uploaded...</p>";
		}else{
			echo "There was an error uploading the file, please try again <br>";
			$error = $_FILES['ud_image_file']['error'];
			echo "Error: $error <br>";
			$stop = 1;
		}
	}else{ // Wrong file type
		echo "<script>alert ('Image file must be of type \".jpg\", image not uploaded')</script>";
		$ud_ret_page = $_SERVER['HTTP_REFERER'];
		echo "<p>Image not uploaded...</p>";
		echo "<p><a href='$ud_ret_page'>Return to previous page...</a></p>";
//		echo "<head><META HTTP-EQUIV='REFRESH' CONTENT='5;URL=$ud_ret_page'></head>";
		$stop = 1;
		die();
	}
}
if ($ud_ret_page==""){
	$ud_ret_page = $_SERVER['HTTP_REFERER'];
}
echo "<p><a href='$ud_ret_page'>Return to previous page...</a></p>";
if ($stop<>1){
	echo "<head><META HTTP-EQUIV='REFRESH' CONTENT='0;URL=$ud_ret_page'></head>";
	}
?>
<!--<head>
	<META HTTP-EQUIV="REFRESH" CONTENT="2;URL=<?php //echo"$ud_ret_page"?>">
</head>-->