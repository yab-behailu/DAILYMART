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

if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
}

$total = 0;
if (isset($_POST["submit"])) {
    $shipping = $_POST["selector"];
    $date_time = $_POST["date_time"];
    $location = $_GET["location"];
    redirect_to("checkout-payment.php?type=" . $shipping . "&date_time=" . $date_time . "&location=" . $location);
}

//Deliver Time and Price
$type = $_GET['type'];
$today = "Today";
$tomorrow = "Tomorrow";

$shop = "101";
$landmark = "LM-001";

$today_range = find_all_time_range_and_price_by_shop_id($shop, $landmark, $today);
$tomorrow_range = find_all_time_range_and_price_by_shop_id($shop, $landmark, $tomorrow);
//-----------------------------------map information-----------------------------------------------------------------------
		
	$find_pinned_location = find_pinned_location();
	while ($pinned = sqlsrv_fetch_array($find_pinned_location, SQLSRV_FETCH_ASSOC)) {
		$new_pinned_lat = $pinned["pinned_latitude"];
		$new_pinned_lng = $pinned["pinned_longitude"];
		$new_street_address = $pinned["street_address"];
	}
	
		$new_nearest_shop = get_nearest_shop_code();
        
//--------------------------------------end of map information-------------------------------------------------------------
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
    <style>
    #tabs {
        overflow: hidden;
        background-color: #fff;
        padding-top: 10px;
    }

    /*Head area*/
    #tabs .head {
        display: inline-block;
        width: 100%;
        box-shadow: 0 1px 2px 1px #e3e6eb;
    }

    #tabs .head ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    #tabs .head li {
        float: left;
        border: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 13px;
        color: #000;
    }

    /*Head area active tab*/
    #tabs li.active {
        border-bottom: darkgreen solid 2px;
    }

    /*Content area*/
    #tabs .content>div {
        display: none;
        color: #000;
    }

    /*Content area active tab*/
    #tabs .content>div.active {
        display: block;
    }

    .blink {
        animation: blink 2s steps(5, start) infinite;
        -webkit-animation: blink 1s steps(5, start) infinite;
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

    .elevate {
        box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
    }

    /*End*/
    </style>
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
            <div class="back-button"><a
                    href="checkout.php?total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>"><i
                        class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['ChooseDeliveryTime']; ?></h6>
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
        <div class="container" style="padding-left: 0;padding-right: 0">
            <!-- Cart Wrapper-->
            <div class="mt-5">

                <div class="card cart-amount-area" style="border-radius: 0;box-shadow: none;">
                    <?php if ($_GET["type"] == "Deliver") { ?>
                    <div class="card-body d-flex align-items-center justify-content-between"
                        style="padding: 0 1.25rem;">
                        <h6 class="total-price mb-0">
                            <span style="font-size: 13px;font-weight: normal"><?php echo $lang["deliverTo"]; ?></span> <br>
                            <!-- <span style="font-size: 12px"><?php echo $_GET["street_address"]; ?></span> -->
                            <span style="font-size: 12px"><?php echo $new_street_address; ?></span>
                        </h6>

                        <h6 class="total-price mb-0">
                            <!-- <a href="deliveryCheckout.php?location=<?php echo $_GET["location"]; ?>&shop=<?php echo $_GET["shop"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>">
                                <span style="font-size: 13px"><?php echo $lang["chooseDeliveryLocation"]; ?></span>
                            </a> -->
                            <!-- <a style="border: 1px solid green; margin-top: 10px; display: inline-block; padding: 2px 10px; border-radius: 10px;"
                                class="elevate" href="javascript:void(0);" id="lnk_map" onclick="checkoutBtnMap()">
                                <span style="font-size: 14px"><i class="fa fa-map-marker mx-2 blink"
                                        style="font-size: 18px"
                                        aria-hidden="true"></i><?php echo $lang["chooseDeliveryLocation"]; ?></span>
                            </a> -->
                        </h6>

                    </div>
                    <?php } else { ?>
                    <div class="card-body d-flex align-items-center justify-content-between"
                        style="padding: 0 1.25rem;">
                        <h6 class="total-price mb-0">
                            <span
                                style="font-size: 13px;font-weight: normal"><?php echo $lang["youAreNearestTo"]; ?></span>
                            <span style="font-size: 12px"><?php if($_SESSION['lang'] == 'en'){ echo find_shop_by_id($_GET["shop"])["title_en"]; } else { echo find_shop_by_id($_GET["shop"])["title_en"]; }?></span>
                            <!-- <span style="font-size: 12px"><?php echo find_shop_by_id($new_nearest_shop)["title_en"]; ?></span> -->

                        </h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-between"
                        style="padding: 0 1.25rem;">

                        <div class="total-price mb-0 row text-center">
                            <a style="border: 1px solid green; margin-top: 10px; display: inline-block; padding: 8px 10px; background: #158467; color: white; border-radius: 0px;"
                                class="elevate col"
                                href="checkCart.php?location=<?php echo $_GET["location"]; ?>&shop=<?php echo $_GET["shop"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>&lat=<?php echo $_GET["lat"]; ?>&lng=<?php echo $_GET["lng"]; ?>&street_address=<?php echo $_GET["street_address"]; ?>">
                                <i class="fa fa-list blink" aria-hidden="true"></i>
                                <span
                                    style="font-size: 11px; vertical-align: middle; text-transform: uppercase;"><?php echo $lang['checkItemAvailability']; ?></span>
                            </a>

                            <a style="border: 1px solid green; margin-top: 10px; display: inline-block; padding: 8px 10px; background: #158467; color: white; border-radius: 0px;"
                                class="ml-1 elevate col"
                                href="checkCart.php?location=<?php echo $_GET["location"]; ?>&shop=<?php echo $_GET["shop"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>&lat=<?php echo $_GET["lat"]; ?>&lng=<?php echo $_GET["lng"]; ?>&street_address=<?php echo $_GET["street_address"]; ?>">
                                <i class="fa fa-university blink" aria-hidden="true"></i>
                                <span
                                    style="font-size: 11px; text-transform: uppercase;"><?php echo $lang['changeShopLocation']; ?></span>
                            </a>
                        </div>

                        <?php } ?>

                    </div>

                </div>
                <form id="mainForm" name="mainForm">
                    <div id="tabs">
                        <div class="head">
                            <ul>
                                <li class="active"><?php echo $lang["today"]?></li>
                                <li><?php echo $lang["tomorrow"]?></li>
                            </ul>
                        </div>

                        <div class="content">

                            <div class="active">

                                <?php
                            if ($_GET["type"] == "Pickup") {
                                $var2 = strtotime(date('H:00')) + 60 * 60;
                                $var = date('H:i', $var2);
                                $hour = strtotime($var) + 60 * 60;
                                $hourTime = date('H:i', $hour);
                                $nexthour = strtotime($hourTime) + 60 * 60;
                                $nextHourTime = date('H:i', $nexthour);

                                while (strtotime($hourTime) < strtotime("19:00")) {
                                    ?>
                                <div class="card-body d-flex align-items-center justify-content-between"
                                    style="padding: 5px 10px;border-bottom: 1px lightgrey solid">
                                    <label class="d-flex justify-content-between" style="width: 100%"
                                        for="TP<?php echo $hourTime; ?>">
                                        <?php echo $hourTime . "-" . $nextHourTime ?>
                                        <span>
                                            <label for="TP<?php echo $hourTime; ?>"><?php echo $lang['etb']; ?> 00.00
                                                <input id="TP<?php echo $hourTime; ?>" type="radio"
                                                    value="TD<?php echo $hourTime . "-" . $nextHourTime ?>"
                                                    name="today">
                                            </label>
                                        </span>
                                    </label>
                                </div>

                                <?php
                                    $hour = strtotime($hourTime) + 60 * 60;
                                    $hourTime = date('H:i', $hour);
                                    $nexthour = strtotime($hourTime) + 60 * 60;
                                    $nextHourTime = date('H:i', $nexthour);
                                }
                            } elseif ($_GET["type"] == "Deliver") {
                                $count = 1;

                                while ($row = sqlsrv_fetch_array($today_range, SQLSRV_FETCH_ASSOC)) {

                                    $var2 = strtotime(date('H:00')) + 60 * 60;
                                    $var = date('H:i', $var2);

                                    $hour = strtotime(substr($row['time_range'], 0, 5));
                                    $hourTime = date('H:i', $hour);

                                    if (strtotime($hourTime) > strtotime($var)) {
                                        $price = $row['price'];
                                        if ($count < 3) {
                                            $price = $price + 50;
                                            $count++;
                                        }
                                        ?>
                                <div class="card-body d-flex align-items-center justify-content-between"
                                    style="padding: 5px 10px;border-bottom: 1px lightgrey solid">
                                    <label class="d-flex justify-content-between" style="width: 100%"
                                        for="TD<?php echo $hourTime; ?>">
                                        <?php echo $row['time_range']; ?>
                                        <span>
                                            <label for="TD<?php echo $hourTime; ?>">
                                                <?php echo $lang['etb'] . " " . $price ?>
                                                <input type="radio" id="TD<?php echo $hourTime; ?>"
                                                    value="TD<?php echo $row['time_range'] . ' / ' . $lang['etb'] . $price ?>"
                                                    name="today">
                                            </label>
                                        </span>
                                    </label>
                                </div>

                                <?php }
                                }
                            } ?>

                            </div>

                            <div>

                                <?php
                            if ($_GET["type"] == "Pickup") {
                                $hour = strtotime("07:00");
                                $hourTime = date('H:i', $hour);
                                $nexthour = strtotime($hourTime) + 60 * 60;
                                $nextHourTime = date('H:i', $nexthour);

                                while (strtotime($hourTime) < strtotime("19:00")) {
                                    ?>
                                <div class="card-body d-flex align-items-center justify-content-between"
                                    style="padding: 5px 10px;border-bottom: 1px lightgrey solid">
                                    <label
                                        for="TWP<?php echo $hourTime; ?>"><?php echo $hourTime . "-" . $nextHourTime ?></label>
                                    <span>
                                        <label for="TWP<?php echo $hourTime; ?>"><?php echo $lang['etb'];?>
                                            00.00</label>
                                        <input type="radio" id="TWP<?php echo $hourTime; ?>"
                                            value="TW<?php echo $hourTime . "-" . $nextHourTime ?>" name="today">
                                    </span>
                                </div>
                                <?php
                                    $hour = strtotime($hourTime) + 60 * 60;
                                    $hourTime = date('H:i', $hour);
                                    $nexthour = strtotime($hourTime) + 60 * 60;
                                    $nextHourTime = date('H:i', $nexthour);
                                }
                            } elseif ($_GET["type"] == "Deliver") {

                                while ($row = sqlsrv_fetch_array($tomorrow_range, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                <div class="card-body d-flex align-items-center justify-content-between"
                                    style="padding: 5px 10px;border-bottom: 1px lightgrey solid">
                                    <label class="d-flex justify-content-between" style="width: 100%"
                                        for="TWD<?php echo $hourTime; ?>">
                                        <?php echo $row['time_range']; ?>
                                        <span>
                                            <label for="TWD<?php echo $hourTime; ?>">
                                                <?php echo $lang['etb'] . " " . $row['price'] ?>
                                                <input type="radio" id="TWD<?php echo $hourTime; ?>"
                                                    value="TW<?php echo $row['time_range'] . ' / ' . $lang['etb'] . $row['price'] ?>"
                                                    name="today">
                                            </label>
                                        </span>
                                    </label>
                                </div>

                                <?php }
                            } ?>


                            </div>

                        </div>
                    </div>
                </form>

                <div style="text-align:center;margin-left:-200px">
                    <button hidden type="button" id="confirm" onclick="checkoutBtn()"
                        class="add2cart-notification btn btn-warning "
                        style="padding: 0;font-size: 15px;height: 35px;width:200px">
                        <!-- Book Slot -->
                        <?php echo $lang['bookSlot']; ?>
                    </button>
                </div>

            </div>
        </div>
        <input id="availability" type="hidden" value="<?php echo intval(checkMinCartAvailable($_GET['shop']))?>">
        <input id="combosInCart" type="hidden"
            value="<?php if(find_combo_in_cart_by_user_id($_SESSION['customer_id'])) echo 1; else echo 0;?>">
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
        $("#tabs > .head > ul > li").click(function(e) {
            $(this).addClass("active");
            $(this).siblings().removeClass("active");
            index = $(this).index();

            $("#tabs > .content > div").removeClass("active");
            $("#tabs > .content > div:nth-child(" + (index + 1) + ")").addClass("active");
        });

        document.mainForm.onclick = function() {
            var avail = document.getElementById('availability').value;
            var combosInCart = document.getElementById('combosInCart').value;
            if (avail == 0 && combosInCart == 0) {
                $('#cartStatus').html(
                    '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #770000;z-index: 1000;' +
                    'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">Check Item Availability!</h4></div>'
                    );
                $('#cartStatus').fadeIn(1000).delay(3000).queue(function() {

                    $('#cartStatus').fadeOut(1000);
                    $(this).dequeue();

                });
                return;
            }
            var loc = document.getElementById('confirm');
                    loc.removeAttribute("hidden");
            // $type = "<?php echo $_GET["type"];?>";
            // if ($type == "Deliver") {
            //     <?php if(isset($_GET["from_map"])){ ?>
            //     var dtime = document.querySelector('input[name = today]:checked').value;
            //     if (dtime != "") {
            //         var loc = document.getElementById('confirm');
            //         loc.removeAttribute("hidden");


            //     } else {

            //     }
            //     <?php } else {  ?>

            //     checkoutBtnMapError();

            //     <?php } ?>
            // } else {
            //     var dtime = document.querySelector('input[name = today]:checked').value;
            //     if (dtime != "") {
            //         var loc = document.getElementById('confirm');
            //         loc.removeAttribute("hidden");


            //     } else {

            //     }
            // }


        };

        function checkoutBtn() {
            $loc = "<?php echo $_GET["location"];?>";
            $balance = "<?php echo $_GET["amount"];?>";
            $totals = "<?php echo $_GET["total"];?>";
            $type = "<?php echo $_GET["type"];?>";
            $shop = "<?php echo $_GET["shop"];?>";
            //$lat = "<?php echo $_GET["lat"];?>";
            //$lng = "<?php echo $_GET["lng"];?>";
            //$street_address = "<?php echo $_GET["street_address"];?>";
            // $shop = "<?php echo $new_nearest_shop; ?>"; 
            $lat = "<?php echo $new_pinned_lat; ?>";
            $lng = "<?php echo $new_pinned_lng; ?>";
            $street_address = "<?php echo $new_street_address; ?>";

            $CDtime = document.querySelector('input[name = today]:checked').value;
            $dt = $CDtime.substring(0, 2);
            $CDdate = "";

            if ($dt == "TD") {
                $CDdate = "Today";
                $CDtime = $CDtime.replace("TD", "");
            } else {
                $CDdate = "Tomorrow";
                $CDtime = $CDtime.replace("TW", "");
            }

            $new_lat = "<?php echo $_GET["lat"];?>";
            $new_lng = "<?php echo $_GET["lng"];?>";
            $new_street_address = "<?php echo $_GET["street_address"];?>";

            $.ajax({
                url: "addToCart.php",
                data: {
                    type: $type,
                    lat: $new_lat,
                    lng: $new_lng,
                    street_address: $new_street_address
                },
                method: "POST",
                success: function(rt) {
                    if ($shop != "" && $balance != "")
                        window.open("payment-information.php?type=" + $type + "&total=" + $totals +
                            "&location=" + $loc + "&amount=" + $balance + "&shope=" + $shop + "&CDtime=" +
                            $CDtime + "&CDdate=" + $CDdate + "&lat=" + $lat + "&lng=" + $lng +
                            "&street_address=" + $street_address, "_self");

                }
            });

        }

        function checkoutBtnMap() {
            //--------------------------------------temporary solution for the location permission------------------------------------------
            $loc = "<?php echo $_GET["location"];?>";
            $balance = "<?php echo $_GET["amount"];?>";
            $totals = "<?php echo $_GET["total"];?>";
            $type = "<?php echo $_GET["type"];?>";
            $shop = "<?php echo $_GET["shop"];?>";
            $lat = "<?php echo $_GET["lat"];?>";
            $lng = "<?php echo $_GET["lng"];?>";
            $street_address = "<?php echo $_GET["street_address"];?>";


            if ($shop != "" && $balance != "")
                window.open("map_location.php?type=" + $type + "&total=" + $totals + "&location=" + $loc + "&amount=" +
                    $balance + "&shope=" + $shop + "&lat=" + $lat + "&lng=" + $lng + "&street_address=" +
                    $street_address, "_self");

            //--------------------------------------end of temporary solution for the location permission-----------------------------------
            //alert("hello");
            if (location.hostname === "localhost" || location.protocol === "https:" || location.hostname ===
                "127.0.0.1") {

                //geoLocate();


            } else {
                // saveDefault();
            }
        }

        //--------------------------------------------start of the map subsidiary functions---------------------------------------------------------------------
        function saveDefault() {
            var url_default =
                'includes/location_model.php?add_current_location=yes&lat=9.03656398935584&lng=38.75231622169598';
            $.post(url_default, {}, function() {
                $loc = "<?php echo $_GET["location"];?>";
                $balance = "<?php echo $_GET["amount"];?>";
                $totals = "<?php echo $_GET["total"];?>";
                $type = "<?php echo $_GET["type"];?>";
                $shop = "<?php echo $_GET["shop"];?>";
                $lat = "<?php echo $_GET["lat"];?>";
                $lng = "<?php echo $_GET["lng"];?>";
                $street_address = "<?php echo $_GET["street_address"];?>";


                if ($shop != "" && $balance != "")
                    window.open("map_location.php?type=" + $type + "&total=" + $totals + "&location=" + $loc +
                        "&amount=" + $balance + "&shope=" + $shop + "&lat=" + $lat + "&lng=" + $lng +
                        "&street_address=" + $street_address, "_self");


            });
            find_street_address(9.03656398935584, 38.75231622169598);

        }

        function saveCurrentLocation(latitude, longitude) {

            var url = 'includes/location_model.php?add_current_location=yes&lat=' + latitude + '&lng=' + longitude;

            $.post(url, {}, function(data) {
                //console.log(data);
                $loc = "<?php echo $_GET["location"];?>";
                $balance = "<?php echo $_GET["amount"];?>";
                $totals = "<?php echo $_GET["total"];?>";
                $type = "<?php echo $_GET["type"];?>";
                $shop = "<?php echo $_GET["shop"];?>";
                $lat = "<?php echo $_GET["lat"];?>";
                $lng = "<?php echo $_GET["lng"];?>";
                $street_address = "<?php echo $_GET["street_address"];?>";


                if ($shop != "" && $balance != "")
                    window.open("map_location.php?type=" + $type + "&total=" + $totals + "&location=" + $loc +
                        "&amount=" + $balance + "&shope=" + $shop + "&lat=" + $lat + "&lng=" + $lng +
                        "&street_address=" + $street_address, "_self");

            });
            find_street_address(latitude, longitude);
        }



        function find_street_address(lat, lng) {

            const KEY = "AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs";
            var LAT = lat;
            var LNG = lng;

            let url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' + LAT + ',' + LNG + '&key=' + KEY +
            '';


            fetch(url)
                .then(response => response.json())
                .then(data => {

                    console.log(data)
                    let parts = data.results[2].address_components[0];
                    var url = 'includes/location_model.php?update_street_address=yes&street_address=' + parts
                        .long_name;
                    $.post(url, {}, function(data) {
                        //alert("done");
                    });

                })
                .catch(err => console.warn(err.message));

            //----------------------------------------------------redirect page-----------------------------------------------------
        }

        //-------------------------------------------end of the map subsidiary functions---------------------------------------------------------------------
        //-----------------------------------the new geo location function -------------------------------------------------------------
        function geoLocate() {

            if (navigator.geolocation) {

                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                // alert("Geolocation is not supported by this browser.");
                saveDefault();
            }
        }

        function showPosition(position) {
            //alert("inserted");
            saveCurrentLocation(position.coords.latitude, position.coords.longitude);

        }

        function showError(error) {
            //alert("show");
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    //alert("User denied the request for Geolocation.");
                    saveDefault();
                    break;
                case error.POSITION_UNAVAILABLE:
                    //alert("Location information is unavailable.");
                    saveDefault();
                    break;
                case error.TIMEOUT:
                    //alert("The request to get user location timed out.");
                    saveDefault();
                    break;
                case error.UNKNOWN_ERROR:
                    //alert("An unknown error occurred.");
                    saveDefault();
                    break;
            }
        }
        //-----------------------------------end of the new geo location function -------------------------------------------------------------




        //-----------------------------end of geo location function ----------------------------------------------------------------------
        //-----------------------------end of geo location function ----------------------------------------------------------------------

        $('#cartStatus').html(
            '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;' +
            'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">Please tell us your Delivery Location</h4></div>'
            );
        $('#cartStatus').css('display', 'none');

        function checkoutBtnMapError() {
            //alert("error");

            $('#cartStatus').fadeIn(1000).delay(3000).queue(function() {

                $('#cartStatus').fadeOut(1000);
                $(this).dequeue();

            });

        }
        </script>
</body>

</html>