<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
confirm_admin_logged_in();

$k = 1;

$id = $_GET["id"];
$prod = find_product_group_by_pro_id($id);
$brands = find_brand_by_product_id($id);

include_once("header.php");
?>

<section role="main" class="content-body" style="color:black">
    <header class="page-header">
        <h2>Featured Category </h2>
        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="order.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Featured Category</span></li>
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
                                    <a href="addFeaturedCategories.php?id=<?php echo $id?>&type=edit">
                                        <button class="btn btn-warning">
                                            <i class="fa fa-pencil"></i>
                                            Edit
                                        </button>
                                    </a>

                                </div>
                                <div class="row">
                                    <div class="col-sm-11">
                                        <h2 class="card-title">
                                            <div>
                                                <a href="cart.php" class="on-default edit-row">
                                                    <a href="featuredCategories.php" class="on-default edit-row"
                                                        style="margin-right: 10px;">
                                                        <i class="fa fa-arrow-left"></i>
                                                    </a>
                                                    Featured Category -
                                                    <strong><?php echo $prod['title_en']; ?></strong>
                                            </div>
                                        </h2>
                                    </div>

                            </header>
                            <div class="card-body">
                                <div id="printMe">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg bg-light" style="margin-right: -300px">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <div class="row">
                                                            <h3>Featured Category Details</h3>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                Name:
                                                            </div>
                                                            <div class="col-sm-5" style="margin-left: -25px">
                                                                <strong><?php echo $prod['title_en']?></strong>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm-3">
                                                                Product id:
                                                            </div>
                                                            <div class="col-sm-5" style="margin-left: -25px">
                                                                <?php echo $prod['product_Id']?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <table class="table table-bordered table-striped mb-0 space" id="datatable"
                                    style="empty-cells: hide;">
                                    <thead>
                                        <tr>
                                            <th>Brand Id</th>
                                            <th>Brand Name</th>
                                            <th>Featured</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $k = 1;
                                            $total = 0;
                                            while ($row = sqlsrv_fetch_array($brands, SQLSRV_FETCH_ASSOC)) {
                                                ?>
                                        <tr class="">
                                            <td><?php echo $row["brand_id"]; ?></td>
                                            <td><?php echo $row["title_en"]; ?></td>
                                            <td><?php if($row["featured"] == 1) { ?><i
                                                    class="fa fa-check text-success big-check"></i><?php }?></td>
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
<script language="javascript">
var gAutoPrint = true;

function processPrint() {

    if (document.getElementById != null) {
        var html = '<HTML>\n<HEAD>\n';
        if (document.getElementsByTagName != null) {
            var headTags = document.getElementsByTagName("head");
            if (headTags.length > 0) html += headTags[0].innerHTML;
        }

        html += '\n</HE' + 'AD>\n<BODY>\n';
        var printReadyElem = document.getElementById("printMe");

        if (printReadyElem != null) html += printReadyElem.innerHTML;
        else {
            alert("Error, no contents.");
            return;
        }

        html += '\n</BO' + 'DY>\n</HT' + 'ML>';
        var printWin = window.open("", "processPrint");
        printWin.document.open();
        printWin.document.write(html);
        printWin.document.close();

        if (gAutoPrint) printWin.print();
    } else alert("Browser not supported.");

}
</script>
</body>

</html>