<?php
include("includes/db_connection.php");
include("includes/session.php");
include("includes/functions.php"); ?>
<?php 
// if (isset($_POST['submit'])) {
if(isset($_POST["mobile"])){
    $prefix = $_POST['prefix'];
    $mobile = trim(str_replace(" ", "", $prefix . $_POST["mobile"]));
    
    $success = find_validated_customer_by_mobile($mobile);
    $in_db = check_account($mobile);
    if($success || $_POST['flag'] == 1){
        $arra = array('success' => $success, 'found' => 1);
        echo json_encode($arra);
    } else if($in_db){
        $arra = array('success' => $success, 'found' => 2);
        echo json_encode($arra);
    } else {
        $_SESSION["art_error"] = 'This Mobile Number is not regsitered so please sign up first. ';
        // redirect_to('register.php');
        $arra = array('success' => $success, 'found' => 4);
        echo json_encode($arra);
    }
} else {
    $arra = array('success' => null, 'found' => 3);
    echo json_encode($arra);
}
// }

?>