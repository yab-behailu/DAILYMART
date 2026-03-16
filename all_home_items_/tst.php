<?php
require_once("../includes/db_connection.php");
require_once("../includes/session.php");
require_once("../includes/functions.php");
require_once("../includes/validation_functions.php");
require_once("curl_helper.php");
include 'security.php';
// $params = null;

// if(true) {
//     // create order
//     $pending_order = find_pending_order_by_order_id(1611747359);
//     $get_order_id = find_max_order_id();
//     $customer_id = 
//     $sms_count = 0;
//     if($get_order_id['order_id'] != null) {
//         $orders_id = $get_order_id['order_id'] + 1;
//         $shipping = null;	
//     } else {
//         $orders_id = '100000000000';
//     };
//     while ($row = sqlsrv_fetch_array($pending_order, SQLSRV_FETCH_ASSOC)) {
//         $shipping = $row['delivery_method'];	
//         // print_r($row);
//         // echo '<br><br><br><br>';

//         // create_order3($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily, $account, $trn_id,
//         //         $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);

//         $check = create_order3(
//                 // print_r(
//                 //     [
//                     $row['customer_id'], $row['name'], $row['mobile_no'], $row['item'], $row['item_description'], 
//                     $row['uom'], $row['qty'], $row['unit_price'], $row['total_price'], $row['delivery_method'], 
//                     "Online Banking", "Abyssinia", '', 1234, 1234, $row['payer_name'], 
//                     $row['status'], '', $row['location'], $row['delivery_date'], $row['time_range'], 
//                     $row['land_mark'], $row['tin_number'], $row['bill_to_name'], $orders_id, 
//                     $row['lat'], $row['lng'], $row['street_address'], $row['notes']
//                     // ]
//                 // );
//                 // print_r(" ");
//                 // print_r(" ");

//         );
//     }
// }
$item = find_all_ecard_used();
while($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)){
    print_r(
        $row
    );
    echo "<br>";
    echo "<br>";
    echo "<br>";
}

?>
