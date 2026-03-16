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

    $card = find_pcard_purchase_by_barcode($barcode);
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
                    <div class="mt-4">
                    <a href="changeCardValues.php" class="text-success ">
                        <i class="fa fa-warning mr-1"></i>
                        No Pin
                    </a>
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
    
    ?>

    <div class="text-center">The system is under maintenance. Please try again later.</div>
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
                window.location = "pcardTransaction.php?barcode=" + barcode;
            } else {
                alert('not found');
            }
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