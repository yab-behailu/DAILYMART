<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in()
?>
<?php
include_once("header.php");

if (isset($_SESSION["username"])) {
    $user = find_admin_by_admin_username($_SESSION["username"]);
}
$shops = find_all_sales_locations();
// $shops = find_all_operating_shops();
$categories = find_all_Category();

$shop_selected = $_GET['shop'];
$category_selected = $_GET['category'];
$product_selected = $_GET['product'];

$product_group = find_product_group_by_category_id($category_selected);

$top_customers = find_top_customers_filter($shop_selected, $category_selected, $product_selected);
?>
<!-- <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css"> -->
<link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
<link rel="stylesheet" href="assets/libs/css/style.css">
<!-- <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css"> -->
<link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
<link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
<link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
<link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
<link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.6.0/gsap.min.js"></script>
<style>
    .elevate {
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
    }

    .list-group {
        max-height: 150px;
        min-height: 150px;
        margin-bottom: 30px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }

    .dt-buttons {
        float: left;
    }
</style>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Sales Report</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="padding-right: 50px">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Sales Report</span></li>
            </ol>
        </div>
    </header>
    <!-- Colorlib is the original author of part of the following template. -->
    <div class="container justify-content-center" style="background: white !important; margin-top: 0px;">

        <div class="row head1 pl-4  border-bottom mb-2" style="margin-bottom: -25px;">
            <h1 class="col-9 blockquote pt-4">Top Customer Overview - by Sales</h1>
            <div class="col-3 border-left">
                <div class="row pl-3 pt-4">
                    Dates: 07/01/16..12/31/16
                </div>
                <div class="row pl-3">
                    Run Date: 2/9/2021
                </div>
            </div>
        </div>

        <div class="container ">
            <!-- <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseFilter"
                aria-expanded="false" aria-controls="collapseFilter">
                <i class="fa fa-filter" aria-hidden="true"></i>
                <span> Filter Table</span>
            </button> -->
            <!-- <div class="collapse " id="collapseFilter"> -->
            <div class="row justify-content-center mb-0 ">
                <div class="col-md-3 ">
                    <div class="">
                        <h5 class="card-header" style="padding: 8px 15px">Shop</h5>
                        <div style="padding: 8px 8px">
                            <div class="list-group border-bottom" id="list-tab" role="tablist">
                                <a class="list-group-item list-group-item-action <?php if($shop_selected == -1) {?> active <?php } ?>"
                                    id="all" data-toggle="list" href="#list-home" role="tab" aria-controls="home"
                                    onclick="filterReport(-1, '<?php echo $category_selected; ?>', '<?php echo $product_selected; ?>');">
                                    <?php if($shop_selected == -1) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    All
                                </a>
                                <?php  
                                $count = 0;
                                while ($row = sqlsrv_fetch_array($shops, SQLSRV_FETCH_ASSOC)) { ?>
                                <a class="list-group-item list-group-item-action <?php if($shop_selected == $row['location_code']) {?> active <?php } ?>"
                                    id="<?php echo $row['location_code'] ?>" data-toggle="list" href="#list-home"
                                    role="tab" aria-controls="home"
                                    onclick="filterReport('<?php echo $row['location_code'] ?>', '<?php echo $category_selected; ?>', '<?php echo $product_selected; ?>')">
                                    <?php if($shop_selected == $row['location_code']) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    <?php echo $row['location_name'] ?>
                                </a>
                                <?php 
                                    $count ++;
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <h5 class="card-header" style="padding: 8px 15px">Category</h5>
                        <div style="padding: 8px 8px">
                            <div class="list-group border-bottom" id="list-tab" role="tablist">
                                <a class="list-group-item list-group-item-action <?php if($category_selected == -1) { ?> active <?php } ?>"
                                    id="all" data-toggle="list" href="#list-home" role="tab" aria-controls="home"
                                    onclick="filterReport('<?php echo $shop_selected; ?>', -1, '<?php echo $product_selected; ?>')">
                                    <?php if($category_selected == -1) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    All
                                </a>
                                <?php  
                                    $count = 0;
                                    while ($row = sqlsrv_fetch_array($categories, SQLSRV_FETCH_ASSOC)) { ?>
                                <a class="list-group-item list-group-item-action <?php if($category_selected == $row['category_id']) { ?> active <?php } ?>"
                                    id="<?php echo $row['category_id'] ?>" data-toggle="list" href="#list-home"
                                    role="tab" aria-controls="home"
                                    onclick="filterReport('<?php echo $shop_selected; ?>', '<?php echo $row['category_id']; ?>', '<?php echo $product_selected; ?>')">
                                    <?php if($category_selected == $row['category_id']) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    <?php echo $row['title_en'] ?>
                                </a>
                                <?php 
                                    $count ++;
                                    } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <h5 class="card-header" style="padding: 8px 15px">Product Group</h5>
                        <div style="padding: 8px 8px">
                            <div class="list-group border-bottom" id="list-tab" role="tablist">
                                <a class="list-group-item list-group-item-action <?php if($product_selected == -1) { ?> active <?php } ?>"
                                    id="all" data-toggle="list" href="#list-home" role="tab" aria-controls="home"
                                    onclick="filterReport('<?php echo $shop_selected; ?>', '<?php echo $category_selected; ?>', -1)">
                                    <?php if($product_selected == -1) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    All</a>
                                <?php  
                                    $count = 0;
                                    while ($row = sqlsrv_fetch_array($product_group, SQLSRV_FETCH_ASSOC)) { ?>
                                <a class="list-group-item list-group-item-action <?php if($product_selected == $row['product_Id']) { ?> active <?php } ?>"
                                    id="<?php echo $row['product_Id'] ?>" data-toggle="list" href="#list-home"
                                    role="tab" aria-controls="home"
                                    onclick="filterReport('<?php echo $shop_selected; ?>', '<?php echo $category_selected; ?>', '<?php echo $row['product_Id']; ?>')">
                                    <?php if($product_selected == $row['product_Id']) { ?>
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <?php } else {?>
                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                    <?php } ?>
                                    <?php echo $row['title_en'] ?></a>
                                <?php 
                                    $count ++;
                                    } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- </div> -->
            <div class="row justify-content-center">
                <div class="col-10 pt-0 mt-0">

                    <table class="table table-bordered table-striped " id="datatable-tabletools">
                        <thead class="thead-dark">
                            <tr class="border-0">
                                <th class="border-0">#</th>
                                <th class="border-0">Customer No.</th>
                                <th class="border-0">Customer Name</th>
                                <th class="border-0">Sales Amount</th>
                                <th class="border-0">Contribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count_o = 1;
                            while ($row = sqlsrv_fetch_array($top_customers, SQLSRV_FETCH_ASSOC)) {
                                //     if($count_o == 6) {
                                    //         break;
                                    //     }
                                    //     $status = find_single_status_by_code($row['status']);
                                    //     $status_name = (trim($row['delivery_method']) != "Deliver") ? $status['name_pick'] : $status['name_deliver'];
                                    //     $hasImage = check_item_has_image($row["item"], './user_images');
                                    //     $item_image =  "./user_images/placeholder.png";
                                    //     if ($hasImage) {
                                        //         $item_image = './user_images/' . $row["item"] . '.png';
                            //     }
                            ?>
                            <tr>
                                <td><?php echo $count_o; ?></td>
                                <td><?php echo $row['sell_to_customer_no']; ?> </td>
                                <td><?php echo $row['sell_to_customer_name']; ?> </td>
                                <td><?php echo $row['amount']; ?></td>
                                <td><?php echo number_format($row['contribution'], 2) . ' %'; ?></td>
                            </tr>
                            <?php 
                            $count_o ++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-top: 50px; margin-bottom: 50px">
            <hr>
        </div>
        <!-- <div style="margin-top: 500px; margin-bottom: 50px">
            <hr>
        </div> -->
    </div>


    <!-- end: page -->
</section>
</div>

</section>

<!-- jquery 3.3.1 -->
<script src="vendor/bootstrap/js/bootstrap.js"></script>
<script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
<!-- bootstap bundle js -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
<!-- slimscroll js -->
<script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
<!-- main js -->
<script src="assets/libs/js/main-js.js"></script>


<!-- Vendor -->
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
<script src="vendor/jquery-cookie/jquery-cookie.js"></script>
<script src="master/style-switcher/style.switcher.js"></script>
<script src="vendor/popper/umd/popper.min.js"></script>
<script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="vendor/common/common.js"></script>
<script src="vendor/nanoscroller/nanoscroller.js"></script>
<script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script src="vendor/jquery-placeholder/jquery-placeholder.js"></script>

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
<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>
function filterReport(shop, category, product) {
    window.location.href = 'report.php?shop=' + shop + '&category=' + category + '&product=' + product;
}
</script>
<script>
$(document).ready(function() {
    $('#datatable-tabletools').dataTable({
        "iDisplayLength": 10,
        // "scrollY": "700px",
        'dom': '<"top"f>rt<"bottom"ilp><"clear">',
        "buttons": [{
                extend: 'excelHtml5',
                text: '&#x2637; Export to Excel',
                className: 'btn btn-dark btn-sm',
                filename: 'Top Customer Report - Dailymart',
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
        // buttons: [
        //     'copy', 'excel', 'pdf'
        // ]
    });

});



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
<style>
#ChartistCSSAnimation .ct-series.ct-series-a .ct-line {
    fill: none;
    stroke-width: 4px;
    stroke-dasharray: 5px;
    -webkit-animation: dashoffset 1s linear infinite;
    -moz-animation: dashoffset 1s linear infinite;
    animation: dashoffset 1s linear infinite;
}

#ChartistCSSAnimation .ct-series.ct-series-b .ct-point {
    -webkit-animation: bouncing-stroke 0.5s ease infinite;
    -moz-animation: bouncing-stroke 0.5s ease infinite;
    animation: bouncing-stroke 0.5s ease infinite;
}

#ChartistCSSAnimation .ct-series.ct-series-b .ct-line {
    fill: none;
    stroke-width: 3px;
}

#ChartistCSSAnimation .ct-series.ct-series-c .ct-point {
    -webkit-animation: exploding-stroke 1s ease-out infinite;
    -moz-animation: exploding-stroke 1s ease-out infinite;
    animation: exploding-stroke 1s ease-out infinite;
}

#ChartistCSSAnimation .ct-series.ct-series-c .ct-line {
    fill: none;
    stroke-width: 2px;
    stroke-dasharray: 40px 3px;
}

@-webkit-keyframes dashoffset {
    0% {
        stroke-dashoffset: 0px;
    }

    100% {
        stroke-dashoffset: -20px;
    }

    ;
}

@-moz-keyframes dashoffset {
    0% {
        stroke-dashoffset: 0px;
    }

    100% {
        stroke-dashoffset: -20px;
    }

    ;
}

@keyframes dashoffset {
    0% {
        stroke-dashoffset: 0px;
    }

    100% {
        stroke-dashoffset: -20px;
    }

    ;
}

@-webkit-keyframes bouncing-stroke {
    0% {
        stroke-width: 5px;
    }

    50% {
        stroke-width: 10px;
    }

    100% {
        stroke-width: 5px;
    }

    ;
}

@-moz-keyframes bouncing-stroke {
    0% {
        stroke-width: 5px;
    }

    50% {
        stroke-width: 10px;
    }

    100% {
        stroke-width: 5px;
    }

    ;
}

@keyframes bouncing-stroke {
    0% {
        stroke-width: 5px;
    }

    50% {
        stroke-width: 10px;
    }

    100% {
        stroke-width: 5px;
    }

    ;
}

@-webkit-keyframes exploding-stroke {
    0% {
        stroke-width: 2px;
        opacity: 1;
    }

    100% {
        stroke-width: 20px;
        opacity: 0;
    }

    ;
}

@-moz-keyframes exploding-stroke {
    0% {
        stroke-width: 2px;
        opacity: 1;
    }

    100% {
        stroke-width: 20px;
        opacity: 0;
    }

    ;
}

@keyframes exploding-stroke {
    0% {
        stroke-width: 2px;
        opacity: 1;
    }

    100% {
        stroke-width: 20px;
        opacity: 0;
    }

    ;
}
</style>
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>

<script src="js/examples/examples.charts.js"></script>
</body>

<!-- Mirrored from preview.oklerthemes.com/porto-admin/2.0.0/ui-elements-charts.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 17 Feb 2018 14:39:20 GMT -->

</html>