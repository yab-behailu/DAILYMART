<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$c_cart = null;
$order = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $order = find_order_by_order_id($_SESSION["customer_id"]);
}

$total = 0;

function status_code_to_string($order){
    $code = $order['status'];
    $status_string = "";
    if($code == 0){
        $status_string = "open";
    } else if($code == 1) {
        $status_string = "Delivered";
    } else if($code == 2) {
        $status_string = "Assigned to " . find_shop_by_id($order['location'])['title_en'];
    } else if($code == 3) {
        $status_string = "Picked";
    } else if($code == 4) {
        $status_string = "Shipped";
    }
    return $status_string;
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

    .page-content-wrapper {
        background: white;
    }

    .elevate {
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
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
            <div class="back-button"><a href="home.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['myOrderHistory']; ?> </h6>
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
        <div class="container">
            <div class="my-order-wrapper py-3">
                <!-- <span style="font-size:12px">Tap an order to see details, tap "view status" to see live status of a
                    pending order or tap "Delivered" to see details of the order status.</span> -->
                <span style="font-size:12px"><?php echo $lang['tapOrder']; ?></span>
                <div class="mt-3"></div>

                <!-- Single Order Status-->
                <?php while ($row = sqlsrv_fetch_array($order, SQLSRV_FETCH_ASSOC)) {
                if ($row["year"] != null || $row["year"] != "") {
                    ?>
                <div class="single-order-status">

                    <div class="container">
                        <div class="row">

                        </div>
                    </div>

                    <div class="mb-3 elevate">
                        <!-- <div class="card mb-3" style="background-color: #1ab565 !important"> -->
                        <!-- <div class="card mb-3" style="background-color: <?php if($row['status'] == 1) {?> #1ab565 <?php } else {?> #16a596 <?php }?> !important"> -->
                        <div class="container">
                            <div class="row">
                                <div class="col-7">
                                    <a href="orderDetail.php?id=<?php echo $row["order_id"]; ?>">
                                        <div class="card-body d-flex align-items-center">
                                            <?php if($row['status'] == 1) {?>
                                            <div class="order-icon">
                                                <i class="lni lni-checkmark-circle"></i>
                                            </div>
                                            <?php } else if($row['status'] == -1){?>
                                            <div class="order-icon">
                                                <i class="fa fa-close"></i>
                                            </div>
                                            <?php } else {?>
                                            <div class="order-icon">
                                                <i class="fa fa-dot-circle-o blink"></i>
                                            </div>
                                            <?php }?>
                                            <div class="order-status text-dark" style="font-size: 12px">
                                                <i class="fa fa-calendar"></i>
                                                <?php echo $row["year"] . "-" . $row["month"] . "-" . $row["day"]; ?>
                                                <span class="order-date text-dark" style="font-size: 11px">
                                                    <?php if($row["total"] > 1) { $amount = $lang['items']; } else { $amount = $lang['item']; }?>
                                                    <br>
                                                    <?php echo $row["total"] . " $amount "?>
                                                    <br>
                                                    <?php echo $row["total_price"] . " " .  $lang['etb']; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-5"
                                    style="<?php if(!(($row['status'] == 1) || ($row['status'] == -1))) {?> border-left: 1px solid #CCC <?php }?>">
                                    <a
                                        href="<?php if(!($row['status'] == -1)){?>statusDetail.php?id=<?php echo $row["order_id"]; ?>&items=<?php echo $row["total"]?>&total=<?php echo $row["total_price"];?><?php }?>">
                                        <?php if($row['status'] == -1) {?>
                                        <div class="mt-1" style="color:Transparent; ">
                                            status:
                                        </div>
                                        <div class="text-center">
                                            <span class="text-dark" style="font-size:12px"><?php echo 'Canceled'; ?></span>
                                            <i class="fa fa-close text-dark" style="font-size:12px"></i>
                                        </div>
                                        <?php } else if($row['status'] == 1) {?>
                                        <div class="mt-1" style="color:Transparent; ">
                                            status:
                                        </div>
                                        <div class="text-center">
                                            <span class=""
                                                style="font-size:12px"><?php echo $lang['delivered']; ?></span>
                                            <i class="fa fa-check " style="font-size:12px"></i>
                                        </div>
                                        <?php } else {?>
                                        <div class="mt-1" style="color:Transparent; ">
                                            status:
                                        </div>
                                        <div class="text-center">
                                            <span class=""
                                                style="font-size:12px"><?php echo $lang['viewStatus']; ?></span>
                                        </div>
                                        <?php }?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                }
            } ?>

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
                                $total_amt = 0.00;
                                if ($c_cart != null) {
                                    if ((sqlsrv_num_rows($c_cart) > 0) > 0) {
                                        $total_amt = floatval($total_carts['total']);
                                        $total_amt = number_format($total_amt, 2);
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
                            <span><?php if ($total_amt != 0) { echo $total_amt; } else { echo $lang['cart']; } ?></span>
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
    <script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
    </script>
</body>

</html>