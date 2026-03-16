<?php require_once "../includes/db_connection.php"; ?>
<?php require_once "../includes/session.php"; ?>
<?php require_once "../includes/functions.php"; ?>
<?php require_once "../includes/validation_functions.php";
confirm_admin_logged_in();
?>
<?php

$pcard = find_all_active_pcard_purchase();
$shop = find_all_shops();
$shop1 = find_all_shops();

if (isset($_POST["transferpcard"])) {

    if (isset($_POST["item"]) && isset($_POST["from_b"]) && isset($_POST["to_b"])) {

        $created_by = $_SESSION['admin_id'];
        $created_at = gmdate('Y-m-d h:i:s');
        $from_b_code = $_POST["from_b"];
        $from_b_descr = ($_POST["from_b"] == "head01") ? "Head Office" : find_shop_by_id($_POST["from_b"])["title_en"];
        $to_b_code = $_POST["to_b"];
        $to_b_descr = ($_POST["to_b"] == "head01") ? "Head Office" : find_shop_by_id($_POST["to_b"])["title_en"];
        $result = false;

        foreach ($_POST['item'] as $item_id) {
            $item = find_pcard_purchase_by_id($item_id);

            $document = $item["document_number"];
            $decr1 = $item["item_description"];
            $item_code = $item["item_code"];
            $amount = $item["amount"];
            $expiry_date = $item["expiry_date"];
            $coupon = $item["pCard_coupon"];
            $qrcode = $item["pCard_qrcode"];
            $pin = $item["pCard_pin"];
            $pin_hash = $item["pCard_pin_hash"];

            $query = "INSERT INTO [DailyMart].[dbo].[pCard_Transfer] ([document_date],[purchase_document_number] ,[pCard_qrcode]
					  ,[pCard_coupon],[pCard_pin_hash],[pCard_pin],[transfer_from_location_code],[transfer_from_location_description]
					  ,[transfer_to_location_code],[transfer_to_location_description],[item_code],[item_description]
					  ,[expiry_date] ,[amount] ,[transfer_by] ,[activated_by] ,[created_at] ,[activation_status])
			VALUES ('{$created_at}',{$document}, '{$qrcode}', '{$coupon}', '{$pin_hash}', {$pin},
					'{$from_b_code}', '{$from_b_descr}', '{$to_b_code}', '{$to_b_descr}', '{$item_code}', '{$decr1}' ,
					{$expiry_date}, {$amount}, {$created_by}, 0, '{$created_at}', 0);
					UPDATE [DailyMart].[dbo].[pCard_Purchase] set transfer = 1 where id = {$item_id};";

            $result = sqlsrv_query($connection, $query);
        }
        if ($result) {
            $_SESSION['art_message'] = "Successfully Transfered!";
            redirect_to('pCardsTransfer.php');
        } else {
            $_SESSION["art_error"] = "Error transfering <br>";
        }

        // create_resource($name); //TODO: replace with create category(create function first)
    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}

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
                <li style="margin-right: 25px"><span>Add pCards transfer</span></li>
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
                            Transfer pCard
                        </h2>
                    </div>

                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered" action="#" method="post" id="form">
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Choose Item to Transfer</strong></h4>

                        </div>
                        <div class="form-group row align-items-center -mb-5" id="item-select-1">
                            <label class="col-lg-2 control-label text-lg-right pt-2" id="select-1-label">Enter Barcode</label>
                            <div class="col-lg-4">
                                <select name="item1" id="item1" class="form-control populate" data-plugin-selectTwo required onchange="itemSelected(this);">
                                    <option value="-1" disabled selected>Click here and read/enter barcode</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($pcard, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["id"] ?>"><?php echo $row["pCard_qrcode"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <!-- <button id="remove1" type="button" class="btn btn-sm text-success" style="font-size:16px;" onclick="addToList(<?php echo json_encode($row); ?>);"><i class="fa fa-plus mr-2" aria-hidden="true"></i>Add to List</button> -->
                            </div>
                        </div>
                        <div class="container" style="display: none;" id="view-card">
                            <div class="row justify-content-center">
                                <div class="col-sm-12">
                                    <section class="card mt-0">
                                        <header class="card-header" style="background: #E5E7EB;">
                                            <div class="card-actions">

                                                <button onclick="" id="add-card-button" type="button" class="btn btn-sm btn-success border-light">
                                                    <i class="fa fa-add"></i>
                                                    Add Card to list
                                                </button>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="pl-4">
                                                    <h2 class="card-title">
                                                        <div>
                                                            Card Description
                                                        </div>
                                                    </h2>
                                                </div>
                                            </div>
                                        </header>
                                        <div class="card-body p-0">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <div id="orderStatus">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="printMe">

                                                    <div class="container px-0">
                                                        <div class="row">
                                                            <div class="col-lg-6 px-4 bg-light">
                                                                <div class="row text-center">
                                                                    <h3 style="width: 100%;" class="text-center">
                                                                        <span class="font-weight-bold" id="card-name"><?php echo strtoupper('item description'); ?></span>
                                                                    </h3>
                                                                </div>
                                                                <div class="row">
                                                                    <a href="<?php echo
                                                                                // $pcard['image'];
                                                                                '#'
                                                                                ?>" style="width: 100%;" class=" d-flex justify-content-center">
                                                                        <img height="200" src="user_images/placeholder.png" id="card-image" alt="" class="mt-3 mb-4 " style="mix-blend-mode: multiply !important;"></a>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 bg-light">
                                                                <div class="row justify-content-center py=">
                                                                    <div class="col-sm mt-5" style='font-size: 17px; line-height: 1.7rem;'>

                                                                        <div class=" d-flex justify-content-center align-items-center py-2" style="background-color: #F9FAFB">
                                                                            <div class="col-sm-5 text-secondary text-capitalize">
                                                                                Amount:
                                                                            </div>
                                                                            <div class="col-sm-5 detail-items" id="card-amount">
                                                                                <?php echo 'amount'; ?>
                                                                            </div>
                                                                        </div>
                                                                        <div class=" d-flex justify-content-center align-items-center py-2" style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                                            <div class="col-sm-5 text-secondary text-capitalize">
                                                                                Barcode:
                                                                            </div>
                                                                            <div class="col-sm-5 detail-items" id="card-barcode">
                                                                                <?php echo 'barcode'; ?>
                                                                            </div>
                                                                        </div>
                                                                        <div class=" d-flex justify-content-center align-items-center py-2" style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                                            <div class="col-sm-5 text-secondary text-capitalize">
                                                                                Purchased at:
                                                                            </div>
                                                                            <div class="col-sm-5 detail-items" id="card-date">
                                                                                <?php echo 'location_description'; ?>
                                                                            </div>
                                                                        </div>
                                                                        <div class=" d-flex justify-content-center align-items-center py-2" style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                                            <div class="col-sm-5 text-secondary text-capitalize">
                                                                                Expires in:
                                                                            </div>
                                                                            <div class="col-sm-5 detail-items" id="card-expiry">
                                                                                <?php echo 'balance'; ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>
                        <div class="mr-3 pr-3 mb-2 mt-4 row px-5 py-1">
                            <h4 class="ml-3"><strong>Items List To Transfer</strong></h4>

                        </div>
                        <div class="border pt-4">
                            <input type="hidden" name="length" id="length" value="0">
                            <div class="form-group row align-items-center" id="item-select-1">
                                <label class="col-lg-3 justify-content-start control-label text-lg-center pt-2 font-weight-bold" id="select-1-label">No.</label>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    Document Number
                                </div>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    Barcode
                                </div>
                                <div class="col-lg-3 justify-content-start font-weight-bold">
                                    Description
                                </div>
                            </div>
                            <div class="flow mb-2">

                            </div>
                        </div>
                        <h4 class="ml-5 mt-5 mb-3"><strong>Transfer Description</strong></h4>
                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Date</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo date('Y-m-d'); ?>" disabled />
                            </div>

                            <label class="col-lg-2 control-label text-lg-right pt-2" required>Transfer by</label>

                            <div class="col-lg-2">
                                <input type="text" name="description" class="form-control" value="<?php echo $_SESSION['username'] ?>" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Transfer From</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select name="item_id" class="form-control populate" data-plugin-selectTwo required onchange="fromChanged(this);">
                                    <option value="" disabled selected>Select Location</option>
                                    <option value="head01">Head Office</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["location_code"] ?>"><?php echo $row["title_en"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <label class="col-lg-2 control-label text-lg-right pt-2">Location Code</label>

                            <div class="col-lg-2">
                                <input type="text" id="loc_from" name="from_loc_code_input" class="form-control" value="" disabled />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-2 control-label text-lg-right pt-2">Transfer To</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select name="item_id" class="form-control populate" data-plugin-selectTwo required onchange="toChanged(this);">
                                    <option value="" disabled selected>Select Location</option>
                                    <option value="head01">Head Office</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($shop1, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["location_code"] ?>"><?php echo $row["title_en"] ; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <label class="col-lg-2 control-label text-lg-right pt-2">Location Code</label>

                            <div class="col-lg-2">
                            <input type="text" id="loc_to" name="to_loc_code_input" class="form-control" value="" disabled />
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
    document.getElementById("submit").addEventListener("click", function(event){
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

    function addToList(card) {
        if (!listToTransfer.includes(card.id.toString())) {
            listToTransfer.push(card.id.toString());
            addItem(true, card.document_number, card.pCard_qrcode, card.item_description);
        } else {
            // alert("This item is already added");
        }
    }

    function addItem(add, doc_no, barcode, description) {
        $("#view-card").css("display", "none");
        var count = listToTransfer.length;
        if (add) {
            length = parseFloat($('#length').val());
            $('#length').attr('value', length + 1);
            length = parseFloat($('#length').val());
            // length = (length != 0) ? length : 1;
            div = $('.flow');
            newElement = "<div class='form-group row align-items-center' id='item-select-1'>";
            selectContainer = "<label class='col-lg-3 justify-content-start control-label text-lg-center pt-2' id='select-1-label'>#"+ count +"</label>";
            newElement += selectContainer;
            options = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel = doc_no;
            options += quantityLabel;
            options += "</div>";
            newElement += options;
            options1 = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel1 = barcode;
            options1 += quantityLabel1;
            options1 += "</div>";
            newElement += options1;
            options2 = "<div class='col-lg-3 justify-content-start '>";
            quantityLabel2 = description;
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

    function changeImage() {
        $('#show_img').attr('style', "display: none");
        $('#change-btn').attr('style', "display: none");
        $('#FeatureImage').attr('style', "display: block");
    }
    function fromChanged(element) {
        var value = element.value;
        $('#loc_from').val(value);
    }
    function toChanged(element) {
        var value = element.value;
        $('#loc_to').val(value);
    }

    function submitAll(){
        var from = $('#loc_from').val();
        var to = $('#loc_to').val();

        if(listToTransfer.length == 0) {
            alert("Nothing to transfer! Please add items to list first.");
            return;
        } else if(!from || !to) {
            alert("Please input from where and to where to transfer.");
            return;
        }

        /**
         * $created_by = $_SESSION['admin_id'];
        $created_at = gmdate('Y-m-d h:i:s');
		$from_b_code = $_POST["from_b"];
		$from_b_descr = ($_POST["from_b"]=="head01")?"Head Office":find_shop_by_id($_POST["from_b"])["title_en"];
		$to_b_code = $_POST["to_b"];
		$to_b_descr = ($_POST["to_b"]=="head01")?"Head Office":find_shop_by_id($_POST["to_b"])["title_en"];
         */

        $.ajax({
            url: "addpCardTransfers.php",
            data: {
                item: listToTransfer,
                from_b: from,
                to_b: to,
            },
            method: "POST",
            success: function(rt) {

                console.log(rt);
                var posts = JSON.parse(rt);

                console.log(posts);
                window.location = "pCardsTransfer.php";
            }
        });
    }

    function itemSelected(element) {
        $("#view-card").css("display", "none");
        console.log("element: " + element.value);

        $.ajax({
            url: "getCardDetails.php",
            data: {
                id: element.value,
            },
            method: "GET",
            success: function(rt) {

                var posts = JSON.parse(rt);
                // console.log(JSON.parse(posts.card).id);
                var card = JSON.parse(posts.card);
                var item = JSON.parse(posts.item);
                console.log(card);
                // $("#view-card").html(posts.cartValue);
                $("#card-name").html(card.item_description);
                $("#card-image").attr('src', item.image);
                $("#card-amount").html(item.amount);
                $("#card-barcode").html(card.pCard_qrcode);
                $("#card-expiry").html(card.expiry_date + " days");
                $("#card-date").html(card.day + "/" + card.month + "/" + card.year);
                $("#add-card-button").on('click', function() {
                    addToList(card);
                });
                //"addToList(\'"+ card.pCard_qrcode + "\');");
                // $("#card-name").html("TEST")
                $("#view-card").css("display", "block");

            }
        });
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