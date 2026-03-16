<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php


$card_item = find_all_ecard_transfer();

global $header_collapsed_section;
$header_collapsed_section = "gift";
include_once("header.php");

?>
<style>
.elevate {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}

.title-container {
    /* border-bottom: 1px solid gray !important; */
}

.category-row {
    border-bottom: 1px solid #DDD !important;
}

.category-row:hover {
    background: #EEE !important;
    cursor: pointer;
}

.header-category-row {
    background: #DDD !important;
}

.big-check {
    font-size: 20px;
}

.image-container {
    /* margin-left: -20px !important;
    padding-left: 10px; */
    background-size: contain;
    background-repeat: no-repeat;
}
</style>
<section role="main" class="content-body card-margin"
    style="padding-right: 15px !important; padding-left: 20px !important;">

    <header class="page-header bg-dark">
        <h2>eCard Transfer</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>eCard Transfer</span></li>
            </ol>
        </div>

    </header>

    <!-- start: page -->
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <div class="card-actions">
                            <!-- <a href="activateecards.php">
                                <button class="btn btn-sm btn-warning text-dark font-weight-bold">
                                    <i class="fa fa-check-circle"></i>
                                    Activate eCards
                                </button>
                            </a>
                            <a href="giftCategories.php">
                                <button class="btn btn-sm border-dark">
                                    View Categories
                                </button>
                            </a>
                            <a href="giftTypes.php">
                                <button class="btn btn-sm border-dark">
                                    View Types
                                </button>
                            </a>
                            <a href="addeCard.php">
                                <button class="btn btn-sm btn-success">
                                    <i class="fa fa-plus"></i>
                                    Create new eCard
                                </button>
                            </a> -->
                        </div>

                        <h2 class="card-title ml-3">
                            eCard Transfer List
                        </h2>
                    </div>
                </header>
                <div class="card-body pt-0">
                    <?php echo art_message(); ?>
                    <table class="table table-bordered table-striped mb-0"
                        id="datatable-tabletools">
                        <thead>

                            <tr>
                                <th>Document No.</th>
                                <!-- <th>QR Code</th> -->
                                <!-- <th>Coupon</th> -->
                                <th>Item Code</th>
                                <!-- <th>Item Description</th> -->
                                <!-- <th>eCard_pin</th> -->
                                <th>From ID</th>
                                <th>From Name</th>
                                <th>To ID</th>
                                <th>To Name</th>
                                <th>Amount</th>
                                <th>Quantity</th>
                                <th>Total Amount</th>
                                <th>Expires in(days)</th>
                                <th>Activation Status</th> 
                                <!-- <th>Activated By</th> -->
                                <!-- <th>transfer_from_cust_id</th>
                                <th>transfer_from_phone_no</th>
                                <th>transfer_from_email</th>
                                <th>transfer_to_cust_id</th>
                                <th>transfer_to_phone_no</th>
                                <th>transfer_to_email</th> -->
                                <th>Document Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = 1;
                            while ($row = sqlsrv_fetch_array($card_item, SQLSRV_FETCH_ASSOC)) { 
                                $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"];
                                ?>
                            <tr class="">
                                <td class="align-baseline"><?php echo $row["document_number"]; ?></td>
                                <!-- <td class="align-baseline"><?php echo $row["eCard_qrcode"]; ?></td> -->
                                <!-- <td><img style="border: 1px solid #DDD; padding: 0px;"
                                src="https://dailymart.ab-ig.com/dailymartb/viewQR.php?id=<?php echo $row["document_number"]; ?>" /></td> -->
                                <!-- <td class="align-baseline"><?php echo $row["eCard_coupon"]; ?></td> -->
                                <td class="align-baseline"><?php echo $row['item_code'] ?></td>
                                <!-- <td class="align-baseline"><?php echo $row['item_description'] ?></td> -->
                                <!-- <td class="align-baseline"><?php echo $row["eCard_pin"]; ?></td> -->
                                <td class="align-baseline"><?php echo $row["transfer_from_cust_id"]; ?></td>
                                <td class="align-baseline"><?php echo $row["transfer_from_cust_name"]; ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_to_cust_id'] ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_to_cust_name'] ?></td>
                                <td class="align-baseline"><?php echo $row['amount'] ?></td>
                                <td class="align-baseline"><?php echo $row['quantity'] ?></td>
                                <td class="align-baseline"><?php echo $row['total_amount'] ?></td>
                                <td class="align-baseline"><?php echo $row['expiry_date'] ?></td>
                                <td class="align-baseline"><?php $acstatus = ($row['activation_status'] == 1) ?  'Activated' :  'Not Activated'; echo $acstatus; ?></td> 
                                <!-- <td class="align-baseline"><?php echo $row['activated_by'] ?></td> -->
                                <!-- <td class="align-baseline"><?php echo $row["transfer_from_cust_id"]; ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_from_phone_no'] ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_from_email'] ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_to_cust_id'] ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_to_phone_no'] ?></td>
                                <td class="align-baseline"><?php echo $row['transfer_to_email'] ?></td> -->
                                <td class="align-baseline"><?php echo $date_created; ?></td>

                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- end: page -->
</section>
</div>

</section>


<!-- Vendor -->
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
<script src="vendor/jquery-cookie/jquery-cookie.js"></script>
<script src="master/style-switcher/style.switcher.js"></script>
<script src="vendor/popper/umd/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.js"></script>
<script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="vendor/common/common.js"></script>
<script src="vendor/nanoscroller/nanoscroller.js"></script>
<script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script src="vendor/jquery-placeholder/jquery-placeholder.js"></script>

<!-- Specific Page Vendor -->
<script src="vendor/select2/js/select2.js"></script>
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

<!-- Specific Page Vendor -->
<script src="vendor/pnotify/pnotify.custom.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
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
})
</script>
<script>
(function(i, s, o, g, r, a, m) {
    i['GoogleAnalyticsObject'] = r;
    i[r] = i[r] || function() {
        (i[r].q = i[r].q || []).push(arguments)
    }, i[r].l = 1 * new Date();
    a = s.createElement(o), m = s.getElementsByTagName(o)[0];
    a.async = 1;
    a.src = g;
    m.parentNode.insertBefore(a, m)
})(window, document, 'script', '../../../www.google-analytics.com/analytics.js', 'ga');
ga('create', 'UA-42715764-8', 'auto');
ga('send', 'pageview');
</script>
<!-- Examples -->
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
<script src="js/examples/examples.notifications.js"></script>
</body>

</html>