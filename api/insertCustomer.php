<?php
/**
 * Created by PhpStorm.
 * User: Melkamu
 * Date: 12/14/2018
 * Time: 1:14 PM
 */
include_once('include/db_connection.php');
include_once('include/functions.php');

//Get JSON posted by Android Application
$json = $_POST["customerJSON"];

//Remove Slashes
if (get_magic_quotes_gpc()) {
    $json = stripslashes($json);
}

//Decode JSON into an Array
$data = json_decode($json);

//Util arrays to create response JSON
$a = array();
$b = array();

//Loop through an Array and insert data read from JSON into DB
for ($i = 0; $i < count($data); $i++) {

    //Store customer DB
    $res = storeCustomer($data[$i]->customer_no, $data[$i]->customer_code, $data[$i]->nav_cust_code, $data[$i]->name, $data[$i]->drop_seq_no
        , $data[$i]->catagory, $data[$i]->region, $data[$i]->city, $data[$i]->wereda, $data[$i]->tin_no, $data[$i]->contact_person
        , $data[$i]->telephone_no, $data[$i]->area, $data[$i]->block, $data[$i]->route, $data[$i]->channel, $data[$i]->land_mark
        , $data[$i]->latitude, $data[$i]->longtiude, $data[$i]->company_code, $data[$i]->is_customer, $data[$i]->amharic_name);

    //Based on inserttion, create JSON response
    if ($res) {
        $b["id"] = $data[$i]->userId;
        $b["status"] = 'yes';
        array_push($a, $b);
    } else {
        $b["id"] = $data[$i]->userId;
        $b["status"] = 'no';
        array_push($a, $b);
    }
}
//Post JSON response back to Android Application
echo json_encode($a);
?>