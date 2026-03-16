<?php 
include("../includes/db_connection.php");
include("../includes/session.php");
include("../includes/functions.php");


$data = array();
$orders = find_orders_count_per_month();
while ($row = sqlsrv_fetch_array($orders, SQLSRV_FETCH_ASSOC)) {
        $data[] = $row['count'];
}
$current_length = sizeof($data);
if($current_length < 12)
{
    for ($i=$current_length; $i < 12; $i++) 
    { 
        $data[] = 0;
    }
}
echo json_encode($data);;

?>