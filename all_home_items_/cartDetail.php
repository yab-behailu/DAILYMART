<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$c_cart = null;
$cart_content = null;
// $order = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart_content = find_all_cart_by_customer($_SESSION["customer_id"]);
    // $order = find_order_list_by_order_id($_GET["id"]);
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


    <!-- Stylesheet-->
    <link rel="stylesheet" href="style.css">
    <!-- Web App Manifest-->
    <link rel="manifest" href="manifest.json">
	 <style>
            .alnright { text-align: right; .space {margin-top: 20px;}
            tr.noBorder td {
                border: 0;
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
        <div class="back-button"><a href="payment-information.php?CDdate=<?php echo $_GET["CDdate"]; ?>&CDtime=<?php echo $_GET["CDtime"]; ?>&location=<?php echo $_GET["location"]; ?>&shope=<?php echo $_GET["shop"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>&lat=<?php echo $_GET["lat"]; ?>&lng=<?php echo $_GET["lng"]; ?>&street_address=<?php echo $_GET["street_address"]; ?>"><i class="lni lni-arrow-left"></i></a></div>
        <!-- Page Title-->
        <div class="page-heading">
            <h6 class="mb-0">My Cart info</h6>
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
    <div class="container">
        <!-- Checkout Wrapper-->

        <div class="checkout-wrapper-area py-3">

            <!-- Billing Address-->
            <div class="billing-information-card mb-3">
                <div class="card billing-information-title-card bg-success">
                    <div class="card-body">
                        <h6 class="text-center mb-0 text-white">Cart Detail Information</h6>
                    </div>
                </div>
                <div class="card user-data-card">
                    <div class="card-body">
                        <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">No</th>
                            <th scope="col">Item</th>
                            <th scope="col">Qty</th>
                            <th scope="col" class='alnright'>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 0;
                        $total_price = 0;
                        while ($row = sqlsrv_fetch_array($cart_content, SQLSRV_FETCH_ASSOC)) {
                            $total_price += $row["total_price"];
                            $k++;
                            ?>
                            <tr>
                            <th scope="row">
                                <?php echo $k ?>
                            </th>
                            <td><?php echo $row["item_description"]; ?></td>
                            <td ><?php echo $row["qty"]; ?></td>
                            <td class='alnright font-weight-bold'><?php echo $row["total_price"]; ?></td>
                            </tr>
                            <?php
                        } ?>
                        <tr class="noBorder">
                            <td style="visibility: hidden;"></td>
                            <td style="visibility: hidden;"></td>
                            
                            <td style="border: 0px !important;" class='alnright'> TOTAL </td>
                            <td class='alnright font-weight-bold' ><?php echo $total_price."<br>";?></td>
                        </tr>
                        </tbody>
                        </tbody>
                        </table>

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
                <li class="active"><a href="home.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="#" data-toggle="modal" data-target="#myModal1"><i class="fa fa-search"></i>Search</a></li>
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