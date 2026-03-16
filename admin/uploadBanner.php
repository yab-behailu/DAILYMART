<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php
if(isset($_POST["feature"])) {
    $feature = $_POST['feature'];
    $value = null; 
    $br_id = $_POST['id'];
    if($feature == 1) { 
        $query = "update [DailyMart].[dbo].[brand] set featured = 1 where [brand_id] = {$br_id}";
    } else {
        $query = "update [DailyMart].[dbo].[brand] set featured = NULL where [brand_id] = {$br_id}";
    }
    $result_b = sqlsrv_query($connection, $query);
    if($result_b) {
        if($feature == 1) { 
            echo "Successfully featured brand " . $br_id;
        } else {
            echo "Deleted brand " . $br_id . " from featured";
        }
    } else {
        echo "Failed" . $query;
    }

}

if(isset($_GET["delete"])) {
    $pro_id = $_GET['id'];
    $query = "Update [DailyMart].[dbo].[product_group] set featured = 0 where product_Id = {$pro_id}";
    $result_q = sqlsrv_query($connection, $query);
    if($result_q) {
        $query = "update [DailyMart].[dbo].[brand] set featured = null where product_id = {$pro_id}";
        $result_q = sqlsrv_query($connection, $query);
        $successText .= "Deleted successfully.<br>";
        $_SESSION["art_message"] = $successText;
    } else {
        $errorText .= "Failed to delete fetured category. <br>" . $query;
        $_SESSION["art_error"] = $errorText;
        $error_count++;
    }
    redirect_to('featuredCategories.php');
}

if($_FILES['banner']['size'] == 0) {
    $successText .= "Updated successfully.<br>";
    $_SESSION["art_message"] = $successText;
    redirect_to('featuredCategories.php');
    // $query = "Update [DailyMart].[dbo].[product_group] set featured = 1 where product_Id = {$pro_id}";
    // $result_q = sqlsrv_query($connection, $query);
    // if($result_q) {
    //     $successText .= "Created fetured category.<br>";
    // } else {
    //     $errorText .= "Failed to create fetured category.<br>" . $query;
    //     $error_count++;
    // }

}

if(isset($_POST["submit"])) {
    $errorText = '';
    $successText = '';
    $error_count = 0;
    $target_dir = "banners/";
    $source_file = $target_dir . basename($_FILES["banner"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($source_file,PATHINFO_EXTENSION));
    $time_n = time();
    $target_file = $target_dir . '/' . $time_n . '.' . $imageFileType;
    // Check if image file is a actual image or fake image
        $pro_id = $_POST['product_id'];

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
            $query = "Update [DailyMart].[dbo].[product_group] set featured = 1, featured_image = 'banners/{$time_n}.{$imageFileType}' where product_Id = {$pro_id}";
            $result_q = sqlsrv_query($connection, $query);
            if($result_q) {
                $successText .= "Featured category updated!.<br>";
            } else {
                $errorText .= "Failed to create fetured category.<br>" . $query;
                $error_count++;
            }
            //redirect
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
    redirect_to('featuredCategories.php');
}


?>