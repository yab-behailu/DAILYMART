<?php 
require_once("../includes/db_connection.php"); 
require_once("../includes/session.php"); 
require_once("../includes/functions.php"); 
require_once("../includes/validation_functions.php");


 global $connection;
	 
	 
 $id = $_POST["id"];
 $status = $_POST["status"];
   $query = "UPDATE [DailyMart].[dbo].[sales_report] set confirm = '".$status."' where id = ".$id;
  
   $result_set = sqlsrv_query($connection, $query);


    if ($result_set === false) {
       die(print_r(sqlsrv_errors(), true));
   }
   
  
  
?>