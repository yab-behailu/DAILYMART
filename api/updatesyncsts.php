<?php
include_once('../include/db_connection.php');
include_once('../include/functions.php');

//Create Object for DB_Functions class

//Get JSON posted by Android Application
$json = $_POST["syncsts"];

//Remove Slashes
if (get_magic_quotes_gpc()) {
    $json = stripslashes($json);
}

//Decode JSON into an Array
$data = json_decode($json);

//Util arrays to create response JSON
$a = array();
$b = array();

//Loop through an Array and insert data read from JSON into MySQL DB
for ($i = 0; $i < count($data); $i++) {

//Store User into MySQL DB
    $res = updateSyncSts($data[$i]->id, $data[$i]->status,$data[$i]->partial_shipped);

    //Based on insertion, create JSON response
    if ($res) {
        $b["id"] = $data[$i]->id;
        $b["status"] = 1;
        array_push($a, $b);
    } else {
        $b["id"] = $data[$i]->id;
        $b["status"] = 0;
        array_push($a, $b);
    }
}

//Post JSON response back to Android Application
echo json_encode($a);
?>