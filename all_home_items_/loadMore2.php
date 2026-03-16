<?php
include("includes/db_connection.php");
include("includes/session.php");
include("includes/functions.php"); ?>
<?php
if (isset($_POST['offset'])) {
    $items = find_item_and_paginate($_POST['offset']);
    if (sqlsrv_num_rows($items) > 0) {
        $content_html = '';

        // $break = 0;
        while ($row = sqlsrv_fetch_array($items, SQLSRV_FETCH_ASSOC)) {
            // $result = check_inventory_total_balance($row["item_id"], 1);
            // $check_inv = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
            // if(!$check_inv){ continue; }
            // if($break > 0) break;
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
            if ($row["image"] != null || $row["image"] != "") {
                $price = find_price_by_item_id($row["item_id"]);
                $discount_per = find_discount_by_item_id($row["item_id"]);
                //$qtyTimesPrice = (strval(trim($amountInCart["uom"])) === "KG") ? number_format((float)number_format($price["price"], 2) * $amountInCart["qty"], 2) : number_format(number_format($price["price"], 2) * $amountInCart["qty"], 2);
                $qtyTimesPrice = $price["price"] * $amountInCart["qty"];
                if (!isset($price["price"])) { continue; }
                ?>

<div class="col-12 col-md-6">
    <div class="card weekly-product-card" <?php if (!isset($price["price"])) { ?>
        style="opacity: 0.4; filter: alpha(opacity=40); background-color: #FFFFFF;" <?php } ?>>
        <div class="card-body d-flex align-items-center" style="padding: 0.2rem">
            <div class="product-thumbnail-side" style="max-width: 100px;">
                <a class="wishlist-btn" href="#"></a>
                <?php if (isset($price["price"])) { ?><a class="product-thumbnail d-block"
                    href="single-product.php?id=<?php echo $row["id"]; ?>">
                    <?php } ?>
                    <img style="border-radius: 0.75rem; width: 100px; height: 100px;"
                        src="<?php echo "admin/" . $row["image"]; ?>" alt=""> <?php if (isset($price["price"])) { ?>
                </a> <?php } ?>
            </div>
            <?php $check = sqlsrv_num_rows(check_inventory_total_balance($row["item_id"], "1"));
                            if (isset($_SESSION["customer_id"])) {
                                $addedToCart = find_all_cart_by_customer_group($_SESSION["customer_id"], $row['item_id']);
                            } ?>
            <div class="container">
                <div class="row">
                    <div class="col-9">
                        <?php if (isset($price["price"])) { ?>
                        <a class="product-title d-block" href="single-product.php?id=<?php echo $row["id"]; ?>"
                            <?php if (!isset($price["price"])) { ?> style="color: gray;" <?php } ?>> <?php } ?>
                            <div style="margin-bottom: 0.5rem; font-weight: 700; font-size: 12px; color:black">
                                <?php if ($_SESSION['lang'] == 'en' || trim($row["title_am"]) == "") {
                                            echo $row["title_en"];
                                        } else {
                                            echo $row["title_am"];
                                        } ?>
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
                                class="fa <?php  if($fav_status) { echo 'fa-heart text-info'; } else{ echo 'fa-heart-o text-info'; }?>" style="color: #006e35"
                                aria-hidden="true"></i>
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
                        </span><span
                            style="font-size: 9px;text-decoration: none;text-transform: lowercase;color: #000"><?php echo "(" . trim($price["uom"]) . ")"; ?></span>
                    </span>
                    <?php } else { ?>
                    <span style="color: red; margin-bottom: 0.5rem; font-weight: 700; font-size: 12px;"><?php
                                                if (!isset($price["price"])) echo $lang['outOfStock']; ?></span>
                    <?php } ?>
                    <p class="sale-price text-dark font-weight-bold mb-0"
                        style="font-size: 15px; <?php if (!isset($price["price"])) { ?> color: gray;<?php } ?>">
                        <span style="font-size: 12px;" id="<?php echo "total_of_" . $row["item_id"]; ?>">
                            <?php
                            if ($qtyTimesPrice == 0 && isset($price["price"])) {
                                echo $lang['etb'] . " " . $price["price"];
                            } else {
                                echo $lang['etb'] . " " . $qtyTimesPrice;
                            }
                            ?>
                        </span>
                    </p>

                    <div class="input-group mb-3 justify-content-center mt-1"
                        id="<?php echo "plus-minus-group" . $row["item_id"]; ?>"
                        style="<?php if (!$in_cart) { ?> display:none <?php } ?>; margin-top: -10px;">
                        <div class="input-group-prepend" style="margin-right:4px">
                            <a class="btn btn-success btn-circle"
                                onclick="incrementItem(<?php echo $row['item_id']; ?>, false, <?php echo $item_qty; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>');"
                                style="background:white; color: green; border: 1px solid green;"><i
                                    class="fa fa-minus"></i></a>
                        </div>
                        <form onSubmit="return false;">
                            <input type="number" <?php if (trim(strval($price['uom'])) == "KG") { ?> step=".01"
                                min="0.1" <?php } ?> id="<?php echo "qty_count" . $row["item_id"]; ?>"
                                style="width:80px; border: 0px; border: 1px solid green; background: white; border-radius: 10px;"
                                value="<?php echo $amountInCart['qty']; ?>" <?php if ($in_cart) { ?>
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
                        <button type="button" name="submit" id="<?php echo "qty" . $row["item_id"]; ?>"
                            style="display: none; padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                            onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                            class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                            <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
                            <?php echo $lang['add']; ?>
                        </button>
                    </div>
                    <?php } ?>
                    <?php if (!$in_cart) { ?>
                    <div class="col-6 mb-1">
                        <button type="button" name="submit" id="<?php echo "qty" . $row["item_id"]; ?>"
                            style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                            onclick="addBtn(<?php echo $row['item_id']; ?>, <?php echo $price['price']; ?>, '<?php echo $lang['etb']; ?>')"
                            class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                            <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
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
                    <span style="color: red; margin-bottom: 0.5rem; font-weight: 700; font-size: 12px;"><?php
                                                if (!isset($price["price"])) echo $lang['outOfStock']; ?></span>
                    <?php } ?>
                    <p class="sale-price text-dark font-weight-bold mb-0"
                        style="font-size: 15px; <?php if (!isset($price["price"])) { ?> color: gray;<?php } ?>">
                        <span style="font-size: 12px;" id="<?php echo "total_of_" . $row["item_id"]; ?>">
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
                        <button type="button" name="submit" data-toggle="modal" data-target="#myModal2"
                            style="padding: 0.375rem 0.5rem; width: 100px; <?php if (isset($addedToCart)) { ?> background-color: #d89609; border-color: #d89609; <?php } ?>"
                            class="btn btn-danger" value="" <?php if (!isset($price["price"])) { ?> disabled <?php } ?>>
                            <i class="fa fa-shopping-cart" style="margin-right: 10px;" aria-hidden="true"></i>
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
// $break+= 2;
        }
    } else {
        echo 0;
    }
}
?>