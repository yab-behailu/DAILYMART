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
if (isset($_GET["type"])) {
    if ($_GET["type"] == 'all') {
        $header = find_all_product_group_order_by_cat();
    } else if ($_GET["type"] == 'catagory') {
        $header = find_product_group_by_category_id($_GET["id"]);
    } else {
        $header = find_product_group_by_product_id($_GET["id"]);
    }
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

    <!-- Header Area-->
    <div class="header-area" id="headerArea">
        <div class="container h-100 d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button">
                <a <?php if ($_GET["type"] == 'all') { ?> href="home.php" <?php } else { ?>
                    href="<?php echo $_GET['type']; ?>.php?id=<?php echo $_GET['id']; ?>" <?php } ?>><i
                        class="lni lni-arrow-left"></i></a>
            </div>
            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0"><?php echo $lang['dailyMartOnline']; ?></h6>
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
                    <li><a href="favorites.php"><i class="fa fa-heart-o"></i><?php echo $lang['Favorites']; ?></a></li>
                </ul>
            </div>
        </div>
    </div>

    <!--Body content-->
    <div class="page-content-wrapper">

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 document_header" id="dv_document_header"
            style="padding: 0;z-index: 1000;background: #006e35;color: white">

            <div class="dv_header3" style="margin-top: 0;padding-left: 10px;"></div>

        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="dv_scroll" style="margin-bottom: 50px;">
            <?php
        // while ($row1 = sqlsrv_fetch_array($header, SQLSRV_FETCH_ASSOC)) {
            if($_GET['type'] == 'sub-catagory') {
                $items = find_item_by_sub_id_paginate($_GET["id"], 0);
            } else {
                $items = find_item_by_product_group_id_paginate($_GET["id"], 0);
            }
            if (sqlsrv_num_rows($items) > 0) {
                ?>

            <div class="single_container" style="padding-left: 1.5rem;padding-right: 1.5rem;">
                <!-- <div class="single_container_header" style="padding: 0;background: #006e35;color: white">
                        <div class="dv_header3"
                             style="padding-left: 10px;"> <?php if ($_SESSION['lang'] == 'en') {
                              //  echo find_category_by_cat_id($row1["category_id"])["title_en"] . " / " . $row1["title_en"];
                            } else {
                               // echo find_category_by_cat_id($row1["category_id"])["title_am"] . " / " . $row1["title_am"];
                            } ?> </div>
                    </div> -->
                <div class="row g-3" style="margin-bottom: var(--bs-gutter-y);" id="ev-wrapp">
                    <?php

                        while ($row = sqlsrv_fetch_array($items, SQLSRV_FETCH_ASSOC)) {
                            $result = check_inventory_total_balance($row["item_id"], 1);
                            $check_inv = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
                            if(!$check_inv){ continue; }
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
                                //  $qtyTimesPrice = strval((trim($amountInCart["uom"]) === "KG") ? number_format((float)number_format($price["price"], 2) * $amountInCart["qty"], 2) : number_format(number_format($price["price"], 2) * $amountInCart["qty"], 2));
                                //  $qtyTimesPrice = number_format($price["price"], 2) * $amountInCart["qty"];
                                 $qtyTimesPrice = $price["price"] * floatval($amountInCart["qty"]);
                                 if (!isset($price["price"])) { continue; }
                                ?>

                    <div class="col-12 col-md-6">
                        <div class="card weekly-product-card" <?php if (!isset($price["price"])) { ?>
                            style="opacity: 0.4; filter: alpha(opacity=40); background-color: #FFFFFF;" <?php } ?>>
                            <div class="card-body d-flex align-items-center" style="padding: 0.2rem">
                                <div class="product-thumbnail-side" style="max-width: 100px;">
                                    <a class="wishlist-btn" href="#"></a>
                                    <?php if (isset($price["price"])) { ?><a class="product-thumbnail d-block"
                                        href="single-product.php?id=<?php echo $row["id"]; ?>&type=allProduct&mainType=<?php echo $_GET["type"]; ?>&mainId=<?php echo $_GET["id"]; ?>">
                                        <?php } ?>
                                        <img style="border-radius: 0.75rem; width: 100px; height: 100px;"
                                            src="<?php echo "admin/" . $item_image; ?>" alt="">
                                        <?php if (isset($price["price"])) { ?> </a> <?php } ?>
                                </div>
                                <?php $check = sqlsrv_num_rows(check_inventory_total_balance($row["item_id"], "1"));
                                            if (isset($_SESSION["customer_id"])) {
                                                $addedToCart = find_all_cart_by_customer_group($_SESSION["customer_id"], $row['item_id']);
                                            } ?>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-9">
                                            <?php if (isset($price["price"])) { ?>
                                            <a class="product-title d-block" class=""
                                                href="single-product.php?id=<?php echo $row["id"]; ?>"
                                                <?php if (!isset($price["price"])) { ?> style="color: gray;" <?php } ?>>
                                                <?php } ?>
                                                <div>
                                                    <div
                                                        style="margin-bottom: 0.5rem; font-weight: 700; font-size: 12px; color:black"> <?php if ($_SESSION['lang'] == 'en' || trim($row["title_am"]) == "") {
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
                                        <div class="col-3">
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
                                    <?php if(isset($_SESSION["customer_id"])) { ?>
                                    <div class="row col-md-12 justify-content-center">
                                        <?php if(isset($price["price"])) {?>
                                        <span style="font-size: 12px; color: gray; margin-bottom: -1px">
                                            <?php echo (isset($discount_per["discount_per"])) ?  $lang['etb']." " . number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ',') : $lang['etb']." " . $price["price"]; ?>
                                            <span style="font-size: 12px;">
                                                <?php echo (isset($discount_per["discount_per"])) ? $lang['etb']." " . $price["price"] : ""; ?>
                                            </span><span
                                                style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo "(" . trim($price["uom"]) . ")"; ?></span>
                                        </span>
                                        <?php } else {?>
                                        <span
                                            style="color: red; margin-bottom: 0.5rem; font-weight: 700; font-size: 12px;"><?php
                                                            if(!isset($price["price"])) echo $lang['outOfStock']; ?></span>
                                        <?php }?>
                                        <p class="sale-price text-dark font-weight-bold mb-0"
                                            style="font-size: 15px; <?php if(!isset($price["price"])) { ?> color: gray;<?php } ?>">
                                            <span style="font-size: 12px;"
                                                id="<?php echo "total_of_" . $row["item_id"]; ?>">
                                                <?php 
                                                        if($qtyTimesPrice == 0 && isset($price["price"])) { 
                                                            echo $lang['etb']. " " .$price["price"]; 
                                                        } 
                                                        else {
                                                            echo $lang['etb']." " . $qtyTimesPrice; 
                                                        }
                                                        // echo $lang['etb']." " . $qtyTimesPrice; 
                                                    ?>
                                            </span>
                                        </p>

                                        <div class="input-group mb-3 justify-content-center mt-1"
                                            id="<?php echo "plus-minus-group" . $row["item_id"]; ?>"
                                            style="<?php if(!$in_cart) {?> display:none <?php } ?>; margin-top: -10px;">
                                            <div class="input-group-prepend" style="margin-right:4px">
                                                <a class="btn btn-success btn-circle"
                                                    onclick="incrementItem(<?php echo $row['item_id']; ?>, false, <?php echo $item_qty; ?>, <?php echo $price['price'];?>, '<?php echo $lang['etb']; ?>');"
                                                    style="background:white; color: green; border: 1px solid green;"><i
                                                        class="fa fa-minus"></i></a>
                                            </div>
                                            <form onSubmit="return false;">
                                                <input type="number" <?php if(trim(strval($price['uom'])) ==  "KG") { ?>
                                                    step=".01" min="0.1" <?php } else { ?> step=1 min=1 <?php } ?>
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
                                        <?php } ?>
                                        <?php if(!$in_cart) {?>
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
                                                class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?>
                                                disabled <?php } ?>>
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
                        }?>
                </div>
            </div>

            <?php
            //}
        } ?>

        </div>

        <input type="hidden" id="offset" value="20">
        <input type="hidden" id="prevoffset" value="0">
        <input type="hidden" id="category" value="<?php echo $_GET['id']?>">
        <input type="hidden" id="type" value="<?php echo $_GET['type']?>">

        <div id="cartStatus"></div>
        <!-- Internet Connection Status-->
        <div class="internet-connection-status" id="internetStatus"></div>
        <!-- Footer Nav-->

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
                var result = JSON.parse(rt);
                if (result.error > 0) {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #770000;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' + result.message + '</h4></div>'
                    );
                } else {
                    $('#cartStatus').html(
                        '<div class="alert  alert-dismissable" id="flash-msg1" style="padding: 0px"> <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #006e35;z-index: 1000;' +
                        'color:#ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0px;">' + result.message + '</h4></div>'
                    );
                }
                $('#cartStatus').fadeIn(100).delay(2000).queue(function() {
                    $('#cartStatus').fadeOut(1000);
                    $(this).dequeue();
                });
                if (fav == 1) {
                    $("#fav-icon-" + id).attr('class', 'fa fa-heart');
                    $("#fav-btn-" + id).attr('onclick', 'favorite(' + id +
                        ',0)')
                } else {
                    $("#fav-icon-" + id).attr('class', 'fa fa-heart-o');
                    $("#fav-btn-" + id).attr('onclick', 'favorite(' + id + ',1)')
                }
            }
        });
    }
    </script>
    <script>
    window.onscroll = yHandler;
    var count = 0;

    function yHandler() {
        var offset = parseInt($('#offset').val());
        var type = $('#type').val();
        var prevoffset = parseInt($('#prevoffset').val());
        var id = parseInt($('#category').val());

        var wrap = document.getElementById("ev-wrapp");

        var contentHeight = wrap.offsetHeight;
        var yOffset = window.pageYOffset;
        var y = yOffset + window.innerHeight;
        if (y >= (contentHeight - 6000) && count != offset) {
            count = offset;
            console.log("overscroll");
            $.ajax({
                url: "loadMoreCategory.php",
                data: {
                    offset: offset,
                    id: id,
                    type: type
                },
                method: "POST",
                success: function(rt) {
                    if (rt == 0) {
                        console.log("no more");
                        return;
                    }
                    count++;
                    console.log(count);
                    // if(count == 0){
                    var items = $.trim(rt);
                    if (prevoffset != offset) {
                        // if(count == 6){
                        wrap.innerHTML += items;
                        $("#prevoffset").attr('value', (offset));
                        $("#offset").attr('value', (offset + 20));
                        // count = 0;
                        // }
                    }
                    // }

                }
            });
            // count ++;
        }
        // count = 1;
    }

    function formSubmit() {
        console.log("skipping");
        return false;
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
                console.log("The returned id is:" + posts.id);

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
                $("#total_of_" + id).html(currency + " " + newTotal);
                $("#qty_count" + id).attr('name', posts.id);
                $("#cartText").html(totalPrice);
            }
        });

    }

    function setOnevent() {
        alert("here!");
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

                document.getElementById("qty_count" + id).value = posts.amount;

                newTotal = (posts.amount * price).toFixed(2);
                console.log("newTotal is " + newTotal);

                $("#cartStatus").html(posts.successMessage);
                $("#cartNumber").html(posts.cartValue);
                // $("#qty_count" + id).attr('value', posts.amount);
                $("#total_of_" + id).html(currency + " " + newTotal);
                // console.log();

                if (parseFloat(posts.amount) <= 0) {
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
                    Item_id: item_id,
                    Qty: qty,
                    new: true,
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
</body>

</html>