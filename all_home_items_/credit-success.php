<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
require_once("curl_helper.php");
include 'security.php';
$params = null;

foreach($_REQUEST as $name => $value) {
    $params[$name] = $value;
}

$authentic = false;
if($_POST['signature'] === sign($params))  $authentic = true;

if(isset($_POST['req_reference_number']) && $authentic){
    //SET THE SESSION AGAIN 
    $single_pending = find_single_pending_order_by_order_id($_POST['req_reference_number']);
    $user_to_login = find_all_customer_by_id($single_pending['customer_id']);

    $_SESSION["customer_id"] = $user_to_login["id"];
    $_SESSION["username"] = $user_to_login["mobile_number"];
    $_SESSION["role"] = $user_to_login["role"];
}

if(isset($_POST['reason_code'])) {
if(($_POST['reason_code'] === "100" && $_POST['decision'] == "ACCEPT") && $authentic) {
    // create order
    $pending_order = find_pending_order_by_order_id($_POST['req_reference_number']);
    $get_order_id = find_max_order_id();
    // $customer_id = 
    $sms_count = 0;
    
	$d = new Datetime();
	$orders_id = $d->format('U') . '' . $_SESSION["customer_id"];
    
    while ($row = sqlsrv_fetch_array($pending_order, SQLSRV_FETCH_ASSOC)) {
        $shipping = $row['delivery_method'];	
        // print_r($row);
        // echo '<br><br><br><br>';

        // create_order3($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily, $account, $trn_id,
        //         $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);
        // $check = false;
        if(isset($row['ship_to_name'])) {
            $ship_to_name = $row['ship_to_name'];
            $ship_to_city = $row['ship_to_city'];
            $ship_to_email = $row['ship_to_email'];
            $ship_to_phone = $row['ship_to_phone_number'];

            $check = create_order_with_different_shipment($row['customer_id'], $row['name'], $row['mobile_no'], $row['item'], $row['item_description'], $row['uom'], $row['qty'], 
            $row['unit_price'], $row['total_price'], $row['delivery_method'], "Online Banking", "Abyssinia", '', $_POST['req_card_number'], $_POST['req_transaction_uuid'],
            $row['payer_name'], $row['status'], '', $row['location'], $row['delivery_date'], $row['time_range'], $row['land_mark'],  $row['tin_number'], $row['bill_to_name'], 
            $orders_id, $row['lat'], $row['lng'], $row['street_address'], $row['note'],
            $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
        } else {

            $check = create_order3(
                    // print_r(
                    //     [
                        $row['customer_id'], $row['name'], $row['mobile_no'], $row['item'], $row['item_description'], 
                        $row['uom'], $row['qty'], $row['unit_price'], $row['total_price'], $row['delivery_method'], 
                        "Online Banking", "Abyssinia", '', $_POST['req_card_number'], $_POST['req_transaction_uuid'], $row['payer_name'], 
                        $row['status'], '', $row['location'], $row['delivery_date'], $row['time_range'], 
                        $row['land_mark'], $row['tin_number'], $row['bill_to_name'], $orders_id, 
                        $row['lat'], $row['lng'], $row['street_address'], $row['note']
                    //     ]
                    // );
            );
        }

        
		if($check){
			delete_pending_where_order_id($_POST['req_transaction_uuid']);
		
			delete_cart_by_customer_id($row['customer_id']);


        //-----------------------------------------------send sms for branch when order created--------------------------------------------
			if($sms_count == 0){
				if($row['delivery_method'] == "Pickup"){
					$phone_number = find_shop_by_id($row['location'])["telephone"];
					$shop_name = find_shop_by_id($row['location'])["title_en"];
					$message1 = "You have an order by ".$row['name']." at ".$shop_name;
					$type = "pickup";
					//$action = "GET";
					//$url = "http://172.16.32.42/sms/main/send_sms_code";
					//$parameters = array("phone_number" => "$phone_number", "message" => "$message1", "type" => "pickup");
					//$result = CurlHelper::perform_http_request($action, $url, $parameters);
					$sms_count++;
				}
				else if($row['delivery_method'] == "Deliver"){
					$phone_number = find_shop_by_id($row['location'])["telephone"];
					$shop_name = find_shop_by_id($row['location'])["title_en"];
					$message1 = "You have an order by ".$row['name']." at ".$shop_name;
					$type = "deliver";
					//$action = "GET";
					//$url = "http://172.16.32.42/sms/main/send_sms_code";
					//$parameters = array("phone_number" => "$phone_number", "message" => "$message1", "type" => "deliver");
					//$result = CurlHelper::perform_http_request($action, $url, $parameters);
					$sms_count++;
				}
				//---------------------------------------------call of javascript for sms------------------------------------------------
				?>
                <script src="js/jquery-1.11.3.min.js"></script>
                <script>
				$('#lnk_cart').attr("href", "javascript:void(0)");
                url_sms = "sms_sender.php";

                $.post(url_sms, {
                    phone_number: "<?php echo $phone_number; ?>",
                    message: "<?php echo $message1; ?>",
                    type: "<?php echo $type; ?>"
                }, function(data) {
                    //alert(data);
                     $('#lnk_cart').attr("href", "cart.php");

                });
                </script>
<?php
			    //-----------------------------------------end of call for javascript for sms-------------------------------------------------------
			}
				
		}	
		//------------------------------------------------end of send sms for branch when order created--------------------------------------
    }
    // $packages_in_cart = find_combo_in_cart_by_user_id($_SESSION['customer_id']);
    // if($packages_in_cart){
    //     while($row = sqlsrv_fetch_array($packages_in_cart, SQLSRV_FETCH_ASSOC)) {
    //         $package = find_combo_header_by_id($row['item']);
    //         $total_p = $package['price'] * $row['qty'];
    //         $status_p = create_order2($row['customer_id'], $row['name'], $row['mobile_no'], $package['id'], $package['description'], "PCS", $row['qty'], $package['price'], $total_p, $shipping, $payment, $bank, $daily, $account, $trn_id,
    //             $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address);
    //         $id = $row["id"];

    //         $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
    //         $result = sqlsrv_query($connection, $query);
				
    //     }
    // }
}
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
    <meta name="description" content="Daily Mart">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#100DD1">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <!-- The above tags *must* come first in the head, any other head content must come *after* these tags-->
    <!-- Title-->
    <title>Daily Mart</title>


    <!-- Stylesheet-->
    <link rel="stylesheet" href="style.css">
    <!-- Web App Manifest-->
    <link rel="manifest" href="manifest.json">
</head>

<body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
        <div class="spinner-grow text-secondary" role="status">
            <div class="sr-only">Loading...</div>
        </div>
    </div>
    <!-- Order/Payment Success-->
    <div class="order-success-wrapper" style="background: #fff;">
        <div class="content">
            <?php
                    // $params = null;
                    // foreach($_REQUEST as $name => $value) {
                    //     $params[$name] = $value;
                    // }
                   
                    ?>
            <?php

            foreach($params as $name => $value) {
               
                echo "<input type=\"hidden\" id=\"" . $name . "\" name=\"" . $name . "\" value=\"" . $value . "\"/>\n";

            }
            echo "<input type=\"hidden\" id=\"signature\" name=\"signature\" value=\"" . sign($params) . "\"/>\n";

            if(isset($_POST['reason_code']) && ($_POST['reason_code'] === "100" && $_POST['decision'] == "ACCEPT") && $authentic) { ?>

            <i class="lni lni-checkmark-circle" style="color: #187844;"></i>
            <h5 style="color: #187844;"><?php echo $lang['paymentDone']; ?></h5>

            <p style="color: #187844;"><?php echo $lang['weWillNotify']; ?>
                <?php echo art_message(); ?></p>
            <?php if(isset($_SESSION["art_error"])) echo $_SESSION["art_error"] ?></p>
            <!--<img src="img/dashen.png"/> <br>-->
            <a class="btn btn-warning mt-3" href="home.php"><?php echo $lang['buyAgain']; ?></a>
            <h1 class="text-dark">
                <?php } else { 
                    echo "<div class='p-3 bg-light' style='border-left: 2px solid orange; border-top: 1px solid #EEE; border-bottom: 1px solid #EEE; border-right: 1px solid #EEE;'><i class='fa fa-exclamation-triangle text-warning' aria-hidden='true'></i><span class='d-flex text-dark text-left'>" . $_POST['message'] .  "</span></div>";
                    echo "<br><br><span class='font-weight-bold text-dark'>Sorry, There was an error processing payment please try again.</span>";
                    ?>
            </h1><br>
            <a class="btn btn-warning mt-3" href="cart.php" id="lnk_cart"> Back to cart </a>
            <?php } ?>
        </div>
    </div>
    <!-- All JavaScript Files-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/waypoints.min.js"></script>
    <script src="js/jquery.easing.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/default/jquery.passwordstrength.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/jarallax.min.js"></script>
    <script src="js/jarallax-video.min.js"></script>
    <script src="js/default/dark-mode-switch.js"></script>
    <script src="js/default/active.js"></script>
    <script src="js/pwa.js"></script>

</body>

</html>