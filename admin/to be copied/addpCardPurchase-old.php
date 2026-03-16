<?php require_once "../includes/db_connection.php"; ?>
<?php require_once "../includes/session.php"; ?>
<?php require_once "../includes/functions.php"; ?>
<?php require_once "../includes/validation_functions.php";
confirm_admin_logged_in();
?>
<?php

$pcard = find_all_pcard_item();
// $pcard = find_all_active_pcard_purchase();
$shop = find_all_shops();
$shop1 = find_all_shops();

global $header_collapsed_section;
$header_collapsed_section = "product";
include_once "header.php";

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
<section role="main" class="content-body card-margin" style="padding-right: 15px !important; padding-left: 20px !important;">
    <header class="page-header bg-dark">
        <h2>pCards</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Gift Cards</span></li>
                <li><span>pCards</span></li>
                <li style="margin-right: 25px"><span>Add pCards purchase</span></li>
            </ol>

        </div>
    </header>

    <!-- start: page -->
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <a href="pCardsTransfer.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                            Purchase pCard
                        </h2>
                    </div>

                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered" action="#" method="post" id="form">
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Choose Item to Purcahse</strong></h4>

                        </div>
                        <div class="form-group row align-items-center -mb-5" id="item-select-1">
                            <label class="col-lg-2 control-label text-lg-right pt-2" id="select-1-label">Card Item</label>
                            <div class="col-lg-4">
                                <select name="item1" id="item1" class="form-control populate" data-plugin-selectTwo required onchange="itemSelected(this);">
                                    <option value="0" selected>Click to Choose Item</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($pcard, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["id"] ?>"><?php echo $row["item_description"] . " / " . $row["amount"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <!-- <button id="remove1" type="button" class="btn btn-sm text-success" style="font-size:16px;" onclick="addToList(<?php echo json_encode($row); ?>);"><i class="fa fa-plus mr-2" aria-hidden="true"></i>Add to List</button> -->
                            </div>
                        </div>
                        <div class="row justify-items-between">
                            <h4 class="col-lg-4 ml-5 mt-5 mb-3"><strong>Purchase Description</strong></h4>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Barcode</label>

                            <div class="col-lg-4">
                                <input type="text" name="barcode" id="barcode" class="form-control" value="" />
                            </div>
                            
                            <label class="col-lg-2 control-label text-lg-right pt-2">Coupon Number</label>

                            <div class="col-lg-2">
                                <input type="text" id="coupon" name="coupon" class="form-control" value="" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">PIN</label>

                            <div class="col-lg-2">
                                <input type="text" id="pin" name="pin" class="form-control" value="" />
                            </div>

                            
                        </div>
                        <div class="row justify-content-center">
                            <button onclick="addToList()" id="add-card-button" type="button" class="col-lg-4 btn btn-sm btn-secondary border-light">
                                <i class="fa fa-plus"></i>
                                Add Card to list
                            </button>
                        </div>
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Items List To Transfer</strong></h4>

                        </div>
                        <div class="border pt-4">
                            <input type="hidden" name="length" id="length" value="0">
                            <div class="form-group row align-items-center" id="item-select-1">
                                <label class="col-lg-3 justify-content-start control-label text-lg-left pt-2 pl-5 font-weight-bold" id="select-1-label">Card Item Type</label>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    Coupon Number
                                </div>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    Barcode
                                </div>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    PIN
                                </div>
                            </div>

                            <div class="flow mb-2">

                            </div>
                        </div>

                        <div class="row justify-content-between mr-2 mt-2">
                            <div></div>
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <!-- <button type="button" class="btn btn-sm btn-info" onclick="addItem(true);"><i class="fa fa-plus mr-3" aria-hidden="true"></i>Add Item</button> -->
                                <!-- <button type="button" class="btn btn-info" onclick="addItem(false);"><i class="fa fa-minus" aria-hidden="true"></i></button> -->
                            </div>
                        </div>
                        <div class="row justify-content-center py-5 my-3 mx-5">
                            <button type="submit" name="submit" id="submit" class="btn btn-block btn-success" onclick="submitAll()">Finish Transfering cards</button>
                        </div>
                    </form>
                </div>
                <input type="hidden" name="length" id="length" value="0">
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
    document.getElementById("submit").addEventListener("click", function(event) {
        event.preventDefault()
    });
    var listToTransfer = [];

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

    function addToList() {
        console.log("addToList");
        var item = $('#item1').val();
        var coupon = $('#coupon').val();
        var barcode = $('#barcode').val();
        var pin = $('#pin').val();
        var item_desc = $("#item1 option:selected").html();
        console.log("item_desc:")
        console.log(item_desc)

        $('#item1').val(0).change();
        // $("#item1 option:selected").text("Click to Choose Item");
        $('#coupon').val("");
        $('#barcode').val("");
        $('#pin').val("");
        if((item === "0")){
            alert("Please select a card item.");
            return
        }
        
        if(!(coupon != "") || !(barcode != "") || !(pin != "")){
            alert("Please fill all fields.");
            return
        }
        
        if (listToTransfer.filter(e => e.barcode === barcode).length == 0) {
            console.log("Doesn;t");
            // if (!listToTransfer.includes(card.id.toString())) {
            listToTransfer.push(
                {
                    item: item,
                    coupon: coupon,
                    barcode: barcode,
                    pin: pin,
                }
            );
            addItem(true, item, coupon, barcode, pin, item_desc);
        } else {
            alert("This item is already added");
        }
    }

    function addItem(add, item, coupon, barcode, pin, item_desc) {
        console.log("addItem");
        $("#view-card").css("display", "none");
        var count = listToTransfer.length;
        if (add) {
            length = parseFloat($('#length').val());
            $('#length').attr('value', length + 1);
            length = parseFloat($('#length').val());
            // length = (length != 0) ? length : 1;
            div = $('.flow');
            newElement = "<div class='form-group row align-items-center' id='item-select-1'>";
            selectContainer = "<label class='col-lg-3 justify-content-start control-label text-lg-left pt-2 pl-5' id='select-1-label'>" + item_desc + "</label>";
            newElement += selectContainer;
            options = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel = coupon;
            options += quantityLabel;
            options += "</div>";
            newElement += options;
            options1 = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel1 = barcode;
            options1 += quantityLabel1;
            options1 += "</div>";
            newElement += options1;
            options2 = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel2 = pin;
            options2 += quantityLabel2;
            options2 += "</div>";
            newElement += options2;
            newElement += "</div>";

            div.append(newElement);
            console.log(newElement);

        } else {
            $('#length').attr('value', length - 1);
        }
    }

    function submitAll() {
        var encodedList = [];
        console.log( listToTransfer);
        listToTransfer.forEach((e) => encodedList.push(

            JSON.stringify(e.barcode))
        );
        console.log(encodedList);
        // JSON.stringify(
        // var from = $('#loc_from').val();
        // var to = $('#loc_to').val();

        // if (listToTransfer.length == 0) {
        //     alert("Nothing to transfer! Please add items to list first.");
        //     return;
        // } else if (!from || !to) {
        //     alert("Please input from where and to where to transfer.");
        //     return;
        // }
        $.ajax({
            url: "addpcardpurchases.php",
            data: {
                item: listToTransfer,
                // from_b: from,
                // to_b: to,
            },
            method: "POST",
            success: function(rt) {

                console.log(rt);
                // var posts = JSON.parse(rt);

                // console.log(posts);
                window.location = "pCardsPurchase.php";
            }
        });
    }

    function itemSelected(element) {
        // $("#view-card").css("display", "none");
        
        // console.log("element: " + element.value);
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