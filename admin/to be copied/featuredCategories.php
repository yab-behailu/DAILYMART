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

$product = find_all_product_group();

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
</style>
<section role="main" class="content-body card-margin"
    style="padding-right: 15px !important; padding-left: 20px !important;">
    <header class="page-header bg-dark">
        <h2>Featured Categories</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>Featured Categories</span></li>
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
                            <a href="addFeaturedCategories.php">
                                <button class="btn btn-success">
                                    <i class="fa fa-plus"></i>
                                    Add
                                </button>
                            </a>
                        </div>
                       
                        <h2 class="card-title ml-3">
                            Featured Categories List
                        </h2>
                    </div>
                </header>
                <div class="card-body bg-light">
                    <?php echo art_message(); ?>
                    <table class="table table-bordered table-striped table-responsive mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th>View Detail</th>
                                <th>product_id</th>
                                <th>Title</th>
                                <th>Banner Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = 1;
                            while ($row = sqlsrv_fetch_array($product, SQLSRV_FETCH_ASSOC)) { 
                                if($row['featured'] == 1) {
                                ?>
                                <tr class="">
                                    <td><a
                                            href="featuredDetails.php?id=<?php echo urldecode($row["product_Id"]);?>"><i
                                                class="fa fa-eye" style="color:black"></i></a></td>
                                    <td><?php echo $row['product_Id']; ?></td>
                                    <td><?php echo $row['title_en'] . '/' . $row['title_am']; ?></td>
                                    <td><a href="<?php echo $row['featured_image']; ?>" target="_blank"><img height="70" src="<?php echo $row['featured_image']; ?>" alt=""></a></td>
                                    <td>
                                        <a href="addFeaturedCategories.php?id=<?php echo urldecode($row["product_Id"]);?>&type=edit"><i class="fa fa-pencil text-success"></i></a>
                                        <a onclick="return confirm('Are you sure?');" href="uploadBanner.php?id=<?php echo urldecode($row["product_Id"]);?>&delete=1"><i class="fa fa-trash ml-1" style="color: red"></i></a>
                                    </td>
                                </tr>
                                <?php
                                }
                            } ?>
                        </tbody>
                    </table>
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
        "buttons": [{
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
            },
            {
                extend: 'colvis',
                text: '&#x2609; Show Columns ',
                className: 'btn btn-sm',
            }
        ],
    });
})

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