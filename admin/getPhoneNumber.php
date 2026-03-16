<?php 
require_once("../includes/db_connection.php"); 
require_once("../includes/session.php"); 
require_once("../includes/functions.php"); 
 require_once("../includes/validation_functions.php");
 require_once("../curl_helper.php");
if(isset($_POST["shop_id"])){
	
	
	 global $connection;
	 
	 
 $shop_id = $_POST["shop_id"];
   $query = "SELECT * ";
   $query .= "FROM [DailyMart].[dbo].[shop] ";
  $query .= "WHERE location_code = '{$shop_id}'";
   $result_set = sqlsrv_query($connection, $query);


    if ($result_set === false) {
       die(print_r(sqlsrv_errors(), true));
   }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		$phone_number = $row["telephone"];
		$message  = "An order has been transferred to you";
      $action = "GET";
                $url = "http://172.16.32.42/sms/main/send_sms_code";
                $parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "general");
                $result = CurlHelper::perform_http_request($action, $url, $parameters);
    } else {
        return null;
		
   }
	
	
}

?>