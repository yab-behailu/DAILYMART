<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$admin_x = $user['id'];
$r1 = find_resource_by_name("Counted Inventory");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php

$date = $_GET['date'];
$counted_by = $_GET['counted_by'];
$location = $_GET['location'];

$item = find_all_count_report_filter($date, $date, $counted_by, $location);

$k = 1;

global $header_collapsed_section;
$header_collapsed_section = "inv";
include_once("header.php")
?>
<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css"/> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css"/> -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.css"/>
<section role="main" class="content-body">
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

                    <!-- <a href="countReport.php" class="on-default edit-row" style="margin-right: 10px; font-size: 16px;">
                        <i class="fa fa-arrow-left"></i>
                    </a> -->
                    Inventory Count Detail
                    <!-- <h2 class="card-title">All Counted Inventory List</h2> -->
                </header>
                <div class="card-body">
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModal"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Count Report</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="form-horizontal form-bordered" method="post" action="manageCounts.php">
                                    <div class="modal-body">

                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">ID</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editIdValue" name="editIdValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Item ID</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editItemIdValue" name="editItemIdValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Bar Code</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editBarCodeValue" name="editBarCodeValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Quantity</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editQtyValue" name="editQtyValue" value=""
                                                    class="form-control">

                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                                    <div class="modal-footer">
                                        <input style="width: 130px" type="submit" name="submitEditCountReport" value="update"
                                            class="btn btn-success" />
                                        <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php echo art_message();
                    $user = find_inventory_account_by_username($_GET["counted_by"]);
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
                                <strong><?php echo $user["id"] . date_create_from_format('Y-m-d', $_GET["date"])->format('Ymd') . $_GET["location"]; ?></strong>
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
                        <div class="row">
                            <div class="col-sm-2">
                                Counted by:
                            </div>
                            <div class="col-sm-2 detail-items">
                                <strong><?php echo ucfirst($_GET['counted_by']); ?></strong>
                            </div>
                        </div>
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

                    <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Item Id</th>
                                <!-- <th>Date</th>
                            <th>Counted By</th>
                            <th>Shop Location</th> -->
                                <th>Barcode</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Time Counted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
                            $timestamp = $row['timestamp'];
                            if($row['timestamp'] != null){
                                date_default_timezone_set('utc');
                                $date =  new DateTime('@' .  substr($timestamp, 0, -3));
                                $date->setTimezone(new DateTimeZone('Africa/Addis_Ababa'));   
                            }
                            $current_item = find_item_by_item_id($row["item_id"]);
                                $shop = find_shop_by_id($row["location"])['title_en'];
                            ?>
                            <tr class="">
                                <!-- <td><?php echo $k++; ?></td> -->
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $row["item_id"]; ?></td>
                                <!-- <td><?php echo $row["date"]->format('Y-m-d');; ?></td>
                                <td><?php echo ucfirst($row["counted_by"]); ?></td>
                                <td><?php echo $shop; ?></td> -->
                                <td><?php echo $current_item["item_code1"]; ?></td>
                                <td><?php echo $current_item["title_en"]; ?></td>
                                <td><?php echo $row["qty"]; ?></td>
                                <td><?php echo ($row['timestamp'] != null) ? $date->format('h:i:s A') : "-"; ?></td>
                                <td class="actions font-weight-bold">
                                    <!-- <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                    <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                    <a href="manageFaq.php?type=edit&&id=<?php echo urldecode($row["id"]); ?>"
                                       class="on-default edit-row"><i class="fa fa-pencil"></i></a> -->
                                       <a class="btn btn-sm btn-secondary" data-toggle="modal"
                                            data-target="#editModal"
                                            onclick="saveEditValue('<?php echo $row['id']; ?>', '<?php echo $row['item_id']; ?>', '<?php echo $current_item['item_code1']; ?>', '<?php echo $row['qty']; ?>' )">
                                            <i class="fa fa-pencil mr-2"></i> Edit
                                        </a>
                                    <a class="btn btn-sm btn-secondary text-danger" href="deleteCount.php?id=<?php echo $row["id"];?>"
                                        onclick="return confirm('Are you sure?');" class="on-default remove-row"><i
                                            class="fa fa-trash text-danger"></i> Delete</a>
                                </td>
                            </tr>
                            <?php
                        } ?>
                        </tbody>
                    </table>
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
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.25/b-1.7.1/b-colvis-1.7.1/b-html5-1.7.1/b-print-1.7.1/datatables.min.js"></script>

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
        "buttons": [
            {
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