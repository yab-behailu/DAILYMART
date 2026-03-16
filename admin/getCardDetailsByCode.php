<?php
/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php require_once("../includes/session.php");
require_once("../includes/db_connection.php");
require_once("../includes/functions.php");

$code = $_GET["id"];

// $query = "DELETE FROM [dbo].[cart] WHERE [item] = '{$item_id}' and [customer_id] = '{$customer}'";
// $result = sqlsrv_query($connection, $query);

$result = find_pcard_purchase_by_barcode($code);

if ($result != null) {
    $item_code = $result["item_code"];
    $card_item = find_pcard_by_item_code($item_code);
    if($card_item != null) {

        $card = json_encode($result);
        $item = json_encode($card_item);
        
        //$success = '<div class="add2cart-notification animated fadeIn" id="flash-msg" style="padding: 0px"><h4 style="position: fixed;bottom: 58px;width: 100%;height: 30px;background-color: #00b894;z-index: 1000;color: #ffffff;text-align: center;font-size: 12px;line-height: 30px;font-weight: 700;margin-bottom: 0"><i class="icon fa fa-check"></i>Success!</h4></div>';
        
        $arr = array('card' => $card, 'item' => $item);
        echo json_encode($arr);
    } else {
        // echo 'card_item is null for code ' . $item_code;
        $arr = array('card' => -1, 'item' => -1);
        echo json_encode($arr);
    }
    // Success
    // redirect_to("cart.php");
} else {
    // echo 'no purchase found for code ' . $code;
    $arr = array('card' => -2, 'item' => -2);
    echo json_encode($arr);
}

?>