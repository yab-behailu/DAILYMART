

<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();

$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("Sales Amount Report");
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}
?>
<?php
/**if(!isset($_POST['sms_status']) ){
    $item = find_all_sms();
}
else if(isset($_POST['sms_status'])){
	$item = find_sms_by_posts($_POST['sms_status'],$_POST['start_date'],$_POST['end_date']);
} **/
if(!isset($_GET['start_date']) ) {
    $item = fetch_sales_amount();
	
}
else if(isset($_GET['start_date'])) {
	$item = fetch_sales_amount_by_date($_GET['start_date'],$_GET['end_date']);
} 
/**else if(isset($_POST['category']) && !isset($_POST['product_group'])){
    $item = find_item_by_category_id($_POST['category']);
    $product_group = find_product_group_by_category_id($_POST['category']);
}
else if(isset($_POST['product_group']) && !isset($_POST['brand'])){
    $item = find_item_by_product_group_id($_POST['product_group']);
    $product_group = find_product_group_by_category_id($_POST['category']);
    $brand = find_brand_by_product_id($_POST['product_group']);
}
else if(isset($_POST['brand'])){
    $item = find_item_by_brand_id($_POST['brand']);
    $product_group = find_product_group_by_category_id($_POST['category']);
    $brand = find_brand_by_product_id($_POST['product_group']);
}**/
//$category = find_all_Category();
$k = 1;
/**if(!isset($_POST['sms_status']) ){
    include_once("header.php");
}  **/
if(!isset($_GET['start_date']) || isset($_GET['start_date']) ) {
    include_once("header.php");
}  
//if(isset($_POST['submit']){
//}

//$all_uom = find_all_uom();

?>

<div id="mainbody">
<section role="main" class="content-body" >
    <header class="page-header">
	   
        <h2>Sales Report</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Sales Report </span>
				
				</li>
            </ol>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col">
            <section class="card">
                <header class="card-header">
             <!--   <div class="card-actions">

                    <div class="row">
                        <div class="col-sm-3">
                                <div class="mb-3">
                                        <button class="btn btn-info" onclick="printItemWithBarcode()">Product Price <i class="fa fa-download"></i>
                                        </button>
                                </div>
                        </div>
                            <div class="col-sm-5">
                                <div class="mb-3">
                                    <button class="btn btn-info" onclick="printItemWithImage()">Item with Image/Barcode <i class="fa fa-download"></i>
                                    </button>
                                </div>
                            </div>
                        <div class="col-sm-4">
                            <div class="mb-3">
                                    <button class="btn btn-info" onclick="exportItems()">Export to Excel <i class="fa fa-download"></i>
                                    </button>
                            </div>
                        </div>
                    </div>

                    </div>  -->

                    <h2 class="card-title">Sales Report  </h2> 
 				
                </header>
                <div class="card-body">
                    <?php echo art_message();
                    ?>
					<div id="dv_loading" style="height:40px;text-align:center;"><img src="../img/loading-green.gif" style="height:40px;"  /></div>
					<div style="font-size:14px; color:#f4873d; font-weight:bold; display:flex;
                    justify-content:center;
                    align-items:center; margin-bottom:20px;" class="row">
   
					<?php echo "SHOP: ".sales_report_branch()["location_name"]; ?>
					</div>
                    <div class="row" >
                        <div class="col-sm-3" >
                            
                        </div>
                     <!--   <div class="col-sm-3">
                            <div class="form-group mb">
                                <select class="form-control" id="sel2" name="product_group" onchange="changeFilter2()">
                                    <option value="All" disabled hidden selected>Select Product Group</option>
                                    <?php if(isset($_POST['category']) || isset($_POST['product_group'])) { ?>
                                    <option value="All" <?php if(isset($_POST['product_group'])) { if($_POST['product_group'] == "All") { echo 'selected';} } ?>>All</option>
                                    <?php while ($row = sqlsrv_fetch_array($product_group, SQLSRV_FETCH_ASSOC)) { ?>
                                    <option value="<?php echo $row["product_Id"]; ?>"
                                    <?php if(isset($_POST['product_group'])) { if($_POST['product_group'] == $row["product_Id"]) { echo 'selected';} }?>>
                                    <?php echo $row["title_en"]; ?> </option>
                                    <?php } }?>
                                </Select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb">
                                <select class="form-control" id="sel3" name="brand" onchange="changeFilter3()">
                                    <option value="All" disabled hidden selected>Select Brand</option>
                                    <?php if(isset($_POST['brand']) || isset($_POST['product_group'])) { ?>
                                    <option value="All" <?php if(isset($_POST['brand'])) { if($_POST['brand'] == "All") { echo 'selected';} } ?>>All</option>
                                    <?php while ($row = sqlsrv_fetch_array($brand, SQLSRV_FETCH_ASSOC)) { ?>
                                    <option value="<?php echo $row["brand_id"]; ?>"
                                    <?php if(isset($_POST['brand'])) { if($_POST['brand'] == $row["brand_id"]) { echo 'selected';} }?>>
                                    <?php echo $row["title_en"]; ?> </option>
                                    <?php } }?>
                                </Select>
                            </div>
                        </div> -->
						<div class="col-md-3">
						<input type="text" id = "txt_start_date" class="form-control calendar"  placeholder="Start Date" />
						</div>
						<div class="col-md-3">
						<input type="text" id = "txt_end_date" class="form-control calendar"  placeholder="End Date"/>
						</div>
						<div class="col-sm-3">
                            <div class="mb-3">
                                    <button class="btn " onclick="reloadSalesReport()" style="color: #fff; background-color:#212529; ">Show Report  <i class="fa fa-refresh"></i>
                                    </button>
                            </div>
                        </div>
                        <!-- <div class="col-sm-1">
                            <input class="btn btn-success w-100" name="submit" type="submit" value="Submit"/>
                         </div> -->
                    </div>
                    <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">
                        <thead>
                        <tr>
                            <th>Posting Date</th>
                            <th>Branch</th>
                            <th>Cashier</th>
							<th>Cashier Name</th>
                            <th>Sales Amount</th>
							<th style="">Status</th>
                            
                            <!-- <th>Barcode</th> -->
							<?php if (trim($_SESSION["role"]) == "salessupervisor" || trim($_SESSION["role"]) == "admin") { ?>
                            <th>Confirm</th>
							<?php } ?>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
                           // $category = find_category_by_cat_id($row["category_id"]);
                           // $product_group = find_product_group_by_pro_id($row["product_id"]);
                           // $brand = find_brand_by_brand_id($row["brand_id"]);
							//$price = find_price_by_item_id($row["item_id"]);
                            ?>
                            <tr class="">
                                <td style="font-size:12px;"><?php echo $row["posting_date"]->format('Y-m-d H:i:s'); ?></td>
                                <td style="font-size:12px;"><?php echo $row["branch"]; ?></td>
                                <td style="font-size:12px;"><?php echo $row["cashier"]; ?></td>
								<td style="font-size:12px;"><?php echo find_cashier_name_by_cashier($row["cashier"])["cashier_name"]; ?></td>
                                <td style="font-size:12px;"><?php echo number_format($row["total_amount_after_vat"],2, '.', ','); ?></td>
								<td style="font-size:12px;"><label id="lbl_<?php echo $row["id"];?>"><?php echo $row["confirm"]; ?></label></td>
								<td>
								<?php if (trim($row["confirm"]) == "confirmed"){?>
								<input type="checkbox" onchange="ck_confirm(<?php echo $row["id"];?>  )" checked />
								<!--	<input type="checkbox" id="ck_unconfirm" name="ck_unconfirm"  > -->
								<?php } else { ?>
								<input type="checkbox" onchange="ck_confirm(<?php echo $row["id"];?> )"   />
								<!--	<a data-toggle="modal" data-target="#createModal"
                                       class="on-default edit-row"><i class="fa fa-send"></i></a>  -->
								<!--	<input type="checkbox" id="ck_confirm" name="ck_unconfirm" > -->
								<!--<label  onclick="resendSms(<?php echo $row['id']; ?>)"  ><i class="fa fa-send"  ></i></label>-->
									   
								<?php } ?>
								</td>
                               
                                <!-- <td><?php echo find_all_admin_by_id($row["created_by"])["user_name"]; ?></td> -->
                                <!-- <td>
                                    <img alt='testing' src='barcode.php?codetype=Code39&size=60&text=<?php echo $row["item_code1"]; ?>&print=true'/>

                                </td> -->
								<!--<?php if (trim($_SESSION["role"]) !== "salessupervisor") { ?>
                                <td class="actions">
                                    <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                    <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                    <a href="editItem.php?id=<?php echo urldecode($row["item_id"]); ?>"
                                       class="on-default edit-row"><i class="fa fa-pencil"></i></a>
                                    <a href="deleteItem.php?id=<?php echo $row["id"] . ''; ?>"
                                       onclick="return confirm('Are you sure?');" class="on-default remove-row"><i
                                            class="fa fa-trash-o"></i></a>
                                </td>
								<?php } else { ?>
								<td class="actions">
									<a href="editItem.php?id=<?php echo urldecode($row["item_id"]); ?>"
                                       class="on-default edit-row"><i class="fa fa-pencil"></i></a>
								</td>
								<?php } ?> -->
                            </tr>
                        <?php
                        } ?>
                        </tbody>
                    </table>
                </div>
				<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Sales Amount Report</h5>
                            <button type="button" class="close"  aria-label="Close" onclick="reloadSms()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
						<div id="dv_sms_feedback"> </div>
						<div style="text-align:center;"><input style="width: 100px" type="submit" name="submit" value="Ok" class="btn btn-success" onclick="reloadSms()"/></div>
                          <!--  <form class="form-horizontal form-bordered" method="post" action="#" enctype='multipart/form-data'>
                                <div class="form-group row mb-2">
                                    <label class="col-lg-2 control-label text-lg-right pt-2" for="uom">
                                        New UOM</label>

                                    <div class="col-lg-6">
                                        <select name="uom" data-plugin-selectTwo class="form-control populate" style="width: 175px" required>
											<option value="" selected disabled>Select UOM</option>
											<?php
												$count = 0;
												while ($uom = sqlsrv_fetch_array($all_uom, SQLSRV_FETCH_ASSOC)) { 
														?>
												<option value="<?php echo $role['uom_code'] ?>">
													<?php echo $uom['uom_code'] ?>
												</option>
											<?php 
													$count= 1;
												} 
												?>
												
										</select>
                                     </div>
                                    <div class="col-lg-3">
                                         <input style="width: 100px" type="" name="submit" value="change" class="btn btn-success"/>
                                     </div>

                        </div>

                                
                            </form>  -->
                        </div>
                        <div class="modal-footer">
                                <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                        </div>
                        </div>
                    </div>
				</div>
				<div class="modal fade" id="createModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Send Status</h5>
                            <button type="button" class="close"  data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
						<div>Invalid date!</div>
						
						</div>
						<div class="modal-footer">
                                <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                        </div>
						</div>
						</div>
				</div>
						<div class="modal fade" id="createModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Sms Send Status</h5>
                            <!--<button type="button" class="close"  data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                            </button>  -->
                        </div>
                        <div class="modal-body">
						<div>Sms Sending Please Wait...</div>
						
						</div>
						<div class="modal-footer">
                                <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                        </div>
						</div></div></div>
            </section>
        </div>
    </div>

    </section>
	
    </div>

</section>
</div>
<link rel="stylesheet" type="text/css" href="vendor/jquery-ui-1.10.4.custom.css"/> 
<!-- Vendor -->
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery-ui.js"></script>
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
<script src="vendor/select2/js/select2.js"></script>
<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/media/js/dataTables.bootstrap4.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/dataTables.buttons.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.html5.min.js"></script>
<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.print.min.js"></script>
<script src="vendor/datatables/extras/TableTools/JSZip-2.5.0/jszip.min.js"></script>
<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/pdfmake.min.js"></script>
<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.colVis.min.js"></script>
<script>
    $(document).ready(function() {
        $('#datatable-tabletools').dataTable({
            "buttons": [
              /**  {
                    extend: 'excelHtml5',
                    text: '&#x2637; Export to Excel',
                    className: 'btn btn-dark btn-sm',
                    exportOptions: {
                        orthogonal: 'sort',
                        // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
                        columns: [':visible']
                    },
                    customizeData: function(data) {
                        for (var i = 0; i < data.body.length; i++) {
                            for (var j = 0; j < data.body[i].length; j++) {
                                data.body[i][j] = '\u200C' + data.body[i][j];
                            }
                        }
                    }
                }, **/
				{
            extend: 'pdfHtml5',
            text: 'Print PDF',
			className: 'btn btn-dark btn-sm',
            exportOptions: {
				columns: [ 0, 1, 2, 3, 4, 5 ],
                modifier: {
                    page: 'current'
                }
            }
        },
                {
                    extend: 'colvis',
                    text: '&#x2609; Show Columns ',
                    className: 'btn btn-sm',
                }
				
            ],
        });
		
	$('#dv_loading').hide();

    })  
</script>
<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>          
(function (i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function () {
            (i[r].q = i[r].q || []).push(arguments)
        }, i[r].l = 1 * new Date();
        a = s.createElement(o), m = s.getElementsByTagName(o)[0];
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m)
    })(window, document, 'script', '../../../www.google-analytics.com/analytics.js', 'ga');
    ga('create', 'UA-42715764-8', 'auto');
    ga('send', 'pageview');        
</script>
<!-- Examples -->
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
<script>
$('.calendar').datepicker(); 
</script>
<script> 

function reloadSms() {
	$('#createModal').modal('hide');
	var sel = document.getElementById("slc_sms_status");
    var sms_status= sel.options[sel.selectedIndex].value;
	var start_date = $('#txt_start_date').val();
	var end_date = $('#txt_end_date').val();

 //$('#createModal').modal('show');
 if(start_date=="" || end_date==""){
	
	 $('#createModal2').modal('show'); 
	
 }else{
	   

              //$("#mainbody").html(resp);
			//header("Location: smsStatus.php?sms_status="+sms_status+"&start_date="+start_date+"&end_date="+end_date+"");
           window.location.href = "smsStatus.php?sms_status="+sms_status+"&start_date="+start_date+"&end_date="+end_date+"";
      
 }
 
}
function reloadSalesReport(){
	var start_date = $('#txt_start_date').val();
	var end_date = $('#txt_end_date').val();
	if(start_date=="" || end_date==""){
	
	 $('#createModal2').modal('show'); 
	
 }else{
	   

              //$("#mainbody").html(resp);
			//header("Location: smsStatus.php?sms_status="+sms_status+"&start_date="+start_date+"&end_date="+end_date+"");
           window.location.href = "sales_amount_confirm.php?&start_date="+start_date+"&end_date="+end_date+"";
      
 }
	
}
<?php if(isset($_GET['start_date']) ){ ?>
    $('#txt_start_date').val("<?php echo $_GET['start_date']; ?>");
	$('#txt_end_date').val("<?php echo $_GET['end_date']; ?>");
<?php } ?>
function ck_confirm(id){
	//alert("hello");
	prev_status = $('#lbl_'+id).html().trim();
	
	if(prev_status == 'confirmed'){
		$('#lbl_'+id).html("not confirmed");
		status = "not confirmed";
		
	}else{
		$('#lbl_'+id).html("confirmed");
		status = "confirmed";
		
	}
	url = "confirmSales.php";
	
	$.post(url, {id:id, status:status} , function(data){
		
	
		
	});
}



function resendSms(id){
	
	//$.ajax({
    //        url: "resendSms.php",
    //        data: {id: id},
    //        method: "POST",
    //        success: function (rt) {
              
    //           $('#dv_sms_feedback').html(rt);
	//		   $('#createModal').modal('show');
                
				
    //        }
    //    });
	$('#createModal3').modal('show');
	url = "resendSms.php";
	
	$.post(url, {id:id} , function(data){
		url_status = "getSmsStatus.php";
		$.post(url_status, {id:id}, function(sts){
			$('#createModal3').modal('hide');
			$('#dv_sms_feedback').html(sts);
            $('#createModal').modal('show');
			
		});
		
	});

}
function changeFilter(){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    $.ajax({
            url: "item.php",
            data: {category: category},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#mainbody").html(resp);
				
            }
        });
}
function changeFilter2(){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    var sel2 = document.getElementById("sel2");
    var product_group = sel2.options[sel2.selectedIndex].value;

    $.ajax({
            url: "item.php",
            data: {category: category, product_group: product_group},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#mainbody").html(resp);
            }
        });
}
function changeFilter3(){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    var sel2 = document.getElementById("sel2");
    var product_group= sel2.options[sel2.selectedIndex].value;

    var sel3 = document.getElementById("sel3");
    var brand = sel3.options[sel3.selectedIndex].value;


    $.ajax({
            url: "item.php",
            data: {category: category, product_group: product_group, brand: brand},
            method: "POST",
            success: function (rt) {
                var resp = $.trim(rt);

                $("#mainbody").html(resp);
            }
        });
}

function printItemWithBarcode (){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    var sel2 = document.getElementById("sel2");
    var product_group= sel2.options[sel2.selectedIndex].value;

    var sel3 = document.getElementById("sel3");
    var brand = sel3.options[sel3.selectedIndex].value;
    
    window.location.href = "printItemBarcode.php?category=" + category+"&product_group="+product_group+"&brand="+brand;

}

function printItemWithImage (){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    var sel2 = document.getElementById("sel2");
    var product_group= sel2.options[sel2.selectedIndex].value;

    var sel3 = document.getElementById("sel3");
    var brand = sel3.options[sel3.selectedIndex].value;
    
    window.location.href = "printItemImage.php?category=" + category+"&product_group="+product_group+"&brand="+brand;

}

function exportItems (){
    var sel = document.getElementById("sel1");
    var category= sel.options[sel.selectedIndex].value;

    var sel2 = document.getElementById("sel2");
    var product_group= sel2.options[sel2.selectedIndex].value;

    var sel3 = document.getElementById("sel3");
    var brand = sel3.options[sel3.selectedIndex].value;
    
    window.location.href = "exportItems.php?category=" + category+"&product_group="+product_group+"&brand="+brand;

}

</script>

</body>

</html>