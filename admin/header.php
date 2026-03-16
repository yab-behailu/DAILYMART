<?php
$user = null;
$role = null;
if (isset($_SESSION["username"])) {
    $user = find_admin_by_admin_username($_SESSION["username"]);
    $role = find_role_by_id($user['role_id']);
}
$k = 1;
confirm_logged_in();
?>

<!doctype html>
<html class="fixed">

<head>

    <!-- Basic -->
    <meta charset="UTF-8">

    <title>Daily Mart</title>
    <meta name="keywords" content="HTML5 Admin Template" />
    <meta name="description" content="Daily Mart">
    <meta name="author" content="melfantech.com">

    <!-- Favicon -->
    <link rel="shortcut icon" href="../account/images/logo.png" type="image/x-icon" />

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <!-- Web Fonts  -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light"
        rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="vendor/animate/animate.css">

    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
    <link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />

    <!-- Specific Page Vendor CSS -->
    <link rel="stylesheet" href="vendor/pnotify/pnotify.custom.css" />

    <!-- Specific Page Vendor CSS -->
    <link rel="stylesheet" href="vendor/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="vendor/jquery-ui/jquery-ui.theme.css" />
    <link rel="stylesheet" href="vendor/bootstrap-multiselect/bootstrap-multiselect.css" />
    <link rel="stylesheet" href="vendor/morris/morris.css" />

    <!-- Specific Page Vendor CSS -->
    <link rel="stylesheet" href="vendor/chartist/chartist.min.css" />

    <!-- Specific Page Vendor CSS -->
    <link rel="stylesheet" href="vendor/select2/css/select2.css" />
    <link rel="stylesheet" href="vendor/select2-bootstrap-theme/select2-bootstrap.min.css" />
    <link rel="stylesheet" href="vendor/datatables/media/css/dataTables.bootstrap4.css" />
    
    <!-- Specific Page Vendor CSS -->
    <link rel="stylesheet" href="vendor/bootstrap-tagsinput/bootstrap-tagsinput.css" />
    <link rel="stylesheet" href="vendor/bootstrap-timepicker/css/bootstrap-timepicker.css" />
    <link rel="stylesheet" href="vendor/dropzone/basic.css" />
    <link rel="stylesheet" href="vendor/dropzone/dropzone.css" />
    <link rel="stylesheet" href="vendor/bootstrap-markdown/css/bootstrap-markdown.min.css" />
    <link rel="stylesheet" href="vendor/summernote/summernote-bs4.css" />
    <!-- <link rel="stylesheet" href="vendor/codemirror/lib/codemirror.html" /> -->
    <!-- <link rel="stylesheet" href="vendor/codemirror/theme/monokai.html" /> -->

    <!-- Theme CSS -->
    <link rel="stylesheet" href="css/theme.css" />

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">

    <!-- Head Libs -->
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="master/style-switcher/style.switcher.localstorage.js"></script>

</head>

<body style="color: black;">
    <section class="body">

        <!-- start: header -->
        <header class="header row bg-light" style="border: none;">

            <div class="logo-container col-lg-3">
                <a href="https://dailymart.ab-ig.com/dailymart0.01/login.php" class="logo" style="margin-top: 0;height: 100%">
                    <img src="../account/images/logo.png" style="height: 100%" alt="Admin" />
                </a>

                <div class="d-md-none toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html"
                    data-fire-event="sidebar-left-opened"><i class="fa fa-bars" aria-label="Toggle sidebar"></i></div>
            </div>

            <div class="col-lg-6">

            </div>
            <!-- start: search & user box -->
            <div class="header-right col-lg-3">

                <div id="userbox" class="userbox float-right border"
                    style="margin-right: 15%;padding: 8px;border: 1px solid gray !important;">
                    <a href="#" data-toggle="dropdown">
                        <figure class="profile-picture">
                            <img src="./img/logged-user.png" alt="Joseph Doe" class="rounded-circle"
                                data-lock-picture="img/%21logged-user.jpg" />
                        </figure>
                        <div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
                            <span class="name"
                                style="color: #f4873d;font-weight: bolder"><?php echo $_SESSION["username"]; ?></span>
                            <span class="role"
                                style="color: #f4873d; text-transform: capitalize !important;"><?php echo $role['name']; ?></span>
                        </div>

                        <i class="fa custom-caret" style="color: #f4873d"></i>
                    </a>

                    <div class="dropdown-menu">
                        <ul class="list-unstyled mb-2">
                            <li class="divider"></li>
                            <li>
                                <a role="menuitem" tabindex="-1" href="editProfile.php">
                                    <i class="fa fa-user"></i>
                                    My Profile
                                </a>
                            </li>

                            <li>
                                <a role="menuitem" tabindex="-1" href="logout.php">
                                    <i class="fa fa-power-off"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- end: search & user box -->
        </header>
        <!-- end: header -->

        <div class="inner-wrapper">
            <!-- start: sidebar -->
            <aside id="sidebar-left" class="sidebar-left">

                <div class="sidebar-header">
                    <div class="sidebar-title" style="color: #f4873d;font-weight: bold">
                        Navigation
                    </div>
                    <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html"
                        data-fire-event="sidebar-left-toggle">
                        <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                    </div>
                </div>

                <div class="nano">
                    <div class="nano-content">
                        <nav id="menu" class="nav-main" role="navigation">

                            <ul class="nav nav-main">
                                <?php 
                                $r1 = find_resource_by_name("Dashboard");
                                if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                <li>
                                    <a class="nav-link" href="dashboard.php">
                                        <i class="fa fa-tachometer" aria-hidden="true"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <?php } ?>
                                <?php 
                                    $r1 = find_resource_by_name("Counted Inventory");
                                if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                <li class="nav-parent  <?php echo ($header_collapsed_section == 'inv') ? "nav-expanded" : ""; ?>">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-list" aria-hidden="true"></i>
                                        <span>Inventory Count</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                                    $r1 = find_resource_by_name("Users");
                                                    if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="inventoryAccounts.php">
                                                <span style="padding-left: 10px">Accounts</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="nav-link fa fa-link" href="inventory_devices.php">
                                                <span style="padding-left: 10px">Device IDs</span>
                                            </a>
                                        </li>
                                        <?php } ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="countReport.php">
                                                <span style="padding-left: 10px">Pending Counts</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="nav-link fa fa-link" href="submittedCountReport.php">
                                                <span style="padding-left: 10px">Submitted Counts</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <?php } ?>
                                <li class="nav-parent  <?php echo ($header_collapsed_section == 'order') ? "nav-expanded" : ""; ?>">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-opencart" aria-hidden="true"></i>
                                        <span>Orders & Cart</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("Pending Orders");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="pending_orders.php">
                                                <span style="padding-left: 10px">Pending Orders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("New Orders");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="newOrders.php">
                                                <span style="padding-left: 10px">New Orders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Delivered Orders");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="deliveredOrders.php">
                                                <span style="padding-left: 10px">Delivered Orders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Delivered Orders");
                                            if(check_privilege($user['role_id'], -1, 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="canceledOrders.php">
                                                <span style="padding-left: 10px">Canceled Orders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Short Orders");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="shorterOrders.php">
                                                <span style="padding-left: 10px">Short Orders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Cart");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="cart.php">
                                                <span style="padding-left: 10px">Cart</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                    </ul>
                                </li>
                                <li class="nav-parent  <?php echo ($header_collapsed_section == 'product') ? "nav-expanded" : ""; ?>">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-th-large" aria-hidden="true"></i>
                                        <span>Product</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("Category 1");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="categories.php">
                                                <span style="padding-left: 10px">Category 1</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Category 2");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="productGroup.php">
                                                <span style="padding-left: 10px">Category 2</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Category 3");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="brand.php">
                                                <span style="padding-left: 10px">Category 3</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>

                                        <?php 
                                            $r1 = find_resource_by_name("Category 3");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="featuredCategories.php">
                                                <span style="padding-left: 10px">Featured Categories</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <!-- </ul>
                                </li>
                                <li class="nav-parent">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-th" aria-hidden="true"></i>
                                        <span>Items & Price</span>
                                    </a>
                                    <ul class="nav nav-children"> -->
                                        <?php 
                                            $r1 = find_resource_by_name("Item");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="item.php">
                                                <span style="padding-left: 10px">Item</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>

                                        <?php 
                                            $r1 = find_resource_by_name("Price");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="price.php">
                                                <span style="padding-left: 10px">Price</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Discount");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="discount.php">
                                                <span style="padding-left: 10px">Discount</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>

                                        <?php 
                                            $r1 = find_resource_by_name("Combo");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="combos.php">
                                                <span style="padding-left: 10px">Combos</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Top Product");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="topItem.php">
                                                <span style="padding-left: 10px">Top Product</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Land Mark Price");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="landMarkPrice.php">
                                                <span style="padding-left: 10px">Land Mark Price</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                    </ul>
                                </li>
                                <li class="nav-parent <?php echo ($header_collapsed_section == 'gift') ? "nav-expanded" : ""; ?>">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-gift" aria-hidden="true"></i>
                                        <span>Gift Cards</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("ecard");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <!-- <li>
                                            <a class="nav-link fa fa-link" href="cards.php">
                                                <span style="padding-left: 10px">Gift Cards</span>
                                            </a>
                                        </li> -->
                                        <?php if($user['role_id'] == 3) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="ecards.php">
                                                <span style="padding-left: 10px">eCards</span>
                                            </a>
                                        </li>
                                        <?php }?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="ecardsales.php">
                                                <span style="padding-left: 10px">eCard Sales</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="nav-link fa fa-link" href="ecardtransfer.php">
                                                <span style="padding-left: 10px">eCard Transfer</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="nav-link fa fa-link" href="ecardused.php">
                                                <span style="padding-left: 10px">eCard Used</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard");
                                            if(check_privilege($user['role_id'], $r1['id'], 3)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="pCards.php">
                                                <span style="padding-left: 10px">pCards</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard purchase");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { 
                                                ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="addpCardPurchase.php">
                                                <span style="padding-left: 10px">pCards Purchase</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard transfer");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { 
                                                ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="addpCardTransfer.php">
                                                <span style="padding-left: 10px">pCards Transfer</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard sales");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { 
                                                ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="addpCardSales.php">
                                                <span style="padding-left: 10px">pCards Sales</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard used");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { 
                                        ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="pCardsUse.php">
                                                <span style="padding-left: 10px">pCards Used</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard used");
                                            if(check_privilege($user['role_id'], $r1['id'], 2)) { 
                                        ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="pcardtransaction.php">
                                                <span style="padding-left: 10px">pCard Transaction</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php }?>
                                        <?php 
                                            $r1 = find_resource_by_name("pcard");
                                            if(check_privilege($user['role_id'], $r1['id'], 3)) { ?>
                                            <li>
                                                <a class="nav-link fa fa-link" href="giftCategories.php">
                                                    <span style="padding-left: 10px">Categories</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="nav-link fa fa-link" href="giftTypes.php">
                                                    <span style="padding-left: 10px">Types</span>
                                                </a>
                                            </li>
                                        <?php }?>
                                    </ul>
                                </li>
                                <!--report-->
                                <!--Slider-->
                                <li class="nav-parent">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-picture-o" aria-hidden="true"></i>
                                        <span>Slider</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("Sliders");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="slider.php">
                                                <span style="padding-left: 10px">Sliders</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                    </ul>
                                </li>

                                <!--Users-->
                                <li class="nav-parent">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-user-o" aria-hidden="true"></i>
                                        <span>Users</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("Customer");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="customer.php">
                                                <span style="padding-left: 10px">Customers</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Users");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="users.php">
                                                <span style="padding-left: 10px">Users</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Privileges");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="privileges.php">
                                                <span style="padding-left: 10px">Privileges</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                    </ul>
                                </li>

                                <?php
                                $r1 = find_resource_by_name("Sales Amount Report");
                                if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                    <li class="nav-parent  <?php echo ($header_collapsed_section == 'sales') ? "nav-expanded" : ""; ?>">
                                        <a class="nav-link" href="#">
                                            <i class="fa fa-bar-chart" aria-hidden="true"></i>
                                            <span>Sales Report</span>
                                        </a>
                                        <ul class="nav nav-children">
                                            <li>
                                                <a class="nav-link fa fa-link" href="salesReport.php">
                                                    <span style="padding-left: 10px">Sales</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                <?php } ?>

                                <li class="nav-parent">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-line-chart" aria-hidden="true"></i>
                                        <span>Report & Others</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <?php 
                                            $r1 = find_resource_by_name("Sales Report");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <!-- <li>
                                            <a class="nav-link fa fa-link"
                                                href="report.php?shop=-1&category=-1&product=-1">
                                                <span style="padding-left: 10px">Sales</span>
                                            </a>
                                        </li> -->
                                        <?php 
                                            } ?>
                                        <?php 
                                            $r1 = find_resource_by_name("Order Log");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="order_log.php">
                                                <span style="padding-left: 10px">Order Log</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>

                                        <!-- </ul>
                                </li>
                                <li class="nav-parent">
                                    <a class="nav-link" href="#">
                                        <i class="fa fa-bolt" aria-hidden="true"></i>
                                        <span>Others</span>
                                    </a>
                                    <ul class="nav nav-children"> -->
                                        <?php 
                                            $r1 = find_resource_by_name("SMS");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="smsStatus.php">
                                                <span style="padding-left: 10px">Sms Status</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php 
										$r1 = find_resource_by_name("Sales Amount Report");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="sales_amount_confirm.php">
                                                <span style="padding-left: 10px">Sales Amount Report</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                        <?php
                                            $r1 = find_resource_by_name("FAQ");
                                            if(check_privilege($user['role_id'], $r1['id'], 1)) { ?>
                                        <li>
                                            <a class="nav-link fa fa-link" href="faq.php">
                                                <span style="padding-left: 10px">FAQ</span>
                                            </a>
                                        </li>
                                        <?php 
                                            } ?>
                                    </ul>
                                </li>
                                <li>
                                    <a class="nav-link" href="logout.php">
                                        <i class="fa fa-lock" aria-hidden="true"></i>
                                        <span>Logout</span>
                                    </a>
                                </li>
                            </ul>
                            <br>
                            <br>
                            <br>
                            <br>
                        </nav>

                    </div>

                    <script>
                    // Maintain Scroll Position
                    if (typeof localStorage !== 'undefined') {
                        if (localStorage.getItem('sidebar-left-position') !== null) {
                            var initialPosition = localStorage.getItem('sidebar-left-position'),
                                sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                            sidebarLeft.scrollTop = initialPosition;
                        }
                    }
                    </script>


                </div>

            </aside>
            <!-- end: sidebar -->