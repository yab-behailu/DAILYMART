<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Cart");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

$k = 1;

$id = $_GET["id"];
$status = $_GET["status"];
$cart = find_all_cart_by_customer_and_status($id, $status);
$row_1 = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC);
$single_cart = find_single_cart_by_id($row_1['id']);
$cart = find_all_cart_by_customer_and_status($id, $status);

global $header_collapsed_section;
$header_collapsed_section = "order";
include_once("header.php");
?>

<section role="main" class="content-body" style="color:black">
    <header class="page-header">
    <?php if($status == 1) { ?>
        <h2>Cart</h2>
    <?php } else if($status == 0) { ?>
        <h2>Short Orders</h2>
    <?php } ?>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="order.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <?php if($status == 1) { ?>
                    <li><span>Cart Items</span></li>
                <?php } else if($status == 0) { ?>
                    <li><span>Short Order Details</span></li>
                <?php } ?>
            </ol>
        </div>
        <style>
            .alnright { text-align: right; }
            .space {margin-top: 20px;}
            tr.noBorder td {
                border: 0;
                    }
                    .detail-items{
                margin-left: -50px;
            }
        </style>
        
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
        <div class="container">
            <div class="row justify-content-center">
            <div class="col-sm-12">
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
                <div class="row">
                        <div class="col-sm-11">
                            <h2 class="card-title"> 
                                <div>
                                <a href="cart.php" class="on-default edit-row">
                                <a <?php if($status == 1) { ?> href="cart.php" <?php } else if($status == 0) {  ?> href="shorterOrders.php" <?php } ?> class="on-default edit-row" style="margin-right: 10px;">
                                    <i class="fa fa-arrow-left"></i>
                                </a> 
                                <?php if($status == 1) { ?>
                                    Cart Details
                                <?php } else if($status == 0) { ?>
                                    Short Order Details
                                <?php } ?>
                                </div>
                            </h2>
                        </div> 
                       
                </header>
                <div class="card-body">
                <div id="printMe">
                <div class="container">
                <?php while ($row_2 = sqlsrv_fetch_array($single_cart, SQLSRV_FETCH_ASSOC)) {   ?>
                <div class="row">
                    <div class="col-lg bg-light" style="margin-right: -300px">
                        <div class="row" >
                            <div class="col-sm">
                                <div class="row">
                                    <h3>Daily Mini Mart PLC</h3>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        Address: 
                                    </div>
                                    <div class="col-sm-4 detail-items">
                                        Addis Ababa, Yeka Sub City, Woreda 13
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        Phone No:
                                    </div>
                                    <div class="col-sm-4 detail-items">
                                        +251978155119
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="row">
                                    <h3>Customer</h3>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        Name:
                                    </div>
                                    <div class="col-sm-5" style="margin-left: -25px">
                                        <?php echo $row_2['name']?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3">
                                        Phone No:
                                    </div>
                                    <div class="col-sm-5" style="margin-left: -25px">
                                        <?php echo $row_1['mobile_no']?>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    
                    <div class="col-lg">
                        <h3>Products' detail</h3>
                        <div class="row">
                            <div class="col-sm-5">
                                Status:
                            </div>
                            <div class="col-sm-5" style="margin-left: -40px">
                                <?php if($row_2['status'] == 0) {echo 'Short order';} else echo 'Available'?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-5">
                                DATE
                            </div>
                            <div class="col-sm-5" style="margin-left: -40px">
                                <?php $string=$row_2["date_time"]->format('Y-m-d'); echo $string; ?>
                            </div>
                        </div>               
                    </div>
                    </div>
                </div>
            </div>
                <?php } ?>

                <table class="table table-bordered table-striped mb-0 space" id="datatable" style="empty-cells: hide;">
                    <thead>
                    <tr>
                        <th>Item Description</th>
                        <th>Quantity</th>
                        <th>Date</th>
                        <th class='alnright'>Total Price</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $k = 1;
                    $total = 0;
                    while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
                        $total += $row['total_price'];
                        ?>
                        <tr class="">
                                <td><?php echo $row["item_description"]; ?></td>
                                <td><?php echo $row["qty"] . ' ' . $row["uom"]; ?></td>
                                <td><?php echo $row["date_time"]->format('Y-m-d H:i:s') ?></td>
                                <td class='alnright'><?php echo number_format($row["total_price"],2)."<br>"; ?></td>
                        </tr>
                    <?php
                    } ?>
                    
                    <tr class="noBorder">
                        <td style="visibility: hidden;"></td>
                        <td style="visibility: hidden;"></td>
                        <td style="border: 0px !important;" class='alnright'> <strong> TOTAL </strong> </td>
                        <td class='alnright'> <strong> <?php echo $total."<br>";?> </strong> </td>
                    </tr>
                    </tbody>
                </table>
    </div>

                </div>
            </section>
            </div>
            </div>
            </div>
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

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<script src="js/printThis.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>          (function (i, s, o, g, r, a, m) {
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
    ga('send', 'pageview');        </script>
<!-- Examples -->
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
<script language="javascript">
    var gAutoPrint = true;

    function processPrint(){

    if (document.getElementById != null){
    var html = '<HTML>\n<HEAD>\n';
    if (document.getElementsByTagName != null){
    var headTags = document.getElementsByTagName("head");
    if (headTags.length > 0) html += headTags[0].innerHTML;
    }

    html += '\n</HE' + 'AD>\n<BODY>\n';
    var printReadyElem = document.getElementById("printMe");

    if (printReadyElem != null) html += printReadyElem.innerHTML;
    else{
    alert("Error, no contents.");
    return;
    }

    html += '\n</BO' + 'DY>\n</HT' + 'ML>';
    var printWin = window.open("","processPrint");
    printWin.document.open();
    printWin.document.write(html);
    printWin.document.close();

    if (gAutoPrint) printWin.print();
    } else alert("Browser not supported.");

    }
</script>
</body>

</html>	