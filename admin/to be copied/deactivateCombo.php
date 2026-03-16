<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>

<?php

$header_id = $_GET["id"];
$active = $_GET["active"];

$query = "UPDATE [dbo].[combo_header] SET [active] = $active WHERE [id] = '{$header_id}'";
// $query = "DELETE FROM [dbo].[cart] WHERE [id] = '{$id}'";
$result = sqlsrv_query($connection, $query);

if($result) {
    // $_SESSION["art_message"] = "SUCCESS";
    echo $result;
} else {
    // $_SESSION["art_error"] = "Failed";
    echo $result;
}


?>