<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
//redirect_to("upgrade.php");
$combo_header = find_all_active_combo_header();
$category = find_all_Category();
$discount = find_all_discount();
$slider = find_home_slider();
$top = find_top_six_item();

$c_cart = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    //clearstatcache(true);
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
}

if (isset($_POST['submit'])) {
    if ($_SESSION['lang'] == 'en')
        $_SESSION['lang'] = 'am';
    else $_SESSION['lang'] = 'en';
    echo "<meta http-equiv='refresh' content='0'>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
    <meta name="description" content="Daily Mart">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#100DD1">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <!-- Title-->
    <title>Daily Mart</title>

    <link rel="shortcut icon" href="account/images/logo.png" type="image/x-icon" />

    <!-- Stylesheet-->
    <link rel="stylesheet" href="style.css">
    <!-- Web App Manifest-->
    <link rel="manifest" href="manifest.json">
    <link rel="stylesheet" href="css/swiper/swiper-bundle.css" />
    <style>
        .elevate {
            box-shadow: 0 16px 32px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
        }

        #btnFlow {
            position: fixed;
            bottom: 65px;
            right: 17px;
            z-index: 1000;
            font-size: 16px;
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

        .elevate {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
        }

        .center {
            /* position: relative;
            width: 100% */
        }

        .reason-container {
            /* position: absolute;
            width: 92%;
            left: 4%; */
        }

        .clearview {
            /* position: absolute; */
            /* bottom: 0; */
            height: 10px;
            /* color: white; */
        }

        .icon-c {
            background: rgba(0, 0, 0, 0.01);
        }
    </style>
</head>

<body style="background: #f5f7fc">

    <!-- Preloader-->
    <!--<div class="preloader" id="preloader">-->
    <!--    <div class="spinner-grow text-secondary" role="status">-->
    <!--        <div class="sr-only">Loading...</div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Header Area-->
    <div class="header-area" id="headerArea">
        <div class="container h-100 d-flex align-items-center justify-content-between">
            <!-- Navbar Toggler-->
            <div class="suha-navbar-toggler d-flex flex-wrap" id="suhaNavbarToggler">
                <span></span><span></span><span></span>
            </div>
            <!-- Logo Wrapper-->
            <div class="logo-wrapper">
                <a href="home.php">
                    <img src="account/images/logo.png" style="width: 70px" alt="">
                </a>
            </div>
            <!-- Search Form-->
            <div class="top-search-form">
                <h6 class="mb-0"> <?php echo $lang['dailyMartOnline']; ?></h6>
                <!--            <form action="#" method="">-->
                <!--                <input class="form-control" type="search" placeholder="Enter your keyword">-->
                <!--                <button type="submit"><i class="fa fa-search"></i></button>-->
                <!--            </form>-->
            </div>
            <!-- Language Toggler-->
            <form action="#" method="post">
                <div>
                    <?php if ($_SESSION['lang'] == 'en') { ?> <button type="submit" name="submit" value="Save" onclick="changeLan()" class="btn btn-light elevate">EN</button> <?php } else { ?><button type="submit" name="submit" value="Save" onclick="changeLan()" class="btn btn-light elevate">አማ</button>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidenav Black Overlay-->
    <div class="sidenav-black-overlay"></div>

    <?php
    require_once("all_home_items_/sidenav.php");
    ?>

    <div class="page-content-wrapper">

        <!-- Hero Slides-->
        <!-- <div class="hero-slides owl-carousel"> -->
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel" data-interval="3000">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active" style="color: black;">
                </li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <?php $k = 1;
                while ($row = sqlsrv_fetch_array($slider, SQLSRV_FETCH_ASSOC)) { ?>


                    <div class="carousel-item <?php if ($k == 1) { ?> active <?php } ?>">

                        <?php if (isset($_SESSION['customer_id'])) { ?>
                            <p style="color:black; position: absolute; top: 8px;left: 10px;"> Hello, <strong>
                                    <?php echo $user["first_name"] . " " . trim($user["middle_name"]); ?>! </strong> </p>
                        <?php } ?>
                        <img class="d-block w-100" src="<?php echo "admin/" . $row["image"]; ?>" alt="<?php echo $k; ?> slide">
                    </div>


                <?php $k++;
                } ?>
            </div>
        </div>


        <!-- Product Catagories-->
        <div class="product-catagories-wrapper py-3">
            <div class="container">
                <div class="section-heading d-flex align-items-center justify-content-center">
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                    <h6 class="col-auto mx-1" style="margin-top: 0.5 rem;"> <?php echo $lang['productByCategory']; ?>
                    </h6>
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                </div>
                <div class="product-catagory-wrap">
                    <div class="row g-3">
                        <?php while ($row = sqlsrv_fetch_array($category, SQLSRV_FETCH_ASSOC)) {
                            if ($row["image"] != null || $row["image"] != "") {
                        ?>
                                <!-- Single Catagory Card-->
                                <div class="col-4">
                                    <div class="card catagory-card">
                                        <div class="card-body" style="padding:0.1rem">
                                            <a href="catagory.php?id=<?php echo $row["category_id"]; ?>">
                                                <i class="">
                                                    <img src="<?php echo "admin/" . $row["image"]; ?>" alt="" style="width: 100%;border-radius: 0.75rem">
                                                </i>
                                                <span style="color:#000">

                                                    <?php if ($_SESSION['lang'] == 'en'  || trim($row["title_am"]) == "") {
                                                        echo $row["title_en"];
                                                    } else echo $row["title_am"]; ?></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } ?>

                    </div>
                </div>

                <div class="row">
                    <div class="col-6 col-md-3 col-lg-2">
                        <a class="btn btn-danger btn-sm" style="margin-top: 1.5rem!important;margin-bottom: -1.0rem;" href="allProduct.php?type=all&id=0"><i class="fa fa-list mr-2" aria-hidden="true"></i><?php echo $lang['browseAllProducts']; ?> </a>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2 text-right">
                        <a class="btn btn-danger btn-sm" style="margin-top: 1.5rem!important;margin-bottom: -1.0rem;" href="favorites.php"><i class="fa fa-heart-o mr-2" aria-hidden="true"></i><?php echo $lang['browseAllFavorites']; ?> </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if (sqlsrv_num_rows($discount) > 0) { ?>
            <!-- Flash Sale Slide-->
            <div class="flash-sale-wrapper">
                <div class="container">
                    <div class="section-heading d-flex align-items-center justify-content-between">
                        <h6 class="ml-1">Discount Item</h6>
                        <a class="btn btn-primary btn-sm" href="discounted.php">View All</a>
                    </div>
                    <!-- Flash Sale Slide-->
                    <div class="flash-sale-slide owl-carousel">
                        <?php
                        while ($row = sqlsrv_fetch_array($discount, SQLSRV_FETCH_ASSOC)) {
                            $item = find_item_by_id($row["item_id"]);
                            $price = find_price_by_item_id($row["item_id"]);
                            $discount_per = find_discount_by_item_id($row["item_id"]);
                        ?>
                            <!-- Single Flash Sale Card-->
                            <div class="card flash-sale-card">
                                <div class="card-body">
                                    <a href="single-product.php?id=<?php echo $item["id"]; ?>&type=home">
                                        <img style="border-radius: 0.75rem;" src="<?php echo "admin/" . $item["image"]; ?>" alt="">
                                        <span class="product-title"> <?php if ($_SESSION['lang'] == 'en'  || trim($item["title_am"]) == "") {
                                                                            echo $item["title_en"];
                                                                        } else {
                                                                            echo $item["title_am"];
                                                                        } ?></span>

                                        <p class="sale-price">
                                            ETB
                                            <?php echo number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ','); ?>
                                            <span class="real-price">
                                                ETB <?php echo number_format($price["price"], 2, '.', ','); ?>
                                            </span><span style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo "(" . trim($price["uom"]) . ")"; ?></span>
                                        </p>

                                        <span class="progress-title"><?php echo $discount_per["discount_per"]; ?>
                                            % Discount</span>

                                    </a>
                                </div>
                            </div>

                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php if (sqlsrv_num_rows($combo_header) > 0) { ?>
            <hr class="mb-0" style="margin-bottom:0px;">
        <?php } ?>

        <div class="top-products-area clearfix pb-3 pt-0 mt-0">
            <div class="container">
                <div class="section-heading d-flex align-items-center justify-content-between">
                    <!-- <h6 class="ml-1">Holiday Packages</h6> -->
                </div>
                <div class="row g-3">
                    <?php
                    while ($row = sqlsrv_fetch_array($combo_header, SQLSRV_FETCH_ASSOC)) {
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
                                    <a class="product-thumbnail d-block" href="single-package.php?from=home&id=<?php echo $row['id'] ?>">
                                        <img style="border-radius: 0.75rem; " class="mb-2" src="<?php echo $item_image; ?>" alt="">

                                        <a class="product-title d-block text-center" style="font-size:12px; color: gray;" href="single-package.php?from=home&id=<?php echo $row['id'] ?>">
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
                                                    $item = find_item_by_id($row2["item_id"]);
                                                ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><i class="fa fa-check text-success"></i>
                                                            <?php echo $row2['item_description'] ?></span>
                                                        <span class="">
                                                            <?php echo abs($row2['quantity']) . ' ' . $item['sales_uom']
                                                            ?>
                                                        </span>
                                                    </li>
                                                <?php  } ?>
                                            </ul>
                                            <div class="text-dark mt-2" style="font-size: 14px;text-decoration: none;text-transform: uppercase;">
                                                Total Price: <span class="text-success font-weight-bold" style="font-size: 17px;">ETB <?php echo $row['price']; ?></span> only
                                            </div>

                                            <div class="row justify-content-center px-5 mb-3">
                                                <a class="btn btn-danger btn-sm" id="pa<?php echo $row['id'] ?>" style="<?php if ($in_cart) { ?>display:none<?php } ?>" onclick="addPackage(<?php echo $row['id']; ?>, 1, <?php echo $row['price']; ?>);"><i class="fa fa-shopping-cart text-light mr-2"></i>Add To Cart</a>
                                                <div class="input-group mb-3 justify-content-center" style="<?php if (!$in_cart) { ?>display:none<?php } ?>" id="<?php echo "plus-minus-group" . $row['id']; ?>">
                                                    <div class="input-group-prepend" style="margin-right:4px">
                                                        <a style="color: green; background: white; margin-right: 2px; margin-top:8px;" class="btn btn-success btn-circle" onclick="incrementPackage(<?php echo $row['id']; ?>, false, <?php echo $row['price']; ?>, 'ETB');" style="background:white; color: green; border: 1px solid green;">
                                                            <i class="fa fa-minus"></i>
                                                        </a>
                                                    </div>
                                                    <form onSubmit="return false;">
                                                        <input disabled type="number" style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px; height: 1.5rem; margin-top:8px;" id="pi<?php echo urldecode($row["id"]); ?>" value="<?php if ($in_cart) echo $amountInCart['qty'];
                                                                                                                                                                                                                                                                            else echo 0; ?>">
                                                    </form>
                                                    <div class="input-group-prepend" style="margin-left:4px; margin-top:8px;">
                                                        <a style="color: white; " onclick="incrementPackage(<?php echo $row['id']; ?>, true, <?php echo $row['price']; ?>, 'ETB');" class="btn btn-success btn-circle"><i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                </div>
                            </div>
                        </div>
                    <?php  } ?>
                </div>
            </div>
        </div>


        <!-- Top Products-->
        <div class="container mt-3">
            <div class="row">
                <div class="section-heading d-flex align-items-center justify-content-center">
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                    <h6 class="col-auto mx-1"><?php echo $lang['weeklySpecialOffers']; ?> </h6>
                    <!-- <a class="btn btn-danger btn-sm"
                        href="topItem.php">
                        <?php echo $lang['viewAll']; ?> </a> -->
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="swiper-container">
                    <div class="swiper-wrapper pl-2 mt-1" style="min-height: 250px !important">
                        <?php while ($row = sqlsrv_fetch_array($top, SQLSRV_FETCH_ASSOC)) {
                            $pro = find_item_by_item_id($row["item_id"]);
                            $price = find_price_by_item_id($row["item_id"]);
                            $discount_per = find_discount_by_item_id($row["item_id"]);
                        ?>
                            <!-- Single Top Product Card-->
                            <div class="swiper-slide col-3 col-md-4 col-lg-3 mr-3">
                                <div class="card top-product-card">
                                    <div class="card-body text-center" style="padding: 0.5rem;">
                                        <!--                        <span class="badge badge-success">Sale</span>-->
                                        <!--                        <a class="wishlist-btn" href="#">-->
                                        <!--                        </a>-->
                                        <a class="product-thumbnail d-flex justify-content-center" href="single-product.php?id=<?php echo $pro["id"]; ?>&type=home">
                                            <img style="border-radius: 0.75rem; height:150px; width:200px" class="mb-2" src="<?php echo "admin/" . $pro["image"]; ?>" alt="">
                                        </a>
                                        <a class="product-title d-block text-center" href="single-product.php?id=<?php echo $pro["id"]; ?>&type=home" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; ">
                                            <?php $limit = 26;
                                            if ($_SESSION['lang'] == 'en' || trim($pro["title_am"]) == "") {
                                                $title = trim($pro["title_en"]);
                                                $limit = 20;
                                            } else {
                                                $title = trim($pro["title_am"]);
                                            }
                                            echo $title;
                                            // . substr($title, -4, 4); 
                                            ?> </a>

                                        <p class="sale-price text-center" style="font-size: 11px;">
                                            <?php echo (isset($discount_per["discount_per"])) ? $lang['etb'] . " " . number_format($price["price"] - $price["price"] * ($discount_per["discount_per"] / 100), 2, '.', ',') : $lang['etb'] . " " . $price["price"]; ?>
                                            <span style="font-size: 12px;">
                                                <?php echo (isset($discount_per["discount_per"])) ? $lang['etb'] . " " . $price["price"] : ""; ?>
                                            </span><span style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo "(" . trim($price["uom"]) . ")"; ?></span>
                                        </p>

                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div>
                    <!-- Add Pagination -->
                    <!-- <div class="swiper-pagination"></div> -->
                </div>
            </div>
        </div>

        <div class="container mt-3 mb-2">
            <div class="row">
                <div class="section-heading d-flex align-items-center justify-content-center">
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                    <h6 class="col-auto mx-1"><?php echo $lang['featuredCategories']; ?></h6>
                    <div class="col position-relative">
                        <div class="position-absolute" style="top: 50%; border-top: 1px solid #CCC; color: transparent; min-width: 100% !important">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <?php
                $featureds = find_all_featured();
                while ($row = sqlsrv_fetch_array($featureds, SQLSRV_FETCH_ASSOC)) {
                    if ($row['featured'] == 1) {
                ?>

                        <div class="col-9 col-md-6 card elevate mb-2 justify-content-center" onclick="featuredCat(<?php echo $row['product_Id']; ?>)">
                            <!-- <div class="row justify-content-center"> -->

                            <img class="" src="admin/<?php echo $row['featured_image']; ?>" alt="Card image cap">
                            <!-- style="height: 173px; width: 260px;" -->
                            <!-- </div> -->
                            <div class="card-body">
                                <h6 class="text-center font-weight-bold mt-0 text-dark" style="font-size: 16px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; ">
                                    <?php if ($_SESSION['lang'] == 'en') {
                                        echo "Eat Fresh";
                                    } ?>
                                    <?php
                                    // echo $row['title_en'];
                                    ?>

                                    <?php
                                    if ($_SESSION['lang'] == 'en'  || trim($row["title_am"]) == "") {
                                        echo $row["title_en"];
                                    } else {
                                        echo $row["title_am"];
                                    }
                                    ?>
                                </h6>

                            </div>

                        </div>
                <?php
                    }
                }
                ?>
            </div>
        </div>

        <div class="center justify-content-center">

            <div class="reason-container p-3 card ml-1 mr-2 ">
                <h4 class="text-center mb-1">Reasons to shop with us</h4>
                <div class="row mt-3 mb-1 pt-3">
                    <div class="col-3 text-center icon-c">
                        <!-- <img src="img/svg/truck-t.svg" alt="" srcset=""> -->
                        <img src="img/svg/3.png" alt="" srcset="" width="45px" class="mt-3">
                        <!-- <i class="fa fa-truck mt-3" style="font-size: 50px; color: #006e35;"></i> -->
                    </div>
                    <div class="col-9">
                        <h6>Delivery or collection</h6>
                        <span class="text-dark">Delivery 7 days a week and free from store collection</span>
                    </div>
                </div>
                <div class="row mt-4 mb-1">
                    <div class="col-3 text-center icon-c">
                        <!-- <i class="fa fa-heart-o mt-3" style="font-size: 50px;  color: #006e35;"></i> -->
                        <img src="img/svg/2.png" alt="" srcset="" width="45px">
                    </div>
                    <div class="col-9">
                        <h6>Handled with care</h6>
                        <span class="text-dark">Great quality products picked and packed with care</span>
                    </div>
                </div>
                <div class="row  mb-1">
                    <div class="col-3 text-center icon-c mt-4">
                        <img src="img/svg/fresh-fruit-svgrepo.svg" alt="" width="45px">
                        <!-- <img src="img/svg/truck.svg" alt="" srcset=""> -->
                    </div>
                    <div class="col-9 mt-4">
                        <h6>Freshness Guarantee</h6>
                        <span class="text-dark">We only pick the freshest groceries</span>
                    </div>
                </div>
                <div class="row mt-4 mb-1">
                    <div class="col-3 text-center icon-c">
                        <!-- <img src="img/svg/truck.svg" alt="" srcset=""> -->
                        <i class="fa fa-check-circle-o mt-3" style="font-size: 50px;  color: #006e35;"></i>
                    </div>
                    <div class="col-9">
                        <h6>Brand Guarantee</h6>
                        <span class="text-dark">You can trust us! Every Birr you spend will be worth in both price
                            and quality!</span>
                    </div>
                </div>
                <div class="row mt-4 mb-1">
                    <div class="col-3 text-center icon-c">
                        <i class="fa fa-address-card-o mt-3" style="font-size: 40px; color: #006e35; margin-top: 7px;"></i>
                        <!-- <img src="img/svg/truck.svg" alt="" srcset=""> -->
                    </div>
                    <div class="col-9">
                        <h6>Club card points</h6>
                        <span class="text-dark">Earn Club card points to get extra vouchers & coupons</span>
                    </div>
                </div>
                <div class="row mt-4 mb-1">
                    <div class="col-3 text-center icon-c ">
                        <!-- <img src="img/svg/truck.svg" alt="" srcset=""> -->
                        <i class="fa fa-mobile" style="font-size: 90px; color: #006e35;"></i>
                    </div>
                    <div class="col-9 ">
                        <h6>Shop on the move</h6>
                        <span class="text-dark">Shop on the move with our apps from Mobile and Tablet</span>
                    </div>
                </div>
            </div>
            <div class="clearview">.</div>
            <!-- <svg xmlns="http://www.w3.org/2000/svg" fill="#e7eaf5" viewBox="0 0 24 24" stroke="#006e35">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg> -->
        </div>

    </div>

    <div class="relc" class="position-relative">
        <div id="btnFlow">
            <a class="btn btn-danger btn-sm elevate" style="padding: 10px 20px; border-radius: 5px; font-size: 16px;" href="contact_pages.php"><i class="fa fa-phone mr-2" aria-hidden="true"></i><?php echo 'Contact us' ?> </a>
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
                    <li><a href="#" data-toggle="modal" data-target="#myModal1"><i class="fa fa-search"></i><?php echo $lang['search']; ?></a></li>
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
                                            <span class="ml-3 badge badge-warning" style="background: #ffaf00 !important;margin-left: 45px !important;margin-top: -25px;display: list-item;padding: 1px;z-index: 100;border-radius: 50px;width: 20px;margin-bottom: 15px;">
                                                <?php echo sqlsrv_num_rows($c_cart); ?>
                                            </span>
                                    <?php
                                        }
                                    } ?>
                                </i>
                            </span>
                            <span><?php if ($total_amt != 0) {
                                        echo $total_amt;
                                    } else {
                                        echo $lang['cart'];
                                    } ?></span>
                        </a>
                    </li>
                    <!-- <li><a href="favorites.php"><i class="fa fa-heart-o"></i><?php echo $lang['Favorites']; ?></a></li> -->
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
    <script src="js/swiper/swiper-bundle.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 3,
            spaceBetween: 30,
            breakpoints: {
                // when window width is >= 320px
                320: {
                    slidesPerView: 1.8,
                    spaceBetween: 20
                },
                // when window width is >= 480px
                480: {
                    slidesPerView: 2,
                    spaceBetween: 30
                },
                // when window width is >= 640px
                640: {
                    slidesPerView: 3,
                    spaceBetween: 40
                }
            },
            // autoplay: {
            //     delay: 15000,
            //     disableOnInteraction: true,
            // },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });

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


        function featuredCat(id) {
            window.location.href = "allInFeatured.php?id=" + id;
        }
    </script>
</body>

</html>