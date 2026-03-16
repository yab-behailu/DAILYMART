<?php
require_once('../includes/db_connection.php');
require_once('../includes/functions.php');

// json response array
$response = array("error" => FALSE);
//$_POST['coupon'] = "hiyomy";
//$_POST['pin'] = "6383";

if (isset($_POST['coupon']) && isset($_POST['pin'])){

    // receiving the post params
    $coupon = $_POST['coupon'];
    $pin = $_POST['pin'];

    // get the user by coupon , pin
    $user = attempt_login_customer_coupon($coupon, $pin);

    if ($user != false) {
        // use is found
        $response["error"] = FALSE;
        $response["user_id"] = $user["customer_id"];
        $response["user"]["document_number"] = $user["document_number"];
        $response["user"]["pCard_qrcode"] = $user["pCard_qrcode"];
        $response["user"]["pCard_coupon"] = $user["pCard_coupon"];
        $response["user"]["pCard_pin"] = $user["pCard_pin"];
        $response["user"]["customer_name"] = $user["customer_name"];
        $response["user"]["customer_phone"] = $user["customer_phone"];
        $response["user"]["customer_email"] = $user["customer_email"];
        $response["user"]["amount"] = $user["amount"];
        $response["user"]["quantity"] = 1;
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
    $response["error_msg"] = "Required parameters coupon or pin is missing!";
    echo json_encode($response);
}
?>