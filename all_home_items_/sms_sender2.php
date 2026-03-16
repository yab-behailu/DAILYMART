<?php 
require_once("includes/db_connection.php"); 
require_once("includes/session.php"); 
require_once("includes/functions.php"); 
require_once("includes/validation_functions.php");
require_once("curl_helper.php");

$phone_number = $_GET["phone_number"];
$message  = $_GET["message"];
if(isset($_GET["type"])){
	$type = $_GET["type"];
}else{
	$type = "general";
}
$action = "GET";
$url = "http://172.16.32.42/sms/main/send_sms_code";
$parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "$type");
$result = CurlHelper::perform_http_request($action, $url, $parameters);
   
print_r($result);
// echo $message;
// echo $url . "?phone_number=" . $phone_number . "&message=" . $message . "&type=" . $type;
   
  
?>