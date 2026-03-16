<?php 
include("../includes/db_connection.php");
include("../includes/session.php");
include("../includes/functions.php");


$data = array();
$orders = find_top_sold_items_by_category();
$orders2 = find_top_sold_items_by_category();
$sum = 0.0;
while ($row = sqlsrv_fetch_array($orders2, SQLSRV_FETCH_ASSOC)) {
    $sum += floatval($row['quantity']);
}
while ($row = sqlsrv_fetch_array($orders, SQLSRV_FETCH_ASSOC)) {
        $category = find_category_from_initial($row['start']);
        $name = $category['title_en'];
        $per = (floatval($row['quantity']) / $sum) * 100; 
        $data[] = [$name, $per];
}
$current_length = sizeof($data);
// if($current_length < 12)
// {
//     for ($i=$current_length; $i < 12; $i++) 
//     { 
//         $data[] = 0;
//     }
// }
echo json_encode($data);

?>