<?php
require_once("../includes/db_connection.php");
include('../includes/functions.php');
include('../includes/session.php');


// $result = find_sales_card_and_balance_by_transfer_number('1000098');
// echo $result;
// $resulta = array('found' => 1, 'found' => $result);
// echo json_encode( $resulta );

// $transferpcard = find_transfer_pcard_by_purchase_document_number('1000011'); 
// print_r(
//     $transferpcard
// );
// $item_no = '30141';
// $location = '101';
// $location_sub = substr($location, -2);
// echo $location_sub;
// $date = date('Y-m-d');
// echo 'Date: ' . $date . '<br><br>';
// // $nav_result = find_nav_quantity_where($location_sub, $date);
// $nav_result = find_nav_quantity_where_item($item_no, $location_sub, $date);
// // echo $nav_result;
// // echo $nav_result['quantity'];
// print_r($nav_result);

// while($row = sqlsrv_fetch_array($nav_result, SQLSRV_FETCH_ASSOC)){

//     echo 'Quantity: ' . $row['quantity'] . '<br>' . 'item: ' . $row['item_no'];
//     echo '<br>';
//     echo '<br>';
// }
// date=2021-09-30&counted_by=fanuel&location=105

// $date = '2021-09-30';
// $counted_by = 'fanuel';
// $location = '105';

// echo find_all_count_report_filter_submitted_test($date, $date, $counted_by, $location);
// $r1 = find_resource_by_name("pcard purchase");
// $user = find_admin_by_admin_username($_SESSION["username"]);
// date=2021-08-18&counted_by=mekbeb&location=
// date=2021-07-05&counted_by=habtam%20&location=104
// date=2021-07-06&counted_by=habtam&location=104
// date=2021-07-08&counted_by=bulbula&location=105
// $result_set = find_all_count_report_filter2('2021-07-08', '2021-07-08', 'bulbula', '105');
// $result = find_pcard_purchase_by_barcode2('155163372229', '5674');
// $result2 = find_pcard_by_item_code($result['item_code']);
// $result3 = find_transfer_pcard_by_purchase_document_number($result['document_number']);
// $result4 = find_sales_card_and_balance_by_transfer_number($result3['document_number']);
// $result_set = find_all_pcard_transfer_by_doc_group_by_amt('100000');
// $all_to_print = run_sp_query($_SESSION['long_query']);
// $result_set = find_group_amount_all_pcard_transfer_by_date($_GET['date']);
// $result_set = find_all_pcard_transfer_by_date($_GET['date']);
// $card_amount_values = [];
// while($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)){
//     $card_amount_values[$row['amount']] = $row['value'];
// }
// $row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC);
// echo 'Purchase Doc No: ' . $result['document_number'];
// echo '<br><br>';
// echo 'Purchase:<br>';
// print_r(
//     $result
// );
// echo '<br><br>';
// echo 'Card Item:<br>';
// print_r(
//     $result2
// );
// echo '<br><br>';
// echo 'Transfer:<br>';
// print_r(
//     $result3
// );
// echo '<br><br>';
// echo 'Sales and balance:<br>';
// print_r(
//     $result4
// );
//new run below
// update [DailyMart].[dbo].[pCard_Transfer] 
// set purchase_document_number = (purchase_document_number + 1)
// where document_number > '1000664'

//4797093511884
// echo find_all_pcard_purchase_group();
// echo    $_SESSION['long_query'];
// echo 'floatval(2196)';
// echo '<br>';
// echo floatval(2196);
// echo '<br><br>';
// echo "find_nav_quantity_where_item('30012', '02', '2022-04-17')['quantity']";
// echo '<br>';
// echo find_nav_quantity_where_item('30012', '02', '2022-04-17')["quantity"];
// echo '<br><br>';
// echo "floatval(find_nav_quantity_where_item('30012', '02', '2022-04-17')['quantity'])";
// echo '<br>';
// echo floatval(find_nav_quantity_where_item('30012', '02', '2022-04-17')["quantity"]);
// echo '<br><br>';
// echo "number_format(floatval(2196) - floatval(find_nav_quantity_where_item('30012', '02', '2022-04-17')['quantity']), 2)";
// echo '<br>';
// echo number_format((floatval(2196) - floatval(find_nav_quantity_where_item('30012', '02', '2022-04-17')["quantity"])), 2);
// echo '<br><br>';
// echo 'number_format(floatval(2196) - floatval(4577))';
// echo '<br>';
// echo number_format(floatval(2196) - floatval(4577), 2);

30012