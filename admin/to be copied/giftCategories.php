<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in()
?>
<?php

$cat = find_all_card_category();

global $header_collapsed_section;
$header_collapsed_section = "gift";
include_once("header.php");
?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Gift Categories</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Gift Cards</span></li>
                <li><span>Gift Categories</span></li>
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
                                    <!-- <a href="addResource.php"> -->
                                    <button class="btn btn-success" data-toggle="modal"
                                        data-target="#createModalcat">Add
                                        <i class="fa fa-plus"></i>
                                    </button>
                                    <!-- </a> -->
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <a href="ecards.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="ml-2 card-title">
                            Gift Categories List
                        </h2>
                    </div>
                </header>
                <!-- Modal -->

                <div class="card-body">
                    <div class="modal fade" id="createModalcat" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Create New Category</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="form-horizontal form-bordered" method="post" action="addcards.php"
                                    enctype='multipart/form-data'>
                                    <div class="modal-body">
                                        <div class="form-group row mb-2">
                                            <label class="col-lg-3 control-label text-lg-right pt-2"
                                                for="textareaDefault">
                                                Description </label>

                                            <div class="col-lg-6">
                                                <input name="descriptioncat" type="text" class="form-control"
                                                    data-plugin-maxlength maxlength="50" />
                                            </div>
                                            <!-- <div class="col-lg-4">
                                                </div> -->

                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-lg-3 control-label text-lg-right pt-2"
                                                for="textareaDefault">
                                                Description 2 </label>

                                            <div class="col-lg-6">
                                                <input name="description2cat" type="text" class="form-control"
                                                    data-plugin-maxlength maxlength="50" />
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row">
                                            <label class="col-lg-3 control-label text-lg-right pt-2">Image</label>
                                            <div class="col-lg-6">
                                                <input type="file" class="form-control-file pt-2" id="FeatureImage" name="banner"
                                                    <?php if(isset($_GET['type'])){ ?> style="display: none" <?php }?>
                                                    onchange="readURL(this);">
                                            </div>
                                        </div>


                                    </div>
                                    <div class="modal-footer">
                                        <input style="width: 130px" type="submit" name="submitcat" value="create"
                                            class="btn btn-success" />
                                        <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php echo art_message();?>
                    <table class="table table-bordered table-striped table-responsive mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Image</th>
                                <th>Description </th>
                                <th>Description 2</th>
                                <th>Created At</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                        if($cat){

                            while ($row = sqlsrv_fetch_array($cat, SQLSRV_FETCH_ASSOC)) {
                                $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"]; 
                                $created_by = find_admin_by_admin_id($row['created_by']);
                                ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td class="align-baseline"><a href="<?php echo $row['image']; ?>" target="_blank"><img height="70" src="<?php echo $row['image']; ?>" alt="" style="mix-blend-mode: multiply !important;"></a></td>
                                <td><?php echo $row["description"]; ?></td>
                                <td><?php echo $row["description_2"]; ?></td>
                                <td><?php echo $date_created; ?></td>
                                <td><?php echo $created_by['user_name']; ?></td>
                                <td>
                                    <a href="editgiftcategory.php?id=<?php echo urldecode($row["id"]);?>"><i
                                            class="fa fa-pencil text-success"></i></a>
                                    <a onclick="return confirm('Are you sure?');"
                                        href="addcards.php?deleteCategory=1&id=<?php echo urldecode($row["id"]);?>"><i
                                            class="fa fa-trash ml-1" style="color: red"></i></a>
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