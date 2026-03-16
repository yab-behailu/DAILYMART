<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/functions.php");
confirm_admin_logged_in()
?>
<?php
$id=$_GET['id'];

$query = "DELETE FROM [dbo].[inventory_count] WHERE [id] = '{$id}'";
$result = sqlsrv_query($connection, $query);

if ($result) {
    // Success

    $_SESSION["art_message"] = "Inventory Count #" . $id . " deleted.";

    redirect_to("countReport.php");
} else {
    // Failure
    $_SESSION["art_error"] = "Inventory Count deletion failed.";
    redirect_to("countReport.php");
}

?>