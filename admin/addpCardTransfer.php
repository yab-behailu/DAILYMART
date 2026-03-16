<?php require_once "../includes/db_connection.php"; ?>
<?php require_once "../includes/session.php"; ?>
<?php require_once "../includes/functions.php"; ?>
<?php require_once "../includes/validation_functions.php";
confirm_admin_logged_in();
$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("pcard transfer");
if (!check_privilege($user['role_id'], $r1['id'], 2)) {
    redirect_to('../account/login.php');
}
?>
<?php

$pcard = find_all_active_pcard_purchase();
$shop = find_all_operating_shops();
$shop1 = find_all_operating_shops();

$max_tran_doc_no = find_max_pCard_transfer_id()["document_number"];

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
                        <div class="card-actions">
                            <a href="pcardstransfer.php">
                                <button class="btn btn-sm btn-warning text-dark font-weight-bold">
                                    <i class="fa fa-list mr-2"></i>
                                    View All Transfers
                                </button>
                            </a>
                        </div>
                        <h2 class="card-title ml-3">
                            Transfer pCard
                        </h2>
                    </div>
                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>
                    <form class="form-horizontal form-bordered pl-5" action="javascript:void(0);" method="post" id="form" onsubmit="handleScan()">
                        <h4 class=" mb-3"><strong>Transfer Description</strong></h4>
                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Transfer Doc. No.</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo $max_tran_doc_no; ?>" disabled />
                            </div>

                            <label class="col-lg-2 control-label text-lg-left pt-2" required>Total Amount</label>

                            <div class="col-lg-2">
                                <input type="text" id="total_amount" class="form-control" value="0.00" disabled />
                            </div>
                        </div>
                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Transfer Date</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo date('Y-m-d'); ?>" disabled />
                            </div>
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Transfer From</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <?php
                                if (($user['shop_location'] === 'all') && isset($_GET['location_from'])) {
                                ?>
                                    <select id="location_code_field" class="form-control populate" data-plugin-selectTwo required onchange="addFromLocation(this);">
                                        <option value="head01" <?php if ($_GET['location_from'] == "head01") {
                                                                    echo 'selected';
                                                                } ?>>Head Office</option>
                                        <?php
                                        while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $row["location_code"] ?>" <?php if ($_GET['location_from'] == $row["location_code"]) {
                                                                                                    echo 'selected';
                                                                                                } ?>><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                <?php
                                } else if ($user['shop_location'] === 'all') {

                                ?>
                                    <select id="location_code_field" class="form-control populate" data-plugin-selectTwo required onchange="addFromLocation(this);">
                                        <option value="" disabled selected>Select Location </option>
                                        <option value="head01">Head Office</option>
                                        <?php
                                        while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $row["location_code"] ?>"><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                <?php
                                } else {
                                ?>
                                    <select disabled id="location_code_field" class="form-control populate" data-plugin-selectTwo required onchange="fromChanged(this);">
                                        <?php
                                        while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $row["location_code"] ?>" <?php if ($user['shop_location'] == $row["location_code"]) {
                                                                                                    echo 'selected';
                                                                                                } ?>><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                <?php
                                }
                                ?>
                            </div>
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Location Code(From) </label>
                            <div class="col-lg-2">
                                <input type="text" id="loc_from" name="from_loc_code_input" class="form-control" value="<?php
                                                                                                                        if (($user['shop_location'] === 'all') && isset($_GET['location_from'])) {
                                                                                                                            echo $_GET['location_from'];
                                                                                                                        }
                                                                                                                        ?>" disabled />
                            </div>
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Transfer To</label>

                            <div class="col-lg-4">
                                <!-- <input type="text" name="description" class="form-control" required/> -->
                                <select id="location_code_field_to" class="form-control populate" data-plugin-selectTwo required onchange="toChanged(this);">
                                    <option value="-1" disabled selected>Select Location</option>
                                    <option value="head01">Head Office</option>
                                    <?php
                                    while ($row = sqlsrv_fetch_array($shop1, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                        <option value="<?php echo $row["location_code"] ?>" <?php if (($user['shop_location'] != 'all') && $user['shop_location'] == $row["location_code"]) { ?> disabled <?php } ?>><?php echo $row["title_en"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Location Code(To)</label>
                            <div class="col-lg-2">
                                <input type="text" id="loc_to" name="to_loc_code_input" class="form-control" value="" disabled />
                            </div>
                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Created by</label>

                            <div class="col-lg-4">
                                <input type="text" name="description" class="form-control" value="<?php echo $_SESSION['username'] ?>" disabled />
                            </div>
                        </div>
                        <h4 class="mb-1 mt-5 "><strong>Cards To Transfer</strong></h4>
                        <div class="form-group row border-0 py-0 align-items-center">
                            <div class="col-lg-10">
                                <table class="table table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <!-- <th>No</th> -->
                                            <th>Enter Barcode</th>
                                            <th>Document Number</th>
                                            <th>Description</th>
                                            <th>Date Purchased</th>
                                        </tr>
                                    </thead>
                                    <tbody id="list-of-cards">
                                        <tr class="">
                                            <!-- <td><a href="combo.php?id=<?php echo urldecode($row["id"]); ?>"><i class="fa fa-eye" style="color:black"></i></a></td> -->
                                            <!-- <td class="align-baseline">1</td> -->
                                            <td class="align-baseline" id="barcode1"><input type="text" id="barcode1_input" name="to_loc_code_input" class="form-control" value="" onblur="fillCardDetails(1)" onclick="ensureLocationChosen()" onkeyup="ensureKeyIsEnter(event, 1)"></td>
                                            <td class="align-baseline" id="pur_doc_no1"></td>
                                            <td class="align-baseline" id="description1"></td>
                                            <td class="align-baseline" id="date_pur1"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <a onclick="addTableItem()" class="mt-2 btn btn-sm btn-info text-white font-weight-bold">
                                    <i class="fa fa-plus mr-1"></i>
                                    Add Row
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-10 px-0">
                            <a class="btn btn-block btn-success text-white mt-4" onclick="submitAll()"><i class="fa fa-check mr-1"></i>Finish Transfering Cards</a>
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
    $("#form").submit(function(event) {
        length = parseInt($('#length').val());
        // prev = $('#barcode' + length + '_input').val();
        fillCardDetails(length);
        // $( "#target" ).blur();
    });

    function setvalue() {
        var value = $('#location_code_field').val();
        $('#loc_from').val(value);
    }

    setvalue();
    var listToTransfer = [];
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

    function addToList(card) {
        if (!listToTransfer.includes(card.id.toString())) {
            listToTransfer.push(card.id.toString());
            // addItem(true, card.document_number, card.pCard_qrcode, card.item_description);
            var current_total = $('#total_amount').val();
            var total = parseFloat(current_total) + parseFloat(card.amount);
            console.log("Setting total to " + total + " becuse card amount is " + card.amount);
            $('#total_amount').val(total.toLocaleString(undefined, {
                minimumFractionDigits: 2
            }));
        } else {
            // alert("This item is already added");
        }
    }

    continueFind = true;

    function handleScan() {
        continueFind = false;
        // fillCardDetails(length);
        console.log("handleScan");
        return false;
    }

    function addTableItem() {
        // if(!continueFind){
        //     continueFind = true;
        //     return;
        // }
        length = parseFloat($('#length').val());
        prev = $('#barcode' + length).html();
        previousFilled = document.getElementById('barcode' + length + '_input') == null;
        console.log('#barcode' + length + '_input');
        if (!previousFilled) {
            alert("Please fill the current field first!");
            return;
        }
        newLength = length + 1;
        $('#length').attr('value', newLength);
        div = $('#list-of-cards');
        barcode = '<td class="align-baseline" id="barcode' + newLength + '"><input type="text" id="barcode' + newLength + '_input" name="to_loc_code_input" class="form-control" value="" onblur="fillCardDetails(' + newLength + ')" onkeyup="ensureKeyIsEnter(event, '+ newLength +')"/></td>'
        doc = '<td class="align-baseline" id="pur_doc_no' + newLength + '"></td>';
        desc = '<td class="align-baseline" id="description' + newLength + '"></td>';
        datepur = '<td class="align-baseline" id="date_pur' + newLength + '"></td>';
        trow = '<tr class="" id="list-of-cards">'
        trow += (barcode + doc + desc + datepur + '</tr>');
        div.append(trow);
    }


    <?php

    if (($user['shop_location'] === 'all') && isset($_GET['location_from'])) { ?>
        window.onload = function() {
            fromChanged(document.getElementById('location_code_field'));
        }
    <?php

    }

    ?>

    function addFromLocation(element) {
        window.location = "addpCardTransfer.php?location_from=" + element.value;
    }

    function fromChanged(element) {
        // var cad = $("#pi").attr ('value', 1);
        // $("#location_code_field option:selected"). attr('disabled','disabled');
        // // $('#studentType option[value="upperLevel"]').prop('disabled', $(this).val() == 'Beginner');

        // $('#location_code_field').change(function(){
        $('#location_code_field_to option').prop('selected', function() {
            return this.defaultSelected;
        });
        // $("#half_day option").prop('disabled', false);
        // $("#half_day option[value='"+this.value+"']").attr('disabled',true);
        // });


        $('#location_code_field_to option').prop('disabled', false);
        $('#location_code_field_to option[value="-1"]').prop('disabled', true);
        $('#location_code_field_to option[value="' + element.value + '"]').prop('disabled', true);
        $("#location_code_field_to").select2("destroy").select2();
        // $("#location_code_field_to").select2("open");
        var value = element.value;
        $('#loc_from').val(value);

    }

    function toChanged(element) {
        var value = element.value;
        $('#loc_to').val(value);
        ensureLocationChosen();
    }

    function ensureKeyIsEnter(e, v){
        console.log(e)
        e.preventDefault();
        if (e.keyCode === 13 || e.keyCode === 9) {
            fillCardDetails(v);
        }
    }

    function submitAll() {
        var from = $('#loc_from').val();
        var to = $('#loc_to').val();

        if (listToTransfer.length == 0) {
            alert("Nothing to transfer! Please add items to list first.");
            return;
        } else if (!from || !to) {
            alert("Please input from where and to where to transfer.");
            return;
        }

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


    function fillCardDetails(length) {
        if (!continueFind) {
            continueFind = true;
            return;
        }
        var item_id = $('#barcode' + length + '_input').val();
        console.log(item_id);
        code = $('#loc_from').val();
        $.ajax({
            url: "getCardDetailsByCode.php",
            data: {
                id: item_id,
            },
            method: "GET",
            success: function(rt) {
                var posts = JSON.parse(rt);
                // console.log(JSON.parse(posts.card).id);
                
                var card = JSON.parse(posts.card);
                var item = JSON.parse(posts.item);
                console.log(card);
                console.log("card.location_code=" + card.location_code);
                console.log("Fillcarddetails: code != card.location_code: " + code != card.location_code)
                // console.log(card);
                if (checkOthers) {
                    if (posts.card == -1) {
                        alert("Sorry. This pcard item can not be found in Database.");
                        $('#barcode' + length + '_input').val("");
                        return;
                    } else if (posts.card == -2) {
                        alert("Sorry. No purchase found with this barcode.");
                        $('#barcode' + length + '_input').val("");
                        return;
                    }
                    if ((('<?php echo $user['shop_location']; ?>' != 'all') && card.location_code != '<?php echo $user['shop_location']; ?>') || code != card.location_code) {
                        alert("Sorry you can not transfer this card beacause this card is not purchased by your shop.");
                        $('#barcode' + length + '_input').val("");
                        return;
                    }
                    if (listToTransfer.includes(card.id.toString())) {
                        alert("This item is already added");
                        $('#barcode' + length + '_input').val("");
                        return;
                    } else if (parseInt(card.transfer) == 1) {
                        alert("This card is already marked as transfered");
                        $('#barcode' + length + '_input').val("");
                        return;
                    } else if (parseInt(card.status) == '0') {
                        alert("You can't transfer this card because it is not activated!");
                        $('#barcode' + length + '_input').val("");
                        return;
                    }
                    // $("#view-card").html(posts.cartValue);
                    $("#barcode" + length).html(card.pCard_qrcode);
                    $("#pur_doc_no" + length).html(card.document_number);
                    $("#description" + length).html(card.item_description + ' (' + card.amount + ')');
                    $("#date_pur" + length).html(card.created_at.date);
                    addToList(card);
                    // $("#card-expiry").html(card.expiry_date + " days");
                    // $("#card-date").html(card.day + "/" + card.month + "/" + card.year);
                    // $("#add-card-button").on('click', function() {
                    //     addToList(card);
                    // });
                    // //"addToList(\'"+ card.pCard_qrcode + "\');");
                    // // $("#card-name").html("TEST")
                    // $("#view-card").css("display", "block");

                }
            }
        });
    }

    checkOthers = true;

    function ensureLocationChosen() {
        code = $('#loc_from').val();
        code_to = $('#loc_to').val();
        if (code.trim() == "" || code_to.trim() == "") {
            $('#barcode1_input').prop('disabled', true);
            alert("Please choose shop locations first!");
            checkOthers = false;
        } else {
            $('#barcode1_input').prop('disabled', false);
            checkOthers = true;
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