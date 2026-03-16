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
$shop = $_GET["branch"];

// $query = "DELETE FROM [dbo].[cart] WHERE [item] = '{$item_id}' and [customer_id] = '{$customer}'";
// $result = sqlsrv_query($connection, $query);

$result = find_all_activate_pCard_transfer_by_shop_and_barcode($shop,$code);

if ($result != null) {
    $item_code = $result["item_code"];
    $card_item = find_pcard_by_item_code($item_code);
    if ($card_item != null) {

        $card = json_encode($result);
        $item = json_encode($card_item);

        $arr = array('card' => $card, 'item' => $item);
    } else {
        $arr = array('card' => -1, 'item' => -1, 'message' => 'pcard item is for code ' . $item_code);
        // echo 'card_item is null for code ' . $item_code;
    }
    // Success
    // redirect_to("cart.php");
} else {
    $arr = array('card' => -1, 'item' => -1, 'message' => 'no sales found for code ' . $code);
    // echo 'no sales found for code ' . $code;
}
echo json_encode($arr);

?>