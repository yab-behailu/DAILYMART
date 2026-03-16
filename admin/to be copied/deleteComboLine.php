<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/functions.php");
confirm_admin_logged_in();
?>
<?php 

$id = $_GET["id"];

$query = "DELETE FROM [dbo].[combo_line] WHERE [id] = '{$id}'";
$result_l = sqlsrv_query($connection, $query);
$query_log = "";
$error_count = "";

if (!$result_l) {
    // Failure
    $query_log .=  " " . $query;
    $error_count++;
}

if($error_count > 0) {
    $_SESSION["art_error"] = "Deletion failed. " . $result_l . $query_log;
} else {
    $_SESSION["art_message"] = "Combo deleted.";
}
echo art_message();
?>
