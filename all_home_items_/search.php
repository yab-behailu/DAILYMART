<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$c_cart = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
}
$search = trim($_GET['search']);

$header = find_all_product_group_by_item($search);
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

    <!--    <link type="text/css" rel="stylesheet" href="accordion/bootstrap.min.css">-->
    <link type="text/css" href="accordion/accordion.css" rel="stylesheet" media="all">
    <script type="text/javascript" src="accordion/respond.js"></script>
    <style>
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

<body style="background-color: #e7eaf5">
    <!-- Preloader-->
    <!--<div class="preloader" id="preloader">-->
    <!--    <div class="spinner-grow text-secondary" role="status">-->
    <!--        <div class="sr-only">Loading...</div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Header Area-->
    <div class="header-area" id="headerArea">
        <div class="container h-100 d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button"><a href="home.php"><i class="lni lni-arrow-left"></i></a>
            </div>

            <div class="page-heading">
                <h6 class="mb-0">Daily Mart Online Shopping</h6>
            </div>

            <!-- Filter Option-->
            <div class="suha-navbar-toggler d-flex flex-wrap" id="suhaNavbarToggler">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
    <!-- Sidenav Black Overlay-->
    <div class="sidenav-black-overlay"></div>
    <!-- Side Nav Wrapper-->
    <?php
require_once("sidenav.php");
?>
    <!-- Footer Page-->
    <div class="footer-nav-area" id="footerNav">
        <div class="container h-100 px-0">
            <div class="suha-footer-nav h-100">
                <ul class="h-100 d-flex align-items-center justify-content-between pl-0">
                    <li class="active"><a href="home.php"><i class="fa fa-home"></i>Home</a></li>
                    <li><a href="#" data-toggle="modal" data-target="#myModal1"><i class="fa fa-search"></i>Search</a>
                    </li>
                    <li><a href="cart.php">
                            <span>
                                <i class="fa fa-shopping-cart" id="cartNumber">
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
                    <li><a href="settings.php"><i class="fa fa-cog"></i>Settings</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-content-wrapper">

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 document_header" id="dv_document_header"
            style="padding: 0;z-index: 1000;background: #006e35;color: white">

            <div class="dv_header3" style="margin-top: 0;padding-left: 10px;"></div>

        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="dv_scroll" style="margin-bottom: 50px;">

            <?php
        while ($row = sqlsrv_fetch_array($header, SQLSRV_FETCH_ASSOC)) {
            $row1 = find_product_group_by_pro_id($row["product_id"]);
            $items = find_item_by_product_group_id_search($row1["product_Id"], $search);
            if (sqlsrv_num_rows($items) > 0) {
                ?>
            <div class="single_container" style="padding-left: 1.5rem;padding-right: 1.5rem;">
                <div class="single_container_header" style="padding: 0;background: #006e35;color: white">
                    <div class="dv_header3" style="padding-left: 10px;">
                        <?php echo find_category_by_cat_id($row1["category_id"])["title_en"] . " / " . $row1["title_en"]; ?>
                    </div>
                </div>
                <div class="row g-3" style="margin-bottom: var(--bs-gutter-y);">
                    <?php
                        while ($row = sqlsrv_fetch_array($items, SQLSRV_FETCH_ASSOC)) {
                            // $result = check_inventory_total_balance($row["item_id"], 1);
                            // $check_inv = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
                            // if(!$check_inv){ continue; }
                            $in_cart = false;
                            $item_qty = 0;
                            if(isset($_SESSION["customer_id"])) {
                                $amountInCart = check_item_in_cart($row["item_id"], $_SESSION["customer_id"]);
                                $in_cart = ($amountInCart) ? true : false;
                                $item_qty = $amountInCart['qty'];
                            } else {
                                $in_cart = false;
                                $amountInCart = 0;
                                $item_qty = 0;
                            }
                            $item_qty = intval($item_qty) + 1;
                            $hasImage = check_item_has_image($row["item_id"], './admin/user_images');
                            $item_image = null;
                            if ($hasImage) {
                                $item_image = $row["image"];
                            } else {
                                $item_image = 'user_images/placeholder.png';
                            }
                            if ($row["image"] != null || $row["image"] != "") {
                                $price = find_price_by_item_id($row["item_id"]);
                                $discount_per = find_discount_by_item_id($row["item_id"]);
                                //$qtyTimesPrice = (strval(trim($amountInCart["uom"])) === "KG") ? number_format((float)number_format($price["price"], 2) * $amountInCart["qty"], 2) : number_format(number_format($price["price"], 2) * $amountInCart["qty"], 2);
                                $qtyTimesPrice = $price["price"] * $amountInCart["qty"];
                                ?>

                    <div class="col-12 col-md-6">
                        <div class="card weekly-product-card">
                            <div class="card-body d-flex align-items-center" style="padding: 0.2rem">
                                <div class="product-thumbnail-side">
                                    <a class="wishlist-btn" href="#"></a>
                                    <a class="product-thumbnail d-block"
                                        href="single-product.php?id=<?php echo $row["id"]; ?>">
                                        <img style="border-radius: 0.75rem;"
                                            src="<?php echo "admin/" . $row["image"]; ?>" alt=""></a>
                                </div>
                                <div class="product-description">
                                    <a class="product-title d-block"
                                        href="single-product.php?id=<?php echo $row["id"]; ?>">
                                        <?php echo $row["title_en"]; ?>
                                    </a>

                                    <p class="sale-price text-center" style="font-size: 12px;">
                                        <?php echo (isset($discount_per["discount_per"])) ? "ETB " . number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ',') : (isset($price['price'])) ? $lang['etb'] . $price["price"] : 'Out of stock'; ?>
                                        <span style="font-size: 12px;">
                                            <?php echo (isset($discount_per["discount_per"])) ? "ETB " . $price["price"] : ""; ?>
                                        </span><span
                                            style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo (isset($price['price'])) ? "(" . trim($price["uom"]) . ")" : ''; ?></span>
                                    </p>
                                    <?php if(isset($_SESSION["customer_id"])) { ?>
                                    <div class="input-group mb-3 justify-content-center mt-1"
                                        id="<?php echo "plus-minus-group" . $row["item_id"]; ?>"
                                        style="<?php if(!$in_cart) {?> display:none <?php } ?>; margin-top: -10px;">
                                        <div class="input-group-prepend" style="margin-right:4px">
                                            <a class="btn btn-success btn-circle"
                                                onclick="incrementItem(<?php echo $row['item_id']; ?>, false, <?php echo $item_qty; ?>, <?php echo $price['price'];?>, '<?php echo $lang['etb']; ?>');"
                                                style="background:white; color: green; border: 1px solid green;"><i
                                                    class="fa fa-minus"></i></a>
                                        </div>
                                        <form onsubmit="return formSubmit();">
                                            <input type="number" <?php if(trim(strval($price['uom'])) ==  "KG") { ?>
                                                step=".01" min="0.1" <?php } ?>
                                                id="<?php echo "qty_count" . $row["item_id"]; ?>"
                                                style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px;"
                                                value="<?php echo $amountInCart['qty']; ?>" <?php if($in_cart){?>
                                                name="<?php echo $amountInCart['id']; ?>" <?php } ?>
                                                onblur="updateCartInput(<?php echo $row['item_id']; ?>, '<?php echo $lang['etb']; ?>', <?php echo $price['price'];?>, '<?php echo trim($price['uom']);?>')">
                                        </form>
                                        <div class="input-group-prepend" style="margin-left:3px">
                                            <a class="btn btn-success btn-circle"
                                                onclick="incrementItem(<?php echo $row['item_id']; ?>, true, <?php echo $item_qty; ?>, <?php echo $price['price'];?>, '<?php echo $lang['etb']; ?>');"><i
                                                    class="fa fa-plus"></i></a>
                                        </div>
                                    </div>
                                    <?php if($in_cart) {?>
                                    <div class="row justify-content-center">
                                        <div class="col-6 mb-1">
                                            <button type="button" name="submit"
                                                id="<?php echo "qty" . $row["item_id"]; ?>"
                                                style="display: none; padding: 0.375rem 0.5rem; width: 100px; <?php if(isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                                onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price'];?>, '<?php echo $lang['etb']; ?>')"
                                                class="btn btn-danger" value="" <?php if(!isset($price["price"])) { ?>
                                                disabled <?php } ?>>
                                                <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                    aria-hidden="true"></i>
                                                <?php echo $lang['add']; ?>
                                            </button>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php if(!$in_cart) {?>
                                    <div class="row justify-content-center">
                                        <div class="col-6 mb-1">
                                            <button type="button" name="submit"
                                                id="<?php echo "qty" . $row["item_id"]; ?>"
                                                style="padding: 0.375rem 0.5rem; width: 100px; <?php if(isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                                onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price'];?>, '<?php echo $lang['etb']; ?>')"
                                                class="btn btn-danger" value="" <?php if(!isset($price["price"])) { ?>
                                                disabled <?php } ?>>
                                                <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                    aria-hidden="true"></i>
                                                <?php echo $lang['add']; ?>
                                            </button>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <?php } else { ?>
                                <div class="row col-md-12 justify-content-center">
                                    <?php if (isset($price["price"])) { ?>
                                    <span style="font-size: 12px; color: gray; margin-bottom: -1px">
                                        <?php echo (isset($discount_per["discount_per"])) ? $lang['etb'] . " " . number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ',') : $lang['etb'] . " " . $price["price"]; ?>
                                        <span style="font-size: 12px;">
                                            <?php echo (isset($discount_per["discount_per"])) ? $lang['etb'] . " " . $price["price"] : ""; ?>
                                        </span>
                                        <span
                                            style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo "(" . trim($price["uom"]) . ")"; ?></span>
                                    </span>
                                    <?php } else { ?>
                                    <span
                                        style="color: red; margin-bottom: 0.5rem; font-weight: 700; font-size: 12px;"><?php
                                                            if (!isset($price["price"])) echo $lang['outOfStock']; ?></span>
                                    <?php } ?>
                                    <p class="sale-price text-dark font-weight-bold mb-0"
                                        style="font-size: 15px; <?php if (!isset($price["price"])) { ?> color: gray;<?php } ?>">
                                        <span style="font-size: 12px;"
                                            id="<?php echo "total_of_" . $row["item_id"]; ?>">
                                            <?php
                                                            if ($qtyTimesPrice == 0 && isset($price["price"])) {
                                                                echo $lang['etb'] . " " . $price["price"];
                                                            } else if(isset($price["price"])) {
                                                                echo $lang['etb'] . " " . $qtyTimesPrice;
                                                            } else {
                                                                echo 'Out of Stock';
                                                            }
                                                            ?>
                                        </span>
                                    </p>

                                    <div class="col-6 mb-1">
                                        <button type="button" name="submit" data-toggle="modal" data-target="#myModal2"
                                            style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                            class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?>
                                            disabled <?php } ?>>
                                            <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                aria-hidden="true"></i>
                                            <?php echo $lang['add']; ?>
                                        </button>
                                    </div>

                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <?php
                            }
                        }?>
                </div>
            </div>
        </div>

        <?php
            }
        }?>
    </div>

    <div id="cartStatus"></div>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>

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

    function searchProduct() {


        $('#preloader').fadeOut();
        var x = $("#search").val();

        $.ajax({
            url: "searchProduct.php",
            data: {
                search: x
            },
            method: "POST",
            success: function(rt) {
                var resp = $.trim(rt);
                $("#dv_scroll").html(resp);
            }
        });
    }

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

                totalPrice = (posts.total);
                totalPrice = parseFloat(totalPrice);
                totalPrice = totalPrice.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);
                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                $('#plus-minus-group' + id).css('display', 'inline-flex');
                $("#qty" + id).css('display', 'none');
                $("#qty_count" + id).attr('value', posts.amount);
                $("#qty_count" + id).attr('name', '-1');
                $("#total_of_" + id).html(currency + " " + newTotal);
                $("#cartText").html(totalPrice);
            }
        });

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
                Qty: qty,
            },
            method: "POST",
            success: function(rt) {

                var posts = JSON.parse(rt);
                // console.log(rt);
                // console.log('psts' + posts);
                console.log('amt' + posts.amount);

                totalPrice = (posts.total);
                totalPrice = parseFloat(totalPrice);
                totalPrice = totalPrice.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);

                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                // $("#qty_count" + id).attr('value', posts.amount);
                document.getElementById("qty_count" + id).value = posts.amount;
                $("#total_of_" + id).html(currency + " " + newTotal);

                if (parseFloat(posts.amount) <= 0) {
                    $("#total_of_" + id).html(currency + " " + price);
                    $('#plus-minus-group' + id).css('display', 'none');
                    deleteFromCart(id);
                    $("#qty" + id).css('display', 'block');
                }
                $("#cartText").html(totalPrice);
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
                $("#cartNumber").html(posts.cartValue);
            }
        });
    }

    function updateCartInput(item_id, currency, price, uom) {
        console.log("uom is " + uom);
        var qty = $('#qty_count' + item_id).val();
        var id = $('#qty_count' + item_id).attr("name");

        if (uom == "PCS" || uom == "PACK") {
            qty = Math.ceil(qty);
            console.log("qty is ." + qty);
        } else {
            qty = qty;
        }
        console.log("id is:" + id);

        if (qty > 0) {

            $.ajax({
                url: "addToCart.php",
                data: {
                    Item_id: item_id,
                    Qty: qty,
                    new: true,
                },
                method: "POST",
                success: function(rt) {

                    //alert(id);    
                    var posts = JSON.parse(rt);
                    console.log(posts);
                    amt = parseFloat(qty);
                    newTotal = (amt * price).toFixed(2);

                    totalPrice = (posts.total);
                    totalPrice = parseFloat(totalPrice);
                    totalPrice = totalPrice.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    console.log("new total is:" + newTotal);
                    document.getElementById("qty_count" + item_id).value = qty;
                    console.log("To set qty(qty_count" + item_id + "):" + qty);
                    //window.location.reload();
                    $("#total_of_" + item_id).html(currency + " " + newTotal);
                    $("#cartText").html(totalPrice);
                }
            });

        }
    }
    </script>
</body>

</html>