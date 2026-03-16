<?php
require_once("../includes/db_connection.php");
include('../includes/functions.php');
include('../includes/session.php');




// $item = find_all_order_by_order_grouping('all');
// while($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)){
//     print_r(
//         $row
//     );
//     echo "<br>";
//     echo "<br>";
//     echo "<br>";
// }

/**
* 
* <?php if(isset($_SESSION['customer_id']) && $_SESSION['customer_id'] == '97'){ ?>
*
* <li><a href="atst.php"><i class="fa fa-question-circle"></i><?php echo 'ATST'; ?></a></li>
* <?php } ?>
*
*/

$id = $_GET['id'];

// create order
$input = $_GET;
$pending_order = find_pending_order_by_order_id($id);

while ($row = sqlsrv_fetch_array($pending_order, SQLSRV_FETCH_ASSOC)) {
    $shipping = $row['delivery_method'];
    // print_r($row);
    // echo '<br><br><br><br>';

    // create_order3($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily,
    // $account, $trn_id,
    // $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng,
    // $street_address, $note);
    $d = new Datetime();
	$orders_id = $d->format('U') . '' . $row['customer_id'];
    
    if(isset($row['ship_to_name'])) {
        $ship_to_name = $row['ship_to_name'];
        $ship_to_city = $row['ship_to_city'];
        $ship_to_email = $row['ship_to_email'];
        $ship_to_phone = $row['ship_to_phone_number'];

        $check = create_order_with_different_shipment($row['customer_id'], $row['name'], $row['mobile_no'], $row['item'],
        $row['item_description'], $row['uom'], $row['qty'],
        $row['unit_price'], $row['total_price'], $row['delivery_method'], "Online Banking", "RELEASED BY ADMIN", '', '', $row['order_id'],
        $row['payer_name'], $row['status'], '', $row['location'], $row['delivery_date'], $row['time_range'], $row['land_mark'],
        $row['tin_number'], $row['bill_to_name'],
        $orders_id, $row['lat'], $row['lng'], $row['street_address'], $row['note'],
        $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
        
    } else {

        $check = create_order3(
            // print_r(
            // [
            $row['customer_id'], $row['name'], $row['mobile_no'], $row['item'], $row['item_description'],
            $row['uom'], $row['qty'], $row['unit_price'], $row['total_price'], $row['delivery_method'],
            "Online Banking", "RELEASED BY ADMIN", '', '', $row['order_id'], $row['payer_name'],
            $row['status'], '', $row['location'], $row['delivery_date'], $row['time_range'],
            $row['land_mark'], $row['tin_number'], $row['bill_to_name'], $orders_id,
            $row['lat'], $row['lng'], $row['street_address'], $row['note']
            // ]
            // );
        );
    }


    if($check){
        $_SESSION['art_message'] = "Successfully created order!";
        echo 'Done ordering'. $row['qty'] . ' ' . $row['item_description'] . '!<br>';
    // delete_pending_where_order_id($_POST['req_transaction_uuid']);

    // delete_cart_by_customer_id($row['customer_id']);


    //-----------------------------------------------send sms for branch when order
    // created--------------------------------------------
    // if($sms_count == 0){
    // if($row['delivery_method'] == "Pickup"){
    // $phone_number = find_shop_by_id($row['location'])["telephone"];
    // $shop_name = find_shop_by_id($row['location'])["title_en"];
    // $message1 = "You have an order by ".$row['name']." at ".$shop_name;
    // $type = "pickup";
    // //$action = "GET";
    // //$url = "http://172.16.32.42/sms/main/send_sms_code";
    // //$parameters = array("phone_number" => "$phone_number", "message" => "$message1", "type" => "pickup");
    // //$result = CurlHelper::perform_http_request($action, $url, $parameters);
    // $sms_count++;
    // }
    // else if($row['delivery_method'] == "Deliver"){
    // $phone_number = find_shop_by_id($row['location'])["telephone"];
    // $shop_name = find_shop_by_id($row['location'])["title_en"];
    // $message1 = "You have an order by ".$row['name']." at ".$shop_name;
    // $type = "deliver";
    // //$action = "GET";
    // //$url = "http://172.16.32.42/sms/main/send_sms_code";
    // //$parameters = array("phone_number" => "$phone_number", "message" => "$message1", "type" => "deliver");
    // //$result = CurlHelper::perform_http_request($action, $url, $parameters);
    // $sms_count++;
    // }
    // }
    } else {
        $_SESSION['art_error'] = "Error creating order!";
        echo 'Problem! ';
    }
}

redirect_to('newOrders.php');

?>