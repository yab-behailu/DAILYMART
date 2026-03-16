<?php 
require_once("includes/db_connection.php"); 
require_once("includes/session.php"); 
require_once("includes/functions.php"); 
require_once("includes/validation_functions.php");
require_once("curl_helper.php");

$phone_number = $_POST["phone_number"];
$message  = $_POST["message"];
if(isset($_POST["type"])){
	$type = $_POST["type"];
}else{
	$type = "general";
}
$action = "GET";
$url = "http://172.16.32.42/sms/main/send_sms_code";
$parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "$type");
$result = CurlHelper::perform_http_request($action, $url, $parameters);
   
   
echo $message;
// echo $url . "?phone_number=" . $phone_number . "&message=" . $message . "&type=" . $type;
   
  
?>