<?php require_once "../includes/db_connection.php"; ?>
<?php require_once "../includes/session.php"; ?>
<?php require_once "../includes/functions.php"; ?>
<?php require_once "../includes/validation_functions.php";

confirm_admin_logged_in();
$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("pcard purchase");
if(!check_privilege($user['role_id'], $r1['id'],2)) {
    redirect_to('../account/login.php');
}

?>
<?php
$pcard = find_all_active_pcard_purchase();
$shop = find_all_operating_shops();
$pcards = find_all_pcard_item();


$max_tran_doc_no = find_max_pCard_purchase_id()["document_number"];

global $header_collapsed_section;
$header_collapsed_section = "gift";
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
                        <div class="card-actions">
                            <a href="pCardsPurchase.php">
                                <button class="btn btn-sm btn-warning text-dark font-weight-bold">
                                    <i class="fa fa-list mr-2"></i>
                                    View All Purchases
                                </button>
                            </a>
                        </div>
                        <h2 class="card-title ml-3">
                            Purchase pCard
                        </h2>
                    </div>
                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered pl-5" action="#" method="post" id="form">
                        <h4 class="mb-3"><strong>Purchase Description</strong></h4>
                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Purchase Doc. No.</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo $max_tran_doc_no; ?>" disabled />
                            </div>

                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2" required>Total Amount</label>

                            <div class="col-lg-2">
                                <input type="text" id="total_amt" class="form-control" value="0.00" disabled />
                                <input type="hidden" id="card_amt" class="form-control" value="0"  />
                            </div>
                        </div>
                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Purchase Date</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo date('Y-m-d'); ?>" disabled />
                            </div>
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Purchased Card</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select id="card_field" class="form-control populate" data-plugin-selectTwo required onchange="fromChanged(this);">
                                    <option value="-1" selected>Select Card</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($pcards, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["id"] ?>"><?php echo $row["item_description"] . ' (' . $row["amount"] . ')'; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Expiration Day</label>

                            <div class="col-lg-2">
                                <input type="text" name="description" id="expiry" class="form-control" value="" disabled />
                            </div>

                            <!-- <div class="col-lg-2">
                                <input type="text" id="loc_from" name="from_loc_code_input" class="form-control" value="" disabled />
                            </div> -->
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Purchase Location</label>
                            <?php

                            if ($user['shop_location'] === 'all') {

                            ?>
                                <div class="col-lg-4">
                                    <!-- <input type="text" name="description" class="form-control" required/> -->
                                    <select name="location_field"
                                    id="location_field"
                                    class="form-control populate"  data-plugin-selectTwo required onchange="toChanged(this);">
                                        <!-- <option value="-1" disabled>Select Location</option> -->
                                        <option value="head01" selected>Head Office</option>
                                        <?php
                                        while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                            // if($sho)
                                        ?>
                                            <option value="<?php echo $row["location_code"] ?>"><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            <?php
                            } else {
                                ?>
                                <div class="col-lg-4">
                                    <!-- <input type="text" name="description" class="form-control" required/> -->
                                    <select disabled name="location_field"
                                    id="location_field"
                                    class="form-control populate"  data-plugin-selectTwo required onchange="toChanged(this);">
                                        <?php
                                        while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $row["location_code"] ?>" <?php if($user['shop_location'] == $row["location_code"]){ echo 'selected'; } ?>><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php 
                            }
                            ?>

                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Location Code</label>
                            <div class="col-lg-2">
                                <input type="text" id="loc_to" name="from_loc_code_input" class="form-control" value="<?php if ($user['shop_location'] === 'all') { ?>head01<?php } ?>" disabled />
                            </div>
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Created by</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo $_SESSION['username'] ?>" disabled />
                            </div>
                        </div>
                        <h4 class="mb-1 mt-5 "><strong>Cards To Purchase</strong></h4>
                        <p>Note: PIN is automatically generated. </p>
                        <div class="form-group row border-0  py-0 align-items-center">
                            <div class="col-lg-10">
                                <table class="table table-striped table-responsive mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Barcode</th>
                                            <!-- <th>Coupon Number</th> -->
                                            <th>PIN</th>
                                        </tr>
                                    </thead>
                                    <tbody id="list-of-cards">
                                        <tr class="">
                                            <!-- <td><a href="combo.php?id=<?php echo urldecode($row["id"]); ?>"><i class="fa fa-eye" style="color:black"></i></a></td> -->
                                            <td class="align-baseline">1</td>
                                            <td class="align-baseline" id="barcode1"><input type="text" id="barcode1_input" class="form-control" value="" /></td>
                                            <!-- <td class="align-baseline" id="coup_no1"><input type="hidden" id="coup_no1_input" class="form-control" value="" /></td> -->
                                            <td class="align-baseline" id="pin1"><input type="hidden" id="pin1_input" class="form-control" value="<?php $randVal =  rand(1000, 9999); echo $randVal; ?>" /><?php echo ($randVal > 0) ?  '****' :  'error'; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <a onclick="addTableItem()" class="btn btn-sm btn-info mt-1">
                                    <i class="fa fa-plus mr-1"></i>
                                    Add Row
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-10 px-0">
                            <a class="btn btn-block btn-success text-white mt-4" onclick="submitAll()"><i class="fa fa-check mr-1"></i>Finish Purchasing Cards</a>
                        </div>
                    </form>
                </div>
                <input type="hidden" name="length" id="length" value="1">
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

    

    function setvalue() {
        var value = $('#location_field').val();
        $('#loc_to').val(value);
    }

    setvalue();

    var listToPurchase = [];
    // document.getElementById("submit").addEventListener("click", function(event) {
    //     event.preventDefault()
    // });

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

    function addToList(barcode, coup, pin) {
        listToPurchase.push({
            barcode: barcode,
            coupon: coup,
            pin: pin,
        });
    }

    function addTableItem() {
        length = $('#length').val();
        // length = parseFloat($('#length').val());
        prev = $('#barcode' + length + '_input').val();
        // prev_coup = $('#coup_no' + length + '_input').val();
        // prev_pin = $('#pin' + length + '_input').val();
        if (prev.trim() == "") {
            alert("Please fill the current field barcode first!");
            return;
        } 
        // else if (prev_coup.trim() == ""){
        //     alert("Please fill the current field coupon number first!");
        //     return;
        // } 
        // else if (prev_pin.trim() == "") {
        //     alert("Please fill the current field PIN first!");
        //     return;
        // }
        // fillCardDetails(length);
        rand_pin = Math.floor(1000 + Math.random() * 9000);
        length = parseFloat(length);
        newLength = length + 1;
        div = $('#list-of-cards');
        no = '<td class="align-baseline">' + newLength + '</td>';
        barcode = '<td class="align-baseline" id="barcode' + newLength + '"><input required type="text" id="barcode' + newLength + '_input" class="form-control" value="" /></td>';
        // coup_no = '<td class="align-baseline" id="coup_no' + newLength + '"><input required type="text" id="coup_no' + newLength + '_input" class="form-control" value="" /></td>';
        pin = '<td class="align-baseline" id="pin' + newLength + '"><input required type="hidden" id="pin' + newLength + '_input" class="form-control" value="' + rand_pin + '" />****</td>';
        // doc = '<td class="align-baseline" id="pur_doc_no' + newLength + '"></td>';
        // desc = '<td class="align-baseline" id="description' + newLength + '"></td>';
        // datepur = '<td class="align-baseline" id="date_pur' + newLength + '"></td>';
        trow = '<tr class="">' + (no + barcode + pin) + '</tr>';
        div.append(trow);
        $('#length').attr('value', newLength);
        calculateAndUpdateTotal();
    }

    function fromChanged(element) {
        var value = element.value;
        $('#loc_from').val(value);
        itemSelected(element);
    }

    function toChanged(element) {
        console.log("Called");
        var value = element.value;
        $('#loc_to').val(value);
    }

    function submitAll() {
        var from = $('#card_field').val();
        console.log(from);
        if (from == '-1') {
            alert("Please choose card first!");
            return;
        }
        
        length = parseFloat($('#length').val());
        for (let index = 1; index < (length + 1); index++) {
            console.log("Iteration for index: " + index);
            barcode = $("#barcode" + index + "_input").val();
            // coup = $("#coup_no" + index + "_input").val();
            coup = $("#barcode" + index + "_input").val();
            pin = $("#pin" + index + "_input").val();
            addToList(barcode, coup, pin)
        }

        if (listToPurchase.length == 0) {
            alert("Nothing to transfer! Please add items to list first.");
            return;
        }
        // var encodedList = [];
        console.log(listToPurchase);
        // listToPurchase.forEach((e) => encodedList.push(

        //     JSON.stringify(e.barcode)));
        // console.log(encodedList);
        // JSON.stringify(
        // var to = $('#loc_to').val();

        //  else if (!from || !to) {
        //     alert("Please input from where and to where to transfer.");
        //     return;
        // }
        $.ajax({
            url: "addpcardpurchases.php",
            data: {
                item: listToPurchase,
                id: from,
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
        $("#view-card").css("display", "none");
        console.log("element: " + element.value);

        $.ajax({
            url: "getpCardItemDetail.php",
            data: {
                code: element.value,
            },
            method: "GET",
            success: function(rt) {

                console.log(rt);
                var posts = JSON.parse(rt);
                var card = JSON.parse(posts.card);
                console.log(card);
                
                $("#card_amt").val(card.amount);
                $("#expiry").val(card.expiry_date + " days");
                calculateAndUpdateTotal();

            }
        });
    }

    function calculateAndUpdateTotal() {
        len = parseFloat($('#length').val());
        total = $("#total_amt").val();
        newtotal = len * parseFloat($("#card_amt").val());
        
        console.log("length of list: " + len);
        console.log("total is " + total);
        console.log("new total is " + newtotal);
        
        $("#total_amt").val(newtotal.toLocaleString(undefined, { minimumFractionDigits: 2 }));
    }
    calculateAndUpdateTotal();

    function fillCardDetails(length) {

        barcode = $("#barcode" + length + "_input").val();
        coup = $("#coup_no" + length + "_input").val();
        pin = $("#pin" + length + "_input").val();

        $("#barcode" + length).html(barcode);
        $("#coup_no" + length).html(coup);
        $("#pin" + length).html(pin);
        // addToList(card);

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