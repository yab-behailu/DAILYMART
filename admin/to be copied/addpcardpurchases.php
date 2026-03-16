<?php

require_once("../includes/session.php");
require_once("../includes/db_connection.php");
require_once("../includes/functions.php");

foreach ($_POST['item'] as $item_) {

    // print_r( $item_["item"]);

    $item = $_POST['id'];

    $coupon = $item_["coupon"];
    $qrcode = $item_["barcode"];
    $pin = $item_["pin"];

    $item = find_pcard_item_by_id($item);
    // print_r($item);
    // echo $qrcode;
    // echo $pin;
    // echo $coupon;
    $decr1 = $item["item_description"];
    $item_code = $item["item_code"];
    $amount = $item["amount"];
    $expiry_date = $item["expiry_date"];
    $pin_hash = password_encrypt($pin);
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s');

    $query = "INSERT INTO [DailyMart].[dbo].[pCard_Purchase] ([document_date] ,[pCard_qrcode] ,[pCard_coupon]
        ,[pCard_pin_hash] ,[pCard_pin] ,[item_code] ,[item_description] ,[amount] ,[expiry_date] ,[location_code]
        ,[location_description] ,[created_at] ,[status] ,[created_by], [new_form_flag]) 
        VALUES ('{$created_at}', '{$qrcode}', '{$coupon}', '{$pin_hash}', {$pin}, '{$item_code}', '{$decr1}' 
        , {$amount}, {$expiry_date}, 'head01', 'Head Office', '{$created_at}', 0, {$created_by}, 1);";
    $result = sqlsrv_query($connection, $query);
    if ($result) {
        $_SESSION['art_message'] = "Successfully Added!";
        // redirect_to('pCardsPurchase.php');
        // echo $query;
    } else {
        $_SESSION["art_error"] = "Error adding <br> ";
        // echo $query;
    }
}
