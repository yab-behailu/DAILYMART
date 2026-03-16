<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
require_once("amole.php");
require_once("awash.php");
require_once("curl_helper.php");

if (isset($_POST['submit'])) {
    // Process the form

    $required_fields = array("otp1", "otp2", "otp3", "otp4");

    if (isset($_POST["otp1"]) && isset($_POST["otp2"]) && isset($_POST["otp3"]) && isset($_POST["otp4"])) {

        $otp1 = $_POST["otp1"];
        $otp2 = $_POST["otp2"];
        $otp3 = $_POST["otp3"];
        $otp4 = $_POST["otp4"];

        $otp = $otp1 . $otp2 . $otp3 . $otp4;

        $mobile = trim(str_replace(" ", "", $_GET["mobile"]));

        $found_admin = false;
        $message_display = "";
        $referenceNumber = "";

        if ($_GET["bank"] == "Amole") {
            $url = "https://prod.api.myamole.com:8076/amole/pay";
            $mobile = trim($_GET["mobile"]);
            $action = "01";
            $pin = $otp;
            $json = 'BODY_CardNumber=' . $mobile . '&BODY_ExpirationDate=&BODY_PIN=' . $pin . '&BODY_PaymentAction=' . $action . '&BODY_AmountX=' . $_GET["amount"] . '&BODY_AmoleMerchantID=DAILYMART&BODY_OrderDescription=
            &BODY_SourceTransID=' . $_GET["SourceTransID"] . '&BODY_VendorAccount=&BODY_AdditionalInfo1=&BODY_AdditionalInfo2=&BODY_AdditionalInfo3=&BODY_AdditionalInfo4=&BODY_AdditionalInfo5=';

            $ret = Curl($url, $json, $http_status);

            $result = (array)json_decode($ret)[0];
            $message = $result["MSG_ErrorCode"];
            $message_display = $result["MSG_LongMessage"];

            if ($message == "00001") {
//                $_SESSION["art_message"] = $result["MSG_LongMessage"];
                $found_admin = true;
                $referenceNumber = $result["HDR_ReferenceNumber"];
            }
//            print_r($result["MSG_LongMessage"]);

        }
		else if ($_GET["bank"] == "Awash" && isset($_POST["waletNumber"]) && trim($_POST["waletNumber"]) != "") {
			
            $url = "http://197.156.78.113:8080/ClientApi-1.0/esbrestapi/validateOtp";
            $mobile = trim(str_replace(" ", "", $_POST["waletNumber"]));;
            $pin = $otp;
          
			$json = json_encode(
				array(
					"phone_Number" => "$mobile",
					"otp" => "$otp"
				));
				
            $ret = Curl_awash($url, $json, $http_status);

			$result = (array)json_decode($ret);
						
			//print_r($result);
			
			if(isset($result["statusCode"])){
				$message = $result["statusCode"];
				
				$message_display = "";
				
				if(isset($result["statusDescription "]))
					$message_display = $result["statusDescription "];
				else if(isset($result["message"]))
					$message_display = $result["message"];
					
				if ($message == "00") {
					$_SESSION["art_message"] = $result["statusDescription"];
					$found_admin = true;
					$referenceNumber = $result["transaction_Id"];
				}
	//            print_r($result["statusDescription"]);
			}
        }


        if ($found_admin) {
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
            $lat = $_GET["lat"] ?? "Not Available";
            $lng = $_GET["lng"] ?? "Not Available";
            $street_address = $_GET["street_address"] ?? "Not Available";
            $note = $_GET["note"];
            $payment = "Online Banking";
            $bank = $_GET["bank"];
            $account = $_GET["mobile"];
            $daily = "10000254879";
            $deliver = "";
            $trn_id = "";
            $payer = "";
            $status = 0;

            $location = trim($_GET["shope"]);
            
            $orders_id=$_GET["SourceTransID"];
			$packages_in_cart = find_combo_in_cart_by_user_id($_SESSION['customer_id']);
            if($packages_in_cart){
                while($row = sqlsrv_fetch_array($packages_in_cart, SQLSRV_FETCH_ASSOC)) {
                    $package = find_combo_header_by_id($row['item']);
                    $total_p = $package['price'] * $row['qty'];
					$status_p = False;
					
                    if(isset($_GET['differentShipping'])) {
                        $ship_to_name = $_GET['shipToFirstName'] . " " . $_GET['shipToLastName'];
                        $ship_to_city = $_GET['shipToCity'];
                        $ship_to_email = $_GET['shipToEmail'];
                        $ship_to_phone = $_GET['shipToPhoneNumber'];

                        $status_p = create_order_with_different_shipment($u_id, $name, $mobile, $package['id'], $package['description'], "PCS", $row['qty'], $package['price'], $total_p, $shipping, $payment, $bank, $daily, $account, $trn_id,
                        $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note,
                        $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
                    } else {
                        $status_p = create_order3($u_id, $name, $mobile, $package['id'], $package['description'], "PCS", $row['qty'], $package['price'], $total_p, $shipping, $payment, $bank, $daily, $account, $trn_id,
                            $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);
                    }
                    $id = $row["id"];
					
					if($status_p){
						$query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
						$result = sqlsrv_query($connection, $query);
					}
                        
                }
            }


		    $sms_count = 0;
            $carts = find_all_cart_by_customer($_SESSION["customer_id"]);
            while ($cart = sqlsrv_fetch_array($carts, SQLSRV_FETCH_ASSOC)) {
                $code = $cart["item"];
                $qty = $cart["qty"];
//                $qtys = find_all_cart_by_customer_group($_SESSION["customer_id"], $code);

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

//                    $orders_id = $_GET["SourceTransID"];

                    $time_range = substr($time_range, 0, 13);
                    if(isset($_GET['differentShipping'])) {
                        $ship_to_name = $_GET['shipToFirstName'] . " " . $_GET['shipToLastName'];
                        $ship_to_city = $_GET['shipToCity'];
                        $ship_to_email = $_GET['shipToEmail'];
                        $ship_to_phone = $_GET['shipToPhoneNumber'];
        
                        $stat = create_order_with_different_shipment($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily, $account, $referenceNumber,
                        $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note,
                        $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email);
                    } else {
                        $stat = create_order3($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total, $shipping, $payment, $bank, $daily, $account, $referenceNumber,
                            $payer, $status, $deliver, $location, $deliver_date, $time_range, $landmark, $tin, $bill, $orders_id, $lat, $lng, $street_address, $note);
                    }

                    if ($stat) {
                        $id = $cart["id"];

                        $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
                        $result = sqlsrv_query($connection, $query);
						//-----------------------------------------------send sms for branch when order created--------------------------------------------
						if($sms_count == 0){
							if($shipping == "Pickup"){
								$phone_number = find_shop_by_id($location)["telephone"];
								$shop_name = find_shop_by_id($location)["title_en"];
								$message1 = "You have an order by ".$name." at ".$shop_name;
								$type = "pickup";
								//$action = "GET";
								//$url = "http://172.16.32.42/sms/main/send_sms_code";
								//$parameters = array("phone_number" => "$phone_number", "message" => "$message1" , "type" => "pickup");
								//$result = CurlHelper::perform_http_request($action, $url, $parameters);
								$sms_count++;
							}
							else if($shipping == "Deliver"){
								$phone_number = find_shop_by_id($location)["telephone"];
								$shop_name = find_shop_by_id($location)["title_en"];
								$message1 = "You have an order by ".$name." at ".$shop_name;
								$type = "deliver";
								//$action = "GET";
								//$url = "http://172.16.32.42/sms/main/send_sms_code";
								//$parameters = array("phone_number" => "$phone_number", "message" => "$message1" , "type" => "deliver");
								//$result = CurlHelper::perform_http_request($action, $url, $parameters);
								$sms_count++;	
							}
						}
						
						//------------------------------------------------end of send sms for branch when order created--------------------------------------
                    }
                }
            }
            //redirect_to("payment-success.php");
			redirect_to("payment-success.php?mobile=".$phone_number."&message=".$message1."&type=".$type."&from=order&id=" . $orders_id);

        } else {
            //Failure
            $_SESSION["art_error"] = $message_display;
        }
    } else {
        //Failure
        $_SESSION["art_error"] = "Please fill all forms.";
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
<!-- Login Wrapper Area-->
<div class="login-wrapper d-flex align-items-center justify-content-center text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
                <div class="text-left px-4">
                    <h6 class="mb-1" align='center'>To confirm payment you will recive a unique confirmation PIN code from AWASH BNAK via text message</h6>

                    <!--<p class="mb-4">
                        <strong class="ml-1"><?php echo ""; ?></strong>
                    </p>-->
                </div>
                <!-- OTP Verify Form-->
                <div class="otp-verify-form mt-3 px-4">
					<span style="font-size: 14px">
                        <?php echo art_message(); ?>
                    </span>

                    <form action="#" method="POST">
						
                        <div class="d-flex justify-content-between mb-5">
                            <input name="otp1" class="form-control inputs" type="text" placeholder="-" maxlength="1">
                            <input name="otp2" class="form-control inputs" type="text" placeholder="-" maxlength="1">
                            <input name="otp3" class="form-control inputs" type="text" placeholder="-" maxlength="1">
                            <input name="otp4" class="form-control inputs" type="text" placeholder="-" maxlength="1">
                        </div>
						
						<?php if($_GET["bank"] == "Awash"){ ?>
						
						
						<div style = "width:100%"> 
							<label for="cardNumber" style="color:black;text-transform: uppercase;">
								<span id="chosenBankName">I received the four digit varification code on my phone number</span>
							</label>
							<div class="otp-form mt-3 " >
							<div class="mb-6 d-flex">
								<select class="form-select" id="country-select" name="prefix" aria-label="Default select example" style="height:40px !important;">
									<option value="">+251</option>
								
								</select>
							<input class="form-control" name="waletNumber" id="waletNumber" type="text" value="" 
							style="min-width: 75%;max-width:none;width:100%;margin-bottom:15px;height: 40px;text-align: left;background: rgba(0, 0, 0, 0.35);font-size: 14px;color: white;"
								   placeholder="9 1100 0000">
								   </div>
								   </div>
						</div>
						
						<?php } ?>
					
						<input class="btn btn-warning btn-lg w-100" name="submit" type="submit"
                               value="Verify &amp; Proceed">

                        <div class="login-meta-data px-4">
                            <p class="mt-3 mb-0">Didn't receive the PIN Code?
                                <span class="otp-sec ml-1" id="resendOTP"></span>
                            </p>
                        </div>
						
                    </form>
                </div>
                <!-- Term & Privacy Info-->

            </div>
        </div>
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
<script src="js/default/otp-timer.js"></script>
<script src="js/default/active.js"></script>
<script src="js/pwa.js"></script>
<script src="js/jquery.js"></script>
<script>
    document.getElementById('waletNumber').addEventListener('input', function (e) {
        var x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,4})(\d{0,4})/);
        e.target.value = !x[2] ? x[1] : '' + x[1] + ' ' + x[2] + (x[3] ? ' ' + x[3] : '');
    });
</script>
<script>
    $(".inputs").keyup(function () {
        if (this.value.length == this.maxLength) {
            $(this).next('.inputs').focus();
        }
    });
</script>
</body>

</html>