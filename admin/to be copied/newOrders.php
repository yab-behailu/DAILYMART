<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("New Orders");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

$k = 1;
$user = null;
if (isset($_SESSION["username"])) {
    $user = find_admin_by_admin_username($_SESSION["username"]);
}
$item = find_all_order_by_order_grouping($user['shop_location']);

global $header_collapsed_section;
$header_collapsed_section = "order";
include_once("header.php")

?>

<?php 
$res1 = find_resource_by_name("New Orders");
if(check_privilege($user['role_id'], $res1['id'], 1)) { 
    include_once("check.php");
}
 ?>

<section role="main" class="content-body" style="color: black">
    <header class="page-header">
        <h2>Customer New Orders</h2>
 
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Customer New Orders</span></li>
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
                                    <!---<a href="addItem.php">
                                        <button class="btn btn-primary">Add <i class="fa fa-plus"></i>
                                        </button>
                                    </a> -->
                                </div>
                            </div>
                        </div>

                    </div>

                    <h2 class="card-title">New Orders List</h2>
                </header>
                <div class="card-body">
                    <?php echo art_message();
                    ?>

                    <table class="table table-bordered table-striped table-responsive mb-0" id="datatable-tabletools">
                        <thead>
                        <tr>
                            <th>View</th>
                            <th>Order No</th>
                            <th>Order Date</th>
                            <th>Shop</th>
                            <th>Delivery Date</th>
                            <th>Delivery Time</th>
                            <th>Customer Name</th>
                            <th>Phone Number</th>
                            <th>Payment Method</th>
                            <th>Delivery Type</th>
							<?php if($user != null) { ?>
                                <!-- <th>Actions</th> -->
                            <?php } ?>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
                            $location = find_shop_by_id($row["location"]);
                            ?>
                            <tr class="">
                                <td><a href="orderDetail.php?id=<?php echo urldecode($row["order_id"]);?>&customer_id=<?php echo urldecode($row["customer_id"]);?>&total_price=<?php echo urldecode(number_format($row["total_price"],2));?>&order_type=0"><i class="fa fa-eye" style="color:#333"></i></a></td>
                                <td><?php echo $row["order_id"]; ?></td>
                                <td><?php echo $row["order_date"]->format('Y-m-d'); ?></td>
                                <td><?php echo $location["title_en"]; ?></td>
                                <td><?php echo $row["delivery_date"]; ?></td>
                                <td><?php echo $row["time_range"]; ?></td>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["mobile_no"]; ?></td>
                                <td><?php echo $row["payment_method"]; ?></td>
                                <td><?php echo $row["delivery_method"]; ?></td>
								 <?php if($user != null) { ?>
                                <!-- <td >
                                <a href="deleteOrder.php?order_id=<?php echo urldecode($row["order_id"]); ?>"
                                       onclick="return confirm('Are you sure?');" class="on-default remove-row"><i
                                            class="fa fa-trash-o"></i>
                                </a>
                                </td> -->
                                <?php } ?>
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
    
    $(document).ready(function() {
        $('#datatable-tabletools').dataTable({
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
        });
    })        
</script>
<!-- Examples -->
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
</body>

</html>