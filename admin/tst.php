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


$barcode = $_GET['barcode'];
$pin = $_GET['pin'];

$card = find_ecard_purchase_by_barcode_and_pin($barcode, $pin);
$pcard = find_pcard_by_item_code($card['item_code']);
$transferpcard = find_transfer_pcard_by_purchase_document_number($card['document_number']); 
$salespcard = find_sales_card_and_balance_by_transfer_number($transferpcard['document_number']);

echo 'card <br>';
print_r(
    $card
);
echo '<br>';
echo '<br>';


echo 'pcard <br>';
print_r(
    $pcard
);
echo '<br>';
echo '<br>';

echo 'transferpcard <br>';
print_r(
    $transferpcard
);
echo '<br>';
echo '<br>';

echo '$transferpcard[\'document_number\'] <br>';
print_r(
    $transferpcard['document_number']
);
echo '<br>';
echo '<br>';


echo 'salespcard <br>';
print_r(
    $salespcard
);
echo '<br>';
echo '<br>';