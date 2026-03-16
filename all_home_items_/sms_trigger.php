<?php 
require_once("includes/db_connection.php"); 
require_once("includes/session.php"); 
require_once("includes/functions.php"); 
 require_once("includes/validation_functions.php");
 require_once("curl_helper.php");

 global $connection;
	 

  
		$phone_number = "251900307701";
		$message  = "message";
		
		   $action = "GET";
                $url = "http://172.16.32.42/sms/main/resend_sms_code";
                $parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "general");
                $result = CurlHelper::perform_http_request($action, $url, $parameters);
   
  
?>