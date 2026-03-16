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

$combos_h = find_all_combo_header();
$k = 1;

global $header_collapsed_section;
$header_collapsed_section = "product";
include_once("header.php")
?>

<section role="main" class="content-body" style="color:black">
    <header class="page-header">
        <h2>Combo List</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Combo List</span></li>
            </ol>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header">
                    <div class="card-actions"> 

                    <a href="addcombo.php">
                        <button class="btn btn-success">
                            <i class="fa fa-plus"></i>
                            Add Combo
                        </button>
                    </a>

                    </div>
                    <h2 class="card-title">Combo List</h2>
                </header>
                <div class="card-body">
                    <?php echo art_message();
                    ?>

                    <table class="table table-bordered table-striped table-responsive mb-0" id="datatable-tabletools">
                        <thead>
                        <tr>
                            <th>View Detail</th>
                            <th>Id</th>
                            <th>Item Id</th>
                            <th>Description</th>
                            <th>Price</th>
							<th>Active</th>  
                            <th>Actions</th>  
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($combos_h, SQLSRV_FETCH_ASSOC)) {
                            // $combos = find_combo_header_by_id($row['header_number']);
                            $checked = intval($row['active']);
                            ?>
                            <tr class="">
                                <td><a href="combo.php?id=<?php echo urldecode($row["id"]);?>"><i class="fa fa-eye" style="color:black"></i></a></td>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $row["item_id"]; ?></td>
                                <td><?php echo $row['description'] ?></td>
                                <td><?php echo $row["price"]; ?></td>
                                <td>
                                    <input class="<?php echo $row['id'] ?>" type="checkbox" onclick="check(this, <?php echo $row['id']; ?>)" <?php if($checked) { ?> checked <?php } ?>>
                                </td>
                                <td>
                                    <a href="editcombo.php?id=<?php echo urldecode($row["id"]);?>"><i class="fa fa-pencil text-success"></i></a>
                                    <a onclick="return confirm('Are you sure?');" href="deleteCombo.php?id=<?php echo urldecode($row["id"]);?>"><i class="fa fa-trash ml-1" style="color: red"></i></a>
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