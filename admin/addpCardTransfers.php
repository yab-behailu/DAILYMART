<?php

/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php

require_once("../includes/session.php");
require_once("../includes/db_connection.php");
require_once("../includes/functions.php");

if(isset($_GET['recieveItems'])) {
    $created_at = gmdate('Y-m-d h:i:s');
    $doc_no = intval(find_max_recieve_id()) + 1 ;
    $dt = date("Y-m-d H:i:s");
    $sql = "update [DailyMart].[dbo].[pCard_Transfer] set activation_status = 1 , recieve_document_number = '{$doc_no}' , date_recieved = '{$dt}' ";
    $sql .= "where document_number in (";
    $lists = "";
    $count = 0;
    foreach ($_GET['itemsToRecieve'] as $item) {
        $count++;
        $lists .= "'{$item}',";
    }
    $lists = rtrim($lists, ", ");
    $sql .= $lists;
    $sql .= ") ";
    $result = sqlsrv_query($connection, $sql);

    if ($result) {
        $suc = "Successfully marked ". $count . " items as recieved ";
        $_SESSION['art_message'] = $suc;
        $arr = array('ret' => $suc, 'exit_code' => 0);
        // redirect_to('pCardsTransfer.php');
    } else {
        $err = "Error: " . $sql;
        $_SESSION["art_error"] =  $err;
        $arr = array('ret' => $err, 'exit_code' => 1);
    }
    echo json_encode($arr);
}


/** Code to transfer START */

if (isset($_POST["item"]) && isset($_POST["from_b"]) && isset($_POST["to_b"])) {
    $id = $_POST["item"];

    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s');
    $from_b_code = $_POST["from_b"];
    $from_b_descr = ($_POST["from_b"] == "head01") ? "Head Office" : find_shop_by_id($_POST["from_b"])["title_en"];
    $to_b_code = $_POST["to_b"];
    $to_b_descr = ($_POST["to_b"] == "head01") ? "Head Office" : find_shop_by_id($_POST["to_b"])["title_en"];
    $result = false;

    foreach ($_POST['item'] as $item_id) {
        $item = find_pcard_purchase_by_id($item_id);

        $document = $item["document_number"];
        $decr1 = $item["item_description"];
        $item_code = $item["item_code"];
        $amount = $item["amount"];
        $expiry_date = $item["expiry_date"];
        $coupon = $item["pCard_coupon"];
        $qrcode = $item["pCard_qrcode"];
        $pin = $item["pCard_pin"];
        $pin_hash = $item["pCard_pin_hash"];

        $query = "INSERT INTO [DailyMart].[dbo].[pCard_Transfer] ([document_date],[purchase_document_number] ,[pCard_qrcode]
                        ,[pCard_coupon],[pCard_pin_hash],[pCard_pin],[transfer_from_location_code],[transfer_from_location_description]
                        ,[transfer_to_location_code],[transfer_to_location_description],[item_code],[item_description]
                        ,[expiry_date] ,[amount] ,[transfer_by] ,[activated_by] ,[created_at] ,[activation_status], [new_form_flag]) 
                VALUES ('{$created_at}',{$document}, '{$qrcode}', '{$coupon}', '{$pin_hash}', {$pin},
                        '{$from_b_code}', '{$from_b_descr}', '{$to_b_code}', '{$to_b_descr}', '{$item_code}', '{$decr1}' ,
                        {$expiry_date}, {$amount}, {$created_by}, 0, '{$created_at}', 0, 1);
                        UPDATE [DailyMart].[dbo].[pCard_Purchase] set transfer = 1 where id = {$item_id};";
        /**
         * 
         */

        $result = sqlsrv_query($connection, $query);
    }

    if ($result) {
        $suc = "Successfully Transfered!";
        $_SESSION['art_message'] = $suc;
        $arr = array('ret' => $suc);
        // redirect_to('pCardsTransfer.php');
    } else {
        $err = "Error transfering ";
        $_SESSION["art_error"] =  $err;
        $arr = array('ret' => $err);
    }

    // create_resource($name); //TODO: replace with create category(create function first) 
    echo json_encode($arr);
}
// }
/** Code to transfer END */

//         $arr = array('card' => $card, 'item' => $item);
// } 
//UPDATE [DailyMart].[dbo].[pCard_Purchase] set transfer = 1 where id = {$item_id};

?>
