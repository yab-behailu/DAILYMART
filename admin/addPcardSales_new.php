<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
require_once("../curl_helper.php");
confirm_admin_logged_in();


$now = date("Y-m-d");
$user = find_all_admin_by_id($_SESSION['admin_id']);
$shop_location = $user["shop_location"];
$shop = find_all_operating_shops();
$max_sales_doc_no = find_max_pCard_sales_id()["document_number"];

$pcard = find_all_activate_pCard_transfer_by_shop($shop_location);

$shop_list = "";
$shop_lists = "";

if ($shop_location == "all") {
    $shop_lists = find_all_operating_shops();
} else {
    $shop_list = find_shop_by_id($shop_location);
}


if (isset($_POST["salespcard"])) {


    if (isset($_POST["transfer_id"]) && isset($_POST["fname"]) && isset($_POST["phone"])) {

        $created_by = $_SESSION['admin_id'];
        $created_at = gmdate('Y-m-d h:i:s');
        $sold_date = $_POST["salesDate"];
        $fname = $_POST["fname"];
        $mname = $_POST["mname"];
        $lname = $_POST["lname"];
        $cphone = "251" . str_replace("-", "", substr(trim($_POST["phone"]), 0));
        $cemail = $_POST["email"];
        $shop = $_POST["shop"];
        $shops = find_shop_by_id($shop)["title_en"];
        // $company = isset($_POST['company']) ? 1 : 0;
        $company = 0;

        $transfer_id = $_POST["transfer_id"];

        $result = false;

        for ($i = 0; $i < count($transfer_id); $i++) {

            $item = find_pcard_transfer_by_barcode($transfer_id[$i]);

            $document = $item["document_number"];
            $decr1 = $item["item_description"];
            $item_code = $item["item_code"];
            $amount = $item["amount"];
            $expiry_date = $item["expiry_date"];
            $coupon = $item["pCard_coupon"];
            $qrcode = $item["pCard_qrcode"];
            $pin = $item["pCard_pin"];
            $pin_hash = $item["pCard_pin_hash"];


            $query = "INSERT INTO [DailyMart].[dbo].[pCard_Sales] (
                        [document_date] ,[transfer_document_number] ,[pCard_qrcode] ,[pCard_coupon] ,[pCard_pin_hash] ,[pCard_pin]
                       ,[fname] ,[mname] ,[lname] ,[customer_phone] ,[customer_email] ,[customer_address] ,[item_code]
                       ,[item_description] ,[amount] ,[expiry_date] ,[location_code] ,[location_description] ,[sold_at] ,[created_at]
                       ,[created_by],[status],[company]) 
			VALUES ('{$created_at}',{$document}, '{$qrcode}', '{$coupon}', '{$pin_hash}', {$pin},
					'{$fname}','{$mname}','{$lname}', '{$cphone}', '{$cemail}', '', '{$item_code}', '{$decr1}' ,
					 {$amount}, {$expiry_date},'{$shop}','{$shops}','{$sold_date}', '{$created_at}', {$created_by},1,'{$company}');
					UPDATE [DailyMart].[dbo].[pCard_Transfer] set sales_status = 1 where pCard_qrcode = '{$transfer_id[$i]}';";

            $result = sqlsrv_query($connection, $query);
            $customer_name = $fname . ' ' . $mname . ' ' . $lname;
            $customer_phone = $cphone;
            $card_amount = $amount;
            $message = "Dear " . $customer_name . "\n\nThank you for purchasing our [gift card amount] Birr shopping gift card. Your PIN code for card number " . $qrcode . " is " . $pin . ". \n\n
            Please keep your PIN confidential and provide to sales supervisor along with the printed card during your shopping at any of our store. \n\n
            Daily Mini Mart";
            // $message = "Dear " . $customer_name . ", a card of " . $amount . " has been successfully sold to you.\n\nYour PIN is: " . $pin .". Please keep this number secret.";
        }
        if ($result) {
            $_SESSION['art_message'] = "Successfully Sold!";
            send_sms_card($message, $customer_phone);
            redirect_to('pCardsSales.php');
        } else {
            $_SESSION["art_error"] = "Error selling " . $message . " <br> " . $query;
        }

        // create_resource($name); //TODO: replace with create category(create function first) 
    } else {
        $_SESSION["art_error"] = "Please Fill All Fields ";
    }
}

function send_sms_card($message, $number)
{
    $action = "GET";
    $url = "http://172.16.32.42/sms/main/send_sms_code";
    $parameters = array("phone_number" => "$number", "message" => "$message", "type" => "general");
    $result = CurlHelper::perform_http_request($action, $url, $parameters);
}

global $header_collapsed_section;
$header_collapsed_section = "gift";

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

    input[type=checkbox] {
        transform: scale(1.5);
        background-color: red;
        /* color: whi/; */
    }
</style>
<section role="main" class="content-body card-margin" style="padding-right: 15px !important; padding-left: 20px !important;">
    <header class="page-header bg-dark">
        <h2>pCards <?php echo $shop_location == 'all'; ?></h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Gift Cards</span></li>
                <li><span>pCards</span></li>
                <li style="margin-right: 25px"><span>Add pCards Sales</span></li>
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
                            <a href="pCardsSales.php">
                                <button class="btn btn-sm btn-warning text-dark font-weight-bold">
                                    <i class="fa fa-list mr-2"></i>
                                    View All Sales
                                </button>
                            </a>
                        </div>
                        <h2 class="card-title ml-3">
                            Sales pCard
                        </h2>
                    </div>
                </header>

                <div class="card-body">
                    <?php echo art_message(); ?>

                    <form class="form-horizontal form-bordered pl-5" action="javascript:void(0);" method="post" id="form" enctype="multipart/form-data">
                        <h4 class=" mb-3"><strong>Shop Location</strong></h4>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Sales From</label>

                            <div class="col-lg-4">
                                <select name="shop" id="location_code_field" class="form-control populate" data-plugin-selectTwo required onchange="addFromLocation(this);">
                                    <option value="" disabled selected>Select Location</option>
                                    <?php
                                    if ($shop_list == "") {
                                        while ($row = sqlsrv_fetch_array($shop_lists, SQLSRV_FETCH_ASSOC)) {
                                    ?>
                                            <option value="<?php echo $row["location_code"]; ?>" <?php if (isset($_GET['location_from']) && ($_GET['location_from'] == $row["location_code"])) {
                                                                                                        echo 'selected';
                                                                                                    } ?>><?php echo $row["title_en"]; ?></option>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <option value="<?php echo $shop_list["location_code"]; ?>" selected><?php echo $shop_list["title_en"]; ?></option>
                                    <?php
                                    } ?>
                                </select>

                            </div>
                            <label class="col-lg-2 pr-0 control-label text-lg-left pt-2">Location Code(From) </label>
                            <div class="col-lg-2">
                                <input type="text" id="loc_from" name="from_loc_code_input" class="form-control" value="<?php if (isset($_GET['location_from'])) {
                                                                                                                            echo $_GET['location_from'];
                                                                                                                        } ?>" disabled />
                            </div>
                        </div>

                        <h4 class=" mb-3"><strong>Sales Information</strong></h4>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Sales Doc. No.</label>

                            <div class="col-lg-4">
                                <input type="text" name="salesDoc" class="form-control" value="<?php echo $max_sales_doc_no; ?>" disabled />
                            </div>

                            <label class="col-lg-2 control-label text-lg-left pt-2">Sales Date</label>

                            <div class="input-group col-lg-2">
                                <span class="input-group-addon"> <i class="fa fa-calendar"></i> </span>
                                <input type="text" name="salesDate" id="salesDate" required class="form-control" value="<?php echo $now; ?>" />
                            </div>

                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">First Name</label>

                            <div class="col-lg-4">
                                <input type="text" name="fname" class="form-control" />
                            </div>

                            <label class="col-lg-2 control-label text-lg-left pt-2">Middle Name</label>

                            <div class="col-lg-2">
                                <input type="text" name="mname" class="form-control" />
                            </div>

                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Last Name</label>

                            <div class="col-lg-4">
                                <input type="text" name="lname" class="form-control" />
                            </div>

                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Phone Number</label>

                            <div class="col-lg-4">
                                <div class="input-group">
                                    <span class="input-group-addon"> <i class="fa">+251</i> </span>
                                    <input name="phone" id="phone" data-plugin-masked-input data-input-mask="9-9999-9999" placeholder="9-1234-1234" class="form-control">
                                </div>
                            </div>

                            <label class="col-lg-2 control-label text-lg-left pt-2">E-mail</label>

                            <div class="col-lg-2">
                                <input type="email" name="email" required class="form-control" />
                            </div>

                        </div>

                        <div class="form-group row border-0 mb-2 pb-0 align-items-center ">
                            <label class="col-lg-2 control-label text-lg-left pt-2">Sales by</label>

                            <div class="col-lg-4">
                                <input type="text" name="SalesBy" class="form-control" value="<?php echo $_SESSION['username']; ?>" readonly />
                            </div>

                            <!-- <div class="col-lg-4 form-check">
                                <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                                <label class="form-check-label" for="defaultCheck1">
                                    Default checkbox
                                </label>
                            </div> -->
                            <!-- <div class="col-lg-4">
                                <input type="checkbox" name="company" id="company"/>
                                <label class="control-label text-lg-left pt-2 ml-4" for="company">Sales For Company</label>
                            </div> -->
                        </div>

                        <h4 class="mb-1 mt-5 "><strong>Cards To Sale</strong></h4>
                        <div class="form-group row border-0  py-0 align-items-center">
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

                                            <td class="align-middle" id="barcode1">
                                                <input type="text" id="barcode1_input" name="transfer_id[]" class="form-control" value="" onblur="fillCardDetails(1)" />
                                            </td>

                                            <td class="align-middle" id="pur_doc_no1"></td>

                                            <td class="align-middle" id="description1"></td>

                                            <td class="align-middle" id="date_pur1"></td>

                                        </tr>
                                    </tbody>
                                </table>

                                <a onclick="addTableItem()" class="mt-2">
                                    <button class="btn btn-sm btn-info text-dark font-weight-bold">
                                        <i class="fa fa-plus mr-1"></i>
                                        Add Row
                                    </button>
                                </a>

                            </div>
                        </div>

                        <div class="col-lg-10 px-0">

                            <input type="submit" name="salespcard" id="salespcard" value="Finish Selling Cards" class="btn btn-block btn-success text-white mt-4" />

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
    $("#salespcard").click(function() {
        $('#form').attr('action', '#');
        $("#form").submit();
    });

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

<script>
    $(document).ready(function() {
        var postURL = "pCardsJS.php";
        var i = 0;

        $('#add_item').click(function() {
            i++;
            var barcode = $('#item1').val();

            if (barcode !== null) {
                $.ajax({
                    url: postURL,
                    method: "POST",
                    data: {
                        increament_id1: i,
                        barcode: barcode
                    },
                    type: 'POST',
                    success: function(data) {
                        $('#item1 option:selected').remove();

                        $('#dynamic_field').append($.trim(data));
                    }
                });
            }

        });

        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            $('#row' + button_id + '').remove();
        });


        $('#submit').click(function() {
            $.ajax({
                url: postURL,
                method: "POST",
                data: $('#receive_item').serialize(),
                type: 'json',
                success: function(data) {
                    i = 1;
                    window.location.href = "addBom.php";
                }
            });
        });

    });
</script>
<script>
    $(document).ready(function() {
        $("#salesDate").datepicker({
            minDate: 0,
            dateFormat: 'yy-mm-dd'
        });
    });


    function setvalue() {
        var value = $('#location_code_field').val();
        $('#loc_from').val(value);
    }

    setvalue();

    var listToSales = [];

    function addToList(card) {
        if (!listToSales.includes(card.id.toString())) {
            listToSales.push(card.id.toString());
            // addItem(true, card.document_number, card.pCard_qrcode, card.item_description);
            var current_total = $('#total_amount').val();
            var total = parseFloat(current_total) + parseFloat(card.amount);
            console.log("Setting total to " + total + " becuse card amount is " + card.amount);
            $('#total_amount').val(total);
        } else {
            // alert("This item is already added");
        }
    }

    <?php

    if (isset($_GET['location_from'])) { ?>
        window.onload = function() {
            fromChanged(document.getElementById('location_code_field'));
        }
    <?php

    }

    ?>

    function addFromLocation(element) {
        window.location = "addpCardSales.php?location_from=" + element.value;
    }

    function fromChanged(element) {
        // var cad = $("#pi").attr('value', 1);
        // $("#location_code_field option:selected"). attr('disabled','disabled');
        // // $('#studentType option[value="upperLevel"]').prop('disabled', $(this).val() == 'Beginner');
        var value = element.value;
        $('#loc_from').val(value);
        //$('#div_ref').load(window.location.href +  '  #div_ref');
        //        window.location = "addpCardSales.php"
    }

    function addTableItem() {
        length = parseFloat($('#length').val());
        previousFilled = document.getElementById('barcode' + length + '_input') == null;
        console.log('#barcode' + length + '_input');
        if (!previousFilled) {
            // alert("Please fill the current field first!");
            return;
        }
        newLength = length + 1;
        $('#length').attr('value', newLength);
        div = $('#list-of-cards');
        barcode = '<td class="align-middle" id="barcode' + newLength + '"><input type="text" id="barcode' + newLength + '_input" name="transfer_id[]" class="form-control" value="" onblur="fillCardDetails(' + newLength + ')"/></td>'
        doc = '<td class="align-middle" id="pur_doc_no' + newLength + '"></td>';
        desc = '<td class="align-middle" id="description' + newLength + '"></td>';
        datepur = '<td class="align-middle" id="date_pur' + newLength + '"></td>';
        trow = '<tr class="" id="list-of-cards">'
        trow += (barcode + doc + desc + datepur + '</tr>');
        div.append(trow);
    }

    function fillCardDetails(length) {

        var item_id = $('#barcode' + length + '_input').val();
        var shop = $('#location_code_field').val();

        console.log(item_id + ", " + shop);
        $.ajax({
            url: "getPCardDetailsByCodeandShop.php",
            data: {
                id: item_id,
                branch: shop
            },
            method: "GET",
            success: function(rt) {

                // console.log(rt);
                var posts = JSON.parse(rt);
                // console.log(JSON.parse(posts.card).id);
                console.log("posts.card: " + posts.card);
                if (posts.card == -1) {
                    alert(posts.message);
                    return;
                }
                var card = JSON.parse(posts.card);
                var item = JSON.parse(posts.item);
                console.log(card);

                // console.log(card);
                if (('<?php echo $user['shop_location']; ?>' != 'all') && card.transfer_to_location_code != '<?php echo $user['shop_location']; ?>') {
                    alert("Sorry you have no card to sale.");
                    return;
                }
                if (listToSales.includes(card.id.toString())) {
                    alert("This item is already added");
                    return;
                } else if (parseInt(card.transfer) == 1) {
                    alert("This card is already marked as sales");
                    return;
                }

                // $("#view-card").html(posts.cartValue);
                $("#barcode" + length).html('<input type="text" readonly name="transfer_id[]" class="form-control" value="' + card.pCard_qrcode + '"/>');
                $("#pur_doc_no" + length).html(card.document_number);
                $("#description" + length).html(card.item_description + ' (' + card.amount + ')');
                $("#date_pur" + length).html(card.created_at.date);
                addToList(card);

            }
        });
    }
</script>
</body>

</html>