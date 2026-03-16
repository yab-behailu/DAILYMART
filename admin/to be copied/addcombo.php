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
<section role="main" class="content-body card-margin">
    <header class="page-header bg-dark">
        <h2>Combo</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>Create Combo</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header row">
                    <a href="combos.php">
                        <i class="fa fa-arrow-left ml-3"></i>
                    </a>
                    <h2 class="card-title ml-3">
                        Create Combo
                    </h2>
                </header>
                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered" action="#" method="post" id="form">
                        <h4 class="ml-5"><strong>Combo Description</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Item name</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select name="item_id" class="form-control populate" data-plugin-selectTwo required>
                                    <option value="" disabled selected>Select Item Name</option>
                                    <?php
                                        while ($row = sqlsrv_fetch_array($items1, SQLSRV_FETCH_ASSOC)) {
                                            ?>
                                        <option value="<?php echo $row["item_id"] ?>"><?php echo $row["title_en"] . "/ " . $row["title_am"]; ?></option>
                                    <?php
                                        } 
                                        ?>
                                </select>
                            </div>
                            <label class="col-lg-2 control-label text-lg-right pt-2" required>Total Combo Price</label>

                            <div class="col-lg-2">
                                <input type="number" step=".01" name="price" class="form-control"/>
                            </div>
                            <br>
                            <div class="form-check pl-5">
                                <!-- <input type="hidden" name="inactive" value="0"> -->
                                <input class="form-check-input active" type="checkbox" name="active" id="active" checked>
                                <label class="form-check-label" style="margin-left: -20px;" for="active">Active</label>
                            </div>
                        </div>
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Combo Items</strong></h4>
                            
                        </div>
                        <input type="hidden" name="length" id="length" value="0">
						<div class="form-group row align-items-center" id="item-select-1">
                            <label class="col-lg-2 control-label text-lg-right pt-2" id="select-1-label">Combo Item 1</label>
                            <div class="col-lg-4">
                                <select name="item1" id="item1" class="form-control populate" required>
                                    <!-- <option value="">Select Category 1</option> -->
                                    <?php
                                        while ($row = sqlsrv_fetch_array($items, SQLSRV_FETCH_ASSOC)) {
                                            ?>
                                        <option selected value="<?php echo $row["id"] ?>"><?php echo $row["title_en"] . "/ " . $row["title_am"]; ?></option>
                                    <?php
                                        } 
                                        ?>
                                </select>
                            </div>
                            <label class="col-lg-2 control-label text-lg-right pt-2 ">Qunatity</label>

                            <div class="col-lg-3">
                                <input type="number" step="any" name="item1-amount" id='item1-amount' class="form-control" required/>
                            </div>
                            <div class="col-lg-1">
                                <button id="remove1" type="button" class="btn btn-sm text-danger" style="font-size:16px;" onclick="deleteIndex(1);"><i class="fa fa-close" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <div class="flow mb-2">
                            
                        </div>
                        <div class="row justify-content-between mr-2 mt-2">
                            <div></div>
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" class="btn btn-sm btn-info" onclick="addItem(true);"><i class="fa fa-plus mr-3" aria-hidden="true"></i>Add Item</button>
                                <!-- <button type="button" class="btn btn-info" onclick="addItem(false);"><i class="fa fa-minus" aria-hidden="true"></i></button> -->
                            </div>
                        </div>
                        <div class="row justify-content-center py-5 my-3">
                            <input type="submit" value="Add Combo" name="submit" class="btn btn-success">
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
    
    function deleteIndex(index) {
        var length = parseFloat($('#length').val());
        if(length == 0){ alert("Combo items can't be empty!"); return; }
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
            if(i != index) {
                console.log("item-select-" + i);
                var currentElement = document.getElementById("item-select-" + i);
                console.log("select-" + i + "-label");
                var currentElementLabel = document.getElementById("select-" + i + "-label");
                console.log("item"+i);
                var currentElementSelect = document.getElementById("item"+i);
                console.log('item'+i+'-amount');
                var currentElementQuantity = document.getElementById('item'+i+'-amount');
                console.log('remove'+i);
                var currentElementRemove = document.getElementById('remove'+i);
                currentElement.setAttribute("id", "item-select-" + itemCount);
                currentElementLabel.setAttribute("id", "select-" + itemCount + "-label");
                currentElementSelect.setAttribute("id", "item" + itemCount);
                currentElementSelect.setAttribute("name", "item" + itemCount);
                currentElementQuantity.setAttribute("id", 'item' + itemCount+ '-amount');
                currentElementQuantity.setAttribute("name", 'item' + itemCount+ '-amount');
                currentElementLabel.innerHTML = "Combo Item " + itemCount;
                currentElementRemove.setAttribute("id", "remove" + itemCount);
                currentElementRemove.setAttribute("onclick", "deleteIndex(" + itemCount + ");");

                itemCount++;
            }
        }
    }

    function addItem(add) {
        if(add) {
            length = parseFloat($('#length').val());
            $('#length').attr('value', length + 1);
            length = parseFloat($('#length').val());
            // length = (length != 0) ? length : 1;
            // console.log("mod length" + length);
            div = $('.flow');
            newElement = "<div class='form-group row align-items-center' id='item-select-"+(length + 1)+"'>";
            selectContainer = "<div class='col-lg-4'>";
            // newElement = document.createElement('div');
            // newElement = document.setAttribute('class', "form-group row item-select-"+(length + 1));
            selectLabel = "<label class='col-lg-2 control-label text-lg-right pt-2' id='select-"+(length+1)+"-label'>Combo Item "+(length+1)+"</label>";
            select = "<select name='item"+(length+1)+"' id='item"+(length+1)+"' class='form-control populate' required>";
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
            quantity = "<input type='number' step='any' name='item"+(length+1)+"-amount' id='item"+(length+1)+"-amount' class='form-control' required/>";
            quanContainer += quantity;
            quanContainer += "</div>";
            removeContainer = "<div class='col-lg-1'>";
            remove = "<button id='remove"+(length+1)+"' type='button' class='btn btn-sm text-danger' style='font-size:16px;' onclick='deleteIndex("+(length+1)+");'><i class='fa fa-close' aria-hidden='true'></i></button>";
            removeContainer += remove;
            removeContainer += "</div>";
            newElement += quanContainer;
            newElement += removeContainer;
            newElement += "</div>";
            div.append(newElement);
            // $("#item"+(length+1)).attr('data-plugin-selectTwo', true);
            document.getElementById("item"+(length+1)).setAttributeNS(null, 'data-plugin-selectTwo', true);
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