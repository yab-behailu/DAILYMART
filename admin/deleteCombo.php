<!doctype html>
<html class="fixed">

<head>
</head>
<body>
<?php
/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/functions.php");
confirm_admin_logged_in()
?>
<?php

$redirect_url = 'combos.php';

$combo_id = $_GET["id"];
$combo = find_combo_header_by_id($_GET["id"]);

if (!$combo) {
    // admin ID was missing or invalid or 
    // admin couldn't be found in database
    redirect_to($redirect_url);
}
$combo_items = find_combo_by_header($_GET["id"]);

$query_h = "DELETE FROM [dbo].[combo_header] WHERE [id] = '{$combo_id}'";

$result = sqlsrv_query($connection, $query_h);
$query_log = "";
if ($result) {
    $error_count = 0;
    while ($row = sqlsrv_fetch_array($combo_items, SQLSRV_FETCH_ASSOC)) {
        $id = $row["id"];
        
        $query = "DELETE FROM [dbo].[combo_line] WHERE [id] = '{$id}'";
        $result_l = sqlsrv_query($connection, $query);
        
        if (!$result_l) {
            // Failure
            $query_log .= $query;
            $error_count++;
        }
    }
} else {
    $query_log .= $query_h;
    $error_count++;
}

if($error_count > 0) {
    $_SESSION["art_error"] = "Deletion failed." . $query_log;
} else {
    $_SESSION["art_message"] = "Combo deleted.";
}
redirect_to($redirect_url);
?>
</body>
</html>
