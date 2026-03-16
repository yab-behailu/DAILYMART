<?php
/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php require_once("includes/session.php");
require_once("includes/db_connection.php");
require_once("includes/functions.php");

// $cart = find_cart_by_id($_GET["cart_id"]);
// if (!$cart) {
//     // admin ID was missing or invalid or 
//     // admin couldn't be found in database
//     redirect_to("product-list1.php?id=112");
// }

$item_id = $_GET["id"];
$customer = $_SESSION["customer_id"];

$query = "DELETE FROM [dbo].[cart] WHERE [item] = '{$item_id}' and [customer_id] = '{$customer}'";
// $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
$result = sqlsrv_query($connection, $query);
$cartVal = '';
if ($result) {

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

    $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px"><h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4></div>';

    $arr = array('successMessage' => $success, 'cartValue' => $cartVal);
    echo json_encode($arr);
    // Success
    // redirect_to("cart.php");
} else {
    // Failure
    // redirect_to("cart.php");
    $success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px"><h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4></div>';

    $arr = array('successMessage' => $success, 'cartValue' => $cartVal);
    echo json_encode($arr);
}

?>