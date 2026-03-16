<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$orders = 0;
$cart = null;
$c_cart = null;
$location = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $location = find_all_location();
}

$total = 0;

?>
<!DOCTYPE html>
<html lang="en" style="background:#f7f8f9;">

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
			animation: blink 4s steps(5, start) infinite;
			-webkit-animation: blink 2s steps(5, start) infinite;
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
        <div class="back-button"><a
                    href="timeCheckout.php?location=''&shop=<?php echo $_GET["shop"]; ?>&total=<?php echo $_GET["total"]; ?>&amount=<?php echo $_GET["amount"]; ?>&type=<?php echo $_GET["type"]; ?>"><i
                        class="lni lni-arrow-left"></i></a></div>
        <!-- Page Title-->
        <div class="page-heading">
            <h6 class="mb-0"><?php echo $lang['CheckItemAvailability']; ?></h6>
        </div>
        <!-- Navbar Toggler-->
        <div class="suha-navbar-toggler d-flex justify-content-between flex-wrap" id="suhaNavbarToggler">
            <span></span><span></span><span></span></div>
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
        <div class="mt-5">

            <div class="card cart-amount-area" style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">

                <div class="card-body d-flex align-items-center justify-content-between"
                     style="padding: 0 1.25rem;padding-bottom: 10px">
                    <input id="changeVal" type="text" style="height: 0;width: 0;display: contents">
                    <!-- Cart Wrapper-->
                    <form style="width: 100%;">
                        <h6 class="total-price mb-0">
							<i class="fa fa-dot-circle-o blink"></i>
                            <span style="font-size: 14px"><?php echo $lang['selectYourNearby']; ?></span><br>
                        </h6>
                        <div class="input-append date form_datetime"
                             style="display: flex;">
                            <select class="form-control" id="locations" name="locations"
                                    onchange="updateCart()"
                                    style="border-radius:inherit;border: 1px solid #c6cac757;display: ruby;height: 30px;width: 100%;">
                                <option value="" disabled selected hidden><?php echo $lang['location']; ?></option>
                                <?php if ($c_cart != null) {
                                    while ($row = sqlsrv_fetch_array($location, SQLSRV_FETCH_ASSOC)) {
                                        $shop_ = find_shop_by_id($row["location"]);
                                        $s_name = $shop_["title_en"];
                                        if($shop_){
                                        ?>
                                        <option value="<?php echo $row["location"]; ?>" <?php echo ($row["location"] == $_GET["shop"])?"selected":""; ?>>
											<?php 
                                            // echo $row["location_desc"];
                                            echo $s_name; 
                                            ?>
										</option>
                                        <?php
                                        }
                                    }
                                } ?>

                            </select>
                            <span class="fa fa-caret-down"
                                  style="margin-left: -35px;font-size: 25px;padding-top: 5px;"></span>
                        </div>
                    </form>

                </div>

            </div>

        </div>

        <div class="cart-wrapper-area py-1" id="cartPlace">

            <div class="cart-table card mb-1" style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">
                <div class="table-responsive card-body" style="padding: 0">
                    <table class="table mb-0" border="0">
                        <tbody>
                        <?php
                        if ($c_cart != null) {
                            while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
//                                $check = sqlsrv_num_rows(check_inventory_balance($row["item"], "*", $row["qty"]));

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
                                    <th scope="row" rowspan="2" style="padding: .3rem;width: 0">
                                        <a class="remove-product" href="deleteCart.php?id=<?php echo $row["id"]; ?>"
                                           style="text-align: left;color: black;background-color: transparent;width: auto;height: auto">
                                            <i class="lni lni-close"></i>
                                        </a>
                                    </th>

                                    <td rowspan="2" style=" .5rem">
                                        <img style="border-radius: 0.25rem;border: none"
                                             src="<?php echo "admin/" . find_item_by_item_id($row["item"])["image"]; ?>"
                                             alt="">
                                    </td>

                                    <td colspan="2" style="padding: .5rem">
                                        <a href="single-product.php?id=<?php echo find_item_by_item_id($row["item"])["id"]; ?>"><?php if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
                                                echo $item["title_en"];
                                            } else {
                                                echo $item["title_am"];
                                            } ?>

                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: bottom;padding: .5rem">
                                        <a>
                                            <span><?php echo $lang['etb'] . " "; ?><?php echo number_format($unit, 2) . " * " . number_format($row["qty"], 2) . "<strong style=\"font-size: 9px;text-decoration: none;text-transform: lowercase;color: #81849d\">(" . trim($price["uom"]) . ")</strong>"; ?></span>
                                            <span> <?php echo $lang['etb'] . " "; ?><?php echo number_format(number_format($unit, 2) * $row["qty"], 2) ?></span>
                                        </a>
                                    </td>

                                    <td style="padding: .5rem">
                                        <div class="quantity">
                                            <form>
                                                <input class="qty-text quantity" type="number"
                                                       oninput="updateCartInput(<?php echo urldecode($row["id"]); ?>)"
                                                       id="quantity"
                                                       value="<?php echo number_format($row["qty"], 2); ?>">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } ?>

                        </tbody>
                    </table>
                </div>
            </div>
			
            <div class="card cart-amount-area" style="border-radius: inherit">

                <div class="card-body d-flex align-items-center justify-content-between">
                    <h5 class="total-price mb-0"><?php echo $lang['etb']; ?>
                        <span class="" id="totalAmount"><?php echo number_format($total, 2); ?></span>
                    </h5>
                    <?php if ($total > 0) { ?>
                        <button type="button" id="confirm" onclick="checkoutBtn()"
                                class="btn btn-warning add2cart-notification">
                            Confirm shopping
                        </button>
                    <?php } ?>

                </div>

            </div>

        </div>
    
	<br>
	<br>
	</div>

</div>
<!-- Internet Connection Status-->
<div class="internet-connection-status" id="internetStatus"></div>
<!-- Footer Nav-->
<div class="footer-nav-area" id="footerNav">
    <div class="container h-100 px-0">
        <div class="suha-footer-nav h-100">
            <ul class="h-100 d-flex align-items-center justify-content-between pl-0">
                <li class="active"><a href="home.php"><i class="fa fa-home"></i><?php echo $lang['home']; ?></a></li>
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

	var locs = document.getElementById("locations").value;

    $.ajax({
        url: "addToCart.php",
        data: {location: locs},
        method: "POST",
        success: function (rt) {
            var resp = $.trim(rt);

            $("#cartPlace").html(resp);
        }
    });
	
    function updateCart() {

        var x = document.getElementById("locations").value;

        $.ajax({
            url: "addToCart.php",
            data: {location: x},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#cartPlace").html(resp);
                // $("#locations").attr('value', x);
                $("#locations option:selected").attr('selected', 'false');
                console.log("changed location to: " + x);
            }
        });

    }

    function updateCartInput(id) {
        var qty = $('#' + id).val();
        //alert(qty);
        var x = document.getElementById("locations").value;
        if (qty > 0) {

            $.ajax({
                url: "addToCart.php",
                data: {id: id, quantity: qty},
                method: "POST",
                success: function (rt) {
                    //alert(id);

                }
            });
            $.ajax({
                url: "addToCart.php",
                data: {location: x},
                method: "POST",
                success: function (rt) {
                    var resp = $.trim(rt);

                    $("#cartPlace").html(resp);
                }
            });
        }
    }

    function checkoutBtn(orders, amount) {

        $loc = "";
        $shop = document.getElementById("locations").value;
        $balance = document.getElementById("totalAmount").value;
        $totals = "<?php echo $orders;?>";
        $type = "<?php echo $_GET["type"];?>";
		$lat = "<?php echo $_GET["lat"];?>";
		$lng = "<?php echo $_GET["lng"];?>";
		$street_address = "<?php echo $_GET["street_address"];?>";

        if ($shop != "" && $balance != "")
            window.open("timeCheckout.php?location=" + $loc + "&shop=" + $shop + "&total=" + orders + "&amount=" + amount + "&type=" + $type + "&lat=" + $lat + "&lng=" + $lng + "&street_address=" + $street_address, "_self");

    }
</script>

<script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
</script>
</body>

</html>