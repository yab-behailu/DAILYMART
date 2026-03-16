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

$code = $_GET["code"];

// $query = "DELETE FROM [dbo].[cart] WHERE [item] = '{$item_id}' and [customer_id] = '{$customer}'";
// $result = sqlsrv_query($connection, $query);

$result = find_pcard_item_by_id($code);

if ($result != null) {

    $card = json_encode($result);
    
    $arr = array('card' => $card);
    echo json_encode($arr);
} 

?>