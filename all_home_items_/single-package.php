<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$combo_header = find_combo_header_by_id($_GET["id"]);
$price = $combo_header['price'];
$discount_per = 0;

$user = null;
if (isset($_SESSION["customer_id"])) {
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
}

if (isset($_POST["submit"])) {
    if (!isset($_SESSION["customer_id"])) {
        redirect_to("login.php");
    }

    if (isset($_POST["item"]) && isset($_POST["quantity"])) {

        $items = find_item_by_item_id(trim($_POST["item"]));

        $qty = $_POST["quantity"];
        $u_id = $_SESSION["customer_id"];
        $mobile = $user["mobile_number"];
        $name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
        $code = $items["item_id"];
        $descr = $items["title_en"];
        $uom = $price["uom"];

        if (isset($discount_per["discount_per"]))
            $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

        else
            $unit = $price["price"];

        $total = $unit * $qty;

        $val = create_cart($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total);

        if ($val) {
            echo '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4>
                  </div>';

        } else {
            echo '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error!</h4>
                  </div>';
        }
//        usleep(10000);
//
//        redirect_to("product.php?id=" . $item["brand_id"]);


    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}
$c_cart = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);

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
            <div class="back-button">
                <a <?php if(isset($_GET['from'])){ if($_GET['from'] == 'home'){ ?> href=home.php <?php } else if($_GET['from'] == 'cart'){ ?>href=cart.php<?php }} ?>>
            <i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['productDetails']; ?></h6>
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

    <div class="page-content-wrapper" style="background: white;">
        <!-- Product Slides-->
        <!-- <div class="product-slides owl-carousel"> -->
        <!-- Single Hero Slide-->


        <div class="row g-3">
            <?php 
                $row = $combo_header;
                $combos_in_h = find_combo_by_header($row['id']);
                $hasImage = check_item_has_image('p' . $row["id"], './admin/user_images');
                $item_image =  "admin/user_images/placeholder.png";
                if ($hasImage) {
                    $item_image = 'admin/user_images/p' . $row["id"] . '.png';
                }
                $in_cart = false;
                $amountInCart = 0;
                $item_qty = 0;
                if (isset($_SESSION["customer_id"])) {
                    $amountInCart = check_item_in_cart($row['id'], $_SESSION["customer_id"]);
                    $in_cart = ($amountInCart) ? true : false;
                    $item_qty = $amountInCart['qty'];
                } 
            ?>
            <!-- Single Package-->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card top-product-card">
                    <div class="card-body" style="padding:0.3rem">
                        <a class="wishlist-btn" href="#"></a>
                        <a class="product-thumbnail d-block"
                            href="#">
                            <img style="border-radius: 0.75rem; " class="mb-2" src="<?php echo $item_image;?>" alt="">
                            <div class="text-dark mt-2"
                                style="font-size: 14px;text-decoration: none;text-transform: uppercase;">
                                Total Price: <span class="text-success font-weight-bold" style="font-size: 17px;">ETB <?php echo $row['price']; ?></span> only
                            </div>

                            <div class="row justify-content-center px-5 mb-1">
                                <a class="btn btn-danger btn-sm" id="pa<?php echo $row['id']?>"
                                    style="<?php if($in_cart) {?>display:none<?php }?>"
                                    onclick="addPackage(<?php echo $row['id']; ?>, 1, <?php echo $row['price']; ?>);"><i
                                        class="fa fa-shopping-cart text-light mr-2"></i>Add To Cart</a>
                                <div class="input-group mb-1 justify-content-center"
                                    style="<?php if(!$in_cart) {?>display:none<?php }?>"
                                    id="<?php echo "plus-minus-group" . $row['id']; ?>">
                                    <div class="input-group-prepend" style="margin-right:4px">
                                        <a style="color: green; background: white; margin-right: 2px; margin-top:8px;"
                                            class="btn btn-success btn-circle"
                                            onclick="incrementPackage(<?php echo $row['id']; ?>, false, <?php echo $row['price']; ?>, 'ETB');"
                                            style="background:white; color: green; border: 1px solid green;">
                                            <i class="fa fa-minus"></i>
                                        </a>
                                    </div>
                                    <form onSubmit="return false;">
                                        <input disabled type="number"
                                            style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px; height: 1.5rem; margin-top:8px;"
                                            id="pi<?php echo urldecode($row["id"]); ?>"
                                            value="<?php if($in_cart) echo $amountInCart['qty']; else echo 0; ?>">
                                    </form>
                                    <div class="input-group-prepend" style="margin-left:4px; margin-top:8px;">
                                        <a style="color: white; "
                                            onclick="incrementPackage(<?php echo $row['id']; ?>, true, <?php echo $row['price']; ?>, 'ETB');"
                                            class="btn btn-success btn-circle"><i class="fa fa-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <a class="product-title d-block text-center" style="font-size:12px; color: gray;"
                                href="#">
                                <!-- <div
                                        style="margin-bottom: 0.5rem; font-weight: 700; font-size: 14px; color: black;">
                                        <?php echo $row['description']; ?>
                                    </div> -->
                        <ul class="list-group text-left text-dark my-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Item
                                <span class="">Quantity</span>
                            </li>
                            <?php 
                                        while ($row2 = sqlsrv_fetch_array($combos_in_h, SQLSRV_FETCH_ASSOC)) {
                                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fa fa-check text-success"></i>
                                    <?php echo $row2['item_description'] ?></span>
                                <span class="">
                                    <?php echo abs($row2['quantity']) ?>
                                </span>
                            </li>
                        <?php  } ?>
                        </ul>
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
        <?php require_once("register-modal.php"); ?>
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
        <script src="js/notify.js"></script>
        <script type="text/javascript" src="accordion/bootstrap2.min.js"></script>
        <script type="text/javascript" src="accordion/jquery-1.11.3.min.js"></script>
        <script type="text/javascript" src="accordion/accordion.js"></script>
        <script src="js/jquery.js"></script>
        <script>
        function searchBtn() {

            $search = document.getElementById("search").value;

            if ($search != "")
                window.open("search.php?search=" + $search, "_self");

        }
        function addPackage(package, quantity, price) {
        $.ajax({
            url: "addToCart.php",
            data: {
                pck: package,
                qty: quantity
            },
            method: "POST",
            success: function(rt) {

                var posts = JSON.parse(rt);
                console.log(rt);
                console.log(posts);

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);
                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                $('#plus-minus-group' + package).css('display', 'inline-flex');
                $("#pa" + package).css('display', 'none');
                $("#pi" + package).attr('value', 1);
                // $("#total_of_" + id).html(currency + " " + newTotal);
                // $("#qty_count" + id).attr('name', posts.id);
            }
        });
    }

    function incrementPackage(id, increment, price, currency) {
        if (increment) {
            qty = 1;
        } else {
            qty = -1;
        }

        $.ajax({
            url: "addToCart.php",
            data: {
                Item_id: id,
                Qty: qty,
                package: true
            },
            method: "POST",
            success: function(rt) {

                var posts = JSON.parse(rt);
                console.log(rt);
                console.log(posts);
                console.log(posts.amount);

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);

                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                $("#pi" + id).attr('value', parseInt(posts.amount));
                //document.getElementById("qty_count" + id).value = posts.amount;
                // $("#total_of_" + id).html(currency + " " + newTotal);

                if (parseFloat(posts.amount) <= 0) {
                    // $("#total_of_" + id).html(currency + " " + price);
                    $('#plus-minus-group' + id).css('display', 'none');
                    deleteFromCart(id);
                    $("#pa" + id).css('display', 'block');
                }
            }
        });

    }

    function deleteFromCart(id) {
        console.log(id);
        $.ajax({
            url: "deleteCartPost.php",
            data: {
                id: id,
            },
            method: "GET",
            success: function(rt) {

                // console.log(rt);

                var posts = JSON.parse(rt);
                // console.log(rt);
                // console.log(posts);

                // $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                // $('#plus-minus-group' + id).css('display', 'inline-flex');
                // $("#qty" + id).css('display', 'none');
                // $("#qty_count" + id).attr('value', 1);

            }
        });
        // window.location.href = "deleteCartPost.php?id=" + id;
    }

    function updateCartInput(item_id, currency, price, uom) {
        console.log("uom is " + uom);
        var qty = $('#qty_count' + item_id).val();
        var id = $('#qty_count' + item_id).attr("name");

        // if(uom != "KG") {
        //     qty = Math.ceil(qty);
        //     console.log("qty is ." + qty);
        // }
        if (uom == "PCS" || uom == "PACK") {
            qty = Math.ceil(qty);
            console.log("qty is ." + qty);
        } else {
            qty = qty;
        }
        console.log(id);

        if (qty > 0) {

            $.ajax({
                url: "addToCart.php",
                data: {
                    id: id,
                    quantity: qty
                },
                method: "POST",
                success: function(rt) {

                    //alert(id);
                    // var posts = JSON.parse(rt);
                    amt = parseFloat(qty);
                    newTotal = (amt * price).toFixed(2);
                    console.log(newTotal);
                    document.getElementById("qty_count" + item_id).value = qty;
                    //window.location.reload();
                    $("#total_of_" + item_id).html(currency + " " + newTotal);

                }
            });

        }
    }
        </script>
        <script>
        $(document).ready(function() {
            $('#flash-msg').delay(1000).hide(500);

        });
        </script>
</body>

</html>