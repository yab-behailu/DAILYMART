<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$item = find_item_by_id($_GET["id"]);
$price = find_price_by_item_id($item["item_id"]);
$discount_per = find_discount_by_item_id($item["item_id"]);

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
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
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
    * {

        /* background-color: white;
        text-align: center; */
    }

    #doc3 {
        margin: auto 10px !important;
        width: auto !important;
        height: 100% !important;
        background-color: white !important;
    }

    .btn-circle {
        border-radius: 50%;
        padding: 0.25em 0.5em;
    }

    input {
        text-align: center;
    }

    .value-button {
        background-color: #006e35;
        color: white;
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
            <div class="back-button"><a <?php if(isset($_GET['type'])){ if($_GET['type'] == 'home'){ ?> href=home.php <?php } 
            else if($_GET['type'] == 'topItem'){ ?> href=topItem.php <?php } 
            else ?> href="<?php echo $_GET['type'] ?>.php?&type=<?php echo $_GET["mainType"]; ?>&id=<?php echo $_GET["mainId"]; ?>" <?php } 
            else { ?> href="product-list.php?id=<?php echo $item["brand_id"]; ?>" <?php } ?>><i
                        class="lni lni-arrow-left"></i></a></div>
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

    <div class="page-content-wrapper" style="background: white; position: relative;">
        <!-- Product Slides-->
        <!-- <div class="product-slides owl-carousel"> -->
        <!-- Single Hero Slide-->

        <span style="color: transparent;">.</span>
        <div class="row justify-content-center" style="margin-top: 2px;">
            <div style="width: 200px !important;">
                <?php 
                    $hasImageInd = check_item_has_image($item["item_id"], './admin/user_imagesd');
                    $hasImageInm = check_item_has_image($item["item_id"], './admin/user_images');
                    $hasImage = $hasImageInm || $hasImageInd;
                    $item_image = null;
                    if ($hasImage) {
                        if($hasImageInd) {
                            $item_image = "admin/user_imagesd/" . $item["item_id"];
                        } else {
                            $item_image = "admin/user_images/" . $item["item_id"];
                        }
                    } else {
                        $item_image = 'admin/user_imagesd/placeholder';
                    }
                    $in_cart = false;
                    $item_qty = 0;
                    if (isset($_SESSION["customer_id"])) {
                        $amountInCart = check_item_in_cart($item["item_id"], $_SESSION["customer_id"]);
                        $in_cart = ($amountInCart) ? true : false;
                        $item_qty = $amountInCart['qty'];
                    } else {
                        $in_cart = false;
                        $amountInCart = 0;
                        $item_qty = 0;
                    }
                    $item_qty = intval($item_qty) + 1;                                        
                    $qtyTimesPrice = $price["price"] * $amountInCart["qty"];
                ?>
                <img width="200px" height="200px" src='<?php echo $item_image . '.png'; ?>' alt="">
            </div>
        </div>

        <!-- </div> -->
        <div class="product-description pb-3">
            <!-- Product Title & Meta Data-->
            <div class="product-title-meta-data bg-white mb-1 py-1">
                <div class="container d-flex justify-content-between">
                    <div class="col p-title-price" style="text-align: center;">
                        <?php $check = sqlsrv_num_rows(check_inventory_total_balance($item["item_id"], "1")); ?>
                        <h6 class="mb-1" <?php if(!isset($price["price"])) { ?> style="color: gray;" <?php } ?>>
                            <?php if($_SESSION['lang'] == 'en' || trim($item["title_am"]) == ""){ echo $item["title_en"]; } else { echo $item["title_am"]; }?>
                        </h6>

                        <p class="sale-price mb-0 mt-3" <?php if(!isset($price["price"])) { ?> style="color: gray;"
                            <?php } ?>>
                            <?php echo (isset($discount_per["discount_per"])) ? $lang['etb'] . " " . number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ',') : $lang['etb']." " . $price["price"]; 
                            if(isset($discount_per["discount_per"])) {
                            ?>

                            <span style="font-size: 12px;">
                                <?php echo (isset($discount_per["discount_per"])) ? $lang['etb']." " . $price["price"] : ""; ?>
                            </span>
                            <?php }?>
                            <span
                                style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000; margin-left: 0px;"><?php echo "(".trim($price["uom"]).")"; ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-3"
                style="<?php if($item["specifications_am"] == null || $item["specifications_en"] == null) { ?>margin-bottom: 35px;<?php }?>">
                <div class="col-md-10 text-center">
                    <?php if (isset($_SESSION["customer_id"])) { ?>
                    <div class="row col-md-12 justify-content-center">
                        <div class="input-group mb-1 justify-content-center"
                            id="<?php echo "plus-minus-group" . $item["item_id"]; ?>"
                            style="<?php if (!$in_cart) { ?> display:none <?php } ?>;">
                            <div class="input-group-prepend" style="margin-right:5px">
                                <a class="btn btn-success btn-circle"
                                    onclick="incrementItem(<?php echo $item['item_id']; ?>, false, <?php echo $item_qty; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>');"
                                    style="background:white; color: green; border: 1px solid green;"><i
                                        class="fa fa-minus"></i></a>
                            </div>

                            <form onSubmit="return false;">
                                <input type="number" <?php if (trim(strval($price['uom'])) == "KG") { ?> step=".01"
                                    min="0.1" <?php } ?> id="qty_count"
                                    style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px;"
                                    value="<?php echo $amountInCart['qty']; ?>" <?php if ($in_cart) { ?>
                                    name="<?php echo $amountInCart['id']; ?>" <?php } ?>
                                    onblur="updateCartInput(<?php echo $item['item_id']; ?>, '<?php echo $lang['etb']; ?>', <?php echo $price['price']; ?>, '<?php echo trim($price['uom']); ?>')">
                            </form>
                            <div class="input-group-prepend" style="margin-left:3px">
                                <a class="btn btn-success btn-circle"
                                    onclick="incrementItem(<?php echo $item['item_id']; ?>, true, <?php echo $item_qty; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>');"><i
                                        class="fa fa-plus"></i></a>
                            </div>
                        </div>

                        <?php if ($in_cart) { ?>
                        <div class="col-6 mb-1" style="text-align: center;" id="1">
                            <button type="button" name="submit" id="<?php echo "qty" . $item["item_id"]; ?>"
                                style="display: none; padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                onclick="addBtn(<?php echo $item['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                                class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled
                                <?php } ?>>
                                <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
                                <?php echo $lang['add']; ?>
                            </button>
                        </div>
                        <?php } ?>
                        <?php if (!$in_cart) { ?>
                        <div class="col-6 mb-1" style="text-align: center; margin-left: 10px;" id="2">
                            <button type="button" name="submit" id="<?php echo "qty" . $item["item_id"]; ?>"
                                style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                onclick="addBtn(<?php echo $item['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                                class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled
                                <?php } ?>>
                                <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
                                <?php echo $lang['add']; ?>
                            </button>
                        </div>
                        <?php } ?>
                    </div>
                    <p class="text-dark font-weight-bold mb-0"
                        style="font-size: 12px; <?php if (!isset($price["price"])) { ?> color: gray;<?php } ?>">
                        <?php echo $lang['totalPrice']?>:
                        <span style="font-size: 12px;" id="<?php echo "total_of_" . $item["item_id"]; ?>">
                            <?php
                                if ($qtyTimesPrice == 0 && isset($price["price"])) {
                                    echo '0.00';
                                } else {
                                    echo $lang['etb'] . " " . number_format($qtyTimesPrice, 2);
                                }
                            ?>
                        </span>
                    </p>
                    <?php } else { ?>
                    <div class="row col-md-12 justify-content-center">
                       
                        <div class="col-6 mb-1" style="text-align: center;" id="3">
                            <button type="button" name="submit" data-toggle="modal" data-target="#myModal2"
                                style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled
                                <?php } ?>>
                                <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
                                <?php echo $lang['add']; ?>
                            </button>
                        </div>

                    </div>
                    <?php } ?>

                </div>
            </div>

            <!-- Add To Cart-->
            <!-- <div class="cart-form-wrapper bg-white mb-3 py-3">
                <div class="container">
                  
                    <div class="choose-size-wrapper text-left">
                        <p class="mb-1 font-weight-bold"><?php echo $lang['selectItem']; ?> </p>
                    </div>
                    <form class="cart-form row" action="#" method="post">
                        <div class="row col-md-12 mb-3">
                            <div class="col-md-6" style="width: 65%">
                                <div class="form-check mb-0 mr-3">
                                    <input class="form-check-input" checked name="item" type="radio"
                                        value="<?php echo $item["item_id"]; ?>">
                                    <label class="form-check-label" for="sizeRadio3"><?php if($_SESSION['lang'] == 'en' ||  trim($item["title_am"]) == ""){ echo $item["title_en"]; }
                                       else { echo $item["title_am"]; }?></label>
                                </div>
                            </div>
                            <span
                                style="text-align: center; color: red;"><?php
                                                            if(!isset($price["price"])) echo $lang['outOfStock']; ?></span>
                        </div>
                    </form>
                </div>
            </div> -->

            <!-- Product Specification-->
            <?php if($item["specifications_am"] != null || $item["specifications_en"] != null) {?>
                <div class="p-specification bg-white py-3">
                    <div class="container">
                        <h6><?php echo $lang['specifications']; ?></h6>

                        <p><?php if($_SESSION['lang'] == 'en'){ echo $item["specifications_en"]; }
                        else { echo $item["specifications_am"]; } ?></p>
                    </div>
                </div>
            
                <!-- <div style="margin-bottom: 500px;">
                </div> -->
            <?php } ?>
        </div>
    </div>

    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
    <div class="internet-connection-status" id="cartStatus"></div>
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
                                        <span id="cartNumber">
                                            <span class="ml-3 badge badge-warning" id="cnum"
                                                style="background: #ffaf00 !important;margin-left: 45px !important;margin-top: -25px;display: list-item;padding: 1px;z-index: 100;border-radius: 50px;width: 20px;margin-bottom: 15px;">
                                                <?php echo sqlsrv_num_rows($c_cart); ?>
                                            </span>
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
    </script>
    <script>
    $(document).ready(function() {
        $('#flash-msg').delay(1000).hide(500);

    });
    </script>
    <script>

        function addBtn(id, price, currency) {
            var qty = 1;
            console.log("To update " + "#total_of_" + id);
            $.ajax({
                url: "addToCart.php",
                data: {
                    Item_id: id,
                    Qty: qty
                },
                method: "POST",
                success: function(rt) {

                    var posts = JSON.parse(rt);
                    console.log(rt);
                    console.log(posts);

                    newTotal = (posts.amount * price).toFixed(2);
                    newTotal = parseFloat(newTotal);

                    console.log("newTotal is " + newTotal);
                    $("#cartStatus").html(posts.successMessage);
                    $("#cnum").html(1);
                    $('#plus-minus-group' + id).css('display', 'inline-flex');
                    $("#qty" + id).css('display', 'none');
                    document.getElementById("qty_count").value = 1;
                    $("#total_of_" + id).html(currency + " " + newTotal.toLocaleString(undefined, {minimumFractionDigits: 2}));
                    $("#qty_count").attr('name', posts.id);
                }
            });
            //return javascript:void(0);
        }

        function incrementItem(id, increment, amount, price, currency) {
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
                    console.log(rt);
                    console.log(posts);
                    console.log(posts.amount);

                    newTotal = (posts.amount * price).toFixed(2);
                    newTotal = parseFloat(newTotal);
                    console.log("newTotal is " + newTotal);

                    $("#cartStatus").html(posts.successMessage);
                    $("#cartNumber").html(posts.cartValue);
                    // $("#qty_count").attr('value', posts.amount);
                    document.getElementById("qty_count").value = posts.amount;
                    $("#total_of_" + id).html(currency + " " + newTotal.toLocaleString(undefined, {minimumFractionDigits: 2}));

                    if (parseFloat(posts.amount) <= 0) {
                        $("#total_of_" + id).html(currency + " " + price);
                        $('#plus-minus-group' + id).css('display', 'none');
                        deleteFromCart(id);
                        $("#qty" + id).css('display', 'block');
                        $("#qty" + id).css('margin-left', '50px');
                        $("#total_of_" + id).html(currency + " " + '0.00');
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

                    var posts = JSON.parse(rt);
                    // console.log(rt);
                    // console.log(posts);

                    $("#cartStatus").html(posts.successMessage);
                    $("#cartNumber").html(posts.cartValue);
                    // $('#plus-minus-group' + id).css('display', 'inline-flex');
                    // $("#qty" + id).css('display', 'none');
                    // $("#qty_count").attr('value', 1);

                }
            });
            // window.location.href = "deleteCartPost.php?id=" + id;
        }

        function updateCartInput(item_id, currency, price, uom) {
            console.log("uom is " + uom);
            var qty = $('#qty_count').val();
            var id = $('#qty_count').attr("name");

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
                        var posts = JSON.parse(rt);
                        amt = parseFloat(qty);
                        newTotal = (amt * price).toFixed(2);
                        newTotal = parseFloat(newTotal);
                        console.log(newTotal);
                        document.getElementById("qty_count").value = qty;
                        $("#cartNumber").html(posts.cartValue);
                        $("#cartStatus").html(posts.successMessage);
                        //window.location.reload();
                        $("#total_of_" + item_id).html(currency + " " + newTotal.toLocaleString(undefined, {minimumFractionDigits: 2}));

                    }
                });

            }
        }
    </script>
</body>

</html>