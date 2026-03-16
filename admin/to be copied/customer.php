<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Customer");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php

$customer = find_all_customers_desc();

include_once("header.php")
?>

<section role="main" class="content-body" style="color: black;">
    <header class="page-header">
        <h2>All Customers List</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Customers</span></li>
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
                                    <!-- <a href="addUser.php">
                                    <button class="btn btn-primary">Add <i class="fa fa-plus"></i>
                                    </button>
								</a> -->
                                </div>
                            </div>
                        </div>

                    </div>

                    <h2 class="card-title">All Customers List</h2>

                </header>
                <div class="card-body">
                    <?php echo art_message();?>
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <table class="table table-borderless table-sm table-responsive mb-0"
                                id="datatable-tabletools" style="white-space: nowrap !important;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Customer Id</th>
                                        <th>Name</th>
                                        <!-- <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Last Name</th> -->
                                        <th>Mobile Number</th>
                                        <!-- <th>User Name</th> -->
                                        <th>E-Mail</th>
                                        <th>Date Registered</th>
                                        <th>Status</th>
                                        <th>Bill to name</th>
                                        <th>Tin Number</th>
                                        <th>Gender</th>
                                        <th>Date of Birth</th>
                                        <!-- <th>Role Level</th> -->
                                        <th>Country</th>
                                        <th>City</th>
                                        <!-- <th>Actions</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        while ($row = sqlsrv_fetch_array($customer, SQLSRV_FETCH_ASSOC)) {
                            // $role = find_role_by_id($row["role_id"]);
                            $status = ($row["status"] == 0) ? "Unverified" : "Verified";
                            if($row['created_at'] != null){
                                $date_reg = $row["year"] . "-" . $row["month"] . "-" . $row["day"] . " " . $row["hour"] . ':' . $row["minute"]; 
                            } else {
                                $date_reg =  'Not Available'; 
                                // $date_reg =  'Before 25/02/2021'; 
                            }
                            ?>
                                    <tr>
                                        <td><?php echo $row["id"]; ?></td>
                                        <td><?php echo trim($row["first_name"]) . " " . trim($row["middle_name"]) . " " . trim($row["last_name"]); ?>
                                        </td>
                                        <!-- <td><?php echo $row["first_name"]; ?></td>
                                <td><?php echo $row["middle_name"]; ?></td>
                                <td><?php echo $row["last_name"]; ?></td> -->
                                        <td><?php echo $row["mobile_number"]; ?></td>
                                        <!-- <td><?php echo $row["user_name"]; ?></td> -->
                                        <td><?php echo $row["email"]; ?></td>
                                        <td><?php echo $date_reg; ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $row["bill_to_name"]; ?></td>
                                        <td><?php echo $row["tin_number"]; ?></td>
                                        <td><?php echo $row["gender"]; ?></td>
                                        <td><?php echo $row["date_of_birth"]; ?></td>
                                        <!-- <td><?php echo $row["role_level"]; ?></td> -->
                                        <td><?php echo $row["country"]; ?></td>
                                        <td><?php echo $row["city"]; ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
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
            "buttons": [
                {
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