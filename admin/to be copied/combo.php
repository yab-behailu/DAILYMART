<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Combo");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

$h_id = $_GET['id'];
$combos = find_combo_by_header($h_id);
$k = 1;
$header = find_combo_header_by_id($h_id);
include_once("header.php")
?>

<section role="main" class="content-body" style="color:black">
    <header class="page-header">
        <h2>Items in Combo</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Items in Combo</span></li>
            </ol>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header">
                    <div class="row px-4">
                        <div class="col-sm">
                            <div class="row">
                                <h3>
                                    <a href="combos.php" class="on-default edit-row" style="margin-right: 10px; font-size: 16px;">
                                        <i class="fa fa-arrow-left"></i>
                                    </a>
                                    Items in Combo
                                </h3>
                            </div>
                    </div>
                    <a href="editcombo.php?id=<?php echo $_GET['id']?>">
                        <button class="btn btn-success">
                            <i class="fa fa-pencil"></i>
                            Edit Combo
                        </button>
                    </a>
                    <!-- <h2 class="card-title">Combo Items List</h2> -->
                </header>
                <div class="card-body">
                <div class="row px-4">
                        <div class="col-sm">
                            <div class="row">
                                <h3>
                                    <?php echo strtoupper($header['description']); ?>
                                </h3>
                                <div class="col-sm-2"></div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2">
                                    Item ID:
                                </div>
                                <div class="col-sm-2 detail-items">
                                    <strong><?php echo $header['item_id']; ?></strong>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2">
                                    Price:
                                </div>
                                <div class="col-sm-2 detail-items">
                                    <strong><?php echo $header['price']; ?></strong>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2">
                                    Active:
                                </div>
                                <div class="col-sm-2 detail-items">
                                    <strong><?php if($header['active']) { echo "Yes"; } else { echo "NO"; } ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php echo art_message();
                    ?>

                    <table class="table table-bordered table-striped mb-0 mt-5">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Item Id</th>
                            <th>Item Description</th>
                            <!-- <th>Header id</th>
                            <th>Header</th> -->
                            <th>Quantity</th> 
                            <th>UOM</th> 
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($combos, SQLSRV_FETCH_ASSOC)) {
                            $item = find_item_by_id($row['item_id']);
                            $checked = intval($header['active']);
                            ?>
                            <tr class="">
                                <!-- <td><a href="cartDetails.php?id=<?php echo urldecode($row["customer_id"]);?>&status=1&name=<?php echo urldecode($row["name"]);?>&mobile_no=<?php echo urldecode($row["mobile_no"]);?>"><i class="fa fa-eye" style="color:black"></i></a></td> -->
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $item["item_id"]; ?></td>
                                <td><?php echo $row["item_description"] ?></td>
                                <!-- <td><?php echo $row['header_number'] ?></td>
                                <td><?php echo $header['description'] ?></td> -->
                                <!-- <td><?php echo $row["price"]; ?></td> -->
                                <td><?php echo $row["quantity"]; ?></td>
                                <td><?php echo $item['sales_uom']; ?></td>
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

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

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

<script>
    function check(cb, id){
        active = 1;
        if(cb.checked) {
            console.log("IS CHECKED");
            // $('.'+ id).prop("checked", true);
            active = 1;
        } else {
            console.log("NOT CHECKED");
            // $('.'+ id).prop("checked", false);
            active = 0;
        }
        $.ajax({
            url: "deactivateCombo.php",
            data: {
                id: id,
                active: active
            },
            method: "GET",
            success: function(rt) {
                if(rt) {
                    console.log(rt);
                    console.log("Changed! from " + active);
                    if(cb.checked) {
                        $('.'+ id).prop("checked", true);
                    } else {
                        $('.'+ id).prop("checked", false);
                    }
                    // window.location.reload();
                }
            }
        });
    }
</script>
<!-- Examples -->
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
</body>

</html>