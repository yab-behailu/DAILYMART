<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
require_once("../curl_helper.php");
confirm_admin_logged_in();
?>
<?php
if(isset($_POST["activateecard"])) {
    $activate = $_POST['activateecard'];
    $value = null; 
    $id = $_POST['id'];
    if($activate == 1) { 
        $query = "update [DailyMart].[dbo].[eCard] set active = 1 where [id] = {$id}";
    } else {
        $query = "update [DailyMart].[dbo].[eCard] set active = NULL where [id] = {$id}";
    }
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        if($activate == 1) { 
            echo "Successfully activated ecard " . $id;
        } else {
            echo "Disabled ecard " . $id;
        }
    } else {
        echo "Failed";
    }

}

if(isset($_POST["activate"])) {
    $activate = $_POST['activate'];
    $value = null; 
    $id = $_POST['id'];
    if($activate == 1) { 
        $query = "update [DailyMart].[dbo].[card_item] set active = 1 where [id] = {$id}";
    } else {
        $query = "update [DailyMart].[dbo].[card_item] set active = NULL where [id] = {$id}";
    }
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        if($activate == 1) { 
            echo "Successfully activated card " . $id;
        } else {
            echo "Disabled card " . $id;
        }
    } else {
        echo "Failed";
    }

}

if(isset($_GET['deleteCard'])) {
    $card_id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[card_item] where id = $card_id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted card. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete card.";
    }
    redirect_to('cards.php');
}

if(isset($_GET['deletepCard'])) {
    $card_id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[pCard_item] where id = $card_id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted card. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete card.";
    }
   redirect_to('pcards.php');
}

if(isset($_GET['deletePCardPurchase'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[pCard_Purchase] where id = $id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete.";
    }
    redirect_to('pCardsPurchase.php');
}

if(isset($_GET['deletePCardTransfer'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[pCard_Transfer] where id = $id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete.";
    }
    redirect_to('pCardsTransfer.php');
}

if(isset($_GET['deletePCardSales'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[pCard_Sales] where id = $id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete.";
    }
    redirect_to('pCardsSales.php');
}

if(isset($_GET['deleteSub'])) {
    $sub_id = $_GET['id'];
    $query = "DELETE FROM [DailyMart].[dbo].[card_subcategory] where id = $sub_id";
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        $_SESSION["art_message"] = "Successfully deleted Card type. ";
    } else {
        $_SESSION["art_error"] = "Failed to delete Card type.";
    }
    redirect_to('gifttypes.php');
}

if(isset($_POST["submitcatedit"])) {

    if (isset($_POST["descriptioncat"]) && isset($_POST["description2cat"])) {
        $decr1 = $_POST["descriptioncat"];
        $decr2 = $_POST["description2cat"];
        $category_id = $_POST['id'];
        
        $query = "Update [DailyMart].[dbo].[card_category] SET [description] = '{$decr1}', [description_2] = '{$decr2}' where id = $category_id";
        $result = sqlsrv_query($connection, $query);
        if($result){
            $successText .= "Successfully Added Category!";
        } else {
            $errorText .= "Error adding category <br>" . $query;
        }
        // create_resource($name); //TODO: replace with create category(create function first) 
    } else {
        $errorText .= "Please Fill All Fields ";
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('giftcategories.php');
}

if(isset($_POST["submitcateditImg"])) {

    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/category/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file, PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }
    
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
        // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            if (isset($_POST["descriptioncat"]) && isset($_POST["description2cat"])) {
                $decr1 = $_POST["descriptioncat"];
                $decr2 = $_POST["description2cat"];
                $category_id = $_POST['id'];
                
                $query = "Update [DailyMart].[dbo].[card_category] SET [description] = '{$decr1}', [description_2] = '{$decr2}', [image] = 'banners/cards/category/{$time_n}.{$imageFileType}' where id = $category_id";
                $result = sqlsrv_query($connection, $query);
                if($result){
                    $successText .= "Successfully Added Category!";
                } else {
                    $errorText .= "Error adding category <br>" . $query;
                }
                // create_resource($name); //TODO: replace with create category(create function first) 
            } else {
                $errorText .= "Please Fill All Fields ";
            }
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('giftcategories.php');
}

if(isset($_POST["submitcat"])) {

    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/category/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file, PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s'); 

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            if (isset($_POST["descriptioncat"]) && isset($_POST["description2cat"])) {
                $decr1 = $_POST["descriptioncat"];
                $decr2 = $_POST["description2cat"];
                $created_by = $_SESSION['admin_id'];
                $created_at = gmdate('Y-m-d h:i:s'); 
                $query = "INSERT INTO [DailyMart].[dbo].[card_category] ([description], [description_2], [created_by], [created_at] ,[image] ) VALUES ('{$decr1}', '{$decr2}', $created_by, '{$created_at}', 'banners/cards/category/{$time_n}.{$imageFileType}')";
                $result = sqlsrv_query($connection, $query);
                if($result){
                    $successText .= "Successfully Added Category!";
                } else {
                    $errorText .= "Error adding category <br>" . $query;
                }
                // create_resource($name); //TODO: replace with create category(create function first) 
            } else {
                $errorText .= "Please Fill All Fields ";
            }
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('giftcategories.php');
}

if(isset($_POST["submit"])) {
    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file,PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s'); 

    // Check if image file is a actual image or fake image
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];
    $max_quantity = $_POST['max_quantity'];

    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
    // if everything is ok, try to upload file
    } else {
        $item_code_chosen = null;
        $item_code = null;	
        // $item_code = find_max_card_item_code();	
        $max_item_id = find_max_card_id();
        $max_item = find_card_item_by_id($max_item_id['id']);
        $item_code = $max_item;
        if($item_code['item_code'] != null){

            $item_code = (int) $max_item['item_code'];
            $item_code_chosen = $item_code + 1;
        }
        else {$item_code_chosen = '100'; }
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["banner"]["name"])). " has been uploaded.<br>";
            $query = "INSERT INTO [DailyMart].[dbo].[card_item] ";
            $query .= "([item_code] ,[item_description] ,[item_description_2] ,[category] ,[type] ,[amount] ,[max_quantity] ,[image] ,[expiry_date] ,[created_date] ,[created_by], [currency]) ";
            $query .= "VALUES ('{$item_code_chosen}', '{$descr}', '{$descr2}', {$category}, {$type}, {$amount}, {$max_quantity}, 'banners/cards/{$time_n}.{$imageFileType}', {$expiry}, '{$created_at}', {$created_by}, '{$currency}')";
            // $_SESSION["art_message"] = $query;
            $result_q = sqlsrv_query($connection, $query);
            if($result_q) {
                $successText .= "Card Created!.<br>";
            } else {
                $errorText .= "Failed to create card.<br>" . $query;
                $error_count++;
            }
        } else {
            $errorText .= "Sorry, there was an error uploading your file.<br>";     
            $error_count++;
            // redirect
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('cards.php');
}

if(isset($_POST["submitpcard"])) {
    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file,PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s'); 

    // Check if image file is a actual image or fake image
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = 0;
    $type = 0;
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];

    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
    // if everything is ok, try to upload file
    } else {
        $item_code_chosen = null;
        $item_code = null;	

        $item_code = find_max_pcard_item_code();
		
        if($item_code['item_code'] != null){

            $item_code = (int) $item_code['item_code'];
            $item_code_chosen = $item_code + 1;
        }
        else {$item_code_chosen = '500'; }
		
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["banner"]["name"])). " has been uploaded.<br>";
            $query = "INSERT INTO [DailyMart].[dbo].[pCard_item] ";
            $query .= "([item_code] ,[item_description] ,[item_description_2] ,[category] ,[type] ,[amount] ,[image] ,[expiry_date] ,[created_date] ,[created_by], [currency]) ";
            $query .= "VALUES ('{$item_code_chosen}', '{$descr}', '{$descr2}', {$category}, {$type}, {$amount}, 'banners/cards/{$time_n}.{$imageFileType}', {$expiry}, '{$created_at}', {$created_by}, '{$currency}')";
            // $_SESSION["art_message"] = $query;
            $result_q = sqlsrv_query($connection, $query);
            if($result_q) {
                $successText .= "Card Created!.<br>";
            } else {
                $errorText .= "Failed to create card.<br>" . $query;
                $error_count++;
            }
        } else {
            $errorText .= "Sorry, there was an error uploading your file.<br>";     
            $error_count++;
            // redirect
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
   redirect_to('pcards.php');
}

if (isset($_POST["submitEditImg"])) {
    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file,PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s'); 

    // Check if image file is a actual image or fake image
    $card_id = $_POST['id'];
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];
    $max_quantity = $_POST['max_quantity'];

    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
    // if everything is ok, try to upload file
    } else {
        $item_code_chosen = null;
        $item_code = null;	
        // $item_code = find_max_card_item_code();	
        if($item_code['item_code'] != null)
        $item_code_chosen = $item_code['item_code'] + 1;
        else $item_code_chosen = '100';
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["banner"]["name"])). " has been uploaded.<br>";
            $query = "UPDATE [DailyMart].[dbo].[card_item] SET ";
            $query .= "[item_description] = '{$descr}' ,[item_description_2] =  '{$descr2}' ,[category] = {$category} , [type] = {$type} , [amount] = {$amount} ";
            $query .= ",[max_quantity] = {$max_quantity} ,[image] = 'banners/cards/{$time_n}.{$imageFileType}' , [expiry_date] = {$expiry}, [currency] = '{$currency}' ";
            $query .= "where id = $card_id ";
            // $_SESSION["art_message"] = $query;
            $result_q = sqlsrv_query($connection, $query);
            if($result_q) {
                $successText .= "Card Edited!.<br>";
            } else {
                $errorText .= "Failed to edit card.<br>" . $query;
                $error_count++;
            }
        } else {
            $errorText .= "Sorry, there was an error uploading your file.<br>";     
            $error_count++;
            // redirect
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('cards.php');
}

if (isset($_POST["submitEditpCardImg"])) {
    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/cards/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file,PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    $created_by = $_SESSION['admin_id'];
    $created_at = gmdate('Y-m-d h:i:s'); 

    // Check if image file is a actual image or fake image
    $card_id = $_POST['id'];
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = 0;
    $type = 0;
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];

    $check = getimagesize($_FILES["banner"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $errorText .= "File is not an image.<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $errorText .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. Your filetype is". $imageFileType ."<br>";
        $error_count++;
        $uploadOk = 0;
    }
    
    if ($_FILES["banner"]["size"] > 700000) {
        $errorText .= "Sorry, your file is too large.<br>"; // greater than 700KB
        $error_count++;
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $errorText .= "Sorry, your file was not uploaded.<br>";
        $error_count++;
    // if everything is ok, try to upload file
    } else {
        
        if (move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
            // echo "The file ". htmlspecialchars( basename( $_FILES["banner"]["name"])). " has been uploaded.<br>";
            $query = "UPDATE [DailyMart].[dbo].[pCard_item] SET ";
            $query .= "[item_description] = '{$descr}' ,[item_description_2] =  '{$descr2}' ,[category] = {$category} , [type] = {$type} , [amount] = {$amount} ";
            $query .= ",[image] = 'banners/cards/{$time_n}.{$imageFileType}' , [expiry_date] = {$expiry}, [currency] = '{$currency}' ";
            $query .= "where id = $card_id ";
            // $_SESSION["art_message"] = $query;
            $result_q = sqlsrv_query($connection, $query);
            if($result_q) {
                $successText .= "Card Edited!.<br>";
            } else {
                $errorText .= "Failed to edit card.<br>" . $query;
                $error_count++;
            }
        } else {
            $errorText .= "Sorry, there was an error uploading your file.<br>";     
            $error_count++;
            // redirect
        }
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
   redirect_to('pcards.php');
}

if (isset($_POST["submitEdit"])) {

    // Check if image file is a actual image or fake image
    $card_id = $_POST['id'];
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];
    $max_quantity = $_POST['max_quantity'];

    $query = "UPDATE [DailyMart].[dbo].[card_item] SET ";
    $query .= "[item_description] = '{$descr}' ,[item_description_2] =  '{$descr2}' ,[category] = {$category} , [type] = {$type} , [amount] = {$amount} ";
    $query .= ",[max_quantity] = {$max_quantity}, [expiry_date] = {$expiry}, [currency] = '{$currency}' ";
    $query .= "where id = $card_id ";
    // $_SESSION["art_message"] = $query;
    $error_count = 0;
    $result_q = sqlsrv_query($connection, $query);
    if($result_q) {
        $successText .= "Card Edited!.<br>";
    } else {
        $errorText .= "Failed to edit card.<br>" . $query;
        $error_count++;
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
    redirect_to('cards.php');
}

if (isset($_POST["submitEditpcard"])) {

    // Check if image file is a actual image or fake image
    $card_id = $_POST['id'];
    $descr = $_POST['description'];
    $descr2 = $_POST['description2'];
    $expiry = $_POST['expiry'];
    $category = 0;
    $type = 0;
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];

    $query = "UPDATE [DailyMart].[dbo].[pCard_item] SET ";
    $query .= "[item_description] = '{$descr}' ,[item_description_2] =  '{$descr2}' ,[category] = {$category} , [type] = {$type} , [amount] = {$amount} ";
    $query .= ", [expiry_date] = {$expiry}, [currency] = '{$currency}' ";
    $query .= "where id = $card_id ";
    // $_SESSION["art_message"] = $query;
    $error_count = 0;
    $result_q = sqlsrv_query($connection, $query);
    if($result_q) {
        $successText .= "Card Edited!.<br>";
    } else {
        $errorText .= "Failed to edit card.<br>" . $query;
        $error_count++;
    }

    if($error_count > 0) {
        $_SESSION["art_error"] = $successText . '<br>' . $errorText;
    } else {
        $_SESSION["art_message"] = $successText;
    }
   redirect_to('pcards.php');
}

if (isset($_POST["cardID"]) && isset($_POST["status"])) {

    $id = substr($_POST["cardID"], 1);
    $status = $_POST["status"];

    $query = "UPDATE [dbo].[pCard_item] SET ";
    $query .= "[active] = '{$status}' ";
    $query .= "WHERE id = {$id}; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
        $_SESSION["art_message"] = "Status successfully updated ";

    } else {
        // Failure
        $_SESSION["art_error"] = "Status update failed.";
    }
}

if (isset($_POST["pCardPurchase_Id"]) && isset($_POST["status"])) {

    $id = substr($_POST["pCardPurchase_Id"], 1);
    $status = $_POST["status"];

    $query = "UPDATE [dbo].[pCard_Purchase] SET ";
    $query .= "[status] = '{$status}' ";
    $query .= "WHERE id = {$id}; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
        $_SESSION["art_message"] = "Status successfully updated ";

    } else {
        // Failure
        $_SESSION["art_error"] = "Status update failed.";
    }
}

if (isset($_POST["pCardTransfer_Id"]) && isset($_POST["status"])) {

    $id = substr($_POST["pCardTransfer_Id"], 1);
    $status = $_POST["status"];

    $query = "UPDATE [dbo].[pCard_Transfer] SET ";
    $query .= "[activation_status] = '{$status}' ";
    $query .= "WHERE id = {$id}; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
        $_SESSION["art_message"] = "Transfer status successfully updated ";

    } else {
        // Failure
        $_SESSION["art_error"] = "Transfer status update failed.";
    }
}

if (isset($_POST["pCardSales_Id"]) && isset($_POST["status"])) {

    $id = substr($_POST["pCardSales_Id"], 1);
    $status = $_POST["status"];

    $query = "UPDATE [dbo].[pCard_Sales] SET ";
    $query .= "[status] = '{$status}' ";
    $query .= "WHERE id = {$id}; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
        $_SESSION["art_message"] = "Sales status successfully updated ";

    } else {
        // Failure
        $_SESSION["art_error"] = "Sales status update failed.";
    }
}

if (isset($_POST["pCardSales_Id_resend"])) {

    $id = substr($_POST["pCardSales_Id_resend"], 1);
    
	$sales = find_pcard_sales_by_id($id);
	
	$fname = $sales["fname"];
	$mname = $sales["mname"];
	$lname = $sales["lname"];
	$number = $sales["customer_phone"];
	$amount = $sales["amount"];
	$qrcode = $sales["pCard_qrcode"];
	$pin = $sales["pCard_pin"];
	
	$customer_name = $fname . ' ' . $mname . ' ' . $lname;
	
	$message = "Dear " . $customer_name . ", \n\nThank you for purchasing our " 
				. $amount . " Birr shopping gift card. Your PIN code for card number " . $qrcode . " is " . $pin .
				".\n\nPlease keep your PIN confidential and provide to sales supervisor along with the printed card during your shopping at any of our store.
				\n\nDaily Mini Mart";
				
	$action = "GET";
	$url = "http://172.16.32.42/sms/main/send_sms_code";
	$parameters = array("phone_number" => "$number", "message" => "$message", "type" => "general");
	$result = CurlHelper::perform_http_request($action, $url, $parameters);
	
	$_SESSION["art_message"] = "PIN successfully sent to $number.";
	
 
	
}

if (isset($_POST["pCardTransaction_qrcode"])) {

    $qr = $_POST["pCardTransaction_qrcode"];
    
	$sales = find_pcard_sales_by_qrcode($qr);
	
	$fname = $sales["fname"];
	$mname = $sales["mname"];
	$lname = $sales["lname"];
	$number = $sales["customer_phone"];
	$amount = $sales["amount"];
	$qrcode = $sales["pCard_qrcode"];
	$pin = $sales["pCard_pin"];
	
	$customer_name = $fname . ' ' . $mname . ' ' . $lname;
	
	$message = "Dear " . $customer_name . ", \n\nThank you for purchasing our " 
				. $amount . " Birr shopping gift card. Your PIN code for card number " . $qrcode . " is " . $pin .
				".\n\nPlease keep your PIN confidential and provide to sales supervisor along with the printed card during your shopping at any of our store.
				\n\nDaily Mini Mart";
				
	$action = "GET";
	$url = "http://172.16.32.42/sms/main/send_sms_code";
	$parameters = array("phone_number" => "$number", "message" => "$message", "type" => "general");
	$result = CurlHelper::perform_http_request($action, $url, $parameters);
	
	$_SESSION["art_message"] = "PIN successfully sent to $number.";
	
 
	
}

?>