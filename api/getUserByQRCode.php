<?php
require_once('../includes/db_connection.php');
require_once('../includes/functions.php');
// ini_set('display_errors', '0');
// json response array
$response = array("error" => FALSE);
//$_POST['qrcode'] = "http://scn.by/9t9ab0htw8ky0a";
//$_POST['pin'] = "6383";

if (isset($_POST['qrcode']) && isset($_POST['pin']) ) {

    // receiving the post params
    $qrcode = $_POST['qrcode'];
    $pin = $_POST['pin'];

    // get the user by qrcode , pin
    $user = attempt_login_customer_qrcode($qrcode, $pin);

    if ($user != false) {
        $type = (substr($qrcode,0,1) == "E") ? 'e' : 'p';
        // use is found
        $response["error"] = FALSE;
        $response["user_id"] = ($type == 'p') ? $user["customer_id"] : $user['transfer_to_cust_id'];
        $response["user"]["document_number"] = $user["document_number"];
        $response["user"]["pCard_qrcode"] = $user[$type . "Card_qrcode"];
        $response["user"]["pCard_coupon"] = $user[$type . "Card_coupon"];
        $response["user"]["pCard_pin"] = $user[$type . "Card_pin"];
        // $response["user"]["customer_name"] = $user["customer_name"];
        // $response["user"]["customer_phone"] = $user["customer_phone"];
        // $response["user"]["customer_email"] = $user["customer_email"];
        $response["user"]["customer_name"] =($type == 'p') ? $user["customer_name"] : $user['transfer_to_cust_name'];
        $response["user"]["customer_phone"] =($type == 'p') ? $user["customer_phone"] : $user['transfer_to_phone_no'];
        $response["user"]["customer_email"] =($type == 'p') ? $user["customer_email"] : $user['transfer_to_email'];
        $response["user"]["amount"] = $user["amount"];
        $response["user"]["quantity"] = $user["quantity"];
        $response["user"]["total_amount"] = $user["amount"];
		
        echo json_encode($response);
    } else {
        // user is not found with the credentials
        $response["error"] = TRUE;
        $response["error_msg"] = "Login credentials are wrong. Please try again!";
        echo json_encode($response);
    }
} else {
    // required post params is missing
    $response["error"] = TRUE;
    $response["error_msg"] = "Required parameters qrcode or pin is missing!";
    echo json_encode($response);
}

?>