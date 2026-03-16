<?php
require_once('../includes/db_connection.php');
require_once('../includes/functions.php');

// json response array
$response = array("error" => FALSE);
//$_POST['document_number'] = "1000028";
//$_POST['qrcode'] = "http://scn.by/9t9ab0htw8ky0a";
//$_POST['pin'] = "6383";
//$_POST['used_amount'] = "30000";
//$_POST["location"] = "104";


if (isset($_POST['qrcode']) && isset($_POST['pin']) && isset($_POST['used_amount'])) {

	$qrcode = $_POST['qrcode'];
    $pin = $_POST['pin'];

	$type = (substr($qrcode,0,1) == "E") ? 'e' : 'p';

    // get the user by qrcode , pin
    $user = attempt_login_customer_qrcode($qrcode, $pin);
	
	if ($user != false) {
        // use is found
     
        $document_number = $user["document_number"];
        $item_code = $user["item_code"];
        $item_descr = $user["item_description"];
        $user_id = ($type == 'p') ? $user["customer_id"] : $user['transfer_to_cust_id'];
        $name = ($type == 'p') ? $user["customer_name"] : $user['transfer_to_cust_name'];
        $phone = ($type == 'p') ? $user["customer_phone"] : $user['transfer_to_phone_no'];;
        $email = ($type == 'p') ? $user["customer_email"] : $user['transfer_to_email'];
        $address = ($type == 'p') ? $user["customer_address"] : "";
        $order_number = 0;
        $location_code = $_POST["location"];
        $location = find_shop_by_id($_POST["location"])["title_en"];
        $used_from = 1;
        $used_amount = $_POST["used_amount"];
		
		if($type == 'p'){
			$balance = find_sales_card_and_balance_by_user($document_number)["balance"];
		} else {
			$balance = find_transfered_card_and_balance_by_user($document_number)["balance"];
		}
		
		if($balance >= $used_amount){
			if($type == 'p'){
				$card = create_used_pcard($document_number,$item_code,$item_descr, $user_id, $name, $phone, $email, $address, $order_number, $location_code, $location, $used_amount);
			} else {
				$card = create_used_card($document_number, $user_id, $name, $phone, $email, 100, $location, $used_from, $used_amount);
			}
			if ($card != false) {
				if($type == 'p'){
					$used = find_sales_card_and_balance_by_user($document_number);
				} else {
					$used = find_transfered_card_and_balance_by_user($document_number);
				}
				
				if ($used_amount != false) {
					$response["error"] = FALSE;
					$response["user"]["document_number"] = $used["document_number"];
					$response["user"]["customer_name"] = ($type == 'p') ? $used["customer_name"] : $used['transfer_to_cust_name'];
					$response["user"]["recieved_date"] = $used["document_date"];
					$response["user"]["expiry_date"] = $used["expiry_date"];
					$response["user"]["amount"] = $used["amount"];
					$response["user"]["balance"] = $used["balance"];
					$response["user"]["remaining"] = $used["amount"] - $used["balance"];
					
					echo json_encode($response);
				}
			} else {
				$response["error"] = TRUE;
				$response["error_msg"] = "Please try again!";
				echo json_encode($response);
			}
		} else {
			// user is not found with the credentials
			$response["error"] = TRUE;
			$response["error_msg"] = "No balance please check again. You tried " . $used_amount . " birr but you have " . $balance . "birr on card.";
			echo json_encode($response);
		}
    } else {
        // user is not found with the credentials
        $response["error"] = TRUE;
        $response["error_msg"] = "Please check your credentials!";
        echo json_encode($response);
    }
	
} else {
    // required post params is missing
    $response["error"] = TRUE;
    $response["error_msg"] = "Required parameters is missing!";
    echo json_encode($response);
}
?>