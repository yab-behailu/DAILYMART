<?php
include("includes/db_connection.php");
include("includes/session.php");
include("includes/functions.php"); ?>
<?php

if (isset($_POST['pck']) && isset($_POST['qty'])) {
    $user = find_all_customer_by_id($_SESSION["customer_id"]);
    $u_id = $_SESSION["customer_id"];
    $mobile = $user["mobile_number"];
    $name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
    $package = find_combo_header_by_id($_POST['pck']);
    $item_description = $package['description'];
    $item = $package['id'];
    $unit = $package['price'];
    $total = $unit * $_POST['qty'];
    $val =  create_package_cart($u_id, $name, $mobile, $item, $descr = strtoupper($item_description), "PCS", $_POST['qty'], $unit, $total);

    if ($val) {
        $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                 <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check">
                 </i> ' . $_POST['qty'] . ' item of <strong class=\'text-warning\'>'. strtoupper($package['description']) .'</strong> added To Cart.</h4>
          </div>';

    } else {
        $success = '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                 <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error</h4>
          </div>';
    }

    $c_cart = null;
    if (isset($_SESSION["customer_id"])) {
        $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);

    }

    if ($c_cart != null) {
        if (sqlsrv_num_rows($c_cart) > 0) {

            $cartVal = '<span class="ml-3 badge badge-warning"
                        style="background: #ffaf00 !important;margin-left: 45px !important;
                        margin-top: -25px;display: list-item;padding: 1px;z-index: 100;
                        border-radius: 50px;width: 20px;margin-bottom: 15px;">' .
                sqlsrv_num_rows($c_cart)
                . '</span>';
        }
    }
    $id = find_cart_id_by_item_and_customer($_POST['pck'], $_SESSION["customer_id"]);
    $row = find_all_cart_by_customer_group($_SESSION["customer_id"], $_POST['pck']);
    $total = find_total_carts_by_customer($_SESSION["customer_id"])["total"];
    $arr = array('successMessage' => $success, 'cartValue' => $cartVal, 'amount' => $row, 'id' => $id, 'total' => $total);
    echo json_encode($arr);
}


if (isset($_POST['id']) && isset($_POST['quantity'])) {

    $id = $_POST["id"];
    $qty = $_POST["quantity"];
    $unit_price = find_cart_by_id($_POST["id"])["unit_price"];
    $total_price = $qty*$unit_price;

    $query = "UPDATE [dbo].[cart] SET ";
    $query .= "[qty] = {$qty}, ";
    $query .= "[total_price] = {$total_price} ";
    $query .= "WHERE [id] = '{$id}'; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
//        redirect_to("cart.php");
		$total = find_total_carts_by_customer($_SESSION["customer_id"])["total"];
        $total_item_price = find_cart_by_id($_POST["id"])["total_price"];
        $arr = array('total' => $total, 'total_item_price' => $total_item_price);
        echo json_encode($arr);
        return true;
    } else {
        // Failure
        return false;
    }

} elseif (isset($_POST["Item_id"]) && isset($_POST['Qty']) && isset($_POST['new'])) {

    $code = $_POST["Item_id"];
    $u_id = $_SESSION["customer_id"];
    $check_cart = check_item_in_cart($code, $u_id);

    $id = $check_cart["id"];
    $qty = $_POST["Qty"];
    $unit_price = find_cart_by_id($id)["unit_price"];
    $total_price = $qty*$unit_price;

    $query = "UPDATE [dbo].[cart] SET ";
    $query .= "[qty] = {$qty}, ";
    $query .= "[total_price] = {$total_price} ";
    $query .= "WHERE [id] = '{$id}'; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
//        redirect_to("cart.php");
		$total_ = find_total_carts_by_customer($_SESSION["customer_id"])["total"];
        $total_item_price = find_cart_by_id($id)["total_price"];
        $arr = array('total' => $total_, 'total_item_price' => $total_item_price);
        echo json_encode($arr);
        return true;
    } else {
        // Failure
        return false;
    }

}
elseif (isset($_POST['TinNumber']) && isset($_POST['UID']) && isset($_POST['billto'])) {

    $id = $_POST["UID"];
    $tin = $_POST["TinNumber"];
    $bill = $_POST["billto"];

    $query = "UPDATE [dbo].[customer] SET ";
    $query .= "[tin_number] = '{$tin}' ";
    $query .= ",[bill_to_name] = '{$bill}' ";
    $query .= "WHERE [id] = '{$id}'; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        echo '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0">
        <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0">
        <i class="icon fa fa-info mr-2"></i>Information updated</h4>
        </div>';
    } else {
        echo '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0">
        <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #b84143;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0">
        <i class="icon fa fa-info mr-2"></i>Please try again</h4>
        </div>';
    }

}
elseif (isset($_POST['location'])) {
    $loc = trim($_POST['location']);
    $cart = null;
    $c_cart = null;
    if (isset($_SESSION["customer_id"])) {
        $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
        $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    }

    $total = 0;
    $orders = 0;
    ?>
    <div class="cart-table card mb-1" style="border-radius: 0;box-shadow: 0 1px 2px 1px #eceef3;">
        <div class="table-responsive card-body" style="padding: 0">
            <table class="table mb-0">
                <tbody>
                <?php
                if ($c_cart != null) {
                    while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
                        $check = sqlsrv_num_rows(check_inventory_balance($row["item"], $loc, $row["qty"]));

                        $price = find_price_by_item_id($row["item"]);
                        $discount_per = find_discount_by_item_id($row["item"]);
                        $item = find_item_by_item_id($row["item"]);

                        $value = "";
                        $os = "";
                        if (isset($discount_per["discount_per"]))
                            $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

                        else
                            $unit = $price["price"];

                        if ($check > 0) {
                            $orders += $row["qty"];
                            $total += ($unit * $row["qty"]);
                            $os = "	" . number_format($unit, 2) . " * " . $row["qty"];
                            $value = "color: black";
                        } else {
                            //following 2 lines added to enable order on out of stock items - remove to disable it
                            $orders += $row["qty"];
                            $total += ($unit * $row["qty"]);

                            // $value = "color: #747794; text-decoration: line-through;";
                            $value = "color: red;text-decoration:line-through ";
                            $os = "Out of stock";
                        }

                        ?>

                        <tr style="">
                            <th scope="row" rowspan="2" style="padding: .3rem;vertical-align: center;;width: 0">
								<?php if(false) {?>
									<a class="remove-product" href="deleteCart.php?id=<?php echo $row["id"]; ?>"
									   style="text-align: left;color: black;background-color: transparent;width: auto;height: auto">
										<i class="lni lni-close"></i>
									</a>
								<?php }?>
								<?php if ($os == "Out of stock") { ?>
									<i class="fa fa-exclamation-triangle" style="font-size: 20px; color: red; width: auto;height: auto" aria-hidden="true"></i>
								<?php } else {?>
									<i class="fa fa-check" style="font-size: 20px; color: green; width: auto;height: auto" aria-hidden="true"></i>
								<?php } ?>
                            </th>
                            <td rowspan="2" style=" .5rem">
                                <img style="border-radius: 0.25rem;border: none"
                                     src="<?php echo "admin/" . find_item_by_item_id($row["item"])["image"]; ?>"
                                     alt="">
                            </td>

                            <td colspan="2" style="padding: .5rem">
                                <?php if ($os == "Out of stock") {
                                } ?>
                                <a href="single-product.php?id=<?php echo find_item_by_item_id($row["item"])["id"]; ?>"><span
                                            style="<?php echo $value; ?>"><?php if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
                                            echo $item["title_en"];
                                        } else {
                                            echo $item["title_am"];
                                        } ?></span>
                                </a>
                            </td>
                        </tr>
						<?php 
						//if(false) {
							$uomstyle = ($os == "Out of stock") ? "<strong style=\"font-size: 9px;color: red;text-decoration:line-through;text-transform: lowercase;\">(" : "<strong style=\"font-size: 9px;text-decoration: none;text-transform: lowercase;color: #81849d\">("
							?>
                        <tr>
                            <td style="vertical-align: bottom;padding: .5rem">
                                <a>
                                    <span style="<?php if ($os == "Out of stock") { echo $value; } ?>"><?php echo $lang['etb'] . " "; ?><?php echo number_format($unit, 2) . " * " . number_format($row["qty"], 2) . $uomstyle . trim($price["uom"]) . ")</strong>"; ?></span>
                                    <span style="font-size: 13px;<?php if ($os == "Out of stock") { echo $value; } else { ?>color: black;<?php } ?>"> <?php echo $lang['etb'] . " "; ?><?php echo number_format(($unit * $row["qty"]), 2) ?></span>
                                </a>
                            </td>

                            <td style="padding: .5rem">
                                <div class="quantity">
                                    <form>
                                        <input class="qty-text quantity" type="number"
                                               onblur="updateCartInput(<?php echo urldecode($row["id"]); ?>)"
                                               id="<?php echo urldecode($row["id"]); ?>"
                                               value="<?php echo $row["qty"]; ?>" disabled>
                                    </form>
                                </div>
                            </td>
                        </tr>
						<?php 
						//}
						?>
						<tr>
                            <td style="vertical-align: bottom;padding: .5rem">
                            
                            </td>

                            <td style="padding: .5rem">
                                
                            </td>
                        </tr>
                        <?php
                    }
                } ?>

                </tbody>
            </table>
        </div>
    </div>
    <div>
        <div class="card cart-amount-area add2cart-notification"
             style="border-radius: 0;height: 50px;background-color: white;">

            <div class="card-body d-flex align-items-center justify-content-between"
                 style="margin: 0.01rem 0.94rem;padding: 0">
                <h5 class="total-price mb-0"><?php echo $lang['etb']; ?>
                    <span class="" id="totalAmount"><?php echo number_format($total, 2); ?></span>
                </h5>
                <?php if ($total > 0) { ?>
                    <button type="button" id="confirm" style="padding: .175rem 1rem"
                            onclick="checkoutBtn(<?php echo $orders; ?>,<?php echo $total; ?>)" class="btn btn-warning">
                        <?php echo $lang['confirmShopping']; ?>
                    </button>
                <?php } ?>

            </div>

        </div>
    </div>
    <?php
}
elseif (isset($_POST['type']) && isset($_POST['locations']) && isset($_POST['cddate']) && isset($_POST['cdtime']) && isset($_POST['shope'])) {
    $type = trim($_POST['type']);
    $location = trim($_POST['locations']);
    $cddate = trim($_POST['cddate']);
    $cdtime = trim($_POST['cdtime']);
    $shope = trim($_POST['shope']);

    $landmark = find_land_mark_by_id($location);

    $time = substr($cdtime, 0, 13);
    if (strlen($cdtime) == 23)
        $price = substr($cdtime, 16, 7);
    if (strlen($cdtime) == 24)
        $price = substr($cdtime, 16, 9);

    $deliveryPrice = find_land_mark_price_by_id($cddate, $time, $location, $shope);
    ?>
    <table class="table mb-0" style="margin-left: 5px;">

        <tbody>
        <tr>
            <td style="padding: 0;border-bottom-width:0">
                <span style="margin-left: 0"><?php echo $lang['localTimeRange']; ?></span>
            </td>

            <td style="padding: 0;border-bottom-width:0">
                <span style="margin-left: 0"><?php echo $lang['location']; ?></span>
            </td>

            <td style="padding: 0;border-bottom-width:0">
                <span style="margin-left: 0"><?php echo $lang['price']; ?></span>
            </td>

        </tr>
        </tbody>
    </table>
    <ul class="pl-0">
        <li>
            <!--            <input id="CDtime" type="radio" name="CDtime" checked value="CDtime">-->
            <label for="CDtime" style="padding: 5px 10px 5px 5px;">
                <table class="table mb-0">
                    <tbody>
						<?php if ($type == "Pickup") { ?>
                        <tr>
                            <td style="padding: 0;border-bottom-width:0">
                            <span
                                    style="margin-left: 0"><?php echo $cddate . "/" . $cdtime; ?></span>
                            </td>
                            <td style="padding: 0;border-bottom-width:0">
                            <span
                                    style="margin-left: 0">Pickup</span>
                            </td>
                            <td style="padding: 0;border-bottom-width:0">
                                <span style="margin-left: 0"><?php echo "0"; ?></span>
                            </td>
                        </tr>
						<?php } elseif ($type == "Deliver") { ?>
                        <tr>
                            <td style="padding: 0;border-bottom-width:0">
                            <span
                                    style="margin-left: 0"><?php echo $deliveryPrice["date"] . "/" . $deliveryPrice["time_range"]; ?></span>
                            </td>
                            <td style="padding: 0;border-bottom-width:0">
                            <span
                                    style="margin-left: 0"><?php echo find_land_mark_by_id($deliveryPrice["land_mark_code"])["title_en"]; ?></span>
                            </td>
                            <td style="padding: 0;border-bottom-width:0">
                                <span style="margin-left: 0"><?php echo $price; ?></span>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </label>
        </li>
    </ul>
    <?php
}
elseif (isset($_POST["Item_id"]) && isset($_POST["Qty"]) && isset($_POST["package"])) {
    if (!isset($_SESSION["customer_id"])) {
        redirect_to("login.php");
    }
    
    $user = null;
    if (isset($_SESSION["customer_id"])) {
        $user = find_all_customer_by_id($_SESSION["customer_id"]);
    }

    if (isset($_POST["Item_id"]) && isset($_POST["Qty"])) {
        $success = "";
        $cartVal = "";

        $package = find_combo_header_by_id($_POST["Item_id"]);
        $price = $package['price'];
        $discount_per = 0;

        $qty = $_POST["Qty"];
        $u_id = $_SESSION["customer_id"];
        $mobile = $user["mobile_number"];
        $name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
        $code = $package["id"];
        $descr = $package["description"];
		$descr = str_replace('"', "", $descr);
        $descr = str_replace("'", "", $descr);
        $descr = strtoupper($descr);
        $uom = "PCS";
        $unit = $price;

        $check_cart = check_item_in_cart($code, $u_id);
        $val = "";

        if ($check_cart != false) {
            $qty1 = $qty + $check_cart["qty"];

            $total = $unit * $qty1;

            $val = update_cart($u_id, $code, $qty1, $unit, $total);

            if ($val) {
                $message = $qty1 . ' items of <strong class=\'text-warning\'>'. $descr .'</strong> added to cart.';
                if($_POST['Qty'] < 1){
                    $message = ' 1 item of <strong class=\'text-warning\'>'. $descr .'</strong> removed from cart.';
                }
                $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check">
                         </i> '.$message.' </h4>
                  </div> ';

            } else {
                $success = '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error1</h4>
                  </div>';
            }
        } else {
            $total = $unit * $qty;

            $val = create_cart($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total);

            if ($val) {
                $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4>
                  </div>';

            } else {
                $success = '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error2</h4>
                  </div>';
            }
        }


        $c_cart = null;
        if (isset($_SESSION["customer_id"])) {
            $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);

        }

        if ($c_cart != null) {
            if (sqlsrv_num_rows($c_cart) > 0) {

                $cartVal = '<span class="ml-3 badge badge-warning"
                            style="background: #ffaf00 !important;margin-left: 45px !important;
                            margin-top: -25px;display: list-item;padding: 1px;z-index: 100;
                            border-radius: 50px;width: 20px;margin-bottom: 15px;">' .
                    sqlsrv_num_rows($c_cart)
                    . '</span>';

            }
        }
		$id = find_cart_id_by_item_and_customer($_POST["Item_id"], $_SESSION["customer_id"]);
        $row = find_all_cart_by_customer_group($_SESSION["customer_id"], $_POST["Item_id"]);
        $total = find_total_carts_by_customer($_SESSION["customer_id"])["total"];
        $arr = array('successMessage' => $success, 'cartValue' => $cartVal, 'amount' => $row, 'id' => $id, 'total' => $total);
        echo json_encode($arr);

    } else {
        // $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}
elseif (isset($_POST["Item_id"]) && isset($_POST["Qty"])) {
    if (!isset($_SESSION["customer_id"])) {
        redirect_to("login.php");
    }
    $user = null;
    if (isset($_SESSION["customer_id"])) {
        $user = find_all_customer_by_id($_SESSION["customer_id"]);
    }

    if (isset($_POST["Item_id"]) && isset($_POST["Qty"])) {
        $success = "";
        $cartVal = "";

        $items = find_item_by_item_id(trim($_POST["Item_id"]));
        $price = find_price_by_item_id($items["item_id"]);
        $discount_per = find_discount_by_item_id($items["item_id"]);

        $qty = $_POST["Qty"];
        $u_id = $_SESSION["customer_id"];
        $mobile = $user["mobile_number"];
        $name = trim($user["first_name"]) . " " . trim($user["middle_name"]) . " " . trim($user["last_name"]);
        $code = $items["item_id"];
        $descr = $items["title_en"];
		$descr = str_replace('"', "", $descr);
        $descr = str_replace("'", "", $descr);
        $uom = $price["uom"];

        if (isset($discount_per["discount_per"]))
            $unit = $price["price"] - $price["price"] * ($discount_per["discount_per"] / 100);

        else
            $unit = $price["price"];

        $check_cart = check_item_in_cart($code, $u_id);
        $val = "";

        if ($check_cart != false) {
            $qty1 = $qty + $check_cart["qty"];

            $total = $unit * $qty1;

            $val = update_cart($u_id, $code, $qty1, $unit, $total);

            if ($val) {
                $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4>
                  </div> ' . $check_cart["qty"];

            } else {
                $success = '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error1</h4>
                  </div>';
            }
        } else {
            $total = $unit * $qty;

            $val = create_cart($u_id, $name, $mobile, $code, $descr, $uom, $qty, $unit, $total);

            if ($val) {
                $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4>
                  </div>';

            } else {
                $success = '<div class="alert alert-danger alert-dismissable" id="flash-msg1" style="padding: 0px">
                         <h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Error2</h4>
                  </div>';
            }
        }


        $c_cart = null;
        if (isset($_SESSION["customer_id"])) {
            $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);

        }

        if ($c_cart != null) {
            if (sqlsrv_num_rows($c_cart) > 0) {

                $cartVal = '<span class="ml-3 badge badge-warning"
                            style="background: #ffaf00 !important;margin-left: 45px !important;
                            margin-top: -25px;display: list-item;padding: 1px;z-index: 100;
                            border-radius: 50px;width: 20px;margin-bottom: 15px;">' .
                    sqlsrv_num_rows($c_cart)
                    . '</span>';

            }
        }
		$id = find_cart_id_by_item_and_customer($_POST["Item_id"], $_SESSION["customer_id"]);
        $row = find_all_cart_by_customer_group($_SESSION["customer_id"], $_POST["Item_id"]);
        $total = find_total_carts_by_customer($_SESSION["customer_id"])["total"];
        $arr = array('successMessage' => $success, 'cartValue' => $cartVal, 'amount' => $row, 'id' => $id, 'total' => $total);
        echo json_encode($arr);

    } else {
// $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}
elseif (isset($_POST["type"])&&isset($_POST["lat"])&&isset($_POST["lng"])&&isset($_POST["street_address"])){

    if ($_POST["type"] == "Deliver") {

        $lat = $_POST["lat"];
        $lng = $_POST["lng"];
        $street = $_POST["street_address"];

        $query = "UPDATE [dbo].[cart] SET ";
        $query .= "[lat] = '{$lat}' ";
        $query .= ",[lng] = '{$lng}' ";
        $query .= ",[street_address] = '{$street}' ";
        $query .= "WHERE [customer_id] = {$_SESSION["customer_id"]}; ";

        $result = sqlsrv_query($connection, $query);
    }
}
?>
