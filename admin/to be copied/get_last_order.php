<?php 
require_once("../includes/db_connection.php");
require_once("../includes/session.php");
require_once("../includes/functions.php");
$id = $_POST['id'];
$order = find_my_group_order_by_order_id($id);
$user_ = find_admin_by_admin_username($_SESSION["username"]);
// $row = sqlsrv_fetch_array($order, SQLSRV_FETCH_ASSOC);

if($user_['shop_location'] == trim($order['location']) || ($user_['shop_location'] == "all")){

    if($order){
        echo "You have a new order from " . $order['name'] . " !";
    } else {
        // echo "sorry. there's nothing here.";
    }
} 


?>