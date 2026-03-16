<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in()
?>
<?php
global $header_collapsed_section;
$header_collapsed_section = "order";
include_once("header.php");
$balance = "";
$balances = "";
$total = "";
$all_customers = find_count_customers();
$validated_customers = find_validated_customer_count();
$all_items = find_items_count();
$new_items = find_latest_items_count();
$all_orders = find_orders_count();
$delivered_orders = find_delivered_orders_count();
$new_orders = find_new_orders_count();
$short_orders = find_short_orders_count();
$top_customers = find_top_customers();
$top_sold_items = find_top_sold_items();
$top_sold_items_by_cat = find_top_sold_items_by_category();
$user = null;
if (isset($_SESSION["username"])) {
    $user = find_admin_by_admin_username($_SESSION["username"]);
}
$orders = find_all_order();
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
.elevate:hover {
    box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}
</style>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Dashboard</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="padding-right: 50px">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Dashboard</span></li>
            </ol>
        </div>
    </header>
    <!-- Colorlib is the original author of the following template. -->
    <div class="dashboard-ecommerce" style="margin-top: -30px;">
        <div class="container-fluid dashboard-content ">
            <div class="ecommerce-widget">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <div class="card border-3 border-top border-top-primary elevate">
                            <div class="card-body">
                                <h5 class="text-muted">Total Online Orders</h5>
                                <div class="metric-value d-inline-block">
                                    <h1 class="mb-1"><?php echo $all_orders ?? 0; ?></h1>
                                </div>
                                <div class="metric-label d-inline-block float-right text-info mt-2 font-weight-bold">
                                    <i class="fa fa-suitcase" style="font-size: 25px;"></i>
                                </div>
                                <div id="sparkline-revenue"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="neworders.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">New Online Orders</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $new_orders ?? 0; ?></h1>
                                    </div>
                                    <div
                                        class="metric-label d-inline-block float-right text-warning mt-2 font-weight-bold">
                                        <i class="fa fa-dot-circle-o" style="font-size: 25px;"></i>
                                    </div>
                                    <div id="sparkline-revenue3"></div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="deliveredorders.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">Delivered Online Orders</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $delivered_orders ?? 0; ?></h1>
                                    </div>
                                    <div
                                        class="metric-label d-inline-block float-right text-success mt-2 font-weight-bold">
                                        <i class="fa fa-check-circle-o" style="font-size: 25px;"></i>
                                    </div>
                                    <div id="sparkline-revenue2"></div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="shorterorders.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">Short Orders</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $short_orders ?? 0; ?> <span class="text-sm">items</span></h1>
                                    </div>
                                    <div
                                        class="metric-label d-inline-block float-right text-danger mt-2 font-weight-bold">
                                        <i class="fa fa-warning" style="font-size: 25px;"></i>
                                    </div>
                                    <div id="sparkline-revenue4"></div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="customer.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">All Customers</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $all_customers ?? 0; ?></h1>
                                    </div>
                                    <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                        <!-- <i class="fa fa-fw fa-arrow-up"></i> -->
                                        <i class="fa fa-user" style="font-size: 25px;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="customer.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">Verified Customers</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $validated_customers ?? 0; ?></h1>
                                    </div>
                                    <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                        <i class="fa fa-vcard" style="font-size: 25px;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="item.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">All Items</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $all_items ?? 0; ?></h1>
                                    </div>
                                    <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                        <i class="fa fa-list-ul" style="font-size: 25px;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <a href="item.php">
                            <div class="card border-3 border-top border-top-primary elevate">
                                <div class="card-body">
                                    <h5 class="text-muted">New Items</h5>
                                    <div class="metric-value d-inline-block">
                                        <h1 class="mb-1"><?php echo $new_items ?? 0; ?></h1>
                                    </div>
                                    <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                        <i class="fa fa-list-ul" style="font-size: 25px;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row position-relative">
                    <div class="col-xl-9 col-lg-12 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Recent online orders</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="bg-light">
                                            <tr class="border-0">
                                                <th class="border-0">#</th>
                                                <th class="border-0">Image</th>
                                                <th class="border-0">Item Name</th>
                                                <th class="border-0">Item Id</th>
                                                <th class="border-0">Quantity</th>
                                                <th class="border-0">Unit Price</th>
                                                <th class="border-0">Total Price</th>
                                                <th class="border-0">Customer</th>
                                                <th class="border-0">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count_o = 1;
                                            while ($row = sqlsrv_fetch_array($orders, SQLSRV_FETCH_ASSOC)) {
                                                if($count_o == 6) {
                                                    break;
                                                }
                                                $status = find_single_status_by_code($row['status']);
                                                $status_name = (trim($row['delivery_method']) != "Deliver") ? $status['name_pick'] : $status['name_deliver'];
                                                $hasImage = check_item_has_image($row["item"], './user_images');
                                                $item_image =  "./user_images/placeholder.png";
                                                if ($hasImage) {
                                                    $item_image = './user_images/' . $row["item"] . '.png';
                                                }
                                                $descr = (strlen($row['item_description']) > 20) ? (substr($row['item_description'], 0, 20) . "...") : $row['item_description'];
                                            ?>
                                            <tr>
                                                <td><?php echo $count_o; ?></td>
                                                <td>
                                                    <div class="m-r-10"><img src="<?php echo $item_image; ?>" alt="user"
                                                            class="rounded" width="45"></div>
                                                </td>
                                                <td><?php echo $descr; ?> </td>
                                                <td><?php echo $row['item']?> </td>
                                                <td><?php echo $row['qty']?></td>
                                                <td><?php echo $row['unit_price']?></td>
                                                <td><?php echo $row['total_price']?></td>
                                                <td><?php echo $row['name']?></td>
                                                <td><span
                                                        class="badge-dot badge-<?php if($row['status'] != 1) { ?>brand<?php } else {?>success<?php } ?> mr-1"></span><?php echo $status_name ?>
                                                </td>
                                            </tr>
                                            <?php 
                                            $count_o ++;
                                            }
                                        ?>
                                            <tr>
                                                <td colspan="9"><a href="newOrders.php"
                                                        class="btn btn-outline-light float-right">View Details</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end recent orders  -->
                    <div class="col-xl-3 col-lg-12 col-md-6 col-sm-12 col-12" style="min-height: 100%">
                        <!-- ============================================================== -->
                        <!-- top perfomimg  -->
                        <!-- ============================================================== -->
                        <div class="card">
                            <h5 class="card-header">Top Customers</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table no-wrap p-table">
                                        <thead class="bg-light">
                                            <tr class="border-0">
                                                <th class="border-0">No</th>
                                                <th class="border-0">Customer</th>
                                                <th class="border-0">Total online orders</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count_c = 1;
                                            while ($row = sqlsrv_fetch_array($top_customers, SQLSRV_FETCH_ASSOC)) {
                                                ?>
                                            <tr rowspan="2">
                                                <td class="justify-content-right">#<?php echo $count_c; ?></td>
                                                <td><?php echo $row['name']; ?> </td>
                                                <td><?php echo $row['total_orders']; ?></td>
                                            </tr>
                                            <?php
                                                $count_c++; 
                                                } 
                                                ?>
                                            <tr>
                                                <td colspan="3">
                                                    <a href="customer.php"
                                                        class="btn btn-outline-light float-right">Details</a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- ============================================================== -->
                        <!-- end top perfomimg  -->
                        <!-- ============================================================== -->
                    </div>
                </div>
                <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top Sold Items</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table no-wrap p-table">
                                        <thead class="bg-light">
                                            <tr class="border-0">
                                                <th class="border-0">Image</th>
                                                <th class="border-0">Item</th>
                                                <th class="border-0">Total online orders</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count_c = 1;
                                            while ($row = sqlsrv_fetch_array($top_sold_items, SQLSRV_FETCH_ASSOC)) {
                                                if($count_c == 7){
                                                    break;
                                                }
                                                $hasImage = check_item_has_image($row["item"], './user_images');
                                                $item_image =  "./user_images/placeholder.png";
                                                if ($hasImage) {
                                                    $item_image = './user_images/' . $row["item"] . '.png';
                                                }
                                                ?>
                                            <tr rowspan="2">
                                                <td class="justify-content-right"><img src="<?php echo $item_image; ?>"
                                                        alt="image" class="rounded" width="45"></td>
                                                <td><?php echo $row['item_description']; ?> </td>
                                                <td><?php echo $row['quantity'] . " " . $row["uom"]; ?></td>
                                            </tr>
                                            <?php
                                                $count_c++; 
                                                } 
                                                ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Online Orders by Category</h5>
                            <div class="card-body">
                                <div id="c3chart_category" class="ct-golden-section" style="height: 420px;"></div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end product sales  -->
                    <!-- ============================================================== -->
                </div>


                <div class="row">
                    <!-- ============================================================== -->
                    <!-- total revenue  -->
                    <!-- ============================================================== -->


                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- category revenue  -->
                    <!-- ============================================================== -->
                   
                    <!-- ============================================================== -->
                    <!-- end category revenue  -->
                    <!-- ============================================================== -->

                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12" style="display:none">
                        <div class="card">
                            <h5 class="card-header"> Total Revenue</h5>
                            <div class="card-body">
                                <div id="morris_totalrevenue"></div>
                            </div>
                            <!-- <div class="card-footer">
                                <p class="display-7 font-weight-bold"><span
                                        class="text-primary d-inline-block">$26,000</span><span
                                        class="text-success float-right">+9.45%</span></p>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- end: page -->
</section>
</div>

</section>

<!-- jquery 3.3.1 -->
<script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
<!-- bootstap bundle js -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
<!-- slimscroll js -->
<script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
<!-- main js -->
<script src="assets/libs/js/main-js.js"></script>
<!-- chart chartist js -->
<script src="assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
<!-- sparkline js -->
<script src="assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
<!-- morris js -->
<script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
<script src="assets/vendor/charts/morris-bundle/morris.js"></script>
<!-- chart c3 js -->
<script src="assets/vendor/charts/c3charts/c3.min.js"></script>
<script src="assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
<script src="assets/vendor/charts/c3charts/C3chartjs.js"></script>
<script src="assets/libs/js/dashboard-ecommerce.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="js/theme.init.js"></script>
<!-- Analytics to Track Preview Website -->
<script>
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