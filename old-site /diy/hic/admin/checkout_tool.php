<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type"
      content="text/html; charset=iso-8859-1" />
<title>Checkout Tool</title>
</head>

<?php
/* ---------- INPUT ---------- */
if (!isset($_GET['tool_num'])) {
    die("ERROR: No tool number provided");
}
$tool_num = (int)$_GET['tool_num'];

/* ---------- DB CONNECTION ---------- */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$dbconn = new mysqli(
    'aeaclubs.ipowermysql.com',
    'clubtool_php',
    'php',
    'diy_club_db'
);
$dbconn->set_charset("utf8mb4");

/* ---------- GET TOOL ---------- */
$stmt = $dbconn->prepare(
    "SELECT tool_num, tool_name, out_by, out_date, tool_desc
     FROM `hic-tools`
     WHERE tool_num = ?"
);
$stmt->bind_param("i", $tool_num);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Error: Tool not found or not unique");
}

$row = $result->fetch_assoc();

$tool_num  = $row['tool_num'];
$tool_name = $row['tool_name'];
$out_by    = $row['out_by'];
$out_date  = $row['out_date'];
$tool_desc = $row['tool_desc'];

$stmt->close();

/* ---------- GET PAID MEMBERS ---------- */
$stmt = $dbconn->prepare(
    "SELECT dispname
     FROM members
     WHERE status = 'Paid'
     ORDER BY dispname"
);
$stmt->execute();
$members = $stmt->get_result();

/* ---------- OTHER ---------- */
$today    = date("Y-m-d");
$ret_page = $_SERVER['HTTP_REFERER'] ?? '';
$host = $_SERVER['HTTP_HOST'];
?>

<body>

<?php
// Include Menu
ini_set("include_path", ".:../:./include:../include:../../");
include("menu.php");
?>

<h1>Tool Checkout</h1>
<hr /><br />

<form action="update_tool.php" method="post">
    <input type="hidden" name="ud_ret_page" value="<?php echo htmlspecialchars($ret_page); ?>" />
    <input type="hidden" name="ud_is_update" value="2" />
    <input type="hidden" name="ud_tool_num" value="<?php echo $tool_num; ?>" />
    <input type="hidden" name="ud_tool_name" value="<?php echo htmlspecialchars($tool_name); ?>" />
    <input type="hidden" name="ud_tool_desc" value="<?php echo htmlspecialchars($tool_desc); ?>" />
    <input type="hidden" name="ud_status" value="Checked Out" />

<table width="750" border="0" cellpadding="0">
<tr>
    <th width="150" scope="row"><div align="left">Tool Number:</div></th>
    <td><?php echo $tool_num; ?></td>
</tr>

<tr>
    <th scope="row"><div align="left">Tool Name:</div></th>
    <td><?php echo htmlspecialchars($tool_name); ?></td>
</tr>

<tr>
    <th scope="row"><div align="left">Checked Out By:</div></th>
    <td>
        <select name="ud_out_by" required>
            <?php while ($m = $members->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($m['dispname']); ?>">
                    <?php echo htmlspecialchars($m['dispname']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </td>
</tr>

<tr>
    <th scope="row"><div align="left">Checkout Date:</div></th>
    <td>
        <input name="ud_out_date"
               type="text"
               value="<?php echo $today; ?>" />
        yyyy-mm-dd
    </td>
</tr>
</table>

<p>
    <input name="Submit" type="submit" value="Submit" />
</p>
</form>

<?php
$stmt->close();
$dbconn->close();
?>

<?php

if ($ret_page && parse_url($ret_page, PHP_URL_HOST) === $host) {
    header("Location: $ret_page");
} else {
    header("Location: /");
}
?>

</body>
</html>