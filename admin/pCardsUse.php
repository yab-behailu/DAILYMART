<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("pcard used");
if (!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}
?>
<!-- <link rel="stylesheet" href="assets/DataTables/dataTables.min.css" /> -->
<!-- <link rel="stylesheet" href="assets/datatables-buttons/css/buttons.bootstrap4.min.css" /> -->
<?php


$card_item = find_all_pcard_use();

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
</style>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-5">
                        <img src="" alt="" id="cardImage" width="180" height="180">
                    </div>
                    <div class="col-7">
                        <div id="card_description" class="font-weight-bold"></div>
                        <div id="card_location" class="mt-2"></div>
                        <div id="card_amount" class="mt-2"></div>
                        <div id="card_expiry" class="mt-2"></div>
                        <div id="card_by" class="mt-2"></div>
                        <div id="card_at" class="mt-2"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div>
    </div>
</div>
<section role="main" class="content-body card-margin" style="padding-right: 15px !important; padding-left: 20px !important;">

    <header class="page-header bg-dark">
        <h2>pCards Use</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>pCards</span></li>
            </ol>
        </div>

    </header>

    <!-- start: page -->
    <style>
        h2 {
            display: inline-block !important;
        }
    </style>
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <div class="col-lg-6">
                            <a href="pCards.php">
                                <i class="fa fa-arrow-left ml-3"></i>
                            </a>
                            <h2 class="card-title ml-3">
                                pCards Used List
                            </h2>
                            <!-- <div class="card-actions"> -->


                        </div>
                        <div class="col-lg-6 pull-right">
                            <div class="">
                                <form action="usedcardPdf.php" class="form-inline" method="get">
                                    <?php $var = find_admin_by_admin_username($_SESSION['username']); ?>
                                    <div class="form-group col-lg-4">
                                        <input type="date" name="start_date" id="start_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <input type="date" name="end_date" id="end_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                                    </div>
                                    <input type="hidden" name="location" id="location" value="<?= $var['shop_location'] ?>">
                                    <a href="#" class='col-lg-4'>
                                        <!-- <a href="usedcardPdf.php?start_date=<?php echo urlencode($_GET["date"]); ?>&end_date=<?php echo urlencode($_GET["date"]); ?>&by=<?php echo urlencode($_GET["counted_by"]); ?>&location=<?php echo urlencode($_GET["location"]); ?>"> -->
                                        <button class="btn btn-sm btn-success">
                                            <i class="fa fa-print"></i>
                                            Print Report
                                        </button>
                                    </a>
                                </form>
                            </div>
                            <!-- <a href="javascript:void(processPrint());"><button><i class="fa fa-print"></i></button></a> -->
                            <!-- javascript:void(processPrint()); -->
                        </div>
                    </div>
                </header>
                <?php if (isset($_SESSION['flash_message'])) { ?>
                    <br>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <?= $_SESSION['flash_message'] ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php unset($_SESSION['flash_message']);
                } ?>
                <div class="card-body pt-0" style="zoom: 87%;">
                    <?php echo art_message(); ?>
                    <table class="table table-bordered table-striped table-sm mb-0 datatable" style="word-wrap: break-word;" id="datatable-tabletools">
                        <caption>Monthly savings</caption>
                        <!-- <table class="table table-bordered table-striped table-sm table-responsive mb-0" id="datatable-tabletools"> -->
                        <thead>
                            <tr>
                                <!-- <th>No.</th> -->
                                <th>Document No</th>
                                <th>Sales Doc No</th>
                                <th>Barcode</th>
                                <th>Used At</th>
                                <th>FS No</th>
                                <!-- <th>Item Image</th> -->
                                <th>Item Description</th>
                                <th>Customer Name</th>
                                <th>Customer Phone</th>
                                <th>Used Amount</th>
                                <th>Shop</th>
                                <!-- <th>Invoce Number</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = 1;
                            $i_ = 1;
                            while ($row = sqlsrv_fetch_array($card_item, SQLSRV_FETCH_ASSOC)) {

                                $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"];
                                // $created_by = find_admin_by_admin_id($row['created_by']);
                                $item = find_pcard_by_item_code($row["item_code"]);
                                $sales = find_sales_card_and_balance_by_user($row["sales_document_number"]);
                                // $item = find_pcard_by_item_code($row["item_code"]);
                                $ids = "c" . $row["id"];
                            ?>
                                <tr class="">
                                    <!-- <td><?php echo $i_;
                                                $i_++ ?></td> -->
                                    <td class="align-baseline"><?php echo $row["document_number"]; ?></td>
                                    <td class="align-baseline"><?php echo $row["sales_document_number"]; ?></td>
                                    <td class="align-baseline"><?php echo $sales["pCard_qrcode"]; ?></td>
                                    <td class="align-baseline"><?php echo date('Y-m-d', strtotime($date_created)); ?></td>
                                    <td class="align-baseline"><?php echo $row["FS_number"]; ?></td>
                                    <!-- <td class="align-baseline"><a href="<?php //echo $item['image']; 
                                                                                ?>" target="_blank"><img height="70" src="<?php //echo $item['image']; 
                                                                                                                                                    ?>" alt="" style="mix-blend-mode: multiply !important;"></a></td> -->
                                    <!-- <td class="align-baseline"><?php echo $row['item_description'] ?></td> -->
                                    <td class="align-baseline">
                                        <a type="button" style="cursor: pointer; font-weight: bold;" data-toggle="modal" data-target="#exampleModal" onclick="setvalues('<?php echo $row["item_description"]; ?>', '<?php echo number_format($item["amount"], 2); ?>' , '<?php echo $item["expiry_date"]; ?>' , '<?php echo $item['image']; ?>' , '<?php echo $row["item_code"]; ?>', '<?php echo $row['used_by']; ?>',  '<?php echo $date_created; ?>')">
                                            <u>
                                                <i class="fa fa-list mr-1" aria-hidden="true"></i>
                                                <?php echo $item['item_description'] ?>
                                            </u>
                                        </a>
                                    </td>
                                    <td class="align-baseline"><?php echo $row['Used_by_cust_name'] ?></td>
                                    <td class="align-baseline"><?php echo $row['used_by_cust_phone'] ?></td>
                                    <td class="align-baseline"><?php echo number_format($row["used_amount"], 2); ?></td>
                                    <td class="align-baseline"><?php echo $row["location_description"]; ?></td>
                                    <!-- <td class="align-baseline"><?php echo $row["sales_order_number"]; ?></td> -->

                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- end: page -->

    <!-- Modal-->
    <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <section class="card">
                        <header class="card-header">

                            <h2 class="card-title">Update Sales Status</h2>
                        </header>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-3 control-label text-lg-right pt-2">Status</label>

                                <div class="col-lg-9">
                                    <select name="con" id="status" data-plugin-selectTwo class="form-control populate" style="width: 100%">
                                        <option value='1'>Sold</option>
                                        <option value='0'>Not Sold</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_status" id="status_btn" onclick="saveStatus()" class="btn btn-success">Update Status
                    </button>
                    <button class="btn btn-info" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>

</section>
</div>

<input type="hidden" id="ca_name" value="">
<input type="hidden" id="ca_image" value="">
<input type="hidden" id="ca_location" value="">
<input type="hidden" id="ca_amount" value="">
<input type="hidden" id="ca_expiry" value="">
<input type="hidden" id="ca_by" value="">
<input type="hidden" id="ca_at" value="">

</section>


<!-- Vendor -->
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
<script src="vendor/jquery-cookie/jquery-cookie.js"></script>
<script src="master/style-switcher/style.switcher.js"></script>
<script src="vendor/popper/umd/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.js"></script>
<script src="vendor/common/common.js"></script>
<script src="vendor/nanoscroller/nanoscroller.js"></script>
<script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script src="vendor/jquery-placeholder/jquery-placeholder.js"></script>

<!-- Specific Page Vendor -->
<script src="vendor/select2/js/select2.js"></script>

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

<script type="text/javascript" language="JavaScript">
    function setvalues(description, amount, expiry, image, code, by, at) {
        console.log("setvalues");
        $("#ca_name").val(description);
        $("#ca_image").val(image);
        $("#ca_location").val(code);
        $("#ca_amount").val(amount);
        $("#ca_expiry").val(expiry);
        $("#ca_by").val(by);
        $("#ca_at").val(at);
    }

    $('#exampleModal').on('show.bs.modal', function(e) {
        console.log("modalopen");
        $("#exampleModalLabel").html($("#ca_name").val());
        $("#card_description").html($("#ca_name").val());
        $("#card_location").html("Card Item Code: " + $("#ca_location").val());
        $("#card_amount").html("Card Amount: " + $("#ca_amount").val());
        $("#card_expiry").html("Card Expiry: " + $("#ca_expiry").val() + " Days");
        $("#card_by").html("Transfer by: " + $("#ca_by").val());
        $("#card_at").html("Transfer at: " + $("#ca_at").val());
        $("#cardImage").prop('src', $("#ca_image").val());
    });

    $(document).ready(function() {
        // console.log("JQuery Loaded");
        $('#datatable-tabletools').dataTable({
            "buttons": [{
                    extend: 'excelHtml5',
                    text: '&#x2637; Export to Excel',
                    className: 'btn btn-dark btn-sm',
                    exportOptions: {
                        orthogonal: 'sort',
                        // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
                        columns: [0, ':visible']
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
    });
</script>
<!-- Specific Page Vendor -->
<script src="vendor/pnotify/pnotify.custom.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>
    function pcards_id(id) {
        document.cookie = "pCardSales_Id=" + id;
    }

    function saveStatus() {

        var cards_id = "";

        var allcookies = document.cookie;

        // Get all the cookies pairs in an array
        cookiearray = allcookies.split(';');

        // Now take key value pair out of this array
        for (var i = 0; i < cookiearray.length; i++) {
            name = cookiearray[i].split('=')[0].toString().trim();
            value = cookiearray[i].split('=')[1];

            if (name == "pCardSales_Id") {
                cards_id = value.toString();
            }
        }

        var status = $('#status').val();


        $.ajax({
            type: "POST",
            url: "createpCards.php",
            data: "pCardSales_Id=" + cards_id + "&status=" + status,
            success: function(response) {
                window.location = "pCardsSales.php";
            }

        });
    }


    // $(document).ready(function() {
    //     $('#datatable-tabletools').dataTable({
    //         "buttons": [
    //             {
    //                 extend: 'excelHtml5',
    //                 text: '&#x2637; Export to Excel',
    //                 className: 'btn btn-dark btn-sm',
    //                 exportOptions: {
    //                     orthogonal: 'sort',
    //                     // columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 ]
    //                     columns: [0, ':visible']
    //                 },
    //                 customizeData: function(data) {
    //                     for (var i = 0; i < data.body.length; i++) {
    //                         for (var j = 0; j < data.body[i].length; j++) {
    //                             data.body[i][j] = '\u200C' + data.body[i][j];
    //                         }
    //                     }
    //                 }
    //             },
    //             {
    //                 extend: 'colvis',
    //                 text: '&#x2609; Show Columns ',
    //                 className: 'btn btn-sm',
    //             }
    //         ],
    //     });
    // })
    (function(i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function() {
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
<script src="js/examples/examples.notifications.js"></script>
</body>

</html>