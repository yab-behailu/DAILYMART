<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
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
		$from_b_descr = ($_POST["from_b"]=="head01")?"Head Office":find_shop_by_id($_POST["from_b"])["title_en"];
		$to_b_code = $_POST["to_b"];
		$to_b_descr = ($_POST["to_b"]=="head01")?"Head Office":find_shop_by_id($_POST["to_b"])["title_en"];
		$result = false;
		
		foreach($_POST['item'] as $item_id) {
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
		if($result){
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
</style>
<section role="main" class="content-body card-margin"
    style="padding-right: 15px !important; padding-left: 20px !important;">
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
                    <form class="form-horizontal form-bordered" action="#" method="post"
                        enctype="multipart/form-data" id="form">
                        <div class="form-group row">
							<div class="col-lg-6">
								<h4 class="ml-5"><strong>Item</strong></h4>
								<div class="form-group row">
									<label class="col-lg-4 control-label text-lg-right pt-2">Select Item</label>
									
									<div class="col-lg-8">
										<!-- <input type="text" name="category" class="form-control" required /> -->
										<select name="item[]" class="form-control populate" data-plugin-selectTwo required multiple>
											<option value="" disabled selected>Select Item</option>
											<?php
												while ($row = sqlsrv_fetch_array($pcard, SQLSRV_FETCH_ASSOC)) {
													?>
											<option value="<?php echo $row["id"] ?>"><?php echo $row["item_description"]  ." / ".$row["pCard_coupon"] ." / ".$row["pCard_qrcode"] ; ?></option>
											<?php
												}
												?>
										</select>
									</div>
									
								</div>
							</div>
							
							<div class="col-lg-6">
								<h4 class="ml-5"><strong>Branch/Shop</strong></h4>
								<div class="form-group row">
									<label class="col-lg-4 control-label text-lg-right pt-2">From Branch/Shop</label>

									<div class="col-lg-8">
										<select name="from_b" class="form-control populate" data-plugin-selectTwo required>
											<option value="" disabled selected>Select Branch/Shop</option>
											<option value="head01" >Head Office</option>
											<?php
												while ($row = sqlsrv_fetch_array($shop, SQLSRV_FETCH_ASSOC)) {
													?>
											<option value="<?php echo $row["location_code"]; ?>"><?php echo $row["title_en"] ; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								
								<div class="form-group row">
									<label class="col-lg-4 control-label text-lg-right pt-2">To Branch/Shop</label>

									<div class="col-lg-8">
										<!-- <input type="text" name="category" class="form-control" required /> -->
										<select name="to_b" class="form-control populate" data-plugin-selectTwo required>
											<option value="" disabled selected>Select Branch/Shop</option>
											<option value="head01" >Head Office</option>
											<?php
												while ($row = sqlsrv_fetch_array($shop1, SQLSRV_FETCH_ASSOC)) {
													?>
											<option value="<?php echo $row["location_code"]; ?>"><?php echo $row["title_en"] ; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								
							</div>
						</div>
						
                        <div class="row justify-content-center py-2 my-3" style="margin-left:25%">
                            <input type="submit" value="Transfer pCard" name="transferpcard" class="btn btn-success elevate">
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

</body>

</html>