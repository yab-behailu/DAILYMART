<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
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

<body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
        <div class="spinner-grow text-secondary" role="status">
            <div class="sr-only">Loading...</div>
        </div>
    </div>
    <!-- Order/Payment Success-->
    <div class="order-success-wrapper" style="background: #fff;">
        <div class="content"><i class="lni lni-checkmark-circle" style="color: #187844;"></i>
            <h5 style="color: #187844;"><?php echo $lang['paymentDone']; ?></h5>

            <p style="color: #187844;"><?php echo $lang['weWillNotify']; ?>
                <?php echo art_message(); ?></p>
            <?php if(isset($_SESSION["art_error"])) echo $_SESSION["art_error"] ?></p>
            <!--<img src="img/dashen.png"/> <br>-->
            <a class="btn btn-warning mt-3" href="home.php" id="lnk_buy_again"><?php echo $lang['buyAgain']; ?></a><br>
            <img id="img_sending" src="admin/user_images/sending.gif" style="margin-top:10px;" width=30 height=30 />
        </div>
    </div>
    <!-- All JavaScript Files-->

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-1.11.3.min.js"></script>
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
    $('#lnk_buy_again').attr("href", "javascript:void(0)");

    // <?php //if (isset($_GET['from']) && $_SESSION['customer_id'] != 97) { ?>
    <?php if (isset($_GET['from'])) { ?>
    //alert("hello");

    url_sms = "sms_sender.php";
    $.post(
        url_sms, {
            // phone_number: "+251929122145" , 
            phone_number: "<?php echo $_GET['mobile']; ?>",
            message: "<?php echo $_GET['message']; ?>",
            type: "<?php echo $_GET['type']; ?>"
        },
        function(data) {
            // $.post(url_sms,
            //     {
            //         phone_number: "251900307701", 
            //         message: "<?php echo $_GET['message']; ?>"},
            //         function(data){
            //         alert(data);
            $('#lnk_buy_again').attr('href', 'home.php');
            $('#img_sending').hide();
        }
    );

    <?php } ?>
    </script>

</body>


</html>