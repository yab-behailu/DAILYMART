<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php
if(isset($_POST["submitnewCountShop"])) {
    $date = $_POST['editDateValue'];
    $countedby = $_POST['editCountedByValue'];
    $location = $_POST['editLocationValue'];
    $location_new = $_POST['location'];  
 
    $query = "update [DailyMart].[dbo].[inventory_count] set location = '{$location_new}' where location = '{$location}' and counted_by = '{$countedby}' and date = '{$date}'";
  
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
       $_SESSION["art_message"] = "Successfully updated!";
    } else {
        $_SESSION["art_error"] = "Error updating.";
    }
    // echo $query;
    redirect_to('countReport.php');

}

if(isset($_POST["submitEditCountReport"])) {
    $id = $_POST['editIdValue'];
    $qty = $_POST['editQtyValue'];
 
    $query = "update [DailyMart].[dbo].[inventory_count] set qty = '{$qty}' where id = '{$id}' ";
  
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
       $_SESSION["art_message"] = "Successfully updated!";
    } else {
        $_SESSION["art_error"] = "Error updating.";
    }
    // echo $query;
    redirect_to('countReport.php');

}

if(isset($_POST["submitCountReport"])) {
    $date = $_POST['subDateValue'];
    $countedby = $_POST['subCountedByValue'];
    $location = $_POST['subLocationValue'];
    $date_counted = $_POST['dateCounted'];  
 
    $query = "update [DailyMart].[dbo].[inventory_count] set date_of_count = '{$date_counted}' where location = '{$location}' and counted_by = '{$countedby}' and date = '{$date}'";
  
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
       $_SESSION["art_message"] = "Successfully updated!";
    } else {
        $_SESSION["art_error"] = "Error updating.";
    }
    // echo $query;
    redirect_to('countReport.php');

}




?>