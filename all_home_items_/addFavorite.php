<?php require_once("includes/db_connection.php"); ?>
<?php require_once("includes/session.php"); ?>
<?php require_once("includes/functions.php"); ?>
<?php require_once("includes/validation_functions.php");

?>
<?php
if(isset($_POST["favorite_item"])) {
   
    $item_id = $_POST['item_id'];
    $item = find_item_by_item_id($item_id);
    $name_ = '';
    if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
        $name_ = $item['title_en'];
    } else {
        $name_ = $item['title_am'];
    }
    $name = substr(trim($name_), 0, 16);
    if(strlen(trim($name_)) > 16){
        $name .= "...";
    }
    $customer_id = $_SESSION['customer_id'];
    // $customer = find_customer_by_id($customer_id);

    $query = "INSERT INTO [DailyMart].[dbo].[favorites] ([customer_id],[item_id],[type],[quantity]) VALUES ($customer_id, $item_id, 'item', 1)";
    $result_q = sqlsrv_query($connection, $query);
    $error_count = 0;
    if($result_q) {
        $successText = $name . " added to Favorites!";
    } else {
        $errorText = "Failed to add " . $name . " to favorites.";
        $error_count++;
    }

    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => $successText);
    }
    echo json_encode($arr);
   
}

if(isset($_POST["delete_item"])) {
    $item_id = $_POST['item_id'];
    $item = find_item_by_item_id($item_id);
    $name_ = '';
    if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
        $name_ = $item['title_en'];
    } else {
        $name_ = $item['title_am'];
    }
    $name = substr(trim($name_), 0, 16);
    if(strlen(trim($name_)) > 16){
        $name .= "...";
    }
    $customer_id = $_SESSION['customer_id'];

    $query = "Delete FROM [DailyMart].[dbo].[favorites] where customer_id = $customer_id and item_id = $item_id";
    $result_q = sqlsrv_query($connection, $query);
    $error_count = 0;
    if($result_q) {
        $successText = "Deleted " . $name . " from Favorites!";
    } else {
        $errorText = "Failed to delete " . $name . " from favorites.";
        $error_count++;
    }

    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => $successText);
    }
    echo json_encode($arr);
}

if(isset($_POST["cart_id"])) {
    
    $carts = find_all_cart_by_customer($_SESSION["customer_id"]);
    $cart_id = $_POST["cart_id"];
    $cart_name = $_POST["cart_name"];
    $successText = "";
    $errorText = "";
    $error_count = 0;
    while ($row = sqlsrv_fetch_array($carts, SQLSRV_FETCH_ASSOC)) {
        $qty = floatval(trim($row['qty']));
        $item_id = $row['item'];
        $item = find_item_by_item_id($item_id);
        $name_ = '';
        if ($_SESSION['lang'] == 'en' || trim($item["title_am"]) == "") {
            $name_ = $item['title_en'];
        } else {
            $name_ = $item['title_am'];
        }
        $name = substr(trim($name_), 0, 16);
        if(strlen(trim($name_)) > 16){
            $name .= "...";
        }
        $customer_id = $_SESSION['customer_id'];

        $query = "INSERT INTO [DailyMart].[dbo].[favorites] ([customer_id],[item_id],[type],[quantity],[cart_id],[cart_name]) VALUES ($customer_id, $item_id, 'cart', $qty, $cart_id, '{$cart_name}')";
        $result_q = sqlsrv_query($connection, $query);
        if($result_q) {
            $successText .= "Saved Cart to Favorites.";
        } else {
            $errorText .= "Failed to save " . $name . " to cart Favorites. " . $query . " <br>";
            $error_count++;
        }

    }
    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => "Successfully, Saved Cart to Favorites.");
    }
    echo json_encode($arr);

}

if(isset($_POST["move_to_cart"])) {
    $customer_id = $_SESSION['customer_id'];
    $customer = find_all_customer_by_id($customer_id);

    $clear_q = "delete from [dbo].[cart] where customer_id = $customer_id";
    $result_q = sqlsrv_query($connection, $clear_q);

    $cart_id = $_POST["c_id"];
    $carts = find_favorites_by_cart_id($cart_id);
    $successText = "";
    $errorText = "";
    $error_count = 0;
    while ($row = sqlsrv_fetch_array($carts, SQLSRV_FETCH_ASSOC)) {
        $item = find_item_by_item_id($row['item_id']);
        $item_description = $item['title_en'];
        $item_price = find_price_by_item_id($row["item_id"]);
        $unit_price = $item_price["price"];
        $uom = $item_price['uom'];
        $total_price = floatval($item_price["price"]) * floatval($row['quantity']);

        $qty = floatval($row['quantity']);
        $item_id = $row['item_id'];
        $name = $customer['first_name'] . " " . $customer['middle_name'] . " " . $customer['last_name'];
        $mobile_no = $customer['mobile_number'];

        $query = "INSERT INTO [dbo].[cart] ([customer_id] ,[name] ,[mobile_no] ,[item],[item_description] ,[uom],[qty],[unit_price],[total_price],[status]) ";
        $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item_id}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}',N'{$total_price}','1')";
        $result_q = sqlsrv_query($connection, $query);
        if($result_q) {
            $successText .= "Moved Favorites to Cart.";
        } else {
            $errorText .= "Failed to move " . $name . " to cart . " . $query . " <br>";
            $error_count++;
        }

    }
    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => "Successfully, Moved Favorites to Cart.");
    }
    echo json_encode($arr);

}

if(isset($_POST["move_order_to_cart"])) {
    $customer_id = $_SESSION['customer_id'];
    $customer = find_all_customer_by_id($customer_id);

    $clear_q = "delete from [dbo].[cart] where customer_id = $customer_id";
    $result_q = sqlsrv_query($connection, $clear_q);
    
    $order_id = $_POST["id"];
    $order = find_my_order_by_order_id($order_id);
    
    $successText = "";
    $errorText = "";
    $error_count = 0;
    $contain = 0;
    while ($row = sqlsrv_fetch_array($order, SQLSRV_FETCH_ASSOC)) {
        $item = find_item_by_item_id($row['item']);
        $item_description = $item['title_en'];
        $item_price = find_price_by_item_id($row["item"]);
        $unit_price = $item_price["price"];
        $uom = $item_price['uom'];
        $total_price = floatval($item_price["price"]) * floatval($row['qty']);

        $qty = floatval($row['qty']);
        $item_id = $row['item'];
        $name = $customer['first_name'] . " " . $customer['middle_name'] . " " . $customer['last_name'];
        $mobile_no = $customer['mobile_number'];

        $query = "INSERT INTO [dbo].[cart] ([customer_id] ,[name] ,[mobile_no] ,[item],[item_description] ,[uom],[qty],[unit_price],[total_price],[status]) ";
        $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item_id}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}',N'{$total_price}','1')";
        $result_q = sqlsrv_query($connection, $query);
        $contain++;
        if($result_q) {
            $successText .= "Moved Favorites to Cart.";
        } else {
            $errorText .= "Failed to move " . $name . " to cart . " . $query . " <br>";
            $error_count++;
        }

    }
    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => "Successfully, Moved " . $contain . " items to Cart.");
    }
    echo json_encode($arr);

}

if(isset($_POST["delete_cart_fav"])) {
    $cart_id = $_POST['c_id'];
    $query = "Delete FROM [DailyMart].[dbo].[favorites] where cart_id = $cart_id";
    $result_q = sqlsrv_query($connection, $query);
    $error_count = 0;
    if($result_q) {
        $successText = "Deleted cart from Favorites!";
    } else {
        $errorText = "Failed to delete cart from favorites.";
        $error_count++;
    }

    if($error_count > 0) {
        $arr = array('error' => $error_count, 'message' => $errorText);
    } else {
        $arr = array('error' => $error_count, 'message' => $successText);
    }
    echo json_encode($arr);
}


?>