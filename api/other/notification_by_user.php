<?php
require_once("../../includes/db_connection.php");
include('../../includes/functions.php');
include('../../includes/session.php');


$user_id = $_GET['user'];
$user = find_all_customer_by_id($user_id);
$mobile = $user['mobile_number'];
$all = find_all_notification_by_mobile($mobile);

$json = array();
$count = 1;
while($row = sqlsrv_fetch_array($all, SQLSRV_FETCH_ASSOC)){
    $response = array();
    $response[0] = $row['id'];
    $response[1] = $row['mobile_number'];
    $response[2] = $row['title'];
    $response[3] = $row['description'];
    $response[4] = $row['date_time'];
    $response[5] = $row['status'];
    $json[$count] = $response;
    $count++;
}

echo '{"data":'.json_encode($json).'}';


?>