<?php
require_once('../includes/db_connection.php');
require_once('../includes/functions.php');

// json response array
$response = array("error" => FALSE);
//$_POST['mobile'] = "+251911993445";
//$_POST['password'] = "mel";

if (isset($_POST['mobile']) && isset($_POST['password']) ) {

    // receiving the post params
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    // get the user by mobile , password
    $user = attempt_login_customer($mobile, $password);

    if ($user != false) {
        // use is found
        $response["error"] = FALSE;
        $response["user_id"] = $user["id"];
        $response["user"]["first_name"] = $user["first_name"];
        $response["user"]["middle_name"] = $user["middle_name"];
        $response["user"]["last_name"] = $user["last_name"];
        $response["user"]["mobile_number"] = $user["mobile_number"];
        $response["user"]["user_name"] = $user["user_name"];
        $response["user"]["email"] = $user["email"];
        $response["user"]["password"] = $user["password"];
        $response["user"]["role"] = $user["role"];
		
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
    $response["error_msg"] = "Required parameters email or password is missing!";
    echo json_encode($response);
}
?>