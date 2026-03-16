<?php
    require_once("../includes/db_connection.php"); 
    require_once("../includes/session.php");
    require_once("../includes/functions.php"); 
?>
<?php
$id = $_GET["order_id"];
$status_code = $_GET["new_status"]; 
$customer_id = $_GET["customer_id"];
$total_price = $_GET["total_price"]; 
if(isset($_GET['remark'])){
    $remark = $_GET["remark"]; 
} else {
    $remark = ''; 
}

$status = find_single_status_by_code($status_code);
$old_status_id = $status['id'] - 1;
$changed_by_user = find_admin_by_admin_username($_SESSION["username"]);
$changed_by = $changed_by_user['id'];

$result = update_order_status($status_code, $id);


if ($result) {
    $type = ($status_code != 0) ? 1 : 0;
    
    update_status_log2($id, $old_status_id, $status['id'], $changed_by, $remark);
    $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
    
    redirect_to($location);
} else {
    $_SESSION['art_error'] = "Failed to update status.";
    $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
    
    redirect_to($location);
}
?>