<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Users");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php

$usery = find_all_inventory_accounts();


if(isset($_POST["submitacc"])) {
    if (isset($_POST["username"]) && isset($_POST["pinnumber"])) {
        $username = $_POST["username"];
        $pin = $_POST["pinnumber"];
        
        $query = "INSERT INTO [DailyMart].[dbo].[inventory_count_account] ([username], [pin]) VALUES ('{$username}', '{$pin}')";
        $result = sqlsrv_query($connection, $query);
        if($result){
            $_SESSION["art_message"] = "Successfully Added Account!";
            redirect_to('inventoryAccounts.php');
        } else {
             $_SESSION["art_error"] = "Error adding account <br>" . $query;
        }
        // create_resource($name); //TODO: replace with create category(create function first) 
    } else {
         $_SESSION["art_error"] = "Please Fill All Fields " . $_POST["username"] . " " . $_POST["pinnumber"];
    }
}



global $header_collapsed_section;
$header_collapsed_section = "inv";
include_once("header.php");
?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>All Inventory Count Users List</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Inventory Count Users</span></li>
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
								<button class="btn btn-success" data-toggle="modal"
                                        data-target="#createModalcat">Add
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h2 class="card-title">Inventory Count Users List</h2>

                </header>
                <!-- id,code,descr,qty -->
                <div class="card-body">
                    <div class="modal fade" id="createModalcat" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Create New Account</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="form-horizontal form-bordered" method="post" action="#">
                                    <div class="modal-body">
                                        <div class="form-group row mb-2">
                                            <label class="col-lg-3 control-label text-lg-right pt-2"
                                                for="textareaDefault">
                                                username </label>

                                            <div class="col-lg-6">
                                                <input name="username" type="text" class="form-control" required
                                                    data-plugin-maxlength maxlength="50" />
                                            </div>
                                            <!-- <div class="col-lg-4">
                                                </div> -->

                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-lg-3 control-label text-lg-right pt-2"
                                                for="textareaDefault">
                                                GENERATED PIN </label>

                                            <div class="col-lg-6">
                                                <input name="pinnumber" type="text" class="form-control"  value="<?php echo rand(1000, 9999); ?>"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input style="width: 130px" type="submit" name="submitacc" value="create"
                                            class="btn btn-success" />
                                        <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php echo art_message();?> 
                    <table class="table table-bordered table-responsive table-striped mb-0" id="datatable-tabletools">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>User Name</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        while ($row = sqlsrv_fetch_array($usery, SQLSRV_FETCH_ASSOC)) {
                            ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $row["username"]; ?></td>
                                <!-- <td class="actions">
                                    <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                    <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                    <a href="editUser.php?id=<?php echo urldecode($row["id"]); ?>" 
										class="on-default edit-row" style="color: #111">
										<i class="fa fa-pencil"></i>
									</a>
                                   <a href="deleteUser.php?id=<?php echo urldecode($row["id"]); ?>"
                                       onclick="return confirm('Are you sure?');" class="on-default remove-row" style="color: red"><i
                                            class="fa fa-trash-o"></i>
									</a>
                                </td> -->
                            </tr>
                        <?php } ?>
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
<script src="js/examples/examples.notifications.js"></script>
</body>

</html>