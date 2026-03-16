<?php
    require_once("../includes/db_connection.php"); 
    require_once("../includes/session.php");
    require_once("../includes/functions.php"); 
    require_once("../curl_helper.php");
?>
<?php
$status_code = $_GET["new_status"]; 
$id = $_GET["order_id"];
$customer_id = $_GET["customer_id"];
$total_price = $_GET["total_price"]; 
if(isset($_GET['remark'])){
    $remark = $_GET["remark"]; 
} else {
    $remark = ''; 
}
$changed_by_user = find_admin_by_admin_username($_SESSION["username"]);
$changed_by = $changed_by_user['id'];

$original_order = find_single_order_by_order_id($id, $customer_id);

if($status_code == '-1'){
    $old_status_id = $_GET['old_status_id'];

    $result = update_order_status($status_code, $id);


    if ($result) {
        $type = 2;
        
        update_status_log2($id, $old_status_id, -1, $changed_by, $remark);
        $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
        
        redirect_to($location);
    } else {
        $_SESSION['art_error'] = "Failed to update status.";
        $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
        
        redirect_to($location);
    }   
} else {
    $status = find_single_status_by_code($status_code);
    $old_status_id = $status['id'] - 1;

    $result = update_order_status($status_code, $id);


    if ($result) {
        $type = ($status_code != 0) ? 1 : 0;
        
        update_status_log2($id, $old_status_id, $status['id'], $changed_by, $remark);
        $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
        
        $row = sqlsrv_fetch_array($original_order, SQLSRV_FETCH_ASSOC);
        $shop_id = $row['location'];
        $shop_name = find_shop_by_id($shop_id)['title_en'];
        $shop_tel = find_shop_by_id($shop_id)['telephone'];
        if($row["delivery_method"] === "Pickup"){
            if($status_code == 7){
                //status_code = 7 means confirmed payment:
                $message  = "Dear customer, \nThis is to confirm that we have received your secure online payment. Our In-store shopper will notify you when preparing your online shopping cart. \n\nDaily Mini Mart"; 
                send_sms_c($message);
            } else if($status_code == 3){
                //status_code = 3 means order preparing:
                $message  = "Dear customer, \nOur In-store shopper is preparing your online shopping cart at " . $shop_name . ". We will do our very best to pick your order perfectly. If an item is out of stock, we will choose any substitute(s) that closely reflect your request. \n\nPlease feel free to call us at " . $shop_tel ." if you want to add items may have forgotten in your order."; 
                send_sms_c($message);
            } else if($status_code == 4){
                //status_code = 4 means order ready:
                $message  = "Dear Customer, \n\nWe have completed your order and your order is ready for pickup. \n\nThanks you for choosing our online shopping."; 
                send_sms_c($message);
            } else if($status_code == 5){
                //status_code = 5 means order picked:
                $message  = "Dear Customer, your picked your order from shop."; 
                //send_sms_c($message);
            } else if($status_code == 1){
                //status_code = 1 means order delivered:
                $message  = "Dear customer, \nWe have received an update that your online shopping order has been picked. Please let us know if you have any feedback and feel free to call us at +25146262626 or 8777. \n\nDaily Mini Mart \nHave a great day! ";  
                send_sms_c($message);
            }
        } else if($row["delivery_method"] === "Deliver"){
            if($status_code == 7){
                //status_code = 7 means confirmed payment:
                $message  = "Dear customer, \nThis is to confirm that we have received your secure online payment. Our In-store shopper will notify you when preparing your online shopping cart. \n\nDaily Mini Mart"; 
                send_sms_c($message);
            } else if($status_code == 3){
                //status_code = 3 means order preparing:
                $message  = "Dear customer, \n\nOur In-store shopper is preparing your online shopping cart at " . $shop_name . ". We will do our very best to pick your order perfectly. If an item is out of stock, we will choose any substitute(s) that closely reflect your request. \n\nPlease feel free to call us at " . $shop_tel ." if you want to add items may have forgotten in your order."; 
                send_sms_c($message);
            } else if($status_code == 4){
                //status_code = 4 means order ready:
                $message  = "Dear Customer, \n\nWe have completed your order and your order is ready for pickup. \n\nThanks you for choosing our online shopping."; 
                //send_sms_c($message);
            } else if($status_code == 5){
                //status_code = 5 means order picked:
                $message  = "Dear Customer, your picked your order from shop."; 
                //send_sms_c($message);
            } else if($status_code == 1){
                //status_code = 1 means order delivered:
                $message  = "Dear customer, \n\nWe have received an update that your online shopping order has been delivered. Please let us know if you have any feedback and feel free to call us at +25146262626 or 8777. \n\nDaily Mini Mart \nHave a great day! "; 
                send_sms_c($message);
            }

        }

        redirect_to($location);
    } else {
        $_SESSION['art_error'] = "Failed to update status.";
        $location = "orderDetail.php?id=" . $id . "&customer_id=" . $customer_id . "&total_price=" . $total_price . "&order_type=" . $type;
        
        redirect_to($location);
    }
}

function send_sms_c($message) {
    $customer_id = $_GET['customer_id'];
    $customer = find_all_customer_by_id($customer_id);
    $phone_number = $customer['mobile_number'];
    $action = "GET";
    $url = "http://172.16.32.42/sms/main/send_sms_code";
    $parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "general");
    $result = CurlHelper::perform_http_request($action, $url, $parameters);
}
?>