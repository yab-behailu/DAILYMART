<!doctype html>
<html class="fixed">

<head>
</head>
<body>
<?php
/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/functions.php");
confirm_admin_logged_in()
?>
<?php
$top = find_top_item_by_id($_GET["id"]);
if (!$top) {
    // admin ID was missing or invalid or 
    // admin couldn't be found in database
    redirect_to("topItem.php");
}

$id = $top["id"];

$query = "DELETE FROM [dbo].[top_item] WHERE [id] = '{$id}'";
$result = sqlsrv_query($connection, $query);

if ($result) {
    // Success

    $_SESSION["art_message"] = "Top Product deleted.";
    redirect_to("topItem.php");
} else {
    // Failure
    $_SESSION["art_error"] = "Top Product deletion failed.";
    redirect_to("topItem.php");
}

?>

</body>
</html>
