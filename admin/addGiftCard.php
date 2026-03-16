<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php

$product = find_all_product_group();

if(isset($_GET['id'])){
    $pr_id = $_GET['id']; 
    $sub = find_brand_by_product_id($pr_id);
}

if (isset($_POST["submitcat"])) {

    if (isset($_POST["descriptioncat"]) && isset($_POST["description2cat"])) {
        $decr1 = $_POST["descriptioncat"];
        $decr2 = $_POST["description2cat"];
        $created_by = $_SESSION['admin_id'];
        $created_at = gmdate('Y-m-d h:i:s'); 
        $query = "INSERT INTO [DailyMart].[dbo].[card_category] ([description], [description_2], [created_by], [created_at]) VALUES ('{$decr1}', '{$decr2}', $created_by, '{$created_at}')";
        $result = sqlsrv_query($connection, $query);
        if($result){
            $_SESSION['art_message'] = "Successfully Added Category!";
            redirect_to('addgiftcard.php');
        } else {
            $_SESSION["art_error"] = "Error adding category <br>" . $query;
        }
        // create_resource($name); //TODO: replace with create category(create function first) 
    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}

if (isset($_POST["submittyp"])) {

    if (isset($_POST["descriptiontyp"]) && isset($_POST["description2typ"])) {
        $decr1 = $_POST["descriptiontyp"];
        $decr2 = $_POST["description2typ"];
        $created_by = $_SESSION['admin_id'];
        $created_at = gmdate('Y-m-d h:i:s'); 
        $query = "INSERT INTO [DailyMart].[dbo].[card_subcategory] ([description], [description_2], [created_by], [created_at]) VALUES ('{$decr1}', '{$decr2}', $created_by, '{$created_at}')";
        $result = sqlsrv_query($connection, $query);
        if($result){
            $_SESSION['art_message'] = "Successfully Added Category!";
            redirect_to('addgiftcard.php');
        } else {
            $_SESSION["art_error"] = "Error adding category <br>" . $query;
        }
        // create_resource($name); //TODO: replace with create category(create function first) 
    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}

include_once("header.php");

?>
<style>
.elevate {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}

.title-container {
    /* border-bottom: 1px solid gray !important; */
}

.category-row {
    border-bottom: 1px solid #DDD !important;
}

.category-row:hover {
    background: #EEE !important;
    cursor: pointer;
}

.header-category-row {
    background: #DDD !important;
}

.big-check {
    font-size: 20px;
}

.image-container {
    /* margin-left: -20px !important;
    padding-left: 10px; */
    background-size: contain;
    background-repeat: no-repeat;
}

.elevate-no-hover {
    box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}

.elevate {
    box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}

.elevate:hover {
    box-shadow: 0 0px 0px 0 rgba(0, 0, 0, 0), 0 0px 0px 0 rgba(0, 0, 0, 0);
}
</style>
<section role="main" class="content-body card-margin"
    style="padding-right: 15px !important; padding-left: 20px !important;">
    <header class="page-header bg-dark">
        <h2>Gift Cards</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Gift Cards</span></li>
                <li style="margin-right: 25px"><span><?php if(isset($_GET['type'])){ ?>Edit<?php } else { ?>Add<?php }?>
                        Gift Cards</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <a href="cards.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                            <?php if(isset($_GET['type'])){ ?>Edit<?php } else { ?>Add<?php }?> Gift Cards
                        </h2>
                    </div>
                    <div class="card-actions">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <!-- <a href="addResource.php"> -->
                                    <button class="btn btn-success" data-toggle="modal" data-target="#createModalcat">
                                        <i class="fa fa-plus"></i> Create New Category
                                    </button>
                                    <!-- </a> -->
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <!-- <a href="addResource.php"> -->
                                    <button class="btn btn-success" data-toggle="modal" data-target="#createModaltyp">
                                        <i class="fa fa-plus mr-2"></i> Create New Type

                                    </button>
                                    <!-- </a> -->
                                </div>
                            </div>
                        </div>
                        <!-- Category Modal -->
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
                        <!-- Type Modal -->
                        <div class="modal fade" id="createModaltyp" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Create New Type</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form class="form-horizontal form-bordered" method="post" action="#"
                                        enctype='multipart/form-data'>
                                        <div class="modal-body">
                                            <div class="form-group row mb-2">
                                                <label class="col-lg-3 control-label text-lg-right pt-2"
                                                    for="textareaDefault">
                                                    Description </label>

                                                <div class="col-lg-6">
                                                    <input name="descriptiontyp" type="text" class="form-control"
                                                        data-plugin-maxlength maxlength="50" required />
                                                </div>
                                                <!-- <div class="col-lg-4">
                                                </div> -->

                                            </div>
                                            <div class="form-group row mb-2">
                                                <label class="col-lg-3 control-label text-lg-right pt-2"
                                                    for="textareaDefault">
                                                    Description 2 </label>

                                                <div class="col-lg-6">
                                                    <input name="description2typ" type="text" class="form-control"
                                                        data-plugin-maxlength required />
                                                </div>
                                            </div>


                                        </div>
                                        <div class="modal-footer">
                                            <input style="width: 130px" type="submit" name="submittyp" value="create"
                                                class="btn btn-success" />
                                            <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered" action="addCards.php" method="post"
                        enctype="multipart/form-data" id="form">
                        <h4 class="ml-5"><strong>Item</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Item Description</label>

                            <div class="col-lg-3">
                                <input type="text" name="description" class="form-control" required />
                            </div>

                            <label class="col-lg-2 control-label text-lg-right pt-2">Item Description 2</label>

                            <div class="col-lg-3">
                                <input type="text" name="description2" class="form-control" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Expiry Date</label>

                            <div class="col-lg-3">
                                <input type="number" step='1' name="expiry" class="form-control" required />
                            </div>
                        </div>
                        <h4 class="ml-5"><strong>Item Category</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Category</label>

                            <div class="col-lg-3">
                                <!-- <input type="text" name="category" class="form-control" required /> -->
                                <select name="category" class="form-control populate" data-plugin-selectTwo required>
                                    <option value="" disabled selected>Select Category</option>
                                    <?php
                                        $categories = find_all_card_category();
                                        while ($row = sqlsrv_fetch_array($categories, SQLSRV_FETCH_ASSOC)) {
                                            ?>
                                    <option value="<?php echo $row["id"] ?>"><?php echo $row["description"]; ?></option>
                                    <?php
                                        } 
                                        ?>
                                </select>
                            </div>

                            <label class="col-lg-2 control-label text-lg-right pt-2">Type</label>

                            <div class="col-lg-3">
                                <!-- <input type="text" name="type" class="form-control" required /> -->
                                <select name="type" class="form-control populate" data-plugin-selectTwo required>
                                    <option value="" disabled selected>Select Type</option>
                                    <?php
                                        $types = find_all_card_subcategory();
                                        while ($row = sqlsrv_fetch_array($types, SQLSRV_FETCH_ASSOC)) {
                                            ?>
                                    <option value="<?php echo $row["id"] ?>"><?php echo $row["description"]; ?></option>
                                    <?php
                                        } 
                                        ?>
                                </select>
                            </div>
                        </div>
                        <h4 class="ml-5"><strong>Amount & Quantity</strong></h4>
                        <div class="form-group row align-items-end">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Amount</label>

                            <div class="col-lg-3">
                                <input type="number" name="amount" class="form-control" required />
                            </div>

                            <label class="col-lg-2 control-label text-lg-right pt-2">Currency</label>
                            <div class="col-lg-2 form-check pl-5 text-lg-center">
                                <!-- <input type="hidden" name="inactive" value="0"> -->
                                <input class="form-check-input active" type="radio" name="currency" id="dollar" value="USD" checked>
                                <label class="form-check-label " style="margin-left: -20px;" for="active">USD</label>
                            </div>
                            <div class="col-lg-2 form-check pl-5 text-lg-left">
                                <!-- <input type="hidden" name="inactive" value="0"> -->
                                <input class="form-check-input " type="radio" name="currency" id="etb" value="ETB">
                                <label class="form-check-label" style="margin-left: -20px;" for="active">ETB</label>
                            </div>

                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Maximum Quantity</label>

                            <div class="col-lg-3">
                                <input type="number" step='1' name="max_quantity" class="form-control" required />
                            </div>
                        </div>
                        <h4 class="ml-5"><strong>Banner Image</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Image</label>
                            <div class="col-lg-6">
                                <img class="elevate-no-hover p-2" id="blah" src="#" alt="your image"
                                    style="display: none;" />
                                <input type="file" class="form-control-file pt-2" id="FeatureImage" name="banner"
                                    <?php if(isset($_GET['type'])){ ?> style="display: none" <?php }?>
                                    onchange="readURL(this);">
                            </div>
                        </div>
                        <div class="row justify-content-center py-2 my-3">
                            <input type="submit" value="Create Gift Card" name="submit" class="btn btn-success elevate">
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
function readURL(input) {
    console.log('read URL');
    $('#blah').attr('style', "display: flex;")
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $('#blah')
                .attr('src', e.target.result)
                .width(250)
                .height(150);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function changeImage() {
    $('#show_img').attr('style', "display: none");
    $('#change-btn').attr('style', "display: none");
    $('#FeatureImage').attr('style', "display: block");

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