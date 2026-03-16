<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$c_cart = null;
$fav_content = find_favorites_by_cart_id($_GET['id']);
// $order = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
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
    .alnright {
        text-align: right;

        .space {
            margin-top: 20px;
        }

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
            <div class="back-button"><a href="favorites.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">My Favorite info</h6>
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
            <!-- Checkout Wrapper-->

            <div class="checkout-wrapper-area py-3">

                <!-- Billing Address-->
                <div class="container bg-white mb-3 px-0">
                    <div class="bg-success p-3 m-0">
                        <div class="">
                            <h6 class="text-center mb-0 text-white">Favorite Detail Information</h6>
                        </div>
                    </div>
                    <div class="px-2">
                        <div class="container">
                            <a class="btn btn-sm btn-block" id="del-btn"
                                style="all:unset; color: red; font-weight: bold; font-size: 12px; cursor: pointer; "
                                onclick="deleteAll(<?php echo $_GET['id']; ?>);">
                                <i class="fa fa-trash" aria-hidden="true"></i>
                                Remove From Favorites
                            </a>
                        </div>
                        <div class="" id="emptyOnDelete">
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
                                        while ($row = sqlsrv_fetch_array($fav_content, SQLSRV_FETCH_ASSOC)) {
                                            $item = find_item_by_item_id($row['item_id']);
                                            $item_price = find_price_by_item_id($row["item_id"]);
                                            $total_price += floatval($item_price["price"]) * floatval($row['quantity']);
                                            $k++;
                                        ?>
                                    <tr>
                                        <th scope="row">
                                            <?php echo $k ?>
                                        </th>
                                        <td> <?php if($_SESSION['lang'] == 'en'  || trim($item["title_am"]) == ""){ echo $item["title_en"]; } else echo $item["title_am"];?></span>
                                        </td>
                                        <td><?php echo $row["quantity"]; ?></td>
                                        <td class='alnright font-weight-bold'>
                                            <?php echo number_format($total_price, 2); ?></td>
                                    </tr>
                                    <?php
                                        } ?>
                                    <tr class="noBorder">
                                        <td style="visibility: hidden;"></td>
                                        <td style="visibility: hidden;"></td>

                                        <td style="border: 0px !important;" class='alnright'> TOTAL </td>
                                        <td class='alnright font-weight-bold'><?php echo $total_price."<br>";?></td>
                                    </tr>
                                </tbody>
                                </tbody>
                            </table>
                            <div class="row justify-content-center">
                                <button type="button" id="confirm" style="width:90%; border-radius: 0px !important;"
                                    onclick="moveToCart(<?php echo $_GET['id']; ?>)" class="btn btn-warning mb-3">
                                    <i class="fa fa-cart-plus mr-2" aria-hidden="true"></i>
                                    Move To Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
    <div id="cartStatus"></div>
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
    <script src="js/jquery.js"></script>
    <script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }

    function moveToCart(id) {
        $.ajax({
            url: "addFavorite.php",
            data: {
                c_id: id,
                move_to_cart: 1,
            },
            method: "POST",
            success: function(rt) {
                console.log(rt);
                var result = JSON.parse(rt);
                if (result.error > 0) {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #770000;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                        result.message + '</h4></div>'
                    );
                } else {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #006e35;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                        result.message + '</h4></div>'
                    );
                }
                $('#cartStatus').fadeIn(100).delay(2000).queue(function() {
                    $('#cartStatus').fadeOut(1000);
                    $(this).dequeue();
                });

                $("#fav-icon").attr('class', 'fa fa-heart');
                $("#fav-btn").attr('onclick', 'nothing();');
                $('#save-cart-input').attr('style', 'display: none');
            }
        });
    }
    
    function deleteAll(id) {
        $.ajax({
            url: "addFavorite.php",
            data: {
                c_id: id,
                delete_cart_fav: 1,
            },
            method: "POST",
            success: function(rt) {
                console.log(rt);
                var result = JSON.parse(rt);
                if (result.error > 0) {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #770000;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                        result.message + '</h4></div>'
                    );
                } else {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #006e35;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                        result.message + '</h4></div>'
                    );
                }
                $('#cartStatus').fadeIn(100).delay(2000).queue(function() {
                    $('#cartStatus').fadeOut(1000);
                    $(this).dequeue();
                });

                $("#emptyOnDelete").html("<div class='d-flex text-center text-dark p-4' style='font-size: 13px;'>Cart Favorite deleted</div><br><a href='favorites.php' style='font-size: 12px;'><span style='margin-bottom:50px;'>&larr;</span>Back to favorites</a>");
                $('#del-btn').attr('style', 'display: none');
            }
        });
    }
    </script>
</body>

</html>