<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$admin_x = $user['id'];
$shop_to_show = $user['shop_location'];
$r1 = find_resource_by_name("Counted Inventory");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php
$item = find_all_count_report_group();
$k = 1;

global $header_collapsed_section;
$header_collapsed_section = "inv";
include_once("header.php")
?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Pending Counted Inventory</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Pending Counted Inventory Group</span></li>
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

                    <h2 class="card-title">Pending Counted Inventory Groups</h2>
                </header>
                <div class="card-body">
                    <div class="modal fade" id="submitModal" tabindex="-1" role="dialog" aria-labelledby="editModal"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Submit Count Report</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="form-horizontal form-bordered" method="post" action="manageCounts.php">
                                    <div class="modal-body">
                                        <input type="hidden" id="subDateValue" name="subDateValue" value="">
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Location</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="subLocationValue" name="subLocationValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Counted By</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="subCountedByValue" name="subCountedByValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Count Date</label>

                                            <div class="col-lg-4">
                                                <input type="date" id="dateCounted" name="dateCounted" value=""
                                                    class="form-control">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="submit" name="submitCountReport" value="Submit Count Report"
                                        class="btn btn-block btn-success" />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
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
                                                for="textareaDefault">Date</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editDateValue" name="editDateValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <?php if(($user['id'] != 1)) { ?>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Counted By</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editCountedByValue" name="editCountedByValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <?php } else { ?>
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Counted By</label>

                                            <div class="col-lg-4">
                                                <select class="form-control" id="editCountedByValue" name="editCountedByValue"
                                                        style="border-radius:inherit;border: 1px solid #c6cac757;display: ruby;height: 30px;width: 100%;">
                                                        <option value="" disabled selected hidden>
                                                            <?php echo "Choose counted by"; ?></option>
                                                            <?php 
                                                            $account = find_all_inventory_accounts();
                                                            while ($row = sqlsrv_fetch_array($account, SQLSRV_FETCH_ASSOC)) {
                                                                    ?>
                                                                <option value="<?php echo $row["username"]; ?>">
                                                                    <?php 
                                                                    
                                                                        echo $row["username"]; 
                                                                        ?>
                                                                </option>
                                                            <?php
                                                                }
                                                        ?>

                                                </select>

                                            </div>
                                        </div>
                                        <?php }  ?>

                                        
                                        <div class="form-group row">
                                            <label class="col-lg-4 control-label text-lg-right pt-2"
                                                for="textareaDefault">Location</label>

                                            <div class="col-lg-4">
                                                <input type="text" id="editLocationValue" name="editLocationValue" value=""
                                                    class="form-control" readonly>

                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-lg-3 control-label text-lg-right pt-2"
                                                for="textareaDefault">
                                                Shop </label>

                                            <div class="col-lg-6">
                                                <select class="form-control" id="locations" name="location"
                                                    style="border-radius:inherit;border: 1px solid #c6cac757;display: ruby;height: 30px;width: 100%;">
                                                    <option value="" disabled selected hidden>
                                                        <?php echo "Choose Shop"; ?></option>
                                                        <?php 
                                                        $location = find_all_location();
                                                        while ($row = sqlsrv_fetch_array($location, SQLSRV_FETCH_ASSOC)) {
                                                            $shop_ = find_shop_by_id($row["location"]);
                                                            $s_name = $shop_["title_en"];
                                                            if($shop_){
                                                                ?>
                                                            <option value="<?php echo $row["location"]; ?>">
                                                                <?php 
                                                                   
                                                                    echo $s_name; 
                                                                    ?>
                                                            </option>
                                                        <?php
                                                            }
                                                        }
                                                    ?>

                                                </select>
                                            </div>

                                        </div>
                                        <hr>
                                    </div>
                                    <div class="modal-footer">
                                        <input style="width: 130px" type="submit" name="submitnewCountShop" value="update"
                                            class="btn btn-success" />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php echo art_message();
                    ?>

                    <table class="table table-bordered table-responsive table-striped mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th>View</th>
                                <th>Document No.</th>
                                <th>Device ID</th>
                                <th>Date Counted</th>
                                <th>Counted By</th>
                                <th>Shop Location</th>
                                <th>Counted Items</th>
                                <th>Actions</th>
                                <th>Submit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
                            $shop = find_shop_by_id($row["location"])['title_en'];
                            $user = find_inventory_account_by_username($row["counted_by"]);
                            if(($shop_to_show == $row["location"]) || $shop_to_show == "all"){
                            ?>
                            <tr class="">
                                <td><a
                                        href="viewCountReport.php?date=<?php echo urldecode($row["date"]->format('Y-m-d'));?>&counted_by=<?php echo urldecode($row["counted_by"]);?>&location=<?php echo urldecode($row["location"]);?>"><i
                                            class="fa fa-eye" style="color:#333"></i></a></td>
                                <td><?php echo $user["id"] . $row["date"]->format('Ymd') . $row["location"]; ?></td>
                                <td><?php echo ($row['device_id'] != null) ? $row["device_id"] : "-"; ?></td>
                                <td><?php echo $row["date"]->format('Y-m-d'); ?></td>
                                <!-- <td><?php echo ($row["timestamp"] != "" || $row["timestamp"] != NULL) ? $row["timestamp"] : "00:00"; ?></td> -->
                                <td><?php echo ucfirst($row["counted_by"]); ?></td>
                                <td><?php echo $shop; ?></td>
                                <td><?php echo number_format($row["count"]); ?></td>
                                <td class="actions">
                                    <button class="btn btn-sm btn-secondary" data-toggle="modal"
                                        data-target="#editModal"
                                        onclick="saveEditValue('<?php echo $row['date']->format('Y-m-d'); ?>', '<?php echo $row['counted_by']; ?>', '<?php echo $row['location']; ?>' )">
                                        <i class="fa fa-pencil mr-2"></i> Edit
                                    </button>
                                </td>
                                <td class="actions">
                                    <?php // if($admin_x == 1) { ?>
                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                            data-target="#submitModal"
                                            onclick="saveSubmitValue('<?php echo $row['date']->format('Y-m-d'); ?>', '<?php echo $row['counted_by']; ?>', '<?php echo $row['location']; ?>' )">
                                            <i class="fa fa-check-circle mr-2"></i> Submit
                                        </button>
                                    <?php //} ?>
                                </td>
                            </tr>
                            <?php
                            }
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
$(document).ready(function() {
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