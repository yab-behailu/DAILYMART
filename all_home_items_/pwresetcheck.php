<?php
include("includes/db_connection.php");
include("includes/session.php");
include("includes/functions.php"); 
require_once("curl_helper.php");
?>
<?php 
// Process the form
$prefix = $_GET['prefix'];
$mobile = trim(str_replace(" ", "", "+" . $prefix . $_GET["mobile"]));
$check = check_account(str_replace(" ", "", $mobile));
if ($check) {
    $required_fields = array("mobile");
    // Attempt Login

    $message = rand(1000, 9999);
    $message1 = "Dear Customer ".$message." is your PIN number to reset password for your Daily Mini Mart online shopping app";
    $query = "UPDATE [dbo].[customer] SET ";
    $query .= "[message] = '{$message}' ";
    $query .= "WHERE [mobile_number] = '{$mobile}'; ";

    $result = sqlsrv_query($connection, $query);

    if ($result) {
        $action = "GET";
   // $url = "http://172.16.32.42/sms/main/send_sms_code";
   // $mobile_f = str_replace("+", "", $mobile);
   // $parameters = array("phone_number" => "$mobile", "message" => "$message1", "type" => "general");
   // $result = CurlHelper::perform_http_request($action, $url, $parameters);
    //echo print_r($result);
    // $_SESSION["art_error"] = 'Mobile Number is \'' . $mobile . '\'';
    $flag = $_GET["flag"];
    redirect_to("otp-confirm_forget.php?mobile=" . $mobile . "&message=" . $message . "&flag=" . $flag ."&from=forget");
    } else {
        $_SESSION["art_error"] = "Please try again.";
    }
} else {
    $_SESSION["art_error"] = 'This Mobile Number is not regsitered so please sign up first. ';
    redirect_to('register.php');
}
?>