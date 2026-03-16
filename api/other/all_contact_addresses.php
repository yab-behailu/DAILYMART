<?php
require_once("../../includes/db_connection.php");
include('../../includes/functions.php');
include('../../includes/session.php');

$json = array();
$all = find_all_contact_addresses();
$count = 1;
while($row = sqlsrv_fetch_array($all, SQLSRV_FETCH_ASSOC)){
    $response = array();
    $response[0] = $row['id'];
    $response[1] = $row['code'];
    $response[2] = $row['description'];
    $response[3] = $row['link'];
    $json[$row['code']] = $response;
    $count++;
}

echo '{"data":'.json_encode($json).'}';


?>