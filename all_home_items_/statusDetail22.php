<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$order = null;
$single_order = null;
$c_cart = null;
if (isset($_SESSION["customer_id"])) {
    $order = find_order_list_by_order_id($_GET["id"]);
    $single_order = find_single_order_by_order_id($_GET["id"], $_SESSION["customer_id"]);
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
}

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


$total = 0;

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

    <!-- Web App Manifest-->
    <link rel="manifest" href="manifest.json">
    <style>
    .status-wrapper {
        padding: 0px 18px 0 0px;
    }

    ul.timeline {
        list-style-type: none;
        position: relative;
    }

    ul.timeline:before {
        content: ' ';
        background: green;
        display: inline-block;
        position: absolute;
        left: 29px;
        width: 2px;
        height: 100%;
        z-index: 400;
    }

    ul.timeline>li {
        margin: 20px 0;
        padding-left: 20px;
    }

    ul.timeline>li:before {
        content: ' ';
        background: white;
        display: inline-block;
        position: absolute;
        border-radius: 50%;
        border: 3px solid var(--bullet-color);
        left: 20px;
        width: 20px;
        height: 20px;
        z-index: 400;
    }

    ul.timeline>li.completed:before {
        content: ' ';
        background: green;
        display: inline-block;
        position: absolute;
        border-radius: 50%;
        border: 3px solid var(--bullet-color);
        left: 20px;
        width: 20px;
        height: 20px;
        z-index: 400;
    }

    .deemphesize {
        font-size: 12px;
        color: black;
    }

    .section-headers {
        font-weight: bold;
        font-size: 15px;
    }

    .timeline-description {
        font-size: 13px;
        font-weight: bold;
    }

    .pending-timeline-item {
        color: grey;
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

    ul.timeline.last:before {
        border: Transparent;
    }
    </style>
    <!-- Stylesheet-->
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light text-dark">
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
            <div class="back-button"><a href="my-order.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">Order Status</h6>
            </div>
            <!-- Navbar Toggler-->
            <div class="suha-navbar-toggler d-flex justify-content-between flex-wrap" id="suhaNavbarToggler">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
    <?php
    while ($row = sqlsrv_fetch_array($single_order, SQLSRV_FETCH_ASSOC)) {
        ?>
    <div class="status-wrapper">
        <div style="margin-top: 80px;">
        </div>
        <div class="pl-3 font-weight-bold section-headers" style="margin-bottom:-10px">Order Information</div>
        <div class="card-body">
            <div class="row row-bottom-margin">
                <div class="col-5 deemphesize">Order No.</div>
                <div class="col-7 deemphesize">#<?php echo $row["order_id"] ?></div>
            </div>
            <div class="row row-bottom-margin">
                <div class="col-5 deemphesize">Order Date</div>
                <div class="col-7 deemphesize"> <?php $string=$row["date_time"]->format('Y-m-d'); echo $string; ?></div>
            </div>
            <div class="row row-bottom-margin">
                <div class="col-5 deemphesize">No. of Items</div>
                <div class="col-7 deemphesize"><?php echo $_GET["items"] ?></div>
            </div>
            <div class="row row-bottom-margin">
                <div class="col-5 deemphesize">Total Amount</div>
                <div class="col-7 deemphesize"><?php echo $_GET["total"] ?> ETB</div>
            </div>
        </div>
        <?php 
        $status = find_single_status_by_code($row["status"]);
        $pickShipText = ($row["delivery_method"] === "Deliver") ? find_single_status_by_name_pick("picked")["name_deliver"] : find_single_status_by_name_pick("picked")["name_pick"];
        $pickShipActionText = ($row["delivery_method"] === "Deliver") ? "Delivery" : "Picking";
        
        $openId = find_single_status_by_name_pick("open")["id"];
        $paymentConfirmedId = find_single_status_by_name_pick("payment confirmed")["id"];
        $assignedId = find_single_status_by_name_pick("assigned")["id"];
        $preparingId = find_single_status_by_name_pick("preparing")["id"];
        $readyId = find_single_status_by_name_pick("ready")["id"];
        $pickedId = find_single_status_by_name_pick("picked")["id"];
        $deliveredId = find_single_status_by_name_pick("delivered")["id"];
        
        ?>


        <div class="pl-3 mt-4 font-weight-bold section-headers" style="margin-bottom:-10px">Status Detail - Timeline
        </div>
        <ul class="timeline">
            <li class="<?php if($status["id"] >= $openId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $openId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $openId) { ?> pending-timeline-item <?php } ?>"
                    href="#">1. Recieved</a>
                <?php if($status["id"] >= $openId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>Order has been recieved by the operators.</p>
                <?php } ?>
            </li>
            <li class="<?php if($status["id"] >= $paymentConfirmedId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $paymentConfirmedId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $paymentConfirmedId) { ?> pending-timeline-item <?php } ?>"
                    href="#">2. Payment Confirmed</a>
                <?php if($status["id"] >= $paymentConfirmedId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>Your payment has been successfully confirmed.</p>
                <?php } else if($status["id"] == $openId) {?>
                <i class="fa fa-dot-circle-o blink deemphesize"></i>
                <!-- <br><sub class="deemphesize">(waiting...)</sub> -->
                <?php } ?>
            </li>
            <li class="<?php if($status["id"] >= $assignedId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $assignedId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $assignedId) { ?> pending-timeline-item <?php } ?>"
                    href="#">3. Assigned</a>
                <?php if($status["id"] >= $assignedId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>
                    <?php if($row["delivery_method"] === "Deliver") { ?>
                    <span>Your order has been successfully assigned to<span>
                            <?php } else { ?>
                            <span>You have chosen <span>
                                    <?php } ?>
                                    <Strong><?php echo find_shop_by_id($row['location'])['title_en']?></strong>
                                    <?php if($row["delivery_method"] != "Deliver") { ?>
                                    <span> as your pickup location. <span><?php } else { ?>.
                                            <?php } ?>
                </p>
                <?php } else if($status["id"] == $paymentConfirmedId) {?>
                <i class="fa fa fa-dot-circle-o blink deemphesize"></i>
                <!-- <br><sub class="deemphesize">(waiting)</sub> -->
                <?php } ?>
            </li>
            <li class="<?php if($status["id"] >= $preparingId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $preparingId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $preparingId) { ?> pending-timeline-item <?php } ?>"
                    href="#">4. Preparing</a>
                <?php if($status["id"] >= $preparingId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p><strong><?php echo find_shop_by_id($row['location'])['title_en']?></strong> is preparing your basket
                    for
                    <?php echo $pickShipActionText ?>.</p>
                <?php } else if($status["id"] == $assignedId) {?>
                <i class="fa fa fa-dot-circle-o blink deemphesize"></i>
                <?php }  ?>
            </li>
            <li class="<?php if($status["id"] >= $readyId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $readyId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $readyId) { ?> pending-timeline-item <?php } ?>"
                    href="#">5. Basket ready</a>
                <?php if($status["id"] >= $readyId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>Your basket is ready for <?php echo $pickShipActionText ?>.</p>
                <?php } else if($status["id"] == $preparingId) {?>
                <i class="fa fa fa-dot-circle-o blink deemphesize"></i>
                <!-- <br><sub class="deemphesize">(waiting)</sub> -->
                <?php } ?>
            </li>
            <li class="<?php if($status["id"] >= $pickedId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $pickedId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $pickedId) { ?> pending-timeline-item <?php } ?>"
                    href="#">6. Order is <?php echo $pickShipText?></a>
                <?php if($status["id"] >= $pickedId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>Your basket is marked as <?php echo $pickShipText ?>.</p>
                <?php } else if($status["id"] >= $readyId) {?>
                <i class="fa fa fa-dot-circle-o blink deemphesize"></i>
                <!-- <br><sub class="deemphesize">(waiting)</sub> -->
                <?php } ?>
            </li>
            <li class="<?php if($status["id"] >= $deliveredId) { ?> completed <?php }?>"
                style="<?php if($status["id"] >= $deliveredId) { ?> --bullet-color:green <?php } else {?> --bullet-color:green <?php } ?>">
                <a class="timeline-description <?php if($status["id"] < $deliveredId) { ?> pending-timeline-item <?php } ?>"
                    href="#">7. Order Delivered</a>
                <?php if($status["id"] == $deliveredId) { ?>
                <i class="fa fa-check-circle-o"></i>
                <p>Your basket is marked as delivered.</p>
                <?php } else if($status["id"] >= $pickedId) {?>
                <i class="fa fa fa-dot-circle-o blink deemphesize"></i>
                <!-- <br><sub class="deemphesize">(waiting)</sub> -->
                <?php } ?>
            </li>
        </ul>
        <div class="text-center my-3 px-5">
            <a class="btn btn-warning btn-block" style="margin-left:7px"
                href="orderDetail.php?id=<?php echo $row["order_id"]; ?>">View Order Detail</a>
        </div>

        <div style="margin-top: 100px;">
        </div>
    </div>
    <?php }?>
    <!-- Sidenav Black Overlay-->
    <div class="sidenav-black-overlay"></div>

    <?php
        require_once("sidenav.php");
    ?>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
    <!-- Footer Nav-->
    <div class="footer-nav-area" id="footerNav">
        <div class="container h-100 px-0">
            <div class="suha-footer-nav h-100">
                <ul class="h-100 d-flex align-items-center justify-content-between pl-0">
                    <li class="active"><a href="home.php"><i class="fa fa-home"></i>Home</a></li>
                    <li><a href="#" data-toggle="modal" data-target="#myModal1"><i class="fa fa-search"></i>Search</a>
                    </li>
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
                            <span>Cart</span>
                        </a>
                    </li>
                    <li><a href="settings.php"><i class="fa fa-cog"></i>Settings</a></li>
                </ul>
            </div>
        </div>
    </div><?php require_once("footer.php"); ?>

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