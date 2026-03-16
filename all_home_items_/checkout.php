<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/location_model.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$cart = null;
$c_cart = null;
$landmark = find_all_Land_mark();
$location = null;
$pinned_lat = null;
$pinned_lng = null;
$street_address = null;

if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
	$nearest_shop = get_nearest_shop_code();
	$find_pinned_location = find_pinned_location();
	while ($pinned = sqlsrv_fetch_array($find_pinned_location, SQLSRV_FETCH_ASSOC)) {
		$pinned_lat = $pinned["pinned_latitude"];
		$pinned_lng = $pinned["pinned_longitude"];
		$street_address = $pinned["street_address"];
	}
}

?>
<!DOCTYPE html>
<html lang="en" style="background:#f7f8f9;">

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

<body style="background:#f7f8f9;">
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
            <h6 class="mb-0"><?php echo $lang['deliveryOption']; ?></h6>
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
    <div class="container" style="padding-left: 0;padding-right: 0">
        <!-- Checkout Wrapper-->
        <div class="checkout-wrapper-area">

            <!-- Shipping Method Choose-->
            <div class="shipping-method-choose mb-3">
                <div class="card shipping-method-choose-title-card"
                     style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">
                  <div class="card-body">
                        <h6 class="text-center mb-0"><?php echo $lang['howWouldYou']; ?></h6>
                    </div>
                </div>

                <div class="card shipping-method-choose-card"
                     style="border-radius: 0;box-shadow: none;background-color: transparent">
                    <div class="card-body" style="padding: 0">
                        <div class="shipping-method-choose">
                            <ul class="pl-0">
                                <li style="padding: 0.7rem;background-color: white;box-shadow: 0 1px 2px 1px #eceef3;margin-bottom: 10px;">
                                    <a href="timeCheckout.php?location=''&shop=<?php echo $nearest_shop; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=Pickup&lat=<?php echo $pinned_lat;?>&lng=<?php echo $pinned_lng; ?>&street_address=<?php echo $street_address;?>">
                                        <label for="fastShipping" style="padding: 0">

                                            <table class="table mb-0">
                                                <tbody>
                                                												
												<tr>
                                                    <td style="padding: 0;color: #020310;border-bottom-width:0">
                                                        <?php echo $lang['collectFromShop']; ?>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="padding: 0;border-bottom-width:0">
                                                        <span style="margin-left: 0;font-weight: normal;font-size: 13px"><?php echo $lang['collectYourShopping']; ?> </span>
                                                    </td>

                                                </tr>
												
																								
												<tr>
                                                    <th scope="row" style="border: none">
                                                        <img src="img/Pick.png">
                                                    </th>

                                                </tr>                               									
												
                                                </tbody>
                                            </table>

                                        </label>
                                    </a>

                                </li>

                                <li style="padding: 0.7rem;background-color: white;box-shadow: 0 1px 2px 1px #eceef3;margin-bottom: 10px;">
                                    <a href="timeCheckout.php?location=LM-001&shop=<?php echo $nearest_shop; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=Deliver&lat=<?php echo $pinned_lat;?>&lng=<?php echo $pinned_lng; ?>&street_address=<?php echo $street_address;?>">
                                        <label for="normalShipping" style="padding: 0">
                                            <table class="table mb-0">
                                                <tbody>
                                                
												<tr>
                                                    <td style="padding: 0;color: #020310;border-bottom-width:0">
                                                        <?php echo $lang['homeDelivery']; ?>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td style="padding: 0;border-bottom-width:0">
                                                        <span style="margin-left: 0;font-weight: normal;font-size: 13px"><?php echo $lang['yourOnlineShopping']; ?> </span>
                                                    </td>

                                                </tr>

												<tr>
                                                    <th scope="row" style="border: none">
                                                        <img src="img/deliver.png">
                                                    </th>

                                                </tr>

                                                
                                                </tbody>
                                            </table>
                                        </label>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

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
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
</script>
<script>

    function changeDeliveryTitle() {
        $("#CDtitle").html("Select delivery location, date and time");

        var loc = document.getElementById('DLocation');

        loc.removeAttribute("hidden");

        document.getElementById("today").disabled = true;
        document.getElementById("tomorrow").disabled = true;
        document.getElementById("timerange").disabled = true;
        document.getElementById("TWCD").style.background = "#e9ecef";
//        $("#TWCD").children().prop('disabled',true);
    }

    function changeCollectTitle() {
        $("#CDtitle").html("Select collection date and time");
        var loc = document.getElementById('DLocation');

        changeDate();

        loc.setAttribute("hidden", true);

        document.getElementById("today").disabled = false;
        document.getElementById("tomorrow").disabled = false;
        document.getElementById("timerange").disabled = false;
        document.getElementById("TWCD").style.background = "#fff";
    }

    function changeDate() {
        var typeCH = document.getElementsByName("selector");
        var CDdateCH = document.getElementsByName("CDdate");
        var shop = "<?php echo $_GET["location"];?>";

        var sel = document.getElementById("locations");
        var landmark = sel.options[sel.selectedIndex].value;

        var type = "";
        var CDdate = "";

        for (i = 0; i < typeCH.length; i++) {
            if (typeCH[i].checked) {
                type = typeCH[i].value;
            }
        }

        for (i = 0; i < CDdateCH.length; i++) {
            if (CDdateCH[i].checked) {
                CDdate = CDdateCH[i].value;
            }
        }

        $.ajax({
            url: "time_range.php",
            data: {type: type, time: CDdate, shop: shop, landmark: landmark},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#DTime").html(resp);
            }
        });
    }

    function enableDateTime(value) {

        if (value != "") {
            document.getElementById("today").disabled = false;
            document.getElementById("tomorrow").disabled = false;
            document.getElementById("timerange").disabled = false;
            document.getElementById("TWCD").style.background = "#fff";

            changeDate(value);

        } else {
            document.getElementById("today").disabled = true;
            document.getElementById("tomorrow").disabled = true;
            document.getElementById("timerange").disabled = true;
        }
    }

    function displayPrice() {
        var typeCH = document.getElementsByName("selector");
        var location = document.getElementsByName("locations")[0].value;
        var CDdateCH = document.getElementsByName("CDdate");
        var CDtime = document.getElementsByName("timerange")[0].value;
        var shope = "<?php echo $_GET["location"];?>";

        var type = "";
        var CDdate = "";

        for (i = 0; i < typeCH.length; i++) {
            if (typeCH[i].checked) {
                type = typeCH[i].value;
            }
        }

        for (i = 0; i < CDdateCH.length; i++) {
            if (CDdateCH[i].checked) {
                CDdate = CDdateCH[i].value;
            }
        }

//        alert(shope + type + location + CDdate + CDtime);
        $.ajax({
            url: "addToCart.php",
            data: {type: type, locations: location, cddate: CDdate, cdtime: CDtime, shope: shope},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#displaySummery").html(resp);
            }
        });
    }

    function checkout() {
        var typeCH = document.getElementsByName("selector");
        var location = document.getElementsByName("locations")[0].value;
        var CDdateCH = document.getElementsByName("CDdate");
        var CDtime = document.getElementsByName("timerange")[0].value;
        var shope = "<?php echo $_GET["location"];?>";
        var total = "<?php echo $_GET["total"]; ?>";
        var amount = "<?php echo $_GET["amount"]; ?>";

        var type = "";
        var CDdate = "";

        for (i = 0; i < typeCH.length; i++) {
            if (typeCH[i].checked) {
                type = typeCH[i].value;
            }
        }

        for (i = 0; i < CDdateCH.length; i++) {
            if (CDdateCH[i].checked) {
                CDdate = CDdateCH[i].value;
            }
        }

        if (location == "") {
            $.ajax({
                url: "errorHandling.php",
                data: {location: "error"},
                method: "POST",
                success: function (rt) {
                    var resp = $.trim(rt);

                    $("#cartStatus").html(resp);
                }
            });
        }

        if (CDtime == "") {
            $.ajax({
                url: "errorHandling.php",
                data: {CDtime: "error"},
                method: "POST",
                success: function (rt) {
                    var resp = $.trim(rt);

                    $("#cartStatus").html(resp);
                }
            });
        }


        if (type != "" && CDdate != "" && CDtime != "" && shope != "")
            window.open("payment-information.php?type=" + type + "&CDdate=" + CDdate + "&CDtime=" + CDtime + "&location=" + location + "&shope=" + shope + "&total=" + total + "&amount=" + amount, "_self");

    }

</script>
</body>

</html>