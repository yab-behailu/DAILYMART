<?php
require_once("includes/db_connection.php");
require_once("includes/session.php");
require_once("includes/functions.php");
require_once("includes/validation_functions.php");

print_r(find_max_ecard_item_code());
print_r(find_ecard_item_by_code(""));
$cus = $_SESSION['customer_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="home.php"><h4>Back to Home</h4></a>
    
    <script type='text/javascript'>
        Print.postMessage('The user id is: <?php echo $_SESSION['customer_id']; ?>');
        Launch.postMessage('<?php echo $cus['mobile_number']; ?>');
        ScrShoot.postMessage('<?php echo $cus['mobile_number']; ?>');
        // Launch.postMessage('https://wa.me/<?php echo $cus['mobile_number']; ?>');
    </script>
</body>
</html>