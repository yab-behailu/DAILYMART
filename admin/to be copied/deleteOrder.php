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
<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php");
confirm_admin_logged_in()
?>
<?php
$order = find_my_order_by_order_id($_GET["order_id"]); 
$id = $order["order_id"]; 
$order_id = $_GET["order_id"];

if($order != null) {
    $query = "DELETE FROM [dbo].[order] WHERE order_id = '{$order_id}'";
    $result = sqlsrv_query($connection, $query);
} 

if ($result) {
    // Success

    // $_SESSION["art_message"] = "Order deleted.";
    $_SESSION["art_message"] = $order_id . ' deleted';

    redirect_to("newOrders.php");
} else {
    // Failure
    $_SESSION["art_error"] = "Order deletion failed.";
    redirect_to("newOrders.php");
}

?>

</body>
</html>
