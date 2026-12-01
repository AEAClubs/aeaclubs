<?php
// update_tool.php

$ret_page = $_POST['ud_ret_page'] ?? '';
$host = $_SERVER['HTTP_HOST'];

// process your database update here

if ($ret_page && parse_url($ret_page, PHP_URL_HOST) === $host) {
    header("Location: $ret_page");
} else {
    header("Location: tools.php"); // fallback
}

/* ================== ERROR HANDLING ================== */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ================== DB CONNECTION ================== */
$dbconn = new mysqli(
    'aeaclubs.ipowermysql.com',
    'clubtool_php',
    'php',
    'diy_club_db'
);
$dbconn->set_charset('utf8mb4');

/* ================== INPUT VALIDATION ================== */
if (
    !isset(
        $_POST['ud_tool_num'],
        $_POST['ud_tool_name'],
        $_POST['ud_out_by'],
        $_POST['ud_out_date'],
        $_POST['ud_status'],
        $_POST['ud_is_update']
    )
) {
    die('ERROR: Missing required form fields');
}

$ud_tool_num  = (int) $_POST['ud_tool_num'];
$ud_tool_name = trim($_POST['ud_tool_name']);
$ud_out_by    = trim($_POST['ud_out_by']);
$ud_out_date  = trim($_POST['ud_out_date']);
$ud_status    = trim($_POST['ud_status']);
$ud_is_update = (int) $_POST['ud_is_update'];

/* ================== LOOK UP USER ID ================== */
$stmt = $dbconn->prepare(
    "SELECT uid
     FROM members
     WHERE dispname = ?"
);
$stmt->bind_param('s', $ud_out_by);
$stmt->execute();
$stmt->bind_result($ud_out_by_id);

if (!$stmt->fetch()) {
    $stmt->close();
    die("ERROR: Member '$ud_out_by' not found");
}
$stmt->close();

/* ================== CONFIRM TOOL EXISTS ================== */
$stmt = $dbconn->prepare(
    "SELECT tool_num
     FROM `hic-tools`
     WHERE tool_num = ?"
);
$stmt->bind_param('i', $ud_tool_num);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows !== 1) {
    $stmt->close();
    die("ERROR: Tool number $ud_tool_num not found");
}
$stmt->close();

/* ================== PROCESS UPDATE ================== */
if ($ud_is_update === 2) {   // CHECKOUT TOOL

    $stmt = $dbconn->prepare(
        "UPDATE `hic-tools`
         SET tool_name = ?,
             out_by_id = ?,
             out_by = ?,
             out_date = ?,
             status = ?
         WHERE tool_num = ?"
    );

    $stmt->bind_param(
        'sisssi',
        $ud_tool_name,
        $ud_out_by_id,
        $ud_out_by,
        $ud_out_date,
        $ud_status,
        $ud_tool_num
    );

    $stmt->execute();

    if ($stmt->affected_rows < 0) {
        $stmt->close();
        die('ERROR: Checkout update failed');
    }

    $stmt->close();

} elseif ($ud_is_update === 1) {   // EDIT TOOL

    $stmt = $dbconn->prepare(
        "UPDATE `hic-tools`
         SET tool_name = ?,
             out_by_id = ?,
             out_by = ?,
             out_date = ?,
             tool_desc = ?,
             notes = ?,
             status = ?
         WHERE tool_num = ?"
    );

    $stmt->bind_param(
        'sisssssi',
        $ud_tool_name,
        $ud_out_by_id,
        $ud_out_by,
        $ud_out_date,
        $ud_tool_desc,
        $ud_notes,
        $ud_status,
        $ud_tool_num
    );

    $stmt->execute();

    if ($stmt->affected_rows < 0) {
        $stmt->close();
        die('ERROR: Edit update failed');
    }

    $stmt->close();

} elseif ($ud_is_update === 0) {   // ADD NEW TOOL

    $ud_out_by   = "";
    $ud_out_date = "";
    $status      = "Available";

    $stmt = $dbconn->prepare(
        "INSERT INTO `hic-tools`
         (status, tool_name, out_by_id, out_by, out_date, tool_desc, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        'ssissss',
        $status,
        $ud_tool_name,
        $ud_out_by_id,
        $ud_out_by,
        $ud_out_date,
        $ud_tool_desc,
        $ud_notes
    );

    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        $stmt->close();
        die('ERROR: Insert failed');
    }

    $stmt->close();
}

/* ================== CLEAN EXIT ================== */
$dbconn->close();

echo "SUCCESS: Tool $ud_tool_num checked out to $ud_out_by";

?>


