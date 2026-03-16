<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
require_once("amole.php");
require_once("awash.php");

$user = null;
$carts = null;
$c_cart = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $carts = find_all_cart_by_customer($_SESSION["customer_id"]);
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
}

$all_params = "";
$count = 1;
foreach ($_GET as $key => $value) {
    if($count == 1) {
        $all_params .= "?" . $key . "=" . $value;
        $count++;
    } else {
        $all_params .= "&" . $key . "=" . $value;
    }
}

$total = 0;
$d = new Datetime();
$orders_id = $d->format('U') . '' . $_SESSION["customer_id"];

//$get_order_id = find_max_order_id();
//if ($get_order_id['order_id'] != null)
//    $orders_id = $get_order_id['order_id'] + 1;
//else $orders_id = '100000000000';
//print_r (json_decode($body, true)["statusDescription "]);

if (isset($_POST["submit"])) {

    $u_id = $_SESSION["customer_id"];
    $name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
    $mobile = trim($user["mobile_number"]);
    $tin = trim($user["tin_number"]);
    $bill = trim($user["bill_to_name"]);

    $shipping = $_GET["type"];
    $deliver_date = $_GET["CDdate"];
    $time_range = $_GET["CDtime"];
    $landmark = $_GET["location"];
    $location = $_GET["shope"];
    $payment = "Online Banking";
    $bank = $_POST["bank"];
    $account = $_POST["account"];
    $daily = "01304830033201";
    $deliver = "";
    $trn_id = "";
    $payer = "";
    $status = 0;

    if ($bank == "Amole") {
        if (trim($_POST["waletNumber"]) != "" || trim($account) != "") {
            
            $mobile = "";
            if ($_POST["amole"] == "amole_walet") {
                $mobile = trim(str_replace(" ", "", $_POST["waletNumber"]));
				$url = "https://prod.api.myamole.com:8076/amole/pay";
		   
				$action = "09";
				$json = 'BODY_CardNumber=' . $mobile . '&BODY_ExpirationDate=&BODY_PIN=&BODY_PaymentAction=' . $action . '&BODY_AmountX=&BODY_AmoleMerchantID=DAILYMART&BODY_OrderDescription=
						&BODY_SourceTransID=' . $orders_id . '&BODY_VendorAccount=&BODY_AdditionalInfo1=&BODY_AdditionalInfo2=&BODY_AdditionalInfo3=&BODY_AdditionalInfo4=&BODY_AdditionalInfo5=';

				$ret = Curl($url, $json, $http_status);
				
				$result = (array)json_decode($ret)[0];
				if(isset($result["MSG_ErrorCode"])){
					$message = $result["MSG_ErrorCode"];
		
					if ($message == "00001") {
						redirect_to(
                            "otp-confirm-bank.php" . $all_params . "&mobile=" . $mobile . "&SourceTransID=" . $orders_id . "&bank=" . $bank
                            // "otp-confirm-bank.php?amount=" . $_GET["amount"] .
							// "&mobile=" . $mobile . "&SourceTransID=" . $orders_id .
							// "&bank=" . $bank . "&type=" . $shipping . "&CDdate=" . $deliver_date .
                            // "&CDtime=" . $time_range . "&location=" . $landmark . "&shope=" . $location .
                            // "&lat=" . $_GET["lat"] . "&lng=" . $_GET["lng"]. "&street_address=" . $_GET["street_address"] .
                            // "&note=" . $_GET['note']
                            //type=Pickup&CDdate=Today&CDtime=09:00-10:00&location=LM-001&shope=104&total=1&amount=31.00&lat=9.03656398935584&lng=38.75231622169598
                            //&street_address=Arada%203/9&note=&shipToFirstName=name&shipToLastName=lname&shipToCity=city2&shipToEmail=abcd@def.com
                            //&shipToPhoneNumber=0987654321&differentShipping=1

                            //"&mobile=" . $mobile .
                            //"&SourceTransID=" . $orders_id .
                            //"&bank=" . $bank .
						);
					} else {
						$_SESSION["art_error"] = $result["MSG_LongMessage"];
					}
				} else {
					$_SESSION["art_error"] = "Sorry. There is an error. Please try again later.";
				}
			
			} else {
                $mobile = trim($account);
				redirect_to(
                    "otp-confirm-bank.php" . $all_params . "&mobile=" . $mobile . "&SourceTransID=" . $orders_id . "&bank=" . $bank
                    // "otp-confirm-bank.php?amount=" . $_GET["amount"] .
					// 		"&mobile=" . $mobile . "&SourceTransID=" . $orders_id .
					// 		"&bank=" . $bank . "&type=" . $shipping . "&CDdate=" . $deliver_date .
                    //         "&CDtime=" . $time_range . "&location=" . $landmark . "&shope=" . $location . 
                    //         "&lat=" . $_GET["lat"] . "&lng=" . $_GET["lng"]. "&street_address=" . $_GET["street_address"] .
                    //         "&note=" . $_GET['note']
                        );
            }
			
        } else {
            $_SESSION["art_error"] = "Account number is required!!";
        }
    }
    elseif ($bank == "Awash") {
		
		if (trim($account) != "") {
            
			$url = "http://197.156.78.113:8080/ClientApi-1.0/esbrestapi/postBill";

			$account = trim($account);
			
			date_default_timezone_set('Africa/Addis_Ababa');
			$timestamp = date_format(date_create(), "Y-m-d H:i:s");

					//"transaction_Id" => "$orders_id",
					
			$json = json_encode(
				array(
					"debit_Account" => "$account",
					"credit_Account" => "01304830033201",
					"transaction_Id" => "$orders_id",
					"amount" => $_GET["amount"],
					"timestamp" => "$timestamp",
					"payload" => array("" => "")
				));


			//Curl($url, $json, $http_status);
			$ret = Curl_awash($url, $json, $http_status);


			$result = (array)json_decode($ret);
		
			//print_r($result);
						
			if(isset($result["statusCode"])){
				
				$message = $result["statusCode"];
	
				if ($message == "00") {
					redirect_to(
                        "otp-confirm-bank.php" . $all_params . "&mobile=" . $mobile . "&SourceTransID=" . $orders_id . "&bank=" . $bank
                        // "otp-confirm-bank.php?amount=" . $_GET["amount"] .
						// "&mobile=" . $account . "&SourceTransID=" . $orders_id .
						// "&bank=" . $bank . "&type=" . $shipping . "&CDdate=" . $deliver_date .
						// "&CDtime=" . $time_range . "&location=" . $landmark . "&shope=" . $location .
						// "&lat=" . $_GET["lat"] . "&lng=" . $_GET["lng"]. "&street_address=" . $_GET["street_address"] .
						// "&note=" . $_GET['note']."&otp=" . $result["otp"]
					);
				} else {
					$_SESSION["art_error"] = "";
					
					if(isset($result["statusDescription "]))
						$_SESSION["art_error"] = $result["statusDescription "];
					else if(isset($result["message"]))
						$_SESSION["art_error"] = $result["message"];
				}
			} else {
				$_SESSION["art_error"] = "Sorry. There is an error. Please try again later.";
			}
			
			
        } else {
            $_SESSION["art_error"] = "Account number is required!!";
        }
		
    }
    elseif ($bank == "Abyssinia") {
        $_SESSION["art_error"] = "Abyssinia Bank Payment Service Coming Soon";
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
    <style>
    .elevate {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
    }
    </style>
</head>

<body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
        <div class="spinner-grow text-secondary" role="status">
            <div class="sr-only">Loading...</div>
        </div>
    </div>
    <!-- Header Area-->
    <div class="header-area" id="headerArea">
        <div class="container h-100 d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button"><a
                    href="checkout-payment.php?type=<?php echo $_GET["type"] . "&CDdate=" . $_GET["CDdate"] . "&CDtime=" . $_GET["CDtime"] . "&location=" . $_GET["location"] . "&shope=" . $_GET["shope"] . "&total=" . $_GET["total"] . "&amount=" . $_GET["amount"] . "&lat=" . $_GET["lat"] . "&lng=" . $_GET["lng"]. "&street_address=" . $_GET["street_address"] . "&note=" . $_GET['note']; ?>"><i
                        class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['onlinePaymentInfo']; ?></h6>
            </div>
            <!-- Navbar Toggler-->
            <div class="suha-navbar-toggler d-flex justify-content-between flex-wrap" id="suhaNavbarToggler">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
    <!-- Sidenav Black Overlay-->
    <div class="sidenav-black-overlay"></div>

    <?php
        require_once("sidenav.php");
    ?>

    <div class="page-content-wrapper">
        <div class="container" style="background: white;">
            <!-- Checkout Wrapper-->
            <div class="checkout-wrapper-area py-3">
                <!-- Credit Card Info-->
                <div class="credit-card-info-wrapper"><img class="d-block mb-1" src="img/bg-img/credit-card.png" alt="">
                    <span style="font-size: 12px">
                        <?php echo art_message(); ?>
                    </span>
                    <div class="pay-credit-card-form">
                        <form action="#" method="post" style="margin-bottom: 0px;">
                            <div class="card-body">

                                <div class="row shipping-method-choose mb-3">

                                    <label class="col-md-12 text-center mb-2"
                                        for="cardNumber"><?php echo $lang['totalPaymentAmount'] . " <span style='font-weight: bolder;color: green'>" . number_format($_GET["amount"], 2, '.', ',') . $lang['etb'] . "</span> "; ?></label>
                                    <label class="col-md-12 text-center mb-4"
                                        for="cardNumber"><?php echo $lang['selectYourBank']; ?></label>

                                    <div class="col-4">
                                        <div class="mb-3">
                                            <input id="awash" type="radio" name="bank" value="Awash"
                                                onclick="disableInput(true, 'Awash Bank ');">
                                            <label for="awash"><img src="img/awash.png" class="elevate"></label>

                                            <div class="check"></div>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="mb-3">
                                            <input id="amole" type="radio" name="bank" value="Amole"
                                                onclick="disableAmoleInput(true, ' Amole Walet ');">
                                            <label for="amole"><img src="img/amole.png" class="elevate"></label>

                                            <div class="check"></div>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="mb-3">
                                            <input id="abyssinia" type="radio" name="bank" value="Abyssinia"
                                                onclick="disableInput(false, null);">
                                            <label for="abyssinia"><img src="img/VisaCard.png" class="elevate"
                                                    onclick=></label>

                                            <div class="check"></div>
                                        </div>
                                    </div>

                                </div>

                                <form method="post" action="pay">
                                    <input type="hidden" name="access_key" value="7175ae51c37c3f6887955044699b3f79">
                                    <input type="hidden" name="profile_id" value="7BEA4BC9-C714-4D58-8EE1-3DBAFBDE6D60">
                                    <input type="hidden" name="transaction_uuid" value="<?php echo $orders_id; ?>">
                                    <input type="hidden" name="signed_field_names"
                                        value="access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency">
                                    <input type="hidden" name="unsigned_field_names">
                                    <input type="hidden" name="signed_date_time"
                                        value="<?php echo gmdate("Y-m-d\TH:i:s\Z"); ?>">
                                    <input type="hidden" name="locale" value="en">
                                    <input type="hidden" name="transaction_type" value="sale">
                                    <input type="hidden" name="reference_number" value="<?php echo $orders_id; ?>">
                                    <input type="hidden" name="currency" value="ETB">
                                    <input type="hidden" name="amount" value="<?php echo $_GET["amount"]; ?>">

                                    <!-- <input class="btn btn-warning btn-lg w-100" name="submit" type="submit"
                                       value="<?php echo $lang['payNow']; ?>" id="abysButton" style="display:none;"> -->
                                    <?php if(isset($_GET['differentShipping'])){?>
                                    <a class="btn btn-warning btn-lg w-100"
                                        onclick="createPendingOrderWithShipment('<?php echo $_GET['type']; ?>', '<?php echo $_GET['CDdate']; ?>', '<?php echo $_GET['CDtime']; ?>', '<?php echo $_GET['location']; ?>', '<?php echo $_GET['amount']; ?>', '<?php echo $_GET['date_time'] ?? '2020-12-12 12:09:33.600'; ?>', '<?php echo $_GET['shope']; ?>', '<?php echo $_GET['lat'];?>', '<?php echo $_GET['lng'];?>', '<?php echo $_GET['street_address'];?>', '<?php echo $_GET['note'];?>', '<?php echo $_GET['shipToFirstName'] . ' ' . $_GET['shipToLastName'];?>', '<?php echo $_GET['shipToEmail']; ?>', '<?php echo $_GET['shipToPhoneNumber'];?>', '<?php echo $_GET['shipToCity']; ?>')"
                                        id="abysButton" style="display:none;"><?php echo $lang['payNow']; ?></a>
                                    <?php } else { ?>
                                    <a class="btn btn-warning btn-lg w-100"
                                        onclick="createPendingOrder('<?php echo $_GET['type']; ?>', '<?php echo $_GET['CDdate']; ?>', '<?php echo $_GET['CDtime']; ?>', '<?php echo $_GET['location']; ?>', '<?php echo $_GET['amount']; ?>', '<?php echo $_GET['date_time'] ?? '2020-12-12 12:09:33.600'; ?>', '<?php echo $_GET['shope']; ?>', '<?php echo $_GET['lat'];?>', '<?php echo $_GET['lng'];?>', '<?php echo $_GET['street_address'];?>', '<?php echo $_GET['note'];?>')"
                                        id="abysButton" style="display:none;"><?php echo $lang['payNow']; ?></a>
                                    <?php } ?>
                                </form>

                                <div id="paymentInput" style="display: none;">

                                    <div id="amoleAccount" style="display: none;">
                                        <label class="col-md-12 text-center mb-1"
                                            for="cardNumber"><?php echo "Select your Amole account type"; ?></label>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <input id="amole_walet" type="radio" name="amole"
                                                        value="amole_walet" checked
                                                        onclick="disableAmoleAccountInput(true, ' Amole Walet ');">
                                                    <label for="amole_walet">wallet Account</label>

                                                    <div class="check"></div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <input id="amole_prepaid" type="radio" name="amole"
                                                        value="amole_prepaid"
                                                        onclick="disableAmoleAccountInput(false, ' Amole Prepaid ');">
                                                    <label for="amole_prepaid">Prepaid account</label>

                                                    <div class="check"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="bankAccount" style="display: none;">
                                        <label for="cardNumber">
                                            <?php echo $lang['enterYour']; ?>
                                            <span id="chosenBankName">Awash Bank </span>
                                            <?php echo $lang['YourAccountNumber']; ?>
                                        </label>

                                        <input class="form-control" name="waletNumber" id="waletNumber" type="text"
                                            value="" placeholder="09 1100 0000">

                                        <input class="form-control" name="account" type="text" id="cardNumber"
                                            placeholder="5700 ×××× ×××× ××××" value="" style="display: none">

                                        <small class="ml-1"><i class="fa fa-lock mr-1"></i>
                                            <?php echo $lang['yourPaymentInfo']; ?>
                                        </small>
                                    </div>
                                </div>

                                <input style="display: none;" class="btn btn-warning btn-lg w-100" name="submit"
                                    onclick="disableSubmitButton()" type="submit" value="<?php echo $lang['payNow']; ?>"
                                    id="submit">
                        </form>
                        <div class="container mt-1">
                            <p style="font-size: 10px; line-height: 200% !important; color: black">
                                <!-- To process payment, you only need to SELECT YOUR BANK from the options provided and fill out
                            your account number on the space provided below. You will then receive a unique confirmation
                            PIN code from your bank via a text message, on the number that you have registered with your
                            bank account number. Then you need to put in the PIN code to complete payment. -->
                                <?php echo $lang["toProcessPayment"]; ?>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
    <!-- Footer Nav-->
    <div class="footer-nav-area" id="footerNav">
        <div class="container h-100 px-0">
            <div class="suha-footer-nav h-100">
                <ul class="h-100 d-flex align-items-center justify-content-between pl-0">
                    <li class="active"><a href="home.php"><i class="fa fa-home"></i><?php echo $lang['home']; ?></a>
                    </li>
                    <li><a href="#" data-toggle="modal" data-target="#myModal1"><i
                                class="fa fa-search"></i><?php echo $lang['search']; ?></a></li>
                    <li><a href="cart.php">
                            <span>
                                <i class="fa fa-shopping-cart">
                                    <?php
                                if ($c_cart != null) {
                                    if ((sqlsrv_num_rows($c_cart) > 0) > 0) {
                                        ?>
                                    <span class="ml-3 badge badge-warning"
                                        style="background: #ffaf00 !important;margin-left: 45px !important;margin-top: -25px;display: list-item;padding: 1px;z-index: 100;border-radius: 50px;width: 20px;margin-bottom: 15px;">
                                        <?php echo sqlsrv_num_rows($c_cart); ?>
                                    </span>
                                    <?php
                                    }
                                } ?>
                                </i>
                            </span>
                            <span><?php echo $lang['cart']; ?></span>
                        </a>
                    </li>
                    <li><a href="favorites.php"><i class="fa fa-heart-o"></i><?php echo $lang['Favorites']; ?></a></li>
                </ul>
            </div>
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery.js"></script>
    <?php require_once("footer.php"); ?>
    <!-- All JavaScript Files-->

    <script>
    function createPendingOrder(type, CDdate, CDtime, location, amount, date_time, shope, lat, lng, street_address,
        note) {

        window.location = "createPendingOrder.php?type=" + type + "&CDdate=" + CDdate + "&CDtime=" + CDtime +
            "&location=" + location + "&amount=" + amount + "&date_time=" + date_time + "&shope=" + shope + "&lat=" +
            lat + "&lng=" + lng + "&street_address=" + street_address + "&note=" + note

        // $.ajax({
        //     url: "createPendingOrder.php",
        //     data: { type: type, CDdate: CDdate, CDtime: CDtime, location: location, amount: amount, date_time: date_time, shope: shope },
        //     method: "GET",
        //     success: function (rt) {
        //         // document.getElementById("message").innerHTML = rt;
        //     }
        // });
    }
    
    function createPendingOrderWithShipment(type, CDdate, CDtime, location, amount, date_time, shope, lat, lng, street_address,
        note, sname, semail, sphone, scity) {

        window.location = "createPendingOrder.php?type=" + type + "&CDdate=" + CDdate + "&CDtime=" + CDtime +
            "&location=" + location + "&amount=" + amount + "&date_time=" + date_time + "&shope=" + shope + "&lat=" +
            lat + "&lng=" + lng + "&street_address=" + street_address + "&note=" + note + "&shipToName=" + sname +
            "&shipToEmail=" + semail  + "&shipToPhoneNumber=" + sphone + "&shipToCity=" + scity + "&differentShipping=1"  

        // $.ajax({
        //     url: "createPendingOrder.php",
        //     data: { type: type, CDdate: CDdate, CDtime: CDtime, location: location, amount: amount, date_time: date_time, shope: shope },
        //     method: "GET",
        //     success: function (rt) {
        //         // document.getElementById("message").innerHTML = rt;
        //     }
        // });
    }

    function disableSubmitButton() {
        //$("#submit").attr('disabled', 'disabled');
        document.getElementById("submit").style.display = "none";
    }

    function disableInput(enable, bankName) {
        document.getElementById("paymentInput").style.display = "block";
        document.getElementById("submit").style.display = "block";
        if (enable) {
            setBank(bankName);
            // document.getElementById("cardNumber").disabled = false;
            // document.getElementById("submit").disabled = false;
            document.getElementById("paymentInput").style.display = "block";
            document.getElementById("bankAccount").style.display = "block";
            document.getElementById("submit").style.display = "block";
            document.getElementById("abysButton").style.display = "none";
            document.getElementById("amoleAccount").style.display = "none";
            document.getElementById("cardNumber").style.display = "block";
            document.getElementById("waletNumber").style.display = "none";
            document.getElementById("waletNumber").setAttribute("checked", "checked");
        } else {
            // document.getElementById("cardNumber").disabled = true;
            // document.getElementById("submit").disabled = true;
            document.getElementById("paymentInput").style.display = "none";
            document.getElementById("submit").style.display = "none";
            document.getElementById("abysButton").style.display = "block";
        }
    }

    function disableAmoleInput(enable, bankName) {
        document.getElementById("paymentInput").style.display = "block";
        document.getElementById("amoleAccount").style.display = "block";
        //        document.getElementById("submit").style.display = "block";
        if (enable) {
            setBank(bankName);
            // document.getElementById("cardNumber").disabled = false;
            // document.getElementById("submit").disabled = false;
            document.getElementById("paymentInput").style.display = "block";
            document.getElementById("amoleAccount").style.display = "block";
            document.getElementById("bankAccount").style.display = "block";
            document.getElementById("submit").style.display = "block";
            document.getElementById("abysButton").style.display = "none";
            document.getElementById("cardNumber").style.display = "none";
            document.getElementById("waletNumber").style.display = "block";
        } else {
            // document.getElementById("cardNumber").disabled = true;
            // document.getElementById("submit").disabled = true;
            document.getElementById("paymentInput").style.display = "none";
            document.getElementById("submit").style.display = "none";
            document.getElementById("abysButton").style.display = "block";
        }
    }

    function disableAmoleAccountInput(enable, bankName) {
        setBank(bankName);
        if (enable) {
            document.getElementById("waletNumber").style.display = "block";
            document.getElementById("cardNumber").style.display = "none";
        } else {
            document.getElementById("cardNumber").style.display = "block";
            document.getElementById("waletNumber").style.display = "none";
        }
    }

    function setBank(bankName) {
        var span = document.getElementById('chosenBankName');

        while (span.firstChild) {
            span.removeChild(span.firstChild);
        }
        span.appendChild(document.createTextNode(bankName));
    }
    </script>
    <script>
    document.getElementById('waletNumber').addEventListener('input', function(e) {
        var x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,4})(\d{0,4})/);
        e.target.value = !x[2] ? x[1] : '' + x[1] + ' ' + x[2] + (x[3] ? ' ' + x[3] : '');
    });
    </script>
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