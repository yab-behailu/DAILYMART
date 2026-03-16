<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$user = null;
$c_cart = null;
$cart = null;
$loc = trim($_GET['shope']);
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
}

$total =  $_GET["amount"];
$orders =  $_GET["total"];

// $total = 0;
// $orders = 0;


// if ($c_cart != null) {
//     while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
//         $check = sqlsrv_num_rows(check_inventory_balance($row["item"], $loc, $row["qty"]));

//         $price = find_price_by_item_id($row["item"]);
//         $discount_per = find_discount_by_item_id($row["item"]);
//         $item = find_item_by_item_id($row["item"]);

//         $value = "";
//         $os = "";
//         if (isset($discount_per["discount_per"]))
//             $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);
//         else
//             $unit = $price["price"];

//         if ($check > 0) {
//             $orders += 1;
//             $total += ($unit * $row["qty"]);
//         }

//     }
// }
// $_GET["amount"] = $total;
// $_GET["total"] = $orders;



?>
<!DOCTYPE html>
<html lang="en" style="background: #f7f8f9">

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
        box-shadow: 0 0.5px 1px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
    }

    .nameInput:focus {
        border: 0px;
        border-bottom: 1px solid #000;
        /* border-left: 1px solid #AAA; */
    }

    .nameInput {
        margin-top: 0px;
        margin-left: 10px;
        padding: 0px;
    }

    #phoneInput,
    .nameInput {
        all: unset;
        border: 0px;
        border-bottom: 1px solid #AAA;
        /* border-left: 1px solid #AAA; */
    }

    .blink2 {
        animation: blink 2s steps(5, start) infinite;
        -webkit-animation: blink 2s steps(5, start) infinite;
    }

    @keyframes blink {
        to {
            visibility: hidden;
        }
    }

    @-webkit-keyframes blink {
        to {
            visibility: hidden;
        }
    }
    </style>
</head>

<body style="background: #f7f8f9">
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
            <div class="back-button"><a href="cart.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['billingInformation']; ?></h6>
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
        <div class="container" style="padding: 0">
            <!-- Checkout Wrapper-->
            <div class="checkout-wrapper-area">

                <!-- Billing Address-->
                <div class="billing-information-card mb-3">
                    <div class="card billing-information-title-card bg-success mb-0"
                        style="border-radius: inherit;background-color: white !important;color: black; box-shadow: none; margin-bottom: -10px !important;">
                        <div class="card-body row" style="padding: 0.5rem 1.5rem;">
                            <div class="col">
                                <h6 class="mb-0"><?php echo $lang['billingInformation']; ?></h6>
                            </div>
                            <div class="col">
                                <a class="px-2 py-2 elevate"
                                    style="background: white; border-radius: 10px; font-size: 13px;"
                                    href="cartDetail.php?CDdate=<?php echo $_GET["CDdate"]; ?>&CDtime=<?php echo $_GET["CDtime"]; ?>&location=<?php echo $_GET["location"]; ?>&shop=<?php echo $_GET["shope"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>&lat=<?php echo $_GET["lat"]; ?>&lng=<?php echo $_GET["lng"]; ?>&street_address=<?php echo $_GET["street_address"]; ?>">
                                    <i class="fa fa-eye blink mr-2"></i> <?php echo $lang['viewItemDetails']; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="user-data-card" style="border-radius: inherit; background: white;">
                        <div class="card-body " style="padding-top: 0px; ">
                            <div class="container pl-1">
                                <div class="row justify-content-center my-3">
                                    <div class="mt-4" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">
                                            <?php echo $lang['invoiceToName']; ?></div>
                                        <input type="email" class="elevate text-left nameInput" id="shipToEmail"
                                            name="shipToEmail" required placeholder="Enter email"
                                            style="height:27px !important; font-size: 12px; width: 72%;"
                                            value="<?php echo (trim($user["bill_to_name"]) === "" || trim($user["bill_to_name"]) === NULL )?trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]):trim($user["bill_to_name"]); ?>"
                                            disabled>
                                    </div>
                                    <div class="mt-3" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal"><?php echo $lang['phone']; ?></div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToCity"
                                            name="shipToCity" required placeholder="Enter last name"
                                            style="height:27px !important; font-size: 12px; width: 72%;"
                                            value="<?php echo $user["mobile_number"]; ?>" disabled>
                                    </div>
                                    <div class="mt-3" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal"><?php echo $lang['emailAddress']; ?>
                                        </div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToCity"
                                            name="shipToCity" required placeholder="Enter last name"
                                            style="height:27px !important; font-size: 12px; width: 72%;"
                                            value="<?php echo $user["email"]; ?>" disabled>
                                    </div>
                                    <div class="mt-3" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">
                                            <?php echo $lang['deliverFromShop']; ?></div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToFirstName"
                                            name="shipToFirstName" required placeholder="Enter first name"
                                            style="height:27px !important; font-size: 12px; width: 72%;" value="<?php 
									$shop = find_shop_by_id($_GET["shope"]);
									echo $shop["title_en"]; 
									?>" disabled>
                                    </div>
                                    <div class="mt-3" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal"><?php echo $lang['totalAmount']; ?>
                                        </div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToLastName"
                                            name="shipToLastName" required placeholder="Enter last name"
                                            style="height:27px !important; font-size: 12px; width: 72%;" disabled
                                            value="<?php echo number_format($_GET["amount"],2) . " " . $lang['etb']; ?>">
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="container pl-1">
                                <div class="row ">
                                    <input style="margin-top: 2px;" class="col-1 mr-0" type="checkbox"
                                        name="differentShipping" id="differentShipping" onclick="showShipping(this);">
                                    <label for="differentShipping" class="text-dark col-11 ml-0 pl-0"
                                        style="font-size: 12px;">Ship To Different Location</label>
                                </div>
                                <div class="row justify-content-center my-3" style="display: none;" id="shippingFields">
                                    <div class="my-2" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">First Name</div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToFirstName"
                                            name="shipToFirstName" required placeholder="Enter first name"
                                            style="height:27px !important; font-size: 12px; width: 72%;">
                                    </div>
                                    <div class="mt-4" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">Last Name</div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToLastName"
                                            name="shipToLastName" required placeholder="Enter last name"
                                            style="height:27px !important; font-size: 12px; width: 72%;">
                                    </div>
                                    <div class="mt-4" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">City</div>
                                        <input type="text" class="elevate text-left nameInput" id="shipToCity"
                                            name="shipToCity" required placeholder="Enter last name"
                                            style="height:27px !important; font-size: 12px; width: 72%;">
                                    </div>
                                    <div class="mt-4" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">Email</div>
                                        <input type="email" class="elevate text-left nameInput" id="shipToEmail"
                                            name="shipToEmail" required placeholder="Enter email"
                                            style="height:27px !important; font-size: 12px; width: 72%;">
                                    </div>
                                    <div class="mt-4" style="color: black; font-size: 12px; font-weight:bold;">
                                        <div class="description font-weight-normal">Phone Number</div>
                                        <input type="tel" class="elevate text-left nameInput" id="shipToPhoneNumber"
                                            name="shipToPhoneNumber" required placeholder="Enter phone number"
                                            style="height:27px !important; font-size: 12px; width: 72%;">
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div>
                                <div style="color: black; font-size: 12px; font-weight:bold;">
                                    <!-- Additional Delivery Notes: -->
                                    <?php echo $lang['additionalDeliveryNotes']; ?>
                                </div>
                                <textarea class="p-2" name="note" id="note" cols="37" rows="2"
                                    maxlength="100"></textarea>
                            </div>
                            <div class="single-profile-data d-flex align-items-center justify-content-center">
                                <!-- todo -->
                                <button type="button" class="btn btn-warning" style="font-size:12px;"
                                    onclick="updateTin(<?php echo $user["id"]; ?>)">
                                    <i class="fa fa-check-circle text-light blink2" style="font-size: 12px;"
                                        aria-hidden="true"></i>
                                    <?php echo $lang['confirmInformation']; ?>
                                </button>
                                <!-- to transfer to the next page abdi -->
                                <label style="display:none;" id="lbl_type"><?php echo $_GET["type"]; ?></label>
                                <label style="display:none;" id="lbl_CDdate"><?php echo $_GET["CDdate"]; ?></label>
                                <label style="display:none;" id="lbl_CDtime"><?php echo $_GET["CDtime"]; ?></label>
                                <label style="display:none;" id="lbl_location"><?php echo $_GET["location"]; ?></label>
                                <label style="display:none;" id="lbl_shope"><?php echo $_GET["shope"]; ?></label>
                                <label style="display:none;" id="lbl_total"><?php echo $_GET["total"]; ?></label>
                                <label style="display:none;" id="lbl_amount"><?php echo $_GET["amount"]; ?></label>
                                <!-- end of to transfer to the next page -->
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Choose Payment Method-->
            </div>
        </div>
    </div>
    <div id="cartStatus"></div>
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
    <?php require_once("footer.php"); ?>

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
    <script src="js/jquery.js"></script>
    <script>
    function showShipping(cb) {
        if (cb.checked) {
            $('#shippingFields').attr('style', 'display: block');
        } else {
            $('#shippingFields').attr('style', 'display: none');
        }
    }

    function updateTin(id) {
        var x = document.getElementById("tinNumber").value;
        var bill = document.getElementById("billTo").value;
        var note = document.getElementById("note").value;

        var shipToFirstName = document.getElementById("shipToFirstName").value;
        var shipToLastName = document.getElementById("shipToLastName").value;
        var shipToCity = document.getElementById("shipToCity").value;
        var shipToEmail = document.getElementById("shipToEmail").value;
        var shipToPhoneNumber = document.getElementById("shipToPhoneNumber").value;

        $.ajax({
            url: "addToCart.php",
            data: {
                TinNumber: x,
                UID: id,
                billto: bill
            },
            method: "POST",
            success: function(rt) {
                var resp = $.trim(rt);
                $("#cartStatus").html(resp);
                //window.open("checkout-payment.php");
                type = $('#lbl_type').html();
                CDdate = $('#lbl_CDdate').html();
                CDtime = $('#lbl_CDtime').html();
                location = $('#lbl_location').html();
                shope = $('#lbl_shope').html();
                total = $('#lbl_total').html();
                amount = $('#lbl_amount').html();
                lat = '<?php echo $_GET['lat']; ?>';
                lng = '<?php echo $_GET['lng']; ?>';
                street_address = '<?php echo $_GET['street_address']; ?>';
                if ($('#differentShipping').is(":checked")) {
                    window.open("checkout-payment.php?type=" + type +
                        "&CDdate=" + CDdate +
                        "&CDtime=" + CDtime +
                        "&location=LM-001" +
                        "&shope=" + shope +
                        "&total=" + total +
                        "&amount=" + amount +
                        "&lat=" + lat +
                        "&lng=" + lng +
                        "&street_address=" + street_address +
                        "&note=" + note +
                        "&shipToFirstName=" + shipToFirstName +
                        "&shipToLastName=" + shipToLastName +
                        "&shipToCity=" + shipToCity +
                        "&shipToEmail=" + shipToEmail +
                        "&shipToPhoneNumber=" + shipToPhoneNumber +
                        "&differentShipping=1", "_self");
                } else {
                    window.open("checkout-payment.php?type=" + type + "&CDdate=" + CDdate + "&CDtime=" +
                        CDtime + "&location=LM-001" + "&shope=" + shope + "&total=" + total +
                        "&amount=" +
                        amount + "&lat=" + lat + "&lng=" + lng + "&street_address=" + street_address +
                        "&note=" + note, "_self");
                }
            }
        });

    }
    </script>
    <script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
    </script>
</body>

</html>