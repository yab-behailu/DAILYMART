<?php
    require_once("../includes/db_connection.php"); 
    require_once("../includes/functions.php"); 
?>
<?php

$id = $_GET["order_id"];
$status = $_GET["new_status"];
$customer_id = $_GET["customer_id"];
$total_price = $_GET["total_price"];
$shop_id = $_GET["shop_id"];

// AssignLocation
$result = assign_order_to_shop($id, $shop_id);

if ($result) {
    // $location = "updateOrderStatus.php?order_id=" . $id . "&new_status=0&customer_id=" . $customer_id . "&total_price=" . $total_price;
    $location = "orderDetail.php?id=" . urldecode($id) . "&customer_id=" . urldecode($customer_id) . "&total_price=" . urldecode($total_price) . "&order_type=1";
    redirect_to($location);
}
?>