<?php 
require_once("../includes/db_connection.php"); 
require_once("../includes/session.php"); 
require_once("../includes/functions.php"); 
 require_once("../includes/validation_functions.php");
 require_once("../curl_helper.php");

 global $connection;
	 
	 
 $id = $_POST["id"];
   $query = "SELECT * ";
   $query .= "FROM [DailyMart].[dbo].[sms_status] ";
  $query .= "WHERE id = {$id}";
   $result_set = sqlsrv_query($connection, $query);


    if ($result_set === false) {
       die(print_r(sqlsrv_errors(), true));
   }
   
   if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		$phone_number = $row["phone_number"];
		$message  = $row["message"];
		
		   $action = "GET";
                $url = "http://172.16.32.42/sms/main/resend_sms_code";
                $parameters = array("phone_number" => "$phone_number", "message" => "$message", "id" => "$id" ,"type" => "general");
                $result = CurlHelper::perform_http_request($action, $url, $parameters);
   
   }
   
   else {
        return null;
		
   }
  //-----------------------------------------fetch the status----------------------------------------------------------------------- 
 /** $status = "";
   $query2 = "SELECT * ";
   $query2 .= "FROM [DailyMart].[dbo].[sms_status] ";
  $query2 .= "WHERE id = {$id}";
   $result_set2 = sqlsrv_query($connection, $query2);


    if ($result_set2 === false) {
       die(print_r(sqlsrv_errors(), true));
   }
   
   if ($row2 = sqlsrv_fetch_array($result_set2, SQLSRV_FETCH_ASSOC)) {
		$status = $row2["status"];
   
   }
   if($status == "sent"){
		echo "Resend successful !";
		
	}
	else{
		echo "Resend failed !";
	}
	

**/
?>