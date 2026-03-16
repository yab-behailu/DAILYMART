<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
require_once("../curl_helper.php");
confirm_admin_logged_in();
$operating_user = find_admin_by_admin_username($_SESSION["username"]);
?>
<?php
$barcode = $_GET['barcode'];

$card = find_pcard_purchase_by_barcode($barcode);
$pcard = find_pcard_by_item_code($card['item_code']);
$transferpcard = find_transfer_pcard_by_purchase_document_number($card['document_number']);
$salespcard = find_sales_card_and_balance_by_transfer_number($transferpcard['document_number']);
$purchases = find_all_pcard_used_by_sales_document_number($salespcard['document_number']);

if (isset($_POST['submit'])) {

    //values from form
    //used by customer
    $pin = $salespcard['pCard_pin'];
    $item_description = $pcard['item_description'];
    if ($salespcard['company'] == 1) {
        $customer_name = $_POST['customer_name'];
        $customer_email = $_POST['customer_email'];
        $customer_phone = $_POST['customer_phone'];
        $customer_address = $_POST['customer_address'];
        $pin = $_POST['pin_code'];
        
        //sales_doucument_number
        $sales_document_number = $salespcard['document_number'];
        
        //admin
        $updated_by_user = $operating_user['id'];
        //pcard item
        $item_code = $pcard['item_code'];
        
        $query = "update [DailyMart].[dbo].[pCard_Sales] set fname = '{$customer_name}', customer_email = '{$customer_email}', customer_phone = '{$customer_phone}', customer_address = '{$customer_address}', pCard_pin = '{$pin}', updated_by = '{$updated_by_user}' where document_number = '{$sales_document_number}'";
        
        $result_b = sqlsrv_query($connection, $query);
    }

    if ($result_b || $salespcard['company'] != 1) {
        $_SESSION["art_message"] = ' Updated user profile.';

        $phone_number = $customer_phone;

        $message  = "Dear " . trim($customer_name) . ", your user profile for " . $item_description . ", of amount " . number_format($card['amount'], 2) . " was updated. Your PIN is: " . $pin . ".\n\nFor any complaint or enquiry, Please call us 8777. ";
        $action = "GET";
        $url = "http://172.16.32.42/sms/main/send_sms_code";
        $parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "general");
        $result = CurlHelper::perform_http_request($action, $url, $parameters);
    } else {
        $_SESSION["art_message"] = ' Unable to update user profile. ';
    }
    redirect_to("pCardsSales.php");
}
global $header_collapsed_section;
$header_collapsed_section = "gift";
include_once("header.php");
?>

<div id="data-section">

    <style>
        .elevate {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
        }
    </style>
    <section role="main" class="content-body" style="color: black">
        <header class="page-header">
            <h2>Make a New Payment</h2>

            <div class="right-wrapper text-right">
                <ol class="breadcrumbs" style="margin-right: 50px;">
                    <li>
                        <a href="dashboard.php">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Make Payment</span></li>
                </ol>
            </div>

            <style>
                .alnright {
                    text-align: right;
                }

                .space {
                    margin-top: 20px;
                }

                tr.noBorder td {
                    border: 0;
                }

                .detail-items {
                    margin-left: -40px;
                    font-weight: bold;
                }
            </style>

        </header>

        <!-- start: page -->
        <!-- <div class="row">
        <div class="col"> -->
        <form method="post" action="#" class="container">
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <section class="card ">
                        <header class="card-header">
                            <div class="card-actions">
                                <div class="row">
                                    <div class="col-sm-6">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="pl-4">
                                    <h2 class="card-title">
                                        <div>
                                            Change Card Values
                                        </div>
                                    </h2>
                                </div>
                                <!-- <div class="col-sm-1">

                                </div> -->
                            </div>
                        </header>
                        <div class="card-body p-0">

                            <?php echo art_message();
                            ?>

                            <?php

                            ?>

                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-11">
                                        <div id="orderStatus">
                                        </div>
                                        <!-- <div class="row justify-content-between ml-1">
                                            <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                                                <a type="button" class="btn btn-sm btn-success px-4 "
                                                    style="color:white">

                                                    <i class="fa fa-check"></i>

                                                    test
                                                </a>

                                            </div>
                                        </div> -->
                                    </div>
                                </div>

                                <div id="printMe">

                                    <div class="container px-0">
                                        <div class="row mt-3">

                                            <div class="col-6">
                                                <h3 style="width: 100%;" class="text-center">
                                                    <span class="font-weight-bold"><?php echo strtoupper($card['item_description']); ?></span>
                                                </h3>
                                                <a href="<?php echo
                                                            // $pcard['image'];
                                                            '#'
                                                            ?>" style="width: 100%;" class=" d-flex justify-content-center">
                                                    <img height="200" src="<?php echo $pcard['image']; ?>" alt="" class="mt-3 mb-4 " style="mix-blend-mode: multiply !important;">
                                                </a>
                                            </div>
                                            <div class="col-6 mt-5">
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Name:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php if ($salespcard['company'] == 1) { ?>
                                                            <input required type="text" name="customer_name" class="form-control px-1" style="height: 5px" value="<?php echo $salespcard['fname']; ?>">
                                                        <?php } else {
                                                            echo $salespcard['fname'];
                                                        } ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Email:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php if ($salespcard['company'] == 1) { ?>
                                                            <input required type="email" name="customer_email" class="form-control px-1" style="height: 5px" value="<?php echo $salespcard['customer_email']; ?>">
                                                        <?php } else {
                                                            echo $salespcard['customer_email'];
                                                        } ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Phone:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php if ($salespcard['company'] == 1) { ?>
                                                            <input required type="tel" name="customer_phone" class="form-control px-1" style="height: 5px" value="<?php echo $salespcard['customer_phone']; ?>">
                                                        <?php } else {
                                                            echo $salespcard['customer_phone'];
                                                        } ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Address:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php if ($salespcard['company'] == 1) { ?>
                                                            <input required type="tel" name="customer_address" class="form-control px-1" style="height: 5px" value="<?php echo $salespcard['customer_address']; ?>">
                                                        <?php } else {
                                                            echo $salespcard['customer_address'];
                                                        } ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Amount:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php echo number_format($card['amount'], 2); ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Expiry date:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php echo $card['expiry_date']; ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Purchased at:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php echo $card['location_description']; ?>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2" style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Balance:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <?php echo number_format($salespcard['balance'], 2); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($salespcard['company'] == 1) { ?>
                                                <input type="hidden" name="pin_code" value="<?php echo rand(1000, 9999); ?>">
                                            <?php } ?>
                                        </div>
                                        <div class="d-flex justify-content-center py-2 mt-5 font-weight-bold text-sm">
                                            USAGE TABLE
                                        </div>
                                        <div class="container mx-2 mt-5 mb-5">

                                            <table class="table pb-5" id="datatable-tabletools">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Date</th>
                                                        <th scope="col">Shop</th>
                                                        <th scope="col">Amount used</th>
                                                        <th scope="col">FS Number</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $count = 0;
                                                    while ($row = sqlsrv_fetch_array($purchases, SQLSRV_FETCH_ASSOC)) {
                                                        $count++;
                                                    ?>
                                                        <tr>
                                                            <th scope="row"><?php echo $count; ?></th>
                                                            <td><?php $string = $row["created_at"]->format('Y-m-d');
                                                                echo $string; ?></td>
                                                            <td><?php echo $row['location_description']; ?></td>
                                                            <td><?php echo $row['used_amount']; ?></td>
                                                            <td><?php echo $row['FS_number']; ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-0">
                                    <input type="submit" name="submit" id="submit" value="Send PIN" class="btn btn-block btn-success text-white mt-4" />
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </form>
        <!-- </div>
    </div> -->

    </section>
</div>

<script src="vendor/jquery/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/theme.js"></script>

<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/media/js/dataTables.bootstrap4.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/dataTables.buttons.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.html5.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.print.min.js"></script>
<script src="vendor/datatables/extras/TableTools/JSZip-2.5.0/jszip.min.js"></script>
<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/pdfmake.min.js"></script>
<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.colVis.min.js"></script>

<script>
    $(document).ready(function() {
        $('#datatable-tabletools').dataTable({
            "buttons": [{
                    extend: 'excelHtml5',
                    text: '&#x2637; Export to Excel',
                    className: 'btn btn-dark btn-sm',
                    exportOptions: {
                        orthogonal: 'sort',
                        // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
                        columns: [0, ':visible']
                    },
                    customizeData: function(data) {
                        for (var i = 0; i < data.body.length; i++) {
                            for (var j = 0; j < data.body[i].length; j++) {
                                data.body[i][j] = '\u200C' + data.body[i][j];
                            }
                        }
                    }
                },
                {
                    extend: 'colvis',
                    text: '&#x2609; Show Columns ',
                    className: 'btn btn-sm',
                }
            ],
        });
    });
    $(window).on("load", function() {
        // setTimeout(function(){ 
        $('#exampleModalCenter').modal('toggle');
        //  }, 5000);

    });
    $(".inputs").keyup(function() {
        if (this.value.length == this.maxLength) {
            $(this).next('.inputs').focus();
        }
    });
</script>