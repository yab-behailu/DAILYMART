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
    <style>

        html,
        body {
            height: 100%;
        }
    </style>
</head>

<body style="background: #fff; display:flex; align-items:center;" >
    <!-- Preloader-->
    <div class="preloader" id="preloader">
        <div class="spinner-grow text-secondary" role="status">
            <div class="sr-only">Loading...</div>
        </div>
    </div>
    <!-- Order/Payment Success-->
    <!-- <div class="mt-5"></div> -->
    <!-- <div class="mt-5"></div> -->
    <div class="justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <img style="width:300px" class="d-block" src="admin/user_images/placeholder.png" alt="">
            </div>
        </div>
        <div class="text-center mt-0 pt-0" style="background: #fff;">
            <div class="content" style="width: inherit; display: block !important;">
                <!-- <hr class="mt-0 pt-0"> -->
                <h4><?php echo $lang['upgradeTitle']; ?></h4>
                <div class="">
                    <!-- <?php echo $lang['totalAmountToBePaid']; ?> -->
                    <!-- <div class="text-center text-dark font-weight-bold" style="font-size: 20px"><?php $amt_ = floatval($_GET['amount']); $amt_ = number_format($amt_, 2); echo $lang['etb'] . ' ' . $amt_; ?></div>  -->

                </div>
                <div class="container text-center justify-content-between">
                    <div class="mb-4 text-dark">
                        <div class='p-3 bg-light' style='border-top: 1px solid #EEE; border-bottom: 1px solid #EEE; '>
                            <i class='fa fa-info-circle' style="color: #006e52; font-size: 30px;"
                                aria-hidden='true'></i>
                            <span class='d-flex text-dark text-left'
                                style="font-size: 12px;"><?php echo $lang['aNewVersion']; ?></span>
                        </div>

                    </div>
                </div>
                <a class="btn btn-sm btn-success" href="https://apps.apple.com/us/app/daily-mini-mart/id1544218006"><i class='fa fa-apple mr-2' aria-hidden='true'></i><?php echo $lang["downloadFromApp"]; ?></a>
                <button  onClick = "openGooglePlay()" class="btn btn-sm btn-success" >
					<i class='fa fa-android mr-2' aria-hidden='true'></i>
					<?php echo $lang["downloadFromPlay"]; ?>
				</button>
            </div>
        </div>
        <!-- <div class="order-success-wrapper" style="background: #fff !important;"></div> -->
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
	<script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
	
	<script type="text/javascript">
		function openGooglePlay() {
			DailyAndroid.launchPlayStore();
			
		}
	</script>

</body>

</html>