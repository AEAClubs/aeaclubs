<?php
// ------------------------
// CONFIG
// ------------------------
$db_host = 'aeaclubs.ipowermysql.com';
$db_user = 'clubtool_php';
$db_pass = 'php';
$db_name = 'diy_club_db';

// ------------------------
// CONNECT TO DATABASE
// ------------------------
$dbconn = mysqli_connect($db_host, $db_user, $db_pass, $db_name)
    or die('Could not connect: ' . mysqli_connect_error());
mysqli_set_charset($dbconn, 'utf8mb4');

// ------------------------
// FETCH POST DATA
// ------------------------
$ud_ret_page   = $_POST['ud_ret_page'] ?? '';
$ud_is_update  = isset($_POST['ud_is_update']) ? (int)$_POST['ud_is_update'] : 0;

$ud_tool_num   = $_POST['ud_tool_num'] ?? '';
$ud_tool_name  = trim($_POST['ud_tool_name'] ?? '');
$ud_tool_desc  = trim($_POST['ud_tool_desc'] ?? '');
$ud_notes      = trim($_POST['ud_notes'] ?? '');
$ud_status     = $_POST['ud_status'] ?? 'Available';

$ud_out_by     = trim($_POST['ud_out_by'] ?? '');
$ud_out_date   = trim($_POST['ud_out_date'] ?? '');

// ------------------------
// VALIDATION
// ------------------------
if ($ud_tool_name === '') {
    die('ERROR: Tool Name is required');
}

// ------------------------
// GET MEMBER UID (IF APPLICABLE)
// ------------------------
$ud_out_by_id = 0; // default for new tools
if (!empty($ud_out_by)) {
    $safe_name = mysqli_real_escape_string($dbconn, $ud_out_by);
    $result = mysqli_query($dbconn, "SELECT uid FROM members WHERE dispname='$safe_name'");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $ud_out_by_id = (int)$row['uid'];
    }
}

// ------------------------
// ESCAPE OTHER FIELDS
// ------------------------
$ud_tool_name = mysqli_real_escape_string($dbconn, $ud_tool_name);
$ud_tool_desc = mysqli_real_escape_string($dbconn, $ud_tool_desc);
$ud_notes     = mysqli_real_escape_string($dbconn, $ud_notes);
$ud_status    = mysqli_real_escape_string($dbconn, $ud_status);
$ud_out_by    = mysqli_real_escape_string($dbconn, $ud_out_by);
$ud_out_date  = mysqli_real_escape_string($dbconn, $ud_out_date);

// ------------------------
// BUILD QUERY
// ------------------------
if ($ud_is_update === 2) {
    // Checkout tool
    $query = "UPDATE `hic-tools`
              SET tool_name='$ud_tool_name',
                  out_by_id='$ud_out_by_id',
                  out_by='$ud_out_by',
                  out_date='$ud_out_date',
                  status='$ud_status'
              WHERE tool_num='$ud_tool_num'";
} elseif ($ud_is_update === 1) {
    // Edit tool
    $query = "UPDATE `hic-tools`
              SET tool_name='$ud_tool_name',
                  out_by_id='$ud_out_by_id',
                  out_by='$ud_out_by',
                  out_date='$ud_out_date',
                  tool_desc='$ud_tool_desc',
                  notes='$ud_notes',
                  status='$ud_status'
              WHERE tool_num='$ud_tool_num'";
} elseif ($ud_is_update === 0) {
    // Add new tool
    $ud_out_by   = '';
    $ud_out_date = '';
    $ud_out_by_id = 0;
    $ud_status   = 'Available';
    $query = "INSERT INTO `hic-tools`
              (status, tool_name, out_by_id, out_by, out_date, tool_desc, notes)
              VALUES
              ('$ud_status', '$ud_tool_name', '$ud_out_by_id', '$ud_out_by', '$ud_out_date', '$ud_tool_desc', '$ud_notes')";

    // If no return page, go to tool_status.php
    if (empty($ud_ret_page)) {
        $ud_ret_page = "/diy/hic/user/tool_status.php";
    }
}

// ------------------------
// EXECUTE QUERY
// ------------------------
$result = mysqli_query($dbconn, $query) 
    or die('Database query failed: ' . mysqli_error($dbconn));

// ------------------------
// HANDLE IMAGE UPLOAD (OPTIONAL)
// ------------------------
if (!empty($_FILES['ud_image_file']['name'])) {
    $ext = strtolower(pathinfo($_FILES['ud_image_file']['name'], PATHINFO_EXTENSION));
    if ($ext === 'jpg') {
        $image_path = "/home/users/web/b1927/sl.clubtool/public_html/dev/images/"
                      . str_pad($ud_tool_num, 3, '0', STR_PAD_LEFT) . ".jpg";

        if (move_uploaded_file($_FILES['ud_image_file']['tmp_name'], $image_path)) {
            echo "<p>Image uploaded...</p>";
        } else {
            echo "<p>Error uploading image.</p>";
        }
    } else {
        echo "<script>alert('Image must be a .jpg');</script>";
    }
}

// ------------------------
// CLEANUP & REDIRECT
// ------------------------
mysqli_close($dbconn);

if (empty($ud_ret_page)) {
    $ud_ret_page = $_SERVER['HTTP_REFERER'] ?? '/';
}

echo "<p>Record successfully updated.</p>";
echo "<p><a href='$ud_ret_page'>Return to previous page</a></p>";
echo "<meta http-equiv='refresh' content='0;url=$ud_ret_page'>";
exit;