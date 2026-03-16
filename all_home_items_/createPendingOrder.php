<?php
    require_once("includes/db_connection.php"); 
    require_once("includes/session.php");
    require_once("includes/functions.php"); 
?>
<?php

// $id = $_GET["order_id"];
// $status = $_GET["new_status"];
// $customer_id = $_GET["customer_id"];
// $total_price = $_GET["total_price"];
// $shop_id = $_GET["shop_id"];

$user = null;
$carts = null;
$c_cart = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $carts = find_all_cart_by_customer($_SESSION["customer_id"]);
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
}
$total = 0;

$u_id = $_SESSION["customer_id"];
$name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
$mobile = trim($user["mobile_number"]);
$tin = trim($user["tin_number"]);
$bill = trim($user["bill_to_name"]);

$shipping = $_GET["type"];
$deliver_date = $_GET["CDdate"];
$time_range = $_GET["CDtime"];
$time_range = substr($time_range,0,13);
$landmark = $_GET["location"];
$amount = $_GET["amount"];
$note = $_GET["note"];
$lat = $_GET["lat"];
$lng = $_GET["lng"];
$street_address = $_GET["street_address"];
$note = $_GET["note"];
$deliver = str_replace("T", " ", $_GET["date_time"]) . ":00";
$payer = "";
$status = 0;
$payment = "Online Banking";
$bank = "Abyssinia";
$account = '';
$daily = '';
$trn_id = '';

$orders_id;

$d = new Datetime();
$orders_id = $d->format('U') . '' . $_SESSION["customer_id"];

//delete previous trials to order
$query = "DELETE FROM [DailyMart].[dbo].[pending_online_order] where customer_id = '{$u_id}'";
$result = sqlsrv_query($connection, $query);

$rand_o = rand(1000, 9999);
$orders_id = strval(time()) . strval($rand_o) . strval($u_id);

$location = trim($_GET["shope"]);
$packages_in_cart = find_combo_in_cart_by_user_id($_SESSION['customer_id']);
if($packages_in_cart){
    while($row = sqlsrv_fetch_array($packages_in_cart, SQLSRV_FETCH_ASSOC)) {
        $package = find_combo_header_by_id($row['item']);
        $total_p = $package['price'] * $row['qty'];
        
        if(isset($_GET['differentShipping'])) {
            $ship_to_name = $_GET['shipToName'];
            $ship_to_city = $_GET['shipToCity'];
            $ship_to_email = $_GET['shipToEmail'];
            $ship_to_phone = $_GET['shipToPhoneNumber'];
            
            
            $status_p = create_pending_order_with_different_shipment($u_id, $name, $mobile, $package['id'], $package['description'], "PCS", 
            $row['qty'], $package['price'], $total_p, $shipping, 
            // $payment, $bank, $daily, $account, $trn_id,
            $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note,
            $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
        } else {
            $status_p = create_pending_order($u_id, $name, $mobile, $package['id'], $package['description'], "PCS", $row['qty'], $package['price'], 
            $total_p, $shipping, 
            // $payment, $bank, $daily, $account, $trn_id,
                $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);
        }
        $id = $row["id"];

        if($status_p){
            $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
            $result = sqlsrv_query($connection, $query);
        }
    }
}

$carts = find_all_cart_by_customer($_SESSION["customer_id"]);
while ($cart = sqlsrv_fetch_array($carts, SQLSRV_FETCH_ASSOC)) {
    $code = $cart["item"];
    $qty = $cart["qty"];
    $location = $_GET["shope"];
    // $check = sqlsrv_num_rows(check_inventory_balance($code, $location, $qty));
    $check = 1;

    if ($check > 0 || ($shipping == 'Deliver')) {

        $descr = $cart["item_description"];
        $uom = $cart["uom"];

        $price = find_price_by_item_id($code);
        $discount_per = find_discount_by_item_id($code);

        if (isset($discount_per["discount_per"]))
            $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

        else
            $unit = $price["price"];

        $total = $unit * $qty;
                
        
        $time_range = substr($time_range,0,13);

        if(isset($_GET['differentShipping'])) {
            $ship_to_name = $_GET['shipToName'];
            $ship_to_city = $_GET['shipToCity'];
            $ship_to_email = $_GET['shipToEmail'];
            $ship_to_phone = $_GET['shipToPhoneNumber'];

            // $stat = create_pending_order_with_different_shipment($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily, $account, $trn_id,
            // $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note,
            // $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
            $stat = create_pending_order_with_different_shipment($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payer, $status, $deliver, $location, $deliver_date, $time_range,
            $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note, $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
        } else {
            $stat = create_pending_order($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);
        }
        // 
        // create_pending_order($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price, $delivery_method, $payer_name, $status, $delivery, $location, $delivery_date, $time_range, $landmark, $tin_number, $bill_to_name, $order_id)
        // 

        //echo $_SESSION["art_error"];
        
    }
}

// update cart shorter orders status
if($carts != null) {
    $short_carts = find_all_cart_by_customer($_SESSION["customer_id"]);
    update_shorter_orders_cart($short_carts);
}

// $location = "updateOrderStatus.php?order_id=" . $id . "&new_status=0&customer_id=" . $customer_id . "&total_price=" . $total_price;
//$location = "confirm-payment.php?access_key=ab0c4ba04d1b3172936dd7e6f2514d06&profile_id=10B0C6F3-51AB-460B-9CC8-428A81D6BC7C&transaction_uuid=" . $orders_id . "&signed_field_names=access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency&unsigned_field_names=&signed_date_time=" . gmdate("Y-m-d\TH:i:s\Z") . "&locale=en&transaction_type=sale&reference_number=" . $orders_id . "&currency=ETB&amount=" . $amount;
$location = "confirm-payment.php?access_key=3a741383f1eb3f708243f8576daadd88&profile_id=6982EF40-D7B1-457F-9FBB-33CF1E05D84A&transaction_uuid=" . $orders_id . "&signed_field_names=access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency&unsigned_field_names=&signed_date_time=" . gmdate("Y-m-d\TH:i:s\Z") . "&locale=en&transaction_type=sale&reference_number=" . $orders_id . "&currency=ETB&amount=" . $amount;
redirect_to($location);

?>