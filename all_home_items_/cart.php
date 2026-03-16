<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");

require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$orders = 0;
$cart = null;
$c_cart = null;
$summery = null;
$location = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $summery = find_total_carts_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $location = find_all_location();
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
}

$total = 0;
$count = 0;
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
    <style>
    .blink {
        color: #008000;
        font-weight: bold;
        margin-top: -10px;
        white-space: nowrap;
        overflow: hidden;
        width: 30em;
        animation: type 4s steps(60, end) infinite;
    }

    @keyframes type {
        from {
            width: 0;
        }
    }

    .btn-circle {
        border-radius: 50% !important;
        padding: 0.25em 0.5em !important;
    }

    input {
        text-align: center !important;
    }

    .value-button {
        background-color: #006e35 !important;
        color: white !important;
        /* border-radius: 50%; */
        padding-left: 5px !important;
        padding-right: 5px !important;
    }

    #free {
        text-align: left !important;
        height: 20px !important;
    }
    </style>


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
            <div class="back-button"><a href="home.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['myBasket']; ?></h6>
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
            <div class="mt-5 mb-2">

                <div class="card cart-amount-area" style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">

                    <div class="card-body d-flex align-items-center justify-content-between"
                        style="padding: 0 1.25rem;">
                        <h6 class="total-price mb-0">
                            <span style="font-size: 12px"><?php echo $lang['items'];; ?></span><br>
                            <span style="font-size: 10px"><?php echo $summery["qty"]; ?></span>
                        </h6>

                        <h6 class="total-price mb-0">
                            <span style="font-size: 12px"><?php echo $lang['totalPrice']; ?></span><br>
                            <span style="font-size: 10px"
                                id="total_cart_price"><?php echo $lang['etb'] . " " . number_format((float) $summery["total"], 2, '.', ','); ?></span>
                        </h6>




                        <?php if (isset($_SESSION["customer_id"])) {
                                                $fav_status = (isset($_GET['favorite']));
                                                $cart_id;
                                                $get_cart_id = find_max_cart_id();	
                                                if($get_cart_id['cart_id'] != null)
                                                $cart_id = $get_cart_id['cart_id'] + 1;
                                                else $cart_id = '10';
                                                ?>
                        <a id="fav-btn" onclick="showHidden();">
                            <i id="fav-icon" class="fa fa-heart-o" style="color: #006e35" aria-hidden="true"></i>
                        </a>
                        <?php } ?>
                    </div>
                    <div class="container" id="save-cart-input" style="display: none;">
                        <hr style="margin-bottom: 5px;">
                        <div class="row justify-content-between align-items-center" style="margin-bottom: 5px;">
                            <div class="col-8">
                                <input id="free" class="form-control" type="text" placeholder="Name">
                            </div>
                            <div class="col-4">
                                <a class="btn btn-sm btn-danger" onclick="favorite(<?php echo $cart_id; ?>);">
                                    Save
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="cart-wrapper-area py-1" id="cartPlace">

                <div class="cart-table card mb-1" style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">
                    <div class="card-body" style="padding: 0">
                        <table class="table mb-0" border="0">
                            <tbody class="padding: 0px 5px;">
                                <?php
                        if ($c_cart != null) {
                            while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
                                $count++;
//                                $check = sqlsrv_num_rows(check_inventory_balance($row["item"], "*", $row["qty"]));
                                if($row['package'] != 1) {
                                $price = find_price_by_item_id($row["item"]);
                                $discount_per = find_discount_by_item_id($row["item"]);
                                $item = find_item_by_item_id($row["item"]);

//                                $value = "";

                                if (isset($discount_per["discount_per"]))
                                    $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

                                else
                                    $unit = $price["price"];

                                ?>

                                <tr>
                                    <th scope="row" rowspan="2" style="padding: .3rem;;width: 0">
                                        <a class="remove-product" href="deleteCart.php?id=<?php echo $row["id"]; ?>"
                                            style="text-align: left;color: black;background-color: transparent;width: auto;height: auto">
                                            <i class="fa fa-trash-o" style="font-size: 14px; color: red;"
                                                aria-hidden="true"></i>
                                        </a>
                                    </th>

                                    <td rowspan="2" style=" .5rem">
                                        <img style="border-radius: 0.25rem;border: none"
                                            src="<?php echo "admin/" . find_item_by_item_id($row["item"])["image"]; ?>"
                                            alt="">
                                    </td>

                                    <td colspan="2" style="padding: .5rem;" class="border-0">
                                        <a
                                            href="single-product.php?id=<?php echo find_item_by_item_id($row["item"])["id"]; ?>">
                                            <?php 
                                            if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
                                                echo $item["title_en"];
                                            } else {
                                                echo $item["title_am"];
                                            } 
                                        ?>

                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: bottom;padding: .5rem">
                                        <a>
                                            <span
                                                style="font-size: 10px;"><?php echo $lang['etb'] . " "; ?><?php echo number_format($unit, 2) . "<strong style=\"font-size: 9px;text-decoration: none;text-transform: lowercase;color: #81849d\">(" . trim($price["uom"]) . ")</strong>"  ."<br>"; ?></span>
                                            <strong style="color: black !important"
                                                id="<?php echo "c_item" . $row['id']; ?>"><?php echo $lang['etb'] . " "; ?>
                                                <?php 
												$tot = $unit * floatval($row["qty"]);
                                                echo number_format((float) $unit * (float) $row["qty"], 2, '.', ',');
												//echo (strval(trim($row["uom"])) === "KG") ? number_format((float)number_format($unit, 2) * $row["qty"], 2) : number_format(number_format($unit, 2) * $row["qty"], 2) 
												?>
                                            </strong>
                                            </span>
                                        </a>
                                    </td>

                                    <td style="padding: .5rem">
                                        <div class="quantity" style="margin-bottom: -20px;">
                                            <div class="input-group mb-3 justify-content-center"
                                                id="<?php echo "plus-minus-group" . $row['item']; ?>">
                                                <div class="input-group-prepend" style="margin-right:4px">
                                                    <a style="color: green; background: white; margin-right: 2px; margin-top:5px;"
                                                        class="btn btn-success btn-circle"
                                                        onclick="incrementItem(<?php echo $row['item']; ?>, false, <?php echo $row['qty']; ?>, <?php echo $row['id'];?>, '<?php echo trim($row['uom']);?>', '<?php echo $lang['etb']; ?>', <?php echo $price['price'];?>,);"
                                                        style="background:white; color: green; border: 1px solid green;"><i
                                                            class="fa fa-minus"></i></a>
                                                </div>
                                                <form onSubmit="return false;">
                                                    <input type="number"
                                                        style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px; height: 1.5rem; margin-top:5px;"
                                                        onblur="updateCartInput(<?php echo urldecode($row['id']); ?>, '<?php echo $lang['etb']; ?>', '<?php echo trim($price['uom']);?>', <?php echo $row['item']; ?>, )"
                                                        id="<?php echo urldecode($row["id"]); ?>"
                                                        value="<?php echo $row["qty"]; ?>">
                                                </form>
                                                <div class="input-group-prepend"
                                                    style="margin-left:4px; margin-top:5px;">
                                                    <a style="color: white; " class="btn btn-success btn-circle"
                                                        onclick="incrementItem(<?php echo $row['item']; ?>, true, <?php echo $row['qty']; ?>, <?php echo $row['id'];?>, '<?php echo trim($row['uom']);?>', '<?php echo $lang['etb']; ?>', <?php echo $price['price'];?>,);"><i
                                                            class="fa fa-plus"></i></a>
                                                </div>
                                            </div>
                                            <form>

                                            </form>
                                        </div>

                                    </td>
                                </tr>
                                <?php
                                } else {
                                    $package = find_combo_header_by_id($row["item"]);
                                    $price = $package['price'];
                                    $discount_per = 0;
                                    $unit = $package["price"];
                                    $hasImage = check_item_has_image('p' . $row["item"], './admin/user_images');
                                    $item_image =  "admin/user_images/placeholder.png";
                                    if ($hasImage) {
                                        $item_image = 'admin/user_images/p' . $row["item"] . '.png';
                                    }
    //                                $value = "";
                                    ?>
                                <tr>
                                    <th scope="row" rowspan="2" style="padding: .3rem;;width: 0">
                                        <a class="remove-product" href="deleteCart.php?id=<?php echo $row["id"]; ?>"
                                            style="text-align: left;color: black;background-color: transparent;width: auto;height: auto">
                                            <i class="fa fa-trash-o" style="font-size: 14px; color: red;"
                                                aria-hidden="true"></i>
                                        </a>
                                    </th>

                                    <td rowspan="2" style=" .5rem">
                                        <img style="border-radius: 0.25rem;border: none"
                                            src="<?php echo $item_image; ?>" alt="">
                                    </td>

                                    <td colspan="2" style="padding: .5rem; text-transform:uppercase" class="border-0">
                                        <a href="single-package.php?from=cart&id=<?php echo $row["item"]?>">
                                            <?php echo $package['description']; ?>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: bottom;padding: .5rem">
                                        <a>
                                            <span
                                                style="font-size: 10px;"><?php echo $lang['etb'] . " "; ?><?php echo number_format($unit, 2) . "<strong style=\"font-size: 9px;text-decoration: none;text-transform: lowercase;color: #81849d\">(PCS)</strong>"  ."<br>"; ?></span>
                                            <strong style="color: black !important"
                                                id="<?php echo "c_item" . $row['id']; ?>"><?php echo $lang['etb'] . " "; ?>
                                                <?php 
												echo $unit * $row["qty"];
												//echo (strval(trim($row["uom"])) === "KG") ? number_format((float)number_format($unit, 2) * $row["qty"], 2) : number_format(number_format($unit, 2) * $row["qty"], 2) 
												?>
                                            </strong>
                                            </span>
                                        </a>
                                    </td>

                                    <td style="padding: .5rem">
                                        <div class="quantity" style="margin-bottom: -20px;">
                                            <div class="input-group mb-3 justify-content-center"
                                                id="<?php echo "plus-minus-group" . $row['item']; ?>">
                                                <div class="input-group-prepend" style="margin-right:4px">
                                                    <a style="color: green; background: white; margin-right: 2px; margin-top:5px;"
                                                        class="btn btn-success btn-circle disabled"
                                                        style="background:white; color: green; border: 1px solid green;"><i
                                                            class="fa fa-minus"></i></a>
                                                </div>
                                                <form onSubmit="return false;">
                                                    <input disabled type="number"
                                                        style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px; height: 1.5rem; margin-top:5px;"
                                                        id="<?php echo urldecode($row["id"]); ?>"
                                                        value="<?php echo $row["qty"]; ?>">
                                                </form>
                                                <div class="input-group-prepend"
                                                    style="margin-left:4px; margin-top:5px;">
                                                    <a style="color: white; "
                                                        class="btn btn-success btn-circle disabled"><i
                                                            class="fa fa-plus"></i></a>
                                                </div>
                                            </div>
                                            <form>

                                            </form>
                                        </div>

                                    </td>
                                </tr>
                                <?php
                                }
                            }
                        } ?>

                            </tbody>
                        </table>

                    </div>
                </div>

                <?php if ($count > 0) { ?>
                <div class="container">
                    <a class="btn btn-sm btn-block" style="all:unset; color: red; font-weight: bold; font-size: 12px"
                        onclick="deleteAll();">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                        <?php echo $lang["removeAllItems"]; ?>
                    </a>
                </div>
                <?php } ?>
                <br>
                <br>

                <div class="" style="text-align:center;margin-left:-200px">
                    <button type="button" id="confirm" <?php if ($count > 0) { ?>onclick="checkoutBtn()"
                        <?php } else { ?>disabled<?php } ?> class="add2cart-notification btn btn-warning btn_checkout "
                        style="padding: 0; font-size: 15px;height: 35px;width:200px">
                        <?php echo $lang["checkout"]; ?>
                    </button>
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
                            <span
                                id="cartText"><?php if ($total_amt != 0) { echo $total_amt; } else { echo $lang['cart']; } ?></span>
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
    function showHidden() {
        $('#save-cart-input').attr('style', 'display: block');
    }

    function favorite(c_id) {
        name = $('#free').val();
        $.ajax({
            url: "addFavorite.php",
            data: {
                cart_id: c_id,
                cart_name: name,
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

    function deleteAll() {
        $.ajax({
            url: "deleteAllCart.php",
            data: {

            },
            method: "GET",
            success: function(rt) {

            }
        });
        window.location.reload();
    }

    function updateCart() {

        var x = document.getElementById("locations").value;

        $.ajax({
            url: "addToCart.php",
            data: {
                location: x
            },
            method: "POST",
            success: function(rt) {
                var resp = $.trim(rt);

                $("#cartPlace").html(resp);
            }
        });
    }

    function updateCartInput(id, currency, uom, item) {
        var qty = parseFloat($('#' + id).val()).toFixed(2);
        console.log('qty is ' + qty);
        //        var x = document.getElementById("locations").value;
        //if (qty > 0) {

        $.ajax({
            url: "addToCart.php",
            data: {
                id: id,
                quantity: qty
            },
            method: "POST",
            success: function(rt) {
                //alert(id);
                //window.open("cart.php", "_self");
                //$("#" + id).attr('value', qty);
                var posts = JSON.parse(rt);

                currentTotal = posts.total_item_price;
                if (parseFloat(qty) == 0) {
                    deleteFromCart(item);
                }
                currentTotal = posts.total_item_price;
                document.getElementById(id + '').value = qty;
                $("#c_item" + id).html(currency + ' ' + parseFloat(currentTotal).toFixed(2));
                $("#total_cart_price").html(currency + ' ' + parseFloat(posts.total).toFixed(2));
            }
        });
        //}
    }

    function checkoutBtn() {

        $loc = "";
        $balance = parseFloat("<?php echo $summery["total"]; ?>").toFixed(2);
        $totals = "<?php echo $summery["qty"]; ?>";

        window.open("checkout.php?amount=" + $balance + "&total=" + $totals, "_self");

    }

    function incrementItem(id, increment, amount, row_id, uom, currency, price) {

        if (increment) {
            qty = 1;
        } else {
            qty = -1;
        }

        $.ajax({
            url: "addToCart.php",
            data: {
                Item_id: id,
                Qty: qty
            },
            method: "POST",
            success: function(rt) {

                var posts = JSON.parse(rt);
                // console.log(rt);
                // console.log(posts);
                // console.log(posts.amount);

                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                var amt;
                if (uom != 'KG') {
                    amt = Math.ceil(posts.amount);
                } else {
                    amt = posts.amount;
                }
                if (parseFloat(posts.amount) <= 0) {
                    deleteFromCart(id);
                }
                console.log('current qty:' + amt);
                console.log('value is:' + $("#" + row_id).val());
                $("#" + row_id).attr('value', amt);
                document.getElementById(row_id + "").value = amt;
                currentTotal = (amt * price).toFixed(2);
                $("#c_item" + row_id).html(currency + ' ' + parseFloat(currentTotal).toFixed(2));
                $("#total_cart_price").html(currency + ' ' + parseFloat(posts.total).toFixed(2));
            }
        });

    }

    function deleteFromCart(id) {
        console.log('deleting ' + id);
        $.ajax({
            url: "deleteCartPost.php",
            data: {
                id: id,
            },
            method: "GET",
            success: function(rt) {

            }
        });
        window.location.reload();
    }

    <?php if ($count > 0) { ?>
        $(document).ready(function() {
            $('.btn_checkout').attr("disabled", true);
            setTimeout(function() {
                // Do something after 1 second 
                $('.btn_checkout').removeAttr("disabled");
            }, 5000);

        });
    <?php } ?>
    </script>

    <script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
    </script>
    <script>
    //-------------------------------start of geo location function ----------------------------------------------------------------------		

    if (location.hostname === "localhost" || location.protocol === "https:" || location.hostname === "127.0.0.1") {
        saveDefault
            (); //-------------------------------temporarily until the prompt is done--------------------------------------------
        geoLocate();


    } else {
        saveDefault();
    }
    //-------------------------------end of geo location function ----------------------------------------------------------------------	
    //--------------------------------------------start of the map subsidiary functions---------------------------------------------------------------------
    function saveDefault() {
        var url_default =
            'includes/location_model.php?add_current_location=yes&lat=9.03656398935584&lng=38.75231622169598';
        $.post(url_default, {}, function() {

            // alert("default");

        });
        find_street_address(9.03656398935584, 38.75231622169598);

    }

    function saveCurrentLocation(latitude, longitude) {

        var url = 'includes/location_model.php?add_current_location=yes&lat=' + latitude + '&lng=' + longitude;

        $.post(url, {}, function(data) {
            //console.log(data);

            // alert(latitude);
        });
        find_street_address(latitude, longitude);
    }



    function find_street_address(lat, lng) {

        const KEY = "AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs";
        var LAT = lat;
        var LNG = lng;

        let url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' + LAT + ',' + LNG + '&key=' + KEY + '';


        fetch(url)
            .then(response => response.json())
            .then(data => {

                console.log(data)
                let parts = data.results[2].address_components[0];
                var str_addr = "unknown";
                if (parts.long_name == "" && parts.long_name.includes("??")) {
                    str_addr = "unknown";
                } else {
                    str_addr = parts.long_name;
                }
                var url = 'includes/location_model.php?update_street_address=yes&street_address=' + str_addr;
                $.post(url, {}, function(data) {
                    //alert("done");
                });

            })
            .catch(err => console.warn(err.message));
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
        //alert("show");
        saveCurrentLocation(position.coords.latitude, position.coords.longitude);

    }

    function showError(error) {
        //alert("error");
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
    </script>
</body>

</html>