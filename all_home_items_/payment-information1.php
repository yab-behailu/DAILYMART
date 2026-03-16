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

$total = 0;
$orders = 0;

if ($c_cart != null) {
    while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
        $check = sqlsrv_num_rows(check_inventory_balance($row["item"], $loc, $row["qty"]));

        $price = find_price_by_item_id($row["item"]);
        $discount_per = find_discount_by_item_id($row["item"]);
        $item = find_item_by_item_id($row["item"]);

        $value = "";
        $os = "";
        if (isset($discount_per["discount_per"]))
            $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

        else
            $unit = $price["price"];

        if ($check > 0) {
            $orders += 1;
            $total += ($unit * $row["qty"]);

        }

    }
}
$_GET["amount"] = $total;
$_GET["total"] = $orders;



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
            <span></span><span></span><span></span></div>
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
                <div class="card billing-information-title-card bg-success"
                     style="border-radius: inherit;background-color: white !important;color: black;">
                    <div class="card-body" style="padding: 0.5rem 1.5rem;">
                        <h6 class="mb-0"><?php echo $lang['billingInformation']; ?></h6>
                    </div>
                </div>
                <div class="card user-data-card" style="border-radius: inherit">
                    <div class="card-body">
                        <div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['deliverFromShop']; ?></span></div>
                            <div
                                class="data-content">
									<?php 
									$shop = find_shop_by_id($_GET["shope"]);
									echo $shop["title_en"]; 
									?>
								</div>
                        </div>
						<div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['numberOfItem']; ?></span></div>
                            <div
                                class="data-content"><?php echo $_GET["total"]." items"; ?></div>
                        </div>
						<div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['totalAmount']; ?></span></div>
                            <div
                                class="data-content"><?php echo number_format($_GET["amount"],2) . " ETB"; ?></div>
                        </div>
						<div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['orderType']; ?></span></div>
                            <div
                                class="data-content"><?php echo $_GET["type"]; ?></div>
                        </div>
						<div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['dateTime']; ?></span></div>
                            <div
                                class="data-content"><?php echo $_GET["CDdate"]." /".$_GET["CDtime"]; ?></div>
                        </div>
                        <div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i class="lni lni-phone"></i><span><?php echo $lang['phone']; ?></span>
                            </div>
                            <div class="data-content"><?php echo $user["mobile_number"]; ?></div>
                        </div>
                        <div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['invoiceToName']; ?></span>
                            </div>

                            <input class="form-control" id="billTo"
                                   value="<?php echo (trim($user["bill_to_name"]) === "" || trim($user["bill_to_name"]) === NULL )?trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]):trim($user["bill_to_name"]); ?>"/>
                        </div>
                        <div class="single-profile-data d-flex align-items-center justify-content-between">
                            <div class="title d-flex align-items-center"><i
                                    class="lni lni-user"></i><span><?php echo $lang['tinNumber']; ?></span>
                            </div>

                            <input class="form-control" id="tinNumber"
                                   value="<?php echo trim($user["tin_number"]); ?>"/>
                        </div>
						<div>
                        <div style="color: black; font-size: 12px; font-weight:bold;">
                            Additional Delivery Notes:
                        </div>
                        <textarea class="elevate" name="" id="" cols="50" rows="5" maxlength="100"></textarea>
                        </div>
                        <div class="single-profile-data d-flex align-items-center justify-content-between"
                             style="float: right">
                            <button type="button" class="btn btn-warning"
                                    onclick="updateTin(<?php echo $user["id"]; ?>)">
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
                <li class="active"><a href="home.php"><i class="fa fa-home"></i><?php echo $lang['home']; ?></a></li>
                <li><a href="#" data-toggle="modal" data-target="#myModal1"><i class="fa fa-search"></i><?php echo $lang['search']; ?></a></li>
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
    function updateTin(id) {
        var x = document.getElementById("tinNumber").value;
        var bill = document.getElementById("billTo").value;

        $.ajax({
            url: "addToCart.php",
            data: {TinNumber: x, UID: id, billto: bill},
            method: "POST",
            success: function (rt) {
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
				window.open("checkout-payment.php?type=" + type + "&CDdate=" + CDdate + "&CDtime=" + CDtime + "&location=LM-001" + "&shope=" + shope + "&total=" + total + "&amount=" + amount + "&lat=" + lat + "&lng=" + lng + "&street_address=" + street_address, "_self");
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