<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
require_once("../curl_helper.php");
confirm_admin_logged_in();
$operating_user = find_admin_by_admin_username($_SESSION["username"]);

?>
<?php


$card_item = find_all_pcard_use();


if(isset($_POST['submit'])) {
    
    //important_variables
    $barcode = $_GET['barcode'];
    $pin = $_GET['pin'];

    $card = find_pcard_purchase_by_barcode2($barcode, $pin);
    $pcard = find_pcard_by_item_code($card['item_code']);
    $transferpcard = find_transfer_pcard_by_purchase_document_number($card['document_number']); 
    $salespcard = find_sales_card_and_balance_by_transfer_number($transferpcard['document_number']);

    //values from form
    //used by customer
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $customer_phone = $_POST['customer_phone'];
    $customer_address = $_POST['customer_address'];
    
    //used_amount
    $payment_amount = $_POST['payment_amount'];
    
    //fs_number
    $fs_number = $_POST['fs_number'];
    
    if($payment_amount < 0.01){
        $_SESSION["art_error"] = 'Failed to make payment. Reason: Too low amount to pay.';
        redirect_to("pCardsUse.php");
    }

    if((floatval($salespcard['balance'] - $payment_amount) < 0.00)){
        $_SESSION["art_error"] = 'Failed to make payment. Reason: Insufficient Balance to make the transaction.';
        redirect_to("pCardsUse.php");
    }

    //values computed
    //date
    $document_date = new DateTime('now', new DateTimeZone('+0300'));
    $document_date = $document_date->format('Y-m-d H:i:s');

    //sales_doucument_number
    $sales_document_number = $salespcard['document_number'];

    //shop location
    $shop_location = ($operating_user['shop_location'] === 'all') ? 0 : $operating_user['shop_location'];
    if($operating_user['shop_location'] === 'all'){
        $shop_name = "ADMIN";
    } else {
        $shop = find_shop_by_id($shop_location);
        $shop_name = $shop['title_en'];
    }
    
    //sales order number
    $sales_order_number = strval($shop_location) . time();
    
    //used by app or shop
    $used_by = $shop_location;

    //pcard item
    $item_code = $pcard['item_code'];
    $item_description = $pcard['item_description'];

    $result = create_used_pcard2($sales_document_number,$item_code,$item_description, 0, $customer_name, $customer_email, $customer_phone, $customer_address, $sales_order_number, $shop_location, $shop_name, $payment_amount, $fs_number);
    if($result){
        $_SESSION["art_message"] = 'Payment Successful!';
        $query = "update [DailyMart].[dbo].[pCard_Sales] set fname = '{$customer_name}', customer_email = '{$customer_email}', customer_phone = '{$customer_phone}', customer_address = '{$customer_address}' where document_number = '{$sales_document_number}'";
        $result_b = sqlsrv_query($connection, $query);
        if($result_b){
            $_SESSION["art_message"] = ' Updated user profile.';
        } else {
            $_SESSION["art_message"] = ' Unable to update user profile. ';
        }
        $phone_number = $customer_phone;
        $new_balance = $salespcard['balance'] - $payment_amount;
        $message  = "Dear " . trim($customer_name) . ", A purchase of ETB " . number_format($payment_amount, 2) . " was made from your Daily Mini Mart Gift Card  at our shop " . $shop_name . " Branch. on " . date("M-j-Y \A\t h:i A", strtotime($document_date)) . " Your Balance now is ETB " . number_format($new_balance, 2) . ".\n\nFor any complaint or enquiry, Please call us 8777. "; 
        $action = "GET";
        $url = "http://172.16.32.42/sms/main/send_sms_code";
        $parameters = array("phone_number" => "$phone_number", "message" => "$message", "type" => "general");
        $result = CurlHelper::perform_http_request($action, $url, $parameters);
        

        
        redirect_to("pCardsUse.php");

    } else {
        // redirect_to("pCardsUse.php");
        $_SESSION["art_error"] = 'Failed to make payment';
    }

}

global $header_collapsed_section;
$header_collapsed_section = "gift";
include_once("header.php");
if(!isset($_GET['barcode'])) {
?>
<style>
.inputs {
    max-width: 50px;
    width: 50px;
    padding: 12px;
    border: 0;
    text-align: center;
    font-size: 1.25rem;
    color: rgba(0, 0, 0, 0.55);
    background-color: #ffffff;
    border: 1px solid #777;
    font-weight: 700;
}
</style>
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bg-secondary">
            <div class="modal-header text-white">
                <h4 class="modal-title" id="exampleModalLongTitle">Find Card</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-white">
                <form class="">
                    <div class="form-group">
                        <div class="d-flex justify-content-around" style="max-width: 80%">
                            <label for="barcode" class="col-form-label mr-4">Barcode:</label>
                            <input type="password" class="form-control" id="barcode" style="border: 1px solid #777;"
                                required>
                        </div>
                    </div>
                    <div class="mt-4">
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-around" style="max-width: 80%">
                            <label for="message-text" class="col-form-label">PIN Number:</label>
                            <input id="pin1" class="form-control inputs" type="text" placeholder="-" maxlength="1"
                                required>
                            <input id="pin2" class="form-control inputs" type="text" placeholder="-" maxlength="1"
                                required>
                            <input id="pin3" class="form-control inputs" type="text" placeholder="-" maxlength="1"
                                required>
                            <input id="pin4" class="form-control inputs" type="text" placeholder="-" maxlength="1"
                                required>
                        </div>
                    </div>
                    <div class="mt-4" style="text-align: center;">
						<a href="#" onclick="resendSMS()"
							style="text-decoration:none; color:#59d600; font-weight:600;">
							Resend PIN
						</a>
						<?php echo art_message(); ?>
                    <!-- <a href="changeCardValues.php" class="text-success ">
                        <i class="fa fa-warning mr-1"></i>
                        No Pin
                    </a> -->
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-white justify-content-center">
                <!-- <button type="button" class="btn btn-sm btn-secondary " data-dismiss="modal">
                    <i class="fa fa-times"></i>
                    Close
                </button> -->
                <button class="btn btn-block btn-success" onclick="findCard()">
                    <i class="fa fa-check mr-2"></i>
                    Submit
                </button>
            </div>
        </div>
    </div>
</div>
<?php } else {
    
    $barcode = $_GET['barcode'];
    $pin = $_GET['pin'];

    $card = find_pcard_purchase_by_barcode2($barcode, $pin);
	$pcard = find_pcard_by_item_code($card['item_code']);
    $transferpcard = find_transfer_pcard_by_purchase_document_number($card['document_number']); 
    $salespcard = find_sales_card_and_balance_by_transfer_number($transferpcard['document_number']);
    $purchases = find_all_pcard_used_by_sales_document_number($salespcard['document_number']);
	//$allpurchases = find_all_pcard_used_by_qrcode ($barcode)
    // $customer = 
    ?>

<div id="data-section">

    <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Payment history </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Date</th>
                                <th scope="col">Shop</th>
                                <th scope="col">Amount used</th>
                                <th scope="col">FS Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 0;
                            while ($row = sqlsrv_fetch_array($allpurchases, SQLSRV_FETCH_ASSOC)) { 
                                $count++;
                                ?>
                            <tr>
                                <th scope="row"><?php echo $count; ?></th>
                                <td><?php $string=$row["created_at"]->format('Y-m-d'); echo $string; ?></td>
                                <td><?php echo $row['location_description']; ?></td>
                                <td><?php echo $row['used_amount']; ?></td>
                                <td><?php echo $row['FS_number']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <style>
    .elevate {
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
    }
    </style>
    <section role="main" class="content-body" style="color: black">
        <header class="page-header">
            <h2>Make a New Payment</h2>

            <div class="right-wrapper text-right">
                <ol class="breadcrumbs" style="margin-right: 50px;">
                    <li>
                        <a href="dashboard.php">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Make Payment</span></li>
                </ol>
            </div>

            <style>
            .alnright {
                text-align: right;
            }

            .space {
                margin-top: 20px;
            }

            tr.noBorder td {
                border: 0;
            }

            .detail-items {
                margin-left: -40px;
                font-weight: bold;
            }
            </style>

        </header>

        <!-- start: page -->
        <!-- <div class="row">
        <div class="col"> -->
        <form method="post" action="#" class="container">
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <section class="card ">
                        <header class="card-header">
                            <div class="card-actions">

                                <button type="submit" name="submit" id="submit_btn_payment"
                                    class="btn btn-sm btn-success border-light">
                                    <i class="fa fa-check"></i>
                                    Submit Payment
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
                                            Payment Form
                                        </div>
                                    </h2>
                                </div>
                                <!-- <div class="col-sm-1">

                                </div> -->
                            </div>
                        </header>
                        <div class="card-body p-0">

                            <?php echo art_message();
                            ?>

                            <?php
                          
                            ?>

                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-11">
                                        <div id="orderStatus">
                                        </div>
                                        <!-- <div class="row justify-content-between ml-1">
                                            <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                                                <a type="button" class="btn btn-sm btn-success px-4 "
                                                    style="color:white">

                                                    <i class="fa fa-check"></i>

                                                    test
                                                </a>

                                            </div>
                                        </div> -->
                                    </div>
                                </div>

                                <div id="printMe">

                                    <div class="container px-0">
                                        <div class="row">
                                            <div class="col-lg-4 px-4" style="background: #E5E7EB;">
                                                <div class="row">
                                                    <h3 style="width: 100%" class="text-center">
                                                        Customer Details
                                                    </h3>
                                                </div>
                                                <div class="d-flex justify-content-center">
                                                    <img height="200" src="img/profile.jpg" alt="" class="mt-3 mb-4"
                                                        style="mix-blend-mode: multiply !important; opacity: 70%;">
                                                </div>
                                                <div class="row align-items-center mb-1 py-2"
                                                    style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Name:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <input required type="text" name="customer_name"
                                                            class="form-control px-1" style="height: 5px"
                                                            value="<?php echo $salespcard['fname']; ?>">
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2"
                                                    style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Email:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <input required type="email" name="customer_email"
                                                            class="form-control px-1" style="height: 5px"
                                                            value="<?php echo $salespcard['customer_email']; ?>">
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2"
                                                    style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Phone:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <input required type="tel" name="customer_phone"
                                                            class="form-control px-1" style="height: 5px"
                                                            value="<?php echo $salespcard['customer_phone']; ?>">
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mb-1 py-2"
                                                    style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Address:
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <input required type="tel" name="customer_address"
                                                            class="form-control px-1" style="height: 5px"
                                                            value="<?php echo $salespcard['customer_address']; ?>">
                                                    </div>
                                                </div>
                                                <!-- <div class="row align-items-center my-2 py-2"
                                                    style="background-color: #F9FAFB">
                                                    <div class="col-sm-4">
                                                        Current Payment
                                                    </div>
                                                    <div class="col-sm-8 detail-items">
                                                        <input type="number" id="payment_amount"
                                                            class="form-control px-1" style="height: 10px" value="">
                                                    </div>
                                                </div>
                                                <a href="addItem.php" class="d-block">
                                                    <button class="btn btn-block btn-success border-light"><i
                                                            class="fa fa-check mr-2"></i>
                                                        Submit Payment
                                                    </button>
                                                </a> -->
                                            </div>
                                            <div class="col-lg-8" style="background: #F3F4F6;">
                                                <div class="row justify-content-center py=">
                                                    <div class="col-sm" style='font-size: 17px; line-height: 1.7rem;'>
                                                        <div class="row text-center">
                                                            <h3 style="width: 100%;" class="text-center">
                                                                <span
                                                                    class="font-weight-bold"><?php echo strtoupper($card['item_description']); ?></span>
                                                            </h3>
                                                        </div>
                                                        <div class="row">
                                                            <a href="<?php echo 
                                                            // $pcard['image'];
                                                            '#' 
                                                            ?>" style="width: 100%;"
                                                                class=" d-flex justify-content-center">
                                                                <img height="200" src="<?php echo $pcard['image']; ?>"
                                                                    alt="" class="mt-3 mb-4 "
                                                                    style="mix-blend-mode: multiply !important;"></a>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                Amount:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <?php echo number_format($card['amount'], 2); ?>
                                                            </div>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                Expiry date:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <?php echo $card['expiry_date']; ?> days
                                                            </div>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                Purchased at:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <?php echo $card['location_description']; ?>
                                                            </div>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                Balance:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <?php echo number_format($salespcard['balance'], 2); ?>
                                                                <a href="#exampleModalLong" data-toggle="modal"
                                                                    data-target="#exampleModalLong"><i
                                                                        class="fa fa-list text-info"></i></a>
                                                            </div>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                Payment:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <input required type="number" name="payment_amount"
                                                                    id="payment_amount" step="0.01"
                                                                    class="form-control px-1" style="height: 10px"
                                                                    value="" onkeyup="check_balance(this)">
                                                            </div>
                                                        </div>
                                                        <div class=" d-flex justify-content-center align-items-center py-2"
                                                            style="background-color: #F9FAFB; border-top: 1px solid #DDD;">
                                                            <div class="col-sm-3 text-secondary text-capitalize">
                                                                FS Number:
                                                            </div>
                                                            <div class="col-sm-5 detail-items">
                                                                <input required type="text" name="fs_number"
                                                                    id="fs_number" step="0.01" class="form-control px-1"
                                                                    style="height: 10px" value=""
                                                                    onkeyup="check_fs_no(this)">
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
        </form>
        <!-- </div>
    </div> -->

    </section>
</div>
<?php } ?>

<script src="vendor/jquery/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/theme.js"></script>

<script>

$(window).on("load", function() {
    // setTimeout(function(){ 
    $('#exampleModalCenter').modal('toggle');
    //  }, 5000);

});
$(".inputs").keyup(function() {
    if (this.value.length == this.maxLength) {
        $(this).next('.inputs').focus();
    }
});

function findCard() {
	
    barcode = document.getElementById('barcode').value;
    pin1 = document.getElementById('pin1').value;
    pin2 = document.getElementById('pin2').value;
    pin3 = document.getElementById('pin3').value;
    pin4 = document.getElementById('pin4').value;
    pin = pin1.toString() + pin2.toString() + pin3.toString() + pin4.toString();

    console.log('pin: ' + pin + ' and barcode: ' + barcode);
    $.ajax({
        url: "addcards.php",
        data: {
            findpcard: true,
            barcode: barcode,
            pin: pin,
        },
        method: "POST",
        success: function(rt) {

            console.log(rt);
            var result = JSON.parse(rt);

            if (result.found) {
                // console.log(result.card);
                // $('#data-section').css('display', 'block');
                // $('#exampleModalCenter').modal('toggle');
                window.location = "pcardTransaction.php?barcode=" + barcode + "&pin=" + pin;
            } else {
                alert('not found');
            }
        }
    });
}

function resendSMS() {
		
	barcodes = document.getElementById('barcode').value;
	
	$.ajax({
		type: "POST",
		url: "createpCards.php",
		data: "pCardTransaction_qrcode=" + barcodes,
		success: function(response) {
			
			window.location = "pcardTransaction.php";
		}

	});
}

<?php if(isset($salespcard)){ ?>

function check_balance(elm) {
    balance = <?php echo $salespcard['balance']; ?>;
    if (elm.value > balance) {
        alert("The value Entered is Bigger than the balance " + balance);
        // $('#payment_amount').val(balance);
        $('#payment_amount').addClass("is-invalid");
        $("#submit_btn_payment").prop('disabled', true);
    } else {
        $("#submit_btn_payment").prop('disabled', false);
        $('#payment_amount').removeClass("is-invalid");
    }
}

function check_fs_no(elm) {
    if (elm.value.empty) {
        alert("You must provide FS number! ");
        // $('#payment_amount').val(balance);
        $("#submit_btn_payment").prop('disabled', true);
    } else {
        $("#submit_btn_payment").prop('disabled', false);
    }
}

<?php } ?>


</script>