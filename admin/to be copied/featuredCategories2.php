<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php

// $all_locations = find_all_operating_shops();
// $all_roles = find_all_roles();
// $all_resources = find_all_resources();

$items1 = find_all_item();
$items = find_all_item();

$product = find_all_product_group();

if (isset($_POST["submit"])) {
    $item_id = $_POST['item_id'];
    $item = find_item_by_item_id($item_id);
    $description = $item['title_en'];
    $price = $_POST['price'];
    $active = isset($_POST['active']) ? 1 : 0;
    $query = "INSERT INTO [DailyMart].[dbo].[combo_header] ([description], [price], [active], [item_id]) VALUES (N'{$description}', $price, $active, $item_id)";
    $result = sqlsrv_query($connection, $query);
    $error = false;
    $errorText = "";
    if($result){
        $q_header = "Select top 1 SCOPE_IDENTITY() as id FROM [DailyMart].[dbo].[combo_header]";
        $header_last = sqlsrv_query($connection, $q_header);
        $row = sqlsrv_fetch_array($header_last, SQLSRV_FETCH_ASSOC);
        $header_id = $row["id"];
        // $length = (intval($_POST['length']) == 0) ? intval($_POST['length']) + 1 : intval($_POST['length']);
        $length = intval($_POST['length']) + 1;

        for ($i=1; $i <= $length; $i++) { 
            # code...
            // $count = $i + 1;
            $count = $i;
            $index = 'item' . $count;
            $item_id = $_POST[$index];
            $item = find_item_by_id($item_id);
            $item_des = $item['title_en'];
            $quantity = $_POST['item' . $count . '-amount'];
            $query2 = "INSERT INTO [DailyMart].[dbo].[combo_line] ([item_id], [item_description], [header_number], [quantity]) VALUES (N'{$item_id}', N'{$item_des}', $header_id, $quantity)";
            $result_ = sqlsrv_query($connection, $query2);
            if(!$result_ || $header_id == ''){
                echo $header_last;
                $errorText .= "Failed to add item" . $query2 . " l:" . $length . " pl:" . $_POST['length'];
                $error = true;
            }
            
        }
    }
    if($result && !$error) { 
        $_SESSION['art_message'] = "Successfully Added Combo!";
        redirect_to('combos.php'); 
    } else if(!$error){
        $_SESSION['art_error'] = "Failed to add Combo" . $query;
    }
    if($error){
        $_SESSION['art_error'] = $errorText;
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
                <li style="margin-right: 25px"><span>Featured Categories</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <a href="combos.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                            Categories
                        </h2>
                    </div>
                </header>
                <div class="card-body bg-light">
                    <?php echo art_message(); ?>
                    <div class="category-container justify-content-center mx-5">
                        <div class="container px-5">
                            <div class="row header-category-row bg-white p-3">
                                <div class="col-2 image-container">
                                    Image
                                </div>
                                <div class="col-7 title-container">
                                    Title
                                </div>
                                <div class="col-3 d-flex justify-content-end">
                                    Featured
                                </div>
                            </div>
                            <?php while ($row = sqlsrv_fetch_array($product, SQLSRV_FETCH_ASSOC)) { ?>
                            <div class="row category-row bg-white p-3">
                                <div class="col-2 image-container text-center"
                                    style="background-image: url('<?php echo $row['image']; ?>');">
                                </div>
                                <div class="col-7 title-container">
                                    <?php echo $row['title_en'] . '/' . $row['title_am']; ?>
                                </div>
                                <div class="col-3 d-flex justify-content-end">
                                    <i class="fa fa-check text-success big-check"></i>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </div>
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
function deleteIndex(index) {
    var length = parseFloat($('#length').val());
    if (length == 0) {
        alert("Combo items can't be empty!");
        return;
    }
    console.log("TO DELETE: item-select-" + index);
    var myobj = document.getElementById("item-select-" + index);
    myobj.remove();
    $('#length').attr('value', length - 1);
    items = length + 1;
    console.log("items: " + items);
    itemCount = 1;
    for (let i = 1; i <= items; i++) {
        console.log("ITEM COUNT: " + itemCount);
        console.log("i: " + i);
        if (i != index) {
            console.log("item-select-" + i);
            var currentElement = document.getElementById("item-select-" + i);
            console.log("select-" + i + "-label");
            var currentElementLabel = document.getElementById("select-" + i + "-label");
            console.log("item" + i);
            var currentElementSelect = document.getElementById("item" + i);
            console.log('item' + i + '-amount');
            var currentElementQuantity = document.getElementById('item' + i + '-amount');
            console.log('remove' + i);
            var currentElementRemove = document.getElementById('remove' + i);
            currentElement.setAttribute("id", "item-select-" + itemCount);
            currentElementLabel.setAttribute("id", "select-" + itemCount + "-label");
            currentElementSelect.setAttribute("id", "item" + itemCount);
            currentElementSelect.setAttribute("name", "item" + itemCount);
            currentElementQuantity.setAttribute("id", 'item' + itemCount + '-amount');
            currentElementQuantity.setAttribute("name", 'item' + itemCount + '-amount');
            currentElementLabel.innerHTML = "Combo Item " + itemCount;
            currentElementRemove.setAttribute("id", "remove" + itemCount);
            currentElementRemove.setAttribute("onclick", "deleteIndex(" + itemCount + ");");

            itemCount++;
        }
    }
}

function addItem(add) {
    if (add) {
        length = parseFloat($('#length').val());
        $('#length').attr('value', length + 1);
        length = parseFloat($('#length').val());
        // length = (length != 0) ? length : 1;
        // console.log("mod length" + length);
        div = $('.flow');
        newElement = "<div class='form-group row align-items-center' id='item-select-" + (length + 1) + "'>";
        selectContainer = "<div class='col-lg-4'>";
        // newElement = document.createElement('div');
        // newElement = document.setAttribute('class', "form-group row item-select-"+(length + 1));
        selectLabel = "<label class='col-lg-2 control-label text-lg-right pt-2' id='select-" + (length + 1) +
            "-label'>Combo Item " + (length + 1) + "</label>";
        select = "<select name='item" + (length + 1) + "' id='item" + (length + 1) +
            "' class='form-control populate' required>";
        options = $('#item1').html();
        select += options;
        select += "</select>";
        selectContainer += select;
        selectContainer += "</div>";
        selectLabel += "</label>";
        newElement += selectLabel;
        quantityLabel = "<label class='col-lg-2 control-label text-lg-right pt-2'>Qunatity</label>";
        newElement += selectContainer;
        newElement += quantityLabel;
        quanContainer = "<div class='col-lg-3'>";
        quantity = "<input type='number' step='any' name='item" + (length + 1) + "-amount' id='item" + (length + 1) +
            "-amount' class='form-control' required/>";
        quanContainer += quantity;
        quanContainer += "</div>";
        removeContainer = "<div class='col-lg-1'>";
        remove = "<button id='remove" + (length + 1) +
            "' type='button' class='btn btn-sm text-danger' style='font-size:16px;' onclick='deleteIndex(" + (length +
                1) + ");'><i class='fa fa-close' aria-hidden='true'></i></button>";
        removeContainer += remove;
        removeContainer += "</div>";
        newElement += quanContainer;
        newElement += removeContainer;
        newElement += "</div>";
        div.append(newElement);
        // $("#item"+(length+1)).attr('data-plugin-selectTwo', true);
        document.getElementById("item" + (length + 1)).setAttributeNS(null, 'data-plugin-selectTwo', true);
    } else {
        $('#length').attr('value', length - 1);
    }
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