<?php
require_once('../includes/db_connection.php');
require_once('../includes/functions.php');

// json response array
$response = array("error" => FALSE);
//$_POST['document_number'] = "1000028";

if (isset($_POST['document_number']) && isset($_POST['qrcode'])) {

    // receiving the post params
    $document_number = $_POST['document_number'];
    $qrcode = $_POST['qrcode'];

    // get the user by qrcode , pin
    $type = (substr($qrcode,0,1) == "E") ? 'e' : 'p';
    if($type == 'p'){
        $user = find_sales_card_and_balance_by_user($document_number);
    } else {
        $user = find_transfered_card_and_balance_by_user($document_number);
    }

    if ($user != false) {
        // use is found
		$response["error"] = FALSE;
        $response["user_id"] = $user["id"];
        $response["user"]["document_number"] = $user["document_number"];
        $response["user"]["pCard_qrcode"] = $user[$type . "Card_qrcode"];
        $response["user"]["pCard_coupon"] = $user[$type . "Card_coupon"];
        $response["user"]["pCard_pin"] = $user[$type . "Card_pin"];
        $response["user"]["customer_name"] = ($type == 'p') ? $user["customer_name"] : $user['transfer_to_cust_name'];
        $response["user"]["customer_phone"] =($type == 'p') ? $user["customer_phone"] : $user['transfer_to_phone_no'];
        $response["user"]["customer_email"] =($type == 'p') ? $user["customer_email"] : $user['transfer_to_email'];
        $response["user"]["amount"] = $user["amount"];
        $response["user"]["quantity"] = ($type == 'p') ? 1 : $user["quantity"];
        $response["user"]["total_amount"] = $user["amount"];
        $response["user"]["balance"] = $user["balance"];
		
		
        echo json_encode($response);
    } else {
        // user is not found with the credentials
        $response["error"] = TRUE;
        $response["error_msg"] = "Login credentials are wrong. Please try again! DocNO:" . $document_number . " and QR: " . $qrcode;
        echo json_encode($response);
    }
} else {
    // required post params is missing
    $response["error"] = TRUE;
    $response["error_msg"] = "Required parameter qrcode or document_number is missing!";
    echo json_encode($response);
}
?>