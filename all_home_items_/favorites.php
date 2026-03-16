<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$top = find_all_top_item();
$c_cart = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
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
    #tabs {
        overflow: hidden;
        background-color: #fff;
        padding-top: 10px;
    }

    /*Head area*/
    #tabs .head {
        display: inline-block;
        width: 100%;
        background: white;
        /* box-shadow: 0 1px 2px 1px #e3e6eb; */
    }

    #tabs .head ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    #tabs .head li {
        float: left;
        /* border: none; */
        background: white;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 13px;
        color: #000;
        border: #EEE solid 1px;
        margin-bottom: 20px;
        margin: 2px;
    }

    /*Head area active tab*/
    #tabs li.active {
        border-bottom: darkgreen solid 2px;
    }

    /*Content area*/
    #tabs .content>div {
        display: none;
        color: #000;
    }

    /*Content area active tab*/
    #tabs .content>div.active {
        display: block;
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

    .elevate {
        box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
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

    .bg-new {
        background-color: #f4f4f4;
    }

    /*End*/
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
            <div class="back-button"><a href="home.php"><i class="lni lni-arrow-left"></i></a></div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['Favorites']; ?></h6>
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

    <div class="page-content-wrapper">
        <div id="tabs" class=" bg-new">
            <div class="head">
                <ul>
                    <li class="active font-weight-bold" style="font-size: 10px; "><?php echo $lang["FavoriteItems"]?>
                    </li>
                    <li class=" font-weight-bold" style="font-size: 10px; "><?php echo $lang["FavoriteCarts"]?></li>
                    <li class=" font-weight-bold" style="font-size: 10px; "><?php echo $lang["RecentOrders"]?></li>
                </ul>
            </div>

            <div class="content bg-new">

                <div class="active bg-new">
                    <div class="row g-3 px-2" style="margin-bottom: var(--bs-gutter-y);" id="ev-wrapp">
                        <div class="margin-top: 100px;"></div>
                        <?php 
                                $all_favorites =  find_item_favorites_by_customer_id($_SESSION['customer_id']);
                                while ($row1 = sqlsrv_fetch_array($all_favorites, SQLSRV_FETCH_ASSOC)) {
                                    $result = check_inventory_total_balance($row1["item_id"], 1);
                                    $check_inv = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
                                    if(!$check_inv){ continue; }
                                    $row = find_item_by_item_id($row1['item_id']);
                                    $in_cart = false;
                                    $item_qty = 0;
                                    if (isset($_SESSION["customer_id"])) {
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
                            <div class="card weekly-product-card" <?php if (!isset($price["price"])) { ?>
                                style="opacity: 0.4; filter: alpha(opacity=40); background-color: #FFFFFF;" <?php } ?>>

                                <div class="card-body d-flex align-items-center" style="padding: 0.2rem">

                                    <div class="product-thumbnail-side" style="max-width: 100px;">
                                        <a class="wishlist-btn" href="#"></a>
                                        <?php if (isset($price["price"])) { ?><a class="product-thumbnail d-block"
                                            href="single-product.php?id=<?php echo $row["id"]; ?>&type=favorites&mainType=0; ?>&mainId=0">
                                            <?php } ?>
                                            <img style="border-radius: 0.75rem; width: 100px; height: 100px;"
                                                src="<?php echo "admin/" . $item_image; ?>" alt="">
                                            <?php if (isset($price["price"])) { ?> </a> <?php } ?>
                                    </div>

                                    <?php
                                        $check = sqlsrv_num_rows(check_inventory_total_balance($row["item_id"], "1"));

                                        if (isset($_SESSION["customer_id"])) {
                                            $addedToCart = find_all_cart_by_customer_group($_SESSION["customer_id"], $row['item_id']);
                                        }
                                        ?>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-10">
                                                <?php if (isset($price["price"])) { ?>
                                                <a class="product-title d-block" class=""
                                                    href="single-product.php?id=<?php echo $row["id"]; ?>"
                                                    <?php if (!isset($price["price"])) { ?> style="color: gray;"
                                                    <?php } ?>>
                                                    <?php } ?>
                                                    <div>
                                                        <div
                                                            style="margin-bottom: 0.5rem; font-weight: 700; font-size: 12px; color:black">
                                                            <?php if ($_SESSION['lang'] == 'en' || trim($row["title_am"]) == "") {
                                                                echo trim($row["title_en"]);
                                                            } else {
                                                                echo trim($row["title_am"]);
                                                            } ?>
                                                        </div>
                                                    </div>
                                                    <?php if (isset($price["price"])) { ?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                            <div class="col-2 text-right">
                                                <?php if (isset($_SESSION["customer_id"])) {
                                                    $fav_status = find_favorite_by_customer_and_item($_SESSION['customer_id'], $row['item_id']);
                                                    $action = $fav_status ? 0 : 1; 
                                                    ?>
                                                <a id="fav-btn-<?php echo $row['item_id']; ?>"
                                                    onclick="favorite(<?php echo $row['item_id']; ?>, <?php echo $action; ?>);">
                                                    <i id="fav-icon-<?php echo $row['item_id']; ?>"
                                                        class="fa <?php if($fav_status) { echo 'fa-heart'; } else { echo 'fa-heart-o'; }?>"
                                                        style="color: #006e35" aria-hidden="true"></i>
                                                </a>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <!-- <form class="cart-form row" action="#" method="post"> -->
                                        <?php if (isset($_SESSION["customer_id"])) { ?>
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
                                                            } else {
                                                                echo $lang['etb'] . " " . $qtyTimesPrice;
                                                            }
                                                            ?>
                                                </span>
                                            </p>

                                            <div class="input-group mb-1 justify-content-center"
                                                id="<?php echo "plus-minus-group" . $row["item_id"]; ?>"
                                                style="<?php if (!$in_cart) { ?> display:none <?php } ?>;">
                                                <div class="input-group-prepend" style="margin-right:4px">
                                                    <a class="btn btn-success btn-circle"
                                                        onclick="incrementItem(<?php echo $row['item_id']; ?>, false, <?php echo $item_qty; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>');"
                                                        style="background:white; color: green; border: 1px solid green;"><i
                                                            class="fa fa-minus"></i></a>
                                                </div>

                                                <form onSubmit="return false;">
                                                    <input type="number"
                                                        <?php if (trim(strval($price['uom'])) == "KG") { ?> step=".01"
                                                        min="0.1" <?php } ?>
                                                        id="<?php echo "qty_count" . $row["item_id"]; ?>"
                                                        style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px;"
                                                        value="<?php echo $amountInCart['qty']; ?>"
                                                        <?php if ($in_cart) { ?>
                                                        name="<?php echo $amountInCart['id']; ?>" <?php } ?>
                                                        onblur="updateCartInput(<?php echo $row['item_id']; ?>, '<?php echo $lang['etb']; ?>', <?php echo $price['price']; ?>, '<?php echo trim($price['uom']); ?>')">
                                                </form>
                                                <div class="input-group-prepend" style="margin-left:3px">
                                                    <a class="btn btn-success btn-circle"
                                                        onclick="incrementItem(<?php echo $row['item_id']; ?>, true, <?php echo $item_qty; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>');"><i
                                                            class="fa fa-plus"></i></a>
                                                </div>
                                            </div>

                                            <?php if ($in_cart) { ?>
                                            <div class="col-6 mb-1">
                                                <button type="button" name="submit"
                                                    id="<?php echo "qty" . $row["item_id"]; ?>"
                                                    style="display: none; padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                                    onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                                                    class="btn btn-danger" value=""
                                                    <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                                                    <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                        aria-hidden="true"></i>
                                                    <?php echo $lang['add']; ?>
                                                </button>
                                            </div>
                                            <?php } ?>
                                            <?php if (!$in_cart) { ?>
                                            <div class="col-6 mb-1">
                                                <button type="button" name="submit"
                                                    id="<?php echo "qty" . $row["item_id"]; ?>"
                                                    style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                                    onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                                                    class="btn btn-danger" value=""
                                                    <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                                                    <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                        aria-hidden="true"></i>
                                                    <?php echo $lang['add']; ?>
                                                </button>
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
                                                            } else {
                                                                echo $lang['etb'] . " " . $qtyTimesPrice;
                                                            }
                                                            ?>
                                                </span>
                                            </p>

                                            <div class="col-6 mb-1">
                                                <button type="button" name="submit" data-toggle="modal"
                                                    data-target="#myModal2"
                                                    style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                                                    class="btn btn-danger" value=""
                                                    <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                                                    <i class="fa fa-shopping-cart" style="margin-right: 10px;"
                                                        aria-hidden="true"></i>
                                                    <?php echo $lang['add']; ?>
                                                </button>
                                            </div>

                                        </div>

                                        <?php } ?>

                                        <!-- </form> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                    } ?>
                    </div>
                </div>
                <div class="bg-white">
                    <?php 
                        $all_cart_favorites = find_cart_favorites_by_customer_id($_SESSION['customer_id']);
                        while($row1 = sqlsrv_fetch_array($all_cart_favorites, SQLSRV_FETCH_ASSOC)) {
                            ?>
                    <hr>
                    <div class="single-order-status">

                        <div class="container">
                            <div class="row">

                            </div>
                        </div>

                        <div class="mb-3">
                            <!-- <div class="card mb-3" style="background-color: #1ab565 !important"> -->
                            <!-- <div class="card mb-3" style="background-color:  #1ab565  !important"> -->
                            <div class="container">
                                <div class="row">
                                    <div class="col-7">
                                        <a href="favDetail.php?id=<?php echo $row1['cart_id']; ?>">
                                            <div class="card-body d-flex align-items-center">
                                                <div class="order-icon mr-2">
                                                    <i class="fa fa-cart"></i>
                                                </div>
                                                <div class="order-status text-dark" style="font-size: 12px">
                                                    <i class="fa fa-calendar"></i>
                                                    <?php echo $row1["year"] . "-" . $row1["month"] . "-" . $row1["day"]; ?>
                                                    <span class="order-date text-dark" style="font-size: 11px">
                                                        <br>
                                                        <?php echo $row1['cart_name']; ?> <br>
                                                        <?php echo $row1['Totals']; ?> items <br>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-5" style="">
                                        <a href="favDetail.php?id=<?php echo $row1['cart_id']; ?>">
                                            <div class="mt-1" style="color:Transparent; ">
                                                status:
                                            </div>
                                            <div class="text-center">
                                                <span class="" style="font-size:12px">View More</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                        }
                    ?>
                </div>
                <div class="bg-white">
                    <?php 
                        $order = find_order_by_order_id($_SESSION["customer_id"]);
                        while ($row = sqlsrv_fetch_array($order, SQLSRV_FETCH_ASSOC)) {
                            if (($row["year"] != null || $row["year"] != "") && $row['status'] == 1) {
                ?>
                    <hr>
                    <div class="single-order-status">

                        <div class="container">
                            <div class="row">

                            </div>
                        </div>

                        <div class="mb-3">
                            <!-- <div class="card mb-3" style="background-color: #1ab565 !important"> -->
                            <!-- <div class="card mb-3" style="background-color: <?php if($row['status'] == 1) {?> #1ab565 <?php } else {?> #16a596 <?php }?> !important"> -->
                            <div class="container">
                                <div class="row">
                                    <div class="col-7">
                                        <a href="orderDetail.php?id=<?php echo $row["order_id"]; ?>&fav=1">
                                            <div class="card-body d-flex align-items-center">
                                                <?php if($row['status'] == 1) {?>
                                                <div class="order-icon">
                                                    <i class="lni lni-checkmark-circle"></i>
                                                </div>
                                                <?php } else {?>
                                                <div class="order-icon">
                                                    <i class="fa fa-dot-circle-o blink"></i>
                                                </div>
                                                <?php }?>
                                                <div class="order-status text-dark" style="font-size: 12px">
                                                    <i class="fa fa-calendar"></i>
                                                    <?php echo $row["year"] . "-" . $row["month"] . "-" . $row["day"]; ?>
                                                    <span class="order-date text-dark" style="font-size: 11px">
                                                        <?php if($row["total"] > 1) { $amount = $lang['items']; } else { $amount = $lang['item']; }?>
                                                        <br>
                                                        <?php echo $row["total"] . " $amount "?>
                                                        <br>
                                                        <?php echo $row["total_price"] . " " .  $lang['etb']; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-5"
                                        style="<?php if($row['status'] != 1) {?> border-left: 1px solid #CCC <?php }?>">
                                        <a
                                            href="orderDetail.php?id=<?php echo $row["order_id"]; ?>&fav=1">
                                            <?php if($row['status'] == 1) {?>
                                            <div class="mt-1" style="color:Transparent; ">
                                                status:
                                            </div>
                                            <div class="text-center">
                                                <span class=""
                                                    style="font-size:12px"><?php echo $lang['delivered']; ?></span>
                                                <i class="fa fa-check " style="font-size:12px"></i>
                                            </div>
                                            <?php } else {?>
                                            <div class="mt-1" style="color:Transparent; ">
                                                status:
                                            </div>
                                            <div class="text-center">
                                                <span class=""
                                                    style="font-size:12px"><?php echo $lang['viewStatus']; ?></span>
                                            </div>
                                            <?php }?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                            }
                        }
                    ?>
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
                            <span><?php if ($total_amt != 0) { echo $total_amt; } else { echo $lang['cart']; } ?></span>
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
    $("#tabs > .head > ul > li").click(function(e) {
        $(this).addClass("active");
        $(this).siblings().removeClass("active");
        index = $(this).index();

        $("#tabs > .content > div").removeClass("active");
        $("#tabs > .content > div:nth-child(" + (index + 1) + ")").addClass("active");
    });

    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }

    function favorite(id, fav) {
        console.log("fav" + fav);
        data_r = {};
        if (fav == 1) {
            data_r = {
                favorite_item: 1,
                item_id: id,
            };
        } else {
            data_r = {
                delete_item: 1,
                item_id: id,
            };
        }

        $.ajax({
            url: "addFavorite.php",
            data: data_r,
            method: "POST",
            success: function(rt) {
                // var result = JSON.parse(rt);
                // if (result.error > 0) {
                //     $('#cartStatus').html(
                //         '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #770000;z-index: 1000;' +
                //         'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                //         result.message + '</h4></div>'
                //     );
                // } else {
                //     $('#cartStatus').html(
                //         '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #006e35;z-index: 1000;' +
                //         'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' +
                //         result.message + '</h4></div>'
                //     );
                // }
                // $('#cartStatus').fadeIn(100).delay(2000).queue(function() {
                //     $('#cartStatus').fadeOut(1000);
                //     $(this).dequeue();
                // });
                // if (fav == 1) {
                //     $("#fav-icon-" + id).attr('class', 'fa fa-heart');
                //     $("#fav-btn-" + id).attr('onclick', 'favorite(' + id +
                //         ',0)')
                // } else {
                //     $("#fav-icon-" + id).attr('class', 'fa fa-heart-o');
                //     $("#fav-btn-" + id).attr('onclick', 'favorite(' + id + ',1)')
                // }
                window.location = "favorites.php";
            }
        });
    }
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

                totalPrice = (posts.total);
                totalPrice = parseFloat(totalPrice);
                totalPrice = totalPrice.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);
                //$("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                $('#plus-minus-group' + id).css('display', 'inline-flex');
                $("#qty" + id).css('display', 'none');
                $("#qty_count" + id).attr('value', posts.amount);
                $("#total_of_" + id).html(currency + " " + newTotal);
                $("#qty_count" + id).attr('name', posts.id);
                $("#cartText").html(totalPrice);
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
                $("#cartText").html(totalPrice);

                if (parseFloat(posts.amount) <= 0) {
                    $("#total_of_" + id).html(currency + " " + price);
                    $('#plus-minus-group' + id).css('display', 'none');
                    deleteFromCart(id);
                    $("#qty" + id).css('display', 'block');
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
                    var posts = JSON.parse(rt);
                    totalPrice = (posts.total);
                    totalPrice = parseFloat(totalPrice);
                    totalPrice = totalPrice.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    amt = parseFloat(qty);
                    newTotal = (amt * price).toFixed(2);
                    console.log(newTotal);
                    document.getElementById("qty_count" + item_id).value = qty;
                    //window.location.reload();
                    $("#total_of_" + item_id).html(currency + " " + newTotal);
                    $("#cartText").html(totalPrice);

                }
            });

        }
    }
    </script>
    </script>
</body>

</html>