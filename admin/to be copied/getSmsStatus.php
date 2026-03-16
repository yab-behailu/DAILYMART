
<?php
require_once("../includes/db_connection.php"); 
require_once("../includes/session.php"); 
require_once("../includes/functions.php"); 
 require_once("../includes/validation_functions.php");


 global $connection;
	 
	 
 $id = $_POST["id"];
 $status = "failed";
   $query = "SELECT * ";
   $query .= "FROM [DailyMart].[dbo].[sms_status] ";
  $query .= "WHERE id = {$id}";
   $result_set = sqlsrv_query($connection, $query);


    if ($result_set === false) {
       die(print_r(sqlsrv_errors(), true));
   }
   
   if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		$status = $row["status"];
		
   
   }
   
   else {
        return null;
		
   }
  if($status == "sent"){
		echo "Resend successful !";
		
	}
	else{
		echo "Resend failed !";
	}
   
   
   ?>