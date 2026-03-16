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
    $pr_group = find_product_group_by_pro_id($pr_id);
    $sub = find_brand_by_product_id($pr_id);
}

global $header_collapsed_section;
$header_collapsed_section = "product";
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

.elevate {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}

</style>
<section role="main" class="content-body card-margin"
    style="padding-right: 15px !important; padding-left: 20px !important;">
    <header class="page-header bg-dark">
        <h2>Featured Categories</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Featured Categories</span></li>
                <li style="margin-right: 25px"><span><?php if(isset($_GET['type'])){ ?>Edit<?php } else { ?>Add<?php }?> Featured Category</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <a href="featuredCategories.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                        <?php if(isset($_GET['type'])){ ?>Edit<?php } else { ?>Add<?php }?> Featured Category
                        </h2>
                    </div>
                </header>
                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered" action="uploadBanner.php" method="post"
                        enctype="multipart/form-data" id="form">
                        <h4 class="ml-5"><strong>Category</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Category</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select name="product_id" id="product_id" class="form-control populate"
                                    data-plugin-selectTwo required onchange="getSubs()">
                                    <option value="" disabled selected>Select Category</option>
                                    <?php
                                            $f_image = '';
                                            $count = 0;
                                            while ($row = sqlsrv_fetch_array($product, SQLSRV_FETCH_ASSOC)) {
                                                if($count == 0){
                                                    $f_image .= $row['featured_image'];
                                                }
                                                $count++;
                                                ?>
                                    <option value="<?php echo $row["product_Id"] ?>"
                                        <?php if(isset($pr_id)){ if($row["product_Id"] == $pr_id) { ?> selected
                                        <?php }} ?>>
                                        <?php echo $row["title_en"] . "/ " . $row["title_am"]; ?></option>
                                    <?php
                                        } 
                                        ?>
                                </select>
                            </div>

                        </div>
                        <?php if(isset($_GET['id'])){ ?>
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Sub Categories to Feature</strong></h4>
                        </div>
                        <input type="hidden" name="length" id="length" value="0">
                        <div class="form-group row align-items-center" id="item-select-1">
                            <?php while($row2 = sqlsrv_fetch_array($sub, SQLSRV_FETCH_ASSOC)) { ?>
                            <label class="col-lg-4 control-label text-lg-right pt-2" id="select-1-label"
                                style="font-size: 15px;">
                                <?php echo $row2["title_en"] . "/ " . $row2["title_am"]; ?>
                            </label>
                            <div class="col-lg-6">
                                <div class="form-group form-check d-flex align-items-baseline">
                                    <input type="checkbox" class="form-check-input" id="<?php echo $row2["brand_id"]; ?>"
                                        name="<?php echo $row2["brand_id"]; ?>" style="width: 20px; height: 20px;"
                                        onchange="feature(<?php echo $row2['brand_id']; ?>)" <?php if($row2['featured'] == 1) { ?> checked <?php }?>>
                                    <label class="form-check-label" for="<?php echo $row2["brand_id"]; ?>"
                                        id="<?php echo $row2["brand_id"]; ?>label"><?php if($row2['featured'] == 1) { ?> <strong>Featured</strong> <?php } else { ?> Not Featured <?php }?></label>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Banner Image for Featured Category</strong></h4>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-4 control-label text-lg-right pt-2">Image</label>
                            <div class="col-lg-6">
                                <img class="elevate p-2" id="blah" src="#" alt="your image" style="display: none;" />
                                <input type="file" class="form-control-file pt-2" id="FeatureImage" name="banner" <?php if(isset($_GET['type'])){ ?> style="display: none" <?php }?>
                                    onchange="readURL(this);">
                                <?php if(isset($_GET['type'])){ ?>
                                    <img width="250" height="150" id="show_img" class="elevate p-2" src="<?php echo $pr_group['featured_image']; ?>" alt="your image" />
                                    <br>
                                    <a id="change-btn" class="btn btn-sm text-info" onclick="changeImage()">Change Image</a>
                                <?php }?>
                            </div>
                        </div>
                        <?php } ?>

                        <div class="row justify-content-center py-5 my-3">
                            <input type="submit" value="<?php if(isset($_GET['type'])){ ?>Update Featured Category<?php } else { ?>Add Featured Category<?php }?>" name="submit"
                                class="btn btn-success elevate <?php if(!isset($_GET['id'])){ ?> disabled <?php } ?>">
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
function getSubs() {
    pro_id = document.getElementById('product_id').value;

    window.location.href = "addFeaturedCategories.php?id=" + pro_id;
}

function feature(id) {
    checked = document.getElementById(id).checked;
    label = document.getElementById(id + 'label');
    if (checked) {
        value = 1
    } else {
        value = 0;
    }
    $.ajax({
        url: "uploadBanner.php",
        data: {
            feature: value,
            id: id
        },
        method: "POST",
        success: function(rt) {

            console.log(rt);

            if (checked) {
                label.innerHTML = "<strong>Featured</strong>"
            } else {
                label.innerHTML = "Not Featured"
            }
        }
    });

}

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

function changeImage(){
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