<?php
include("includes/db_connection.php");
include("includes/session.php");
include("includes/functions.php"); ?>
<?php

if (isset($_POST['id']) && isset($_POST['quantity'])) {

    $id = $_POST["id"];
    $qty = $_POST["quantity"];

    $query = "UPDATE [dbo].[cart] SET ";
    $query .= "[qty] = {$qty}";
    $query .= "WHERE [id] = '{$id}'; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
      // redirect_to("addToCart.php");
        return true;
    } else {
        // Failure
        return false;
    }

} 
?>
