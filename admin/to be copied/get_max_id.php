<?php
require_once("../includes/db_connection.php");
require_once("../includes/session.php");
require_once("../includes/functions.php");
$get_order_id = find_max_order_id();
$order = find_my_group_order_by_order_id($get_order_id["order_id"]);
$user_ = find_admin_by_admin_username($_SESSION["username"]);
$show = $user_['shop_location'] == trim($order['location']) || ($user_['shop_location'] == "all");
$arr = array('id' => $get_order_id["order_id"], 'show' => $show);
echo json_encode($arr);

?>