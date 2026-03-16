<?php
/**
 * Created by PhpStorm.
 * User: Melkamu
 * Date: 12/14/2018
 * Time: 1:14 PM
 */
include_once('includes/db_connection.php');
include_once('includes/functions.php');

//Util arrays to create response JSON
$a = array();
$b = array();
$data = find_all_contact_addresses();

//Loop through an Array and insert data read from JSON into DB
while ($title = sqlsrv_fetch_array($data, SQLSRV_FETCH_ASSOC)) {

    $b["Id"] = $title['id'];
    $b["code"] = $title['code'];
    $b["description"] = $title['description'];
    $b["link"] = $title['link'];
    array_push($a, $b);

}

//Post JSON response back to Android Application
echo json_encode($a);
?>