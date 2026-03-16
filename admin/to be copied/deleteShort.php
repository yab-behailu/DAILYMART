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

$from = $_GET["from"];
$redirect_url = 'cart.php';

$item = find_all_cart_by_customer_and_status($_GET["id"], 1);
if($from == 'short'){
    $item = find_all_cart_by_customer_and_status($_GET["id"], 0);
    $redirect_url = 'shorterOrders.php';
}

if (!$item) {
    // admin ID was missing or invalid or 
    // admin couldn't be found in database
    redirect_to($redirect_url);
}

$error_count = 0;
while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
    $id = $row["id"];
    
    $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
    $result = sqlsrv_query($connection, $query);
    
    if (!$result) {
        // Failure
        $error_count++;
    }
}
if($error_count > 0) {
    $_SESSION["art_error"] = "Deletion failed.";
} else {
    $_SESSION["art_message"] = "Item deleted.";
}
redirect_to($redirect_url);
?>
</body>
</html>
