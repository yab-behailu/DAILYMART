<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
include 'security.php';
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

<body style="background: #fff;">
    <!-- Preloader-->
    <div class="preloader" id="preloader">
        <div class="spinner-grow text-secondary" role="status">
            <div class="sr-only">Loading...</div>
        </div>
    </div>
    <!-- Order/Payment Success-->
    <div class="mt-5"></div>
    <div style="position: relative;">

        <img style="position: absolute; top: 0; right: 0; z-index: 10;" class="d-block mb-1" src="img/abyssinia1.png" alt="">
        <div class="order-success-wrapper" style="background: #fff; margin-top: -0px;">
            <div class="content" style="width: inherit; display: block !important;">
            
            <hr>
            <h4><?php echo $lang['paymentDetails']; ?></h4>
            <div class="">
                <?php echo $lang['totalAmountToBePaid']; ?>
            <div class="text-center text-dark font-weight-bold" style="font-size: 20px"><?php $amt_ = floatval($_GET['amount']); $amt_ = number_format($amt_, 2); echo $lang['etb'] . ' ' . $amt_; ?></div> 
            
        </div>
        <div class="container">
            <div class="mb-4 text-dark">
                    <!-- Amount: <span class="font-weight-bold" style=" font-size: 14px;"><?php echo $_GET['currency'] . ' ' . $amt_; ?></span> -->
                </div>
            </div>
            <form id="payment_confirmation" action="https://secureacceptance.cybersource.com/pay" method="post">
                <?php
                    foreach($_REQUEST as $name => $value) {
                        $params[$name] = $value;
                    }
                ?>
                <?php
                        foreach($params as $name => $value) {
                            echo "<input type=\"hidden\" id=\"" . $name . "\" name=\"" . $name . "\" value=\"" . $value . "\"/>\n";
                        }
                        echo "<input type=\"hidden\" id=\"signature\" name=\"signature\" value=\"" . sign($params) . "\"/>\n";
                    ?>
                <input class="btn btn-block btn-success" type="submit" id="submit" value="<?php echo $lang["proceedToPayment"]; ?>" />
                <div class="text-left mt-3 row">
                    <div class="col-1">
                        <i class="fa fa-info-circle text-dark" aria-hidden="true" style="font-size:18px;"></i>
                    </div>
                    <div class="col-11">
                        <?php echo $lang['anEquivalentAmount']; ?> <strong class="text-dark"><?php echo $lang['etb'] . ' ' . $amt_; ?> </strong> <?php echo $lang['willDeductFrom'];?>    
                    </div>
                </div>
            </form>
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
    <script src="js/default/active.js"></script>
    <script src="js/pwa.js"></script>
</body>

</html>