<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$admin_x = $user['id'];
$r1 = find_resource_by_name("Counted Inventory");
if (!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php

$date = $_GET['date'];
// $counted_by = $_GET['counted_by'];
$location = $_GET['location'];

$item = find_all_count_report_filter_submitted($date, $date, $location);
$item_ = find_all_count_report_filter_submitted($date, $date, $location);

$k = 1;

global $header_collapsed_section;
$header_collapsed_section = "inv";
include_once("header.php")
?>

<link rel="stylesheet" href="assets/DataTables/datatables.min.css" /> -->
<link rel="stylesheet" href="assets/datatables-buttons/css/buttons.bootstrap4.min.css" />
<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css"/> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css"/> -->
<!-- <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css" /> -->
<section role="main" class="content-body pt-0 mr-0">
    <header class="page-header">
        <h2>Counted Inventory</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Counted Inventory</span></li>
            </ol>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header">
                    <div class="card-actions">

                        <div class="row">
                            <div class="col-sm-6">
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-10">
                            <h2 class="card-title">
                                <div>
                                    <a href="submittedCountReport.php" class="on-default edit-row" style="margin-right: 10px;">
                                        <i class="fa fa-arrow-left"></i>
                                    </a>
                                    Inventory Count Detail
                                </div>
                            </h2>
                        </div>
                        <div class="col-sm-2 justify-content-center">
                            <a target='_blank' href="countPdf.php?start_date=<?php echo urlencode($_GET["date"]); ?>&end_date=<?php echo urlencode($_GET["date"]); ?>&location=<?php echo urlencode($_GET["location"]); ?>">
                                <button class="btn btn-sm btn-success">
                                    <i class="fa fa-print"></i>
                                    Print Report
                                </button>
                            </a>
                            <!-- <a href="javascript:void(processPrint());"><button><i class="fa fa-print"></i></button></a> -->
                            <!-- javascript:void(processPrint()); -->
                        </div>
                    </div>

                    <!-- <a href="countReport.php" class="on-default edit-row" style="margin-right: 10px; font-size: 16px;">
                        <i class="fa fa-arrow-left"></i>
                    </a> -->
                    <!-- Inventory Count Detail -->
                    <!-- <h2 class="card-title">All Counted Inventory List</h2> -->

                </header>
                <div class="card-body  ">
                    <?php echo art_message();
                    // $user = find_inventory_account_by_username($_GET["counted_by"]);
                    ?>
                    <div class="col-sm">
                        <div class="row">
                            <h3>
                                <?php echo strtoupper(find_shop_by_id($_GET["location"])['title_en']); ?>
                            </h3>
                            <div class="col-sm-2"></div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2">
                                Document No:
                            </div>
                            <div class="col-sm-2 detail-items">
                                <strong><?php echo date_create_from_format('Y-m-d', $_GET["date"])->format('Ymd') . $_GET["location"]; ?></strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2">
                                Counted on Date:
                            </div>
                            <div class="col-sm-2 detail-items">
                                <strong><?php echo $_GET['date']; ?></strong>
                            </div>
                        </div>
                        <!-- <div class="row">
                            <div class="col-sm-2">
                                Counted by:
                            </div>
                            <div class="col-sm-2 detail-items">
                                <strong><?php //echo ucfirst($_GET['counted_by']); 
                                        ?></strong>
                            </div>
                        </div> -->
                    </div>
                    <!-- <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb">
                                <select class="form-control" id="slc_sms_status" name="category" >
                                    <option value="all" disabled hidden selected>Shop Location</option>
									 
                                    <option value="sent" >Sent</option>
                                    
                                </Select>
                            </div>
                        </div>
						<div class="col-md-3">
						<input type="text" id = "txt_start_date" class="form-control calendar"  placeholder="Start Date" />
						</div>
						<div class="col-md-3">
						<input type="text" id = "txt_end_date" class="form-control calendar"  placeholder="End Date"/>
						</div>
						<div class="col-sm-3">
                            <div class="mb-3">
                                    <button class="btn btn-info" onclick="reloadSms()">Refresh List  <i class="fa fa-refresh"></i>
                                    </button>
                            </div>
                        </div>
                    </div> -->

                    <!-- <table class="table table-bordered table-striped mb-0" id="datatable-tabletools"> -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0" id="datatable">
                            <thead>
                                <tr>
                                    <!-- <th>Id</th> -->
                                    <th>Item Id</th>
                                    <!-- <th>Date</th>
                                <th>Counted By</th>
                                <th>Shop Location</th> -->
                                    <th>Barcode</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Nav Quantity</th>
                                    <th>Difference</th>
                                    <th>Value</th>
                                    <!-- <th>!</th> -->

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 1;
                                $one_row = sqlsrv_fetch_array($item_, SQLSRV_FETCH_ASSOC);
                                $items = prepare_submitted_count_report($item, date_format($one_row['date_of_count'], 'Y-m-d'));
                                foreach ($items as $id => $row) {
                                    $item_no = $row["item_id"];
                                    $location = $_GET["location"];
                                    $location_sub = substr($location, -2);
                                    $nav_result = find_nav_quantity_where_item($item_no, $location_sub, date_format($one_row['date_of_count'], 'Y-m-d'));
                                    $diff = floatval($row["qty"]) - floatval($nav_result["quantity"]);
                                    $val = floatval(find_item_last_direct_cost($item_no)['last_direct_cost']) * floatval($diff);
                                ?>

                                    <tr class="">
                                        <!-- <td><?php echo $k++; ?></td> -->
                                        <!-- <td><?php echo $row["id"]; ?></td> -->
                                        <td><?php echo $row["item_id"]; ?></td>
                                        <td><?php echo strval($row["item_code1"]); ?></td>
                                        <td><?php echo $row["title_en"]; ?></td>
                                        <td><?php echo $row["qty"]; ?></td>
                                        <td><?php echo number_format(floatval($nav_result["quantity"]), 2); ?></td>
                                        <td><?php echo number_format($diff, 2); ?></td>
                                        <td><?php echo number_format($val, 2); ?></td>
                                        <!-- <td><?php echo floatval($row["qty"]); ?></td> -->
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </section>
        </div>
    </div>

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

<!-- <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script> -->
<!-- <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.colVis.min.js"></script> -->
<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.js"></script> -->
<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script> -->
<script src="assets/DataTables/datatables.js"></script>
<script src="assets/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="assets/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets/datatables-buttons/js/dataTables.buttons.min.js"></script>
<!-- <script type="text/javascript"
    src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.js"> -->
<!-- </script> -->

<script>
    function saveEditValue(id, item_id, bar_code, qty) {
        console.log("id=" + id);
        document.getElementById("editIdValue").value = id;
        console.log("item_id=" + item_id);
        document.getElementById("editItemIdValue").value = item_id;
        console.log("bar_code=" + bar_code);
        document.getElementById("editBarCodeValue").value = bar_code;
        console.log("qty=" + qty);
        document.getElementById("editQtyValue").value = qty;
    }

    $(document).ready(function() {
        // "order": [[ 0, 'asc' ], [ 1, 'asc' ]],
        // "ordering": true,
        $('#datatable-tabletools').dataTable({
            //     buttons: [
            //     'copy', 'excel', 'pdf'
            // ],
            // "pageLength": 50,
            "buttons": [{
                    extend: 'excelHtml5',
                    text: '&#x2637; Export to Excel',
                    className: 'btn btn-dark btn-sm',
                    exportOptions: {
                        orthogonal: 'sort',
                        // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
                        columns: [':visible']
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
            // buttons: [
            //     'colvis',
            //     'excel',
            //     'print'
            // ],
        });

        $('#datatable').DataTable({
            dom: 'Bfrtip',
            paging: true,
            scrollX: false,
            "responsive": false,
            "lengthChange": true,
            "autoWidth": true,
            buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
            pageLength: 15,
        }).buttons().container().appendTo('#datatable_1_wrapper .col-md-6:eq(0)');
        $('.datatable').DataTable({
            dom: 'QBfrtip',
            paging: true,
            scrollX: false,
            "responsive": false,
            "lengthChange": true,
            "autoWidth": true,
            buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
            pageLength: 15,
        }).buttons().container().appendTo('.datatable_wrapper .col-md-6:eq(0)');
        // table.buttons().container()
        // .appendTo( $('.card-body', table.table().container() ) );
    })
</script>
<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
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
</body>

</html>