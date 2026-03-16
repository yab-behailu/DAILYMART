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

$end_date = new DateTime();

$end_date->modify('-1 month');             // subtract 1 month
$firstDay = $end_date->modify('first day of this month'); // move to first day of that month

$start_date = $firstDay->format('Y-m-d');
$end_date = date("Y-m-d");

$start_date = isset($_GET['start_date']) && !empty($_GET['start_date'])
    ? $_GET['start_date']
    : $start_date;

$end_date = isset($_GET['end_date']) && !empty($_GET['end_date'])
    ? $_GET['end_date']
    : $end_date;

$shop = isset($_GET['shop']) && !empty($_GET['shop'])
    ? $_GET['shop']
    : "All";

$sales = dailymart_sales_by_date($shop, $start_date, $end_date);

$shops = find_all_dailymart_location();

$k = 1;

global $header_collapsed_section;
$header_collapsed_section = "sales";
include_once("header.php")
?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Daily Mart Sales Report</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Daily Mart Sales Report</span></li>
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
                                <div class="mb-3">
                                    <a href="manageFaq.php?type=new">
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h2 class="card-title">Daily Mart Sales Report</h2>
                </header>
                <div class="card-body">
                    <?php echo art_message();
                    ?>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb">
                                <select class="form-control" id="shop" name="shop">
                                    <option value="All" disabled hidden selected>Select Shop</option>
                                    <option value="All"
                                        <?php if ($shop == "All") {
                                            echo 'selected';
                                        } ?>>
                                        All
                                    </option>
                                    <?php while ($row = sqlsrv_fetch_array($shops, SQLSRV_FETCH_ASSOC)) { ?>
                                        <option value="<?php echo $row["location_code"]; ?>"
                                            <?php if ($shop == $row["location_code"]) {
                                                echo 'selected';
                                            }
                                            ?>>
                                            <?php echo $row["location_name"]; ?> </option>
                                    <?php } ?>
                                </Select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="txt_start_date" value="<?php echo $start_date; ?>"
                                   class="form-control calendar"
                                   placeholder="Start Date"/>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="txt_end_date" value="<?php echo $end_date; ?>"
                                   class="form-control calendar" placeholder="End Date"/>
                        </div>
                        <div class="col-sm-3">
                            <div class="mb-3">
                                <button class="btn " onclick="reloadSalesReport()"
                                        style="color: #fff; background-color:#212529; ">Show Report
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered table-responsive table-striped mb-0" id="datatable-tabletools">
                        <thead>
                        <tr>
                            <th>Sales Date</th>
                            <th>Shop Name</th>
                            <th>Product Group</th>
                            <th>Amount Including Vat</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($sales, SQLSRV_FETCH_ASSOC)) {

                            ?>
                            <tr class="">
                                <td><?php echo $row["invoice_date"]->format('Y-m-d'); ?></td>
                                <td><?php echo $row["location_name"]; ?></td>
                                <td><?php echo $row["product_group_description"]; ?></td>
                                <td style = "text-align: right;"><?php echo $row["amount"]; ?></td>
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
    $(document).ready(function () {
        $('#datatable-tabletools').dataTable({
            "pageLength": 50,
            "buttons": [{
                extend: 'excelHtml5',
                text: '&#x2637; Export to Excel',
                className: 'btn btn-dark btn-sm',
                exportOptions: {
                    orthogonal: 'sort',
                    // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
                    columns: [':visible']
                },
                customizeData: function (data) {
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

    function saveEditValue(date, countedby, location) {
        console.log("date=" + date);
        console.log("countedby=" + countedby);
        console.log("location=" + location);
        document.getElementById("editDateValue").value = date;
        document.getElementById("editCountedByValue").value = countedby;
        document.getElementById("editLocationValue").value = location;
    }

    function saveSubmitValue(date, countedby, location) {
        console.log("date=" + date);
        console.log("countedby=" + countedby);
        console.log("location=" + location);
        document.getElementById("subDateValue").value = date;
        document.getElementById("subCountedByValue").value = countedby;
        document.getElementById("subLocationValue").value = location;
    }

    function reloadSalesReport() {

        var start_date = $('#txt_start_date').val();
        var end_date = $('#txt_end_date').val();
        var shop = $('#shop').val();
        if (start_date == "" || end_date == "") {

            $('#createModal2').modal('show');

        } else {
            window.location.href = "salesReport.php?shop=" + shop + "&start_date=" + start_date + "&end_date=" + end_date + "";
        }
    }

</script>
<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>

    (function (i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function () {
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