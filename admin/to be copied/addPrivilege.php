<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Privileges");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}
?>
<?php

$all_locations = find_all_operating_shops();
$all_roles = find_all_roles();
$all_resources = find_all_resources();

if (isset($_POST["submit"])) {
    if(!isset($_POST["read"]) && !isset($_POST['edit']) && !isset($_POST['delete'])) {
        $_SESSION["art_error"] = "Please give at least 1 permission";
    } else if (isset($_POST["role"]) && isset($_POST["resource"])) {
        $priv_level = 1;
        if (isset($_POST["delete"])) {
            $priv_level = 3;
        } else if (isset($_POST["edit"])) {
            $priv_level = 2;
        }
        $role_id = $_POST['role'];
        $resource_id = $_POST['resource'];
        $query = "INSERT INTO [dbo].[privileges] ([role_id], [resource_id], [priv_level]) VALUES('$role_id','$resource_id', '$priv_level')";

        $result = sqlsrv_query($connection, $query);

        if ($result) {
            // Success
            $_SESSION["art_message"] = "Successfully Saved";

            redirect_to("privileges.php");

        } else {
            // Failure
            $_SESSION["art_error"] = "Saving failed." . $query;
        }
            // $pass = trim($_POST["pass"]);
            // $compass = trim($_POST["compass"]);
            // if ($pass === $compass) {
            //     $name = trim($_POST["name"]);
            //     $check = check_user($name);
            //     if (!$check) {
            //         $fname = trim($_POST["fname"]);
            //         $lname = trim($_POST["lname"]);
            //         $email = trim($_POST["email"]);
            //         $role = trim($_POST["role"]);
            //         $pass = trim($_POST["pass"]);
            //         $shop = trim($_POST["shop"]);

            //         create_user($fname, $lname, $name, $email, $pass, $role, $shop);
            //     } else {
            //         $_SESSION["art_error"] = 'Use Other E-mail.';
            //     }
            // } else {
            //     $_SESSION["art_error"] = 'Password is not match.';
            // }
        
    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}

include_once("header.php");

?>
<section role="main" class="content-body card-margin">
    <header class="page-header bg-dark">
        <h2>Resource</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>Create Privilage</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header row">
                    <a href="privileges.php">
                        <i class="fa fa-arrow-left ml-3"></i>
                    </a>
                    <h2 class="card-title ml-3">
                        Create Privilage
                    </h2>
                </header>
                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-bordered" method="post" action="#" enctype='multipart/form-data'>

                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Resource</label>

                            <div class="col-lg-4">
                                <select name="resource" data-plugin-selectTwo class="form-control populate" required>
                                    <option value="" selected disabled>Select a resource</option>
                                    <?php
                                        $count = 0;
                                        while ($resource = sqlsrv_fetch_array($all_resources, SQLSRV_FETCH_ASSOC)) { 
                                                ?>
                                    <option value="<?php echo $resource['id'] ?>">
                                        <?php echo $resource['name'] ?>
                                    </option>
                                    <?php 
                                            $count= 1;
                                        } 
                                        ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Role</label>

                            <div class="col-lg-4">
                                <select name="role" data-plugin-selectTwo class="form-control populate" required>
                                    <option value="" selected disabled>Select a role</option>
                                    <?php
                                        $count = 0;
                                        while ($role = sqlsrv_fetch_array($all_roles, SQLSRV_FETCH_ASSOC)) { 
                                                ?>
                                    <option value="<?php echo $role['id'] ?>">
                                        <?php echo $role['name'] ?>
                                    </option>
                                    <?php 
                                            $count= 1;
                                        } 
                                        ?>
                                </select>
                            </div>
                        </div>

                        <!-- <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Shop Location</label>

                            <div class="col-lg-4">
                                <select name="shop" data-plugin-selectTwo class="form-control populate" id="select_id">
                                <?php
                                    $count = 0;
                                    while ($single_location = sqlsrv_fetch_array($all_locations, SQLSRV_FETCH_ASSOC)) { 
                                        ?>
                                            <option
                                            value="<?php echo $single_location['location_code'] ?>" >
                                            <?php echo $single_location['title_en'] ?>
                                        </option>
                                     <?php 
                                        $count= 1;
                                            } 
                                    ?>
                                    <option
                                        value="all" selected >
                                        All
                                    </option>
                                </select>
                            </div>
                        </div> -->
                        <div class="form-group row">
                            <!-- <label class="col-lg-2 control-label text-lg-right pt-2"><label style="vertical-align: top;"
                                    for="exampleCheck1">Read</label></label>

                            <div class="col-lg-4">
                                <input type="checkbox" style="vertical-align: bottom;" id="exampleCheck1">
                            </div> -->
                            <div class="col-lg-2 control-label text-lg-right">Privilages</div>
                            <div class="col-lg-1"></div>
                            <div class="col">
                                <div class="form-check">
                                    <input name="read" class="form-check-input" type="checkbox" value="" id="read"
                                        onclick="privClick(1);">
                                    <label class="form-check-label" for="defaultCheck1">
                                        Read
                                    </label>
                                </div>
                                <!-- </div>
                            <div class="col"> -->
                                <div class="form-check">
                                    <input name="edit" class="form-check-input" type="checkbox" value="" id="edit"
                                        onclick="privClick(2);">
                                    <label class="form-check-label" for="defaultCheck1">
                                        Edit
                                    </label>
                                </div>
                                <!-- </div>
                            <div class="col"> -->
                                <div class="form-check">
                                    <input name="delete" class="form-check-input" type="checkbox" value="" id="delete"
                                        onclick="privClick(3);">
                                    <label class="form-check-label" for="defaultCheck2">
                                        Delete
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <input type="submit" name="submit" style="float: right"
                                    class="mb-1 mt-1 mr-1 btn btn-success" value="Give Privilage">
                                <a href="privileges.php">
                                    <button type="button" style="float: right" class="mb-1 mt-1 mr-1 btn btn-info">
                                        Cancel
                                    </button>
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </section>
        </div>
    </div>

    <!-- end: page -->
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
<script src="vendor/jquery-ui/jquery-ui.js"></script>
<script src="vendor/jqueryui-touch-punch/jqueryui-touch-punch.js"></script>
<script src="vendor/select2/js/select2.js"></script>
<script src="vendor/bootstrap-multiselect/bootstrap-multiselect.js"></script>
<script src="vendor/jquery-maskedinput/jquery.maskedinput.js"></script>
<script src="vendor/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
<script src="vendor/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.js"></script>
<script src="vendor/fuelux/js/spinner.js"></script>
<script src="vendor/dropzone/dropzone.js"></script>
<script src="vendor/bootstrap-markdown/js/markdown.js"></script>
<script src="vendor/bootstrap-markdown/js/to-markdown.js"></script>
<script src="vendor/bootstrap-markdown/js/bootstrap-markdown.js"></script>
<script src="vendor/codemirror/lib/codemirror-2.html"></script>
<script src="vendor/codemirror/addon/selection/active-line.html"></script>
<script src="vendor/codemirror/addon/edit/matchbrackets.html"></script>
<script src="vendor/codemirror/mode/javascript/javascript.html"></script>
<script src="vendor/codemirror/mode/xml/xml.html"></script>
<script src="vendor/codemirror/mode/htmlmixed/htmlmixed.html"></script>
<script src="vendor/codemirror/mode/css/css.html"></script>
<script src="vendor/summernote/summernote-bs4.js"></script>
<script src="vendor/bootstrap-maxlength/bootstrap-maxlength.js"></script>
<script src="vendor/ios7-switch/ios7-switch.js"></script>

<script>
function privClick(level) {
    if (level == 3 && $('#delete').is(":checked")) {
        $('#read').prop('checked', true);
        $('#edit').prop('checked', true);
    } else if (level == 2 && $('#edit').is(":checked")) {
        $('#read').prop('checked', true);
    }

    // var val = '';
    // if ($('#defaultCheck' + level).is(":checked")){
    //     val = true;
    // } else {
    //     val = false;
    // }
    // console.log(val);
}
</script>

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>

<!-- Examples -->
<script src="js/examples/examples.advanced.form.js"></script>

</body>

</html>