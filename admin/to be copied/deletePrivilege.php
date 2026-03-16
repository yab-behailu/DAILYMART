<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Privileges");
if (!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}
?>
<?php
$id = $_GET['id'];
// $selectedPrivilege = find_privilege_by_id($_GET['id']);

$query = "DELETE FROM [dbo].[privileges] Where [id] = '$id'";

$result = sqlsrv_query($connection, $query);

if ($result) {
    // Success
    $_SESSION["art_message"] = "Successfully Deleted! ";
} else {
    // Failure
    $_SESSION["art_error"] = "Deleting failed. " . $query;
}
redirect_to("privileges.php");
