<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); 

confirm_logged_in();
confirm_admin_logged_in();

$from_type = $_GET["order_type"];
$user = find_admin_by_admin_username($_SESSION["username"]);
if($from_type == 1) {  
    $r1 = find_resource_by_name("Delivered Orders");
} else {   
    $r1 = find_resource_by_name("New Orders");
} 
if(!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}

?>
<?php
$k = 1;
$order = find_all_order_by_order_id($_GET["id"], $_GET["customer_id"]);
$singleOrder = find_single_order_by_order_id($_GET["id"], $_GET["customer_id"]);
$order_id = $_GET["id"];
$customer_id = $_GET["customer_id"];
$all_locations = find_all_operating_shops();
$total_price = $_GET["total_price"];
$payment_resource = null;
$userA = null;
$role_id = null;
if (isset($_SESSION["username"])) {
    $userA = find_admin_by_username_and_role($_SESSION["username"], 'admin');
    $role_id = find_admin_by_admin_username($_SESSION["username"])['role_id'];
}
if (isset($_POST["Delivered"])) {
    $query = "UPDATE [dbo].[order] SET ";
    $query .= "status = '1' ";
    $query .= "WHERE order_id = $order_id AND customer_id = $customer_id; ";
    $result = sqlsrv_query($connection, $query);

    if ($result) {
        // Success
        $_SESSION["art_message"] = "Successfully Updated";
        
        redirect_to("order.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Update failed.";
    }
}

global $header_collapsed_section;
$header_collapsed_section = "order";
include_once("header.php");
?>
<style>
.elevate {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
}
</style>
<section role="main" class="content-body" style="color: black">
    <header class="page-header">
        <h2>Orders</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs" style="margin-right: 50px;">
                <li>
                    <a href="order.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Orders</span></li>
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
        }
        </style>

    </header>

    <!-- start: page -->
    <!-- <div class="row">
        <div class="col"> -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12">
                <section class="card ">
                    <header class="card-header">
                        <div class="card-actions">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <!---<a href="addItem.php">
                                        <button class="btn btn-primary">Add <i class="fa fa-plus"></i>
                                        </button>
                                    </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-11">
                                <h2 class="card-title">
                                    <div>
                                        <a <?php if($from_type == 1) { ?> href="deliveredOrders.php" <?php } else {  ?>
                                            href="newOrders.php" <?php } ?> class="on-default edit-row"
                                            style="margin-right: 10px;">
                                            <i class="fa fa-arrow-left"></i>
                                        </a>
                                        Order details
                                    </div>
                                </h2>
                            </div>
                            <div class="col-sm-1">
                                <a
                                    href="orderPdf.php?id=<?php echo urldecode($_GET["id"]);?>&customer_id=<?php echo urldecode($_GET["customer_id"]);?>&total_price=<?php echo urldecode(number_format(str_replace(",", "", $_GET["total_price"]),2));?>"><button><i
                                            class="fa fa-print"></i></button></a>
                                <!-- <a href="javascript:void(processPrint());"><button><i class="fa fa-print"></i></button></a> -->
                                <!-- javascript:void(processPrint()); -->
                            </div>
                        </div>
                    </header>
                    <div class="card-body">

                        <?php echo art_message();
                    ?>

                        <?php
                      while ($row = sqlsrv_fetch_array($singleOrder, SQLSRV_FETCH_ASSOC)) {
                          
                        $location = find_shop_by_id($row["location"]);
                        $landMark = find_land_mark_by_id($row["land_mark"]);
						$map_location = find_street_address_by_order_id($order_id);
                            ?>

                        <div class="container">
                            <div class="row">
                                <div class="col-sm-11">
                                    <div id="orderStatus">
                                        <?php 
                            if(isset($_SESSION["art_error"])) { 
                                echo $_SESSION["art_error"];
                            }
                            $openCode = find_single_status_by_name_pick("open")["code"];
                            $paymentConfirmedCode = find_single_status_by_name_pick("payment confirmed")["code"];
                            $assignedCode = find_single_status_by_name_pick("assigned")["code"];
                            $preparingCode = find_single_status_by_name_pick("preparing")["code"];
                            $readyCode = find_single_status_by_name_pick("ready")["code"];
                            $pickedCode = find_single_status_by_name_pick("picked")["code"];
                            $deliveredCode = find_single_status_by_name_pick("delivered")["code"];
                            
                            if($row["delivery_method"] === "Pickup" && $row["payment_method"] === "Cash") {
                                $payment_resource = find_resource_by_name("Payment Status pick cash");
                            } else if($row["delivery_method"] === "Pickup" && $row["payment_method"] === "Online Banking") {
                                $payment_resource = find_resource_by_name("Payment Status Pick Online");
                            } else if($row["delivery_method"] === "Pickup" && $row["payment_method"] === "Bank Transfer") {
                                $payment_resource = find_resource_by_name("Payment Status Pick bank");
                            } else if($row["delivery_method"] === "Deliver" && $row["payment_method"] === "Online Banking") {
                                $payment_resource = find_resource_by_name("Payment Status Deliver Online");
                            } else if($row["delivery_method"] === "Deliver" && $row["payment_method"] != "Online Banking") {
                                $payment_resource = find_resource_by_name("Payment Status Deliver Bank");
                            }

                            //$payment_resource = ($row["delivery_method"] === "Pickup" && $row["payment_method"] === "Cash") ? find_resource_by_name("Payment Status pick cash") : find_resource_by_name("Payment Status pick cash");
                            if($row['status'] == -1){
                                $currentStatusName = '<strong class="text-danger">Canceled</strong>';
                            } else {
                                $currentStatusName = ($row["delivery_method"] === "Pickup") ? find_single_status_by_code($row['status'])["name_pick"] : find_single_status_by_code($row['status'])["name_deliver"];
                            }
                            $pickShipText = ($row["delivery_method"] === "Deliver") ? find_single_status_by_name_pick("picked")["name_deliver"] : find_single_status_by_name_pick("picked")["name_pick"];
                            $assignResource = find_resource_by_name("Assign Order");
                            $names = array(
                                $openCode => 'Reopen',
                                $paymentConfirmedCode => 'Confirm payment',
                                $assignedCode => 'Assign to shop',
                                $preparingCode => 'Preparing',
                                $readyCode => 'Ready',
                                $pickedCode => ($row["delivery_method"] === "Pickup") ?  'Pick' : 'Arrive',
                                $deliveredCode => 'Deliver',
                            );
                            
                            $names_complete = array(
                                $openCode => 'open',
                                $paymentConfirmedCode => 'Payment confirmed',
                                $assignedCode => 'Assigned to shop',
                                $preparingCode => 'Prepared',
                                $readyCode => 'Ready',
                                $pickedCode => ($row["delivery_method"] === "Pickup") ? 'Picked' : 'Arrived',
                                $deliveredCode => 'Delivered',
                            );

                            $conditionsRead = array(
                                $openCode => ($userA != null),
                                $paymentConfirmedCode => ($userA != null) || check_privilege($role_id, $payment_resource['id'], 1),
                                $assignedCode => (($userA != null) || check_privilege($role_id, $assignResource['id'], 1)) && ($row["delivery_method"] === "Deliver"),
                                //$assignedCode => (($userA != null) && ($row["delivery_method"] === "Deliver")) || check_privilege($role_id, $assignResource['id'], 1) && ($row["delivery_method"] === "Deliver"),
                                $preparingCode => true,
                                $readyCode => true,
                                $pickedCode => true,
                                $deliveredCode => true,
                            );

                            $lifecycle = [];
                            $conditionToEditReady = true;
                            $conditionToEditDeliver = ($row["delivery_method"] === "Pickup") ? $row['status'] == $pickedCode : $row['status'] == $pickedCode;
                            if($row["delivery_method"] === "Pickup" && $row["payment_method"] === "Cash") {
                                $lifecycle = [ $openCode, $preparingCode, $readyCode, $pickedCode, $deliveredCode];
                                $conditionToEditReady = $row['status'] == $preparingCode;
                                $conditionToEditpreparing = $row['status'] == $openCode;
                            } else if($row["delivery_method"] === "Pickup" && $row["payment_method"] != "Cash") {
                                $lifecycle = [ $openCode, $paymentConfirmedCode, $preparingCode, $readyCode, $pickedCode, $deliveredCode];
                                $conditionToEditReady = $row['status'] == $preparingCode;
                                $conditionToEditpreparing = $row['status'] == $paymentConfirmedCode;
                            } else if($row["delivery_method"] === "Deliver" && $row["payment_method"] === "Cash") {
                                $lifecycle = [ $openCode, $preparingCode, $readyCode, $pickedCode, $deliveredCode];
                                $conditionToEditReady = $row['status'] == $preparingCode;
                                $conditionToEditpreparing = $row['status'] == $openCode;
                            } else if($row["delivery_method"] === "Deliver") {
                                $lifecycle = [ $openCode, $paymentConfirmedCode, $preparingCode, $readyCode, $pickedCode, $deliveredCode];
                                $conditionToEditReady = $row['status'] == $preparingCode;
                                $conditionToEditpreparing = $row['status'] == $paymentConfirmedCode;
                            }  
                            $reopen_order_resource = find_resource_by_name("Reopen Order");
                            $conditionsEdit = array(
                                $openCode => ($row['status'] == $deliveredCode || $row['status'] == '-1') && (($userA != null) ||  check_privilege($role_id, $reopen_order_resource['id'], 2)),
                                $paymentConfirmedCode => ($row['status'] != $preparingCode) && (($row['status'] == $openCode && (check_privilege($role_id, $payment_resource['id'], 2) || ($userA != null))) || ($row["delivery_method"] === "Deliver")),
                                $assignedCode => ($row['status'] != $deliveredCode),
                                $preparingCode => $conditionToEditpreparing,
                                $readyCode => $conditionToEditReady,
                                $pickedCode => $row['status'] == $readyCode,
                                $deliveredCode => $conditionToEditDeliver,
                            );
                        
                        ?>
                                    </div>
                                    <div class="row justify-content-between ml-1">
                                        <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                                            <?php 
                                                foreach ($lifecycle as $value) {
                                                    $statusx = find_single_status_by_code($value);
                                                    $conditionRead = $conditionsRead[$value];
                                                    $conditionEdit = $conditionsEdit[$value];
                                                    if($conditionRead) {
                                            ?>
                                            <a type="button"
                                                class="btn btn-sm btn-success px-4 <?php if(!$conditionEdit) { ?> disabled <?php } ?>"
                                                style="color:white" data-toggle="modal"
                                                data-target=<?php echo "#". str_replace(" ", "", trim($statusx['name_pick'])) . "ButtonConfirm"?>>
                                                <?php if($row['status'] == $value) { ?>
                                                <i class="fa fa-check"></i>
                                                <?php } ?>
                                                <?php if($row['status'] == $value) { echo $names_complete[$value]; } else { echo $names[$value]; } ?>
                                            </a>

                                            <?php 
                                                    }
                                                } 
                                            ?>
                                        </div>
                                        <?php //if($conditionsRead[$assignedCode]) {?>
                                        <?php if(($row['status'] != $deliveredCode) && ($row['status'] != '-1') && $conditionsRead[$assignedCode]) { ?>
                                        <a type="button"
                                            class="btn btn-sm btn-info text-white <?php if(!$conditionsEdit[$assignedCode]) { ?> disabled <?php } ?>"
                                            data-toggle="collapse" data-target=<?php echo "#collapseLocations"?>>
                                            <!-- <?php if($row['status'] == $assignedCode) { ?>
                                            <i class="fa fa-check"></i>
                                            <?php } ?> -->
                                            <?php if($row['status'] == $assignedCode) { echo $names_complete[$assignedCode]; } else { echo $names[$assignedCode]; } ?>
                                            <i class="fa fa-caret-down" style="margin-left:10px;"></i>
                                        </a>
                                        <?php } ?>
                                        <a type="button"
                                            class="btn btn-sm btn-danger px-4 <?php if(!($user['role_id'] == 3)) { ?> disabled <?php } ?>"
                                            style="color:white" data-toggle="modal"
                                            data-target=<?php echo "#CancelButtonConfirm"?>>
                                            <?php if($row['status'] == '-1') { ?>
                                            <i class="fa fa-check"></i>
                                            <?php } ?>
                                            <?php if($row['status'] == '-1') { echo 'Canceled'; } else { echo 'Cancel'; } ?>
                                        </a>
                                    </div>

                                    <div class="modal fade" id="openButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to reopen 'Order
                                                    #<?php echo $row['order_id'] ?>'?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=<?php echo $openCode?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="CancelButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="text-dark mb-2" style="font-size: 12px;">
                                                        Are you sure you want to <strong
                                                            class="text-danger">cancel</strong> 'Order
                                                        #<?php echo $row['order_id'] ?>'?
                                                    </div>
                                                    <div class="form-group">
                                                        <textarea class="form-control" id="remarkCancel"
                                                            placeholder="Reason for canceling"
                                                            onkeyup="getRemarkCancel(<?php echo $row['status']; ?>)"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-success"
                                                        data-dismiss="modal">No, Go Back</button>
                                                    <a class="btn btn-danger" id="cancelButton"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&old_status_id=<?php echo $row['status']; ?>&new_status=<?php echo '-1' ?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Cancel Order</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="paymentconfirmedButtonConfirm" tabindex="-1"
                                        role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to confirm payment of 'Order
                                                    #<?php echo $row['order_id'] ?>'?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=<?php echo $paymentConfirmedCode?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="AssignButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to assign 'Order
                                                    #<?php echo $row['order_id'] ?>' to this shop?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn btn-success"
                                                        onclick="assignLocation('<?php echo $row['order_id'] ?>', '<?php echo $customer_id ?>', '<?php echo $total_price ?>')">Yes,
                                                        Save Changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="preparingButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to mark 'Order
                                                    #<?php echo $row['order_id'] ?>' as Prepared?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=<?php echo $preparingCode?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="readyButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to mark 'Order
                                                    #<?php echo $row['order_id'] ?>' as Ready?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=<?php echo $readyCode?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="pickedButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to mark 'Order
                                                    #<?php echo $row['order_id'] ?>' as <?php echo $pickShipText ?>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=<?php echo $pickedCode?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="ShipButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to mark 'Order
                                                    #<?php echo $row['order_id'] ?>' as Shipped?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=4&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="deliveredButtonConfirm" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Confirm Action</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="text-dark mb-2" style="font-size: 12px;">
                                                        Are you sure you want to mark 'Order
                                                        #<?php echo $row['order_id'] ?>' as Delivered?
                                                    </div>
                                                    <div class="form-group">
                                                        <textarea class="form-control" id="remark"
                                                            placeholder="Remark(optional)"
                                                            onkeyup="getRemark()"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cancel</button>
                                                    <a class="btn btn-success" id="deliverButton"
                                                        href="updateOrderStatus.php?order_id=<?php echo $row["order_id"] ?>&new_status=1&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>">Yes,
                                                        Save changes</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="container">
                                <div class="row ">
                                    <div class="col-sm-12">
                                        <div class="collapse" id="collapseLocations">
                                            <div class="card card-body">
                                                <h3>Choose a Shop</h3>
                                                <div class="container">
                                                    <div class="row">

                                                        <?php
                                                $count = 0;
                                                while ($single_location = sqlsrv_fetch_array($all_locations, SQLSRV_FETCH_ASSOC)) { 
                                                    ?>
                                                        <div class="col-lg-4">
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="all_locations"
                                                                        id="<?php echo $single_location['location_code'] ?>"
                                                                        autocomplete="off"
                                                                        <?php if($single_location['title_en'] === "Coming Soon") { ?>
                                                                        disabled <?php } ?> <?php if($count == 0) {?>
                                                                        checked <?php }?>>
                                                                    <?php echo $single_location['title_en'] ?>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <?php 
                                                $count= 1;
                                                } 
                                                ?>
                                                    </div>
                                                </div>
                                                <div class="container mt-5">
                                                    <div class="row justify-content-center">
                                                        <!-- <div class="col-sm-4"> -->
                                                        <button class="btn btn-sm btn-success" data-toggle="modal"
                                                            data-target="#AssignButtonConfirm">
                                                            <i class="fa fa-check"></i> Assign
                                                        </button>
                                                        <!-- </div> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div id="printMe">

                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg" style="margin-right: -200px">
                                            <div class="row">
                                                <div class="col-sm">
                                                    <div class="row">
                                                        <h3>Daily Mini Mart PLC
                                                            <?php 
                                    // echo $payment_resource['name'];
                                        // echo check_privilege($role_id, $payment_resource['id'], 2);
                                        // echo check_privilege($role_id, $payment_resource['id'], 2);
                                        // echo $payment_resource['id'];
                                    ?>
                                                        </h3>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Address:
                                                        </div>
                                                        <div class="col-sm-5 detail-items">
                                                            Addis Ababa, Yeka Sub City, Woreda 13
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Phone No:
                                                        </div>
                                                        <div class="col-sm-5 detail-items">
                                                            +251978155119
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Shop Location:
                                                        </div>
                                                        <div class="col-sm-5 detail-items">
                                                            <?php echo $location['title_en']?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm">
                                                    <div class="row">
                                                        <h3>Customer</h3>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Name:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <?php echo $row['name']?>
                                                        </div>
                                                    </div>
                                                    <?php if(isset($landmark)){ ?>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            <?php echo $landmark['title_en']?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Phone No:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <?php echo $row['mobile_no']?>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            E-mail:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <?php echo $row['mobile_no']?>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-3">
                                                            Delivery Date:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <?php echo $row['delivery_date']?>
                                                            <?php echo $row['time_range']?>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <?php if($row['land_mark'] === 'Select Delivery Location Area') { ?>
                                                        <div class="col-sm-3">
                                                            Delivery Location:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <a href="../map_admin.php?lat=<?php echo $map_location['latitude']; ?>&lng=<?php echo $map_location['longitude']; ?>"
                                                                style="text-decoration:none; color:#59d600; font-weight:600;"
                                                                target="_blank">
                                                                <?php echo $map_location["street_address"]; ?> </a>
                                                        </div>
                                                        <?php } else { ?>
                                                        <div class="col-sm-3">
                                                            Delivery Location:
                                                        </div>
                                                        <div class="col-sm-5" style="margin-left: -25px">
                                                            <a href="../map_admin.php?lat=<?php echo $map_location['latitude']; ?>&lng=<?php echo $map_location['longitude']; ?>"
                                                                style="text-decoration:none; color:#59d600; font-weight:600;"
                                                                target="_blank">
                                                                <?php echo $map_location["street_address"]; ?> </a>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg">
                                            <h3>Purchase Order</h3>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Status:
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php 
                                                        echo $currentStatusName;
                                                        // if($row['status'] == 0) { 
                                                        //     echo 'Open';
                                                        // } else if($row['status'] == 1) { 
                                                        //     echo 'Delivered';
                                                        // } else if($row['status'] == 2) { 
                                                        //     echo 'Assigned to Shop'; 
                                                        // } else if($row['status'] == 3) { 
                                                        //     echo 'Picking'; 
                                                        // } else if($row['status'] == 4) { 
                                                        //     echo 'Ship'; 
                                                        // }
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    DATE
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["date_time"]->format('Y-m-d'); echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    #Order No
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["order_id"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Delivery method:
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["delivery_method"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Payment Method
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["payment_method"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php if(trim($row["payment_method"]) != "Cash") { ?>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Bank Name
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["bank_name"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <?php if(trim($row["payment_method"]) == "Online Banking") { ?>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Payed To Account
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["dailymart_bank_acc_no"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <?php if(trim($row["payment_method"]) != "Cash") { ?>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Payment Reference No
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["bank_transaction_id"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <?php if(trim($row["payment_method"]) != "Cash") { ?>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Payment Description
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["payer_name"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Ship To Name
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["ship_to_name"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Ship To Email
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["ship_to_email"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Ship To Phone Number
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["ship_to_phone_number"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-5">
                                                    Ship To City
                                                </div>
                                                <div class="col-sm-5" style="margin-left: -40px">
                                                    <?php $string=$row["ship_to_city"]; echo $string; ?>
                                                </div>
                                            </div>
                                            <?php if(isset($row["notes"])) { ?>
                                            <div class="alert alert-light elevate mt-2">
                                                <div class="alert-header">
                                                    Order Note
                                                </div>
                                                <hr class="mt-0 mb-1">
                                                <div class="alert-body ">
                                                    <!-- <h5 class="card-title">Special title treatment</h5> -->
                                                    <span style="font-size: 12px;"><?php echo $row["notes"]; ?></span>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>


                                <?php if($row["status"] == -1) {
                                    $status_log = find_order_log_by_order_id_and_new_status($_GET['id'], -1);
                                    ?>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-4 p-0" style="border: 1px solid #DDD;">
                                            <div class="alert alert-light mt-2">
                                                <div class="alert-header text-dark">
                                                    Reason for canceling
                                                </div>
                                                <hr class="mt-0 mb-1">
                                                <div class="alert-body text-dark">
                                                    <!-- <h5 class="card-title">Special title treatment</h5> -->
                                                    <span
                                                        style="font-size: 12px;"><?php echo $status_log["remark"]; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>

                                <?php } ?>


                                <table class="table table-bordered table-striped mb-0 space" id="datatable"
                                    style="empty-cells: hide;">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Item Description</th>
                                            <th>Uom</th>
                                            <th>Quantity</th>
                                            <th class='alnright'>Unit Price</th>
                                            <th class='alnright'>Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                        $k = 1;
                        while ($row = sqlsrv_fetch_array($order, SQLSRV_FETCH_ASSOC)) {
                            $barcode = find_item_by_item_id($row['item']);
                            ?>
                                        <tr class="">
                                            <td><?php echo $row["item"]; ?></td>
                                            <td><?php echo $row["item_description"]; ?></td>
                                            <td><?php echo $row["uom"]; ?></td>
                                            <td><?php echo $row["qty"]; ?></td>
                                            <td class='alnright'>
                                                <?php echo number_format(floatval($row["unit_price"]),2)."<br>"; ?></td>
                                            <td class='alnright'>
                                                <?php echo number_format(floatval($row["total_price"]),2)."<br>"; ?>
                                            </td>
                                        </tr>
                                        <?php
                        } ?>
                                        <tr class="noBorder">
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="border: 0px !important;" class='alnright'> SUBTOTAL </td>
                                            <td class='alnright'> <?php echo $_GET["total_price"]."<br>";?></td>
                                        </tr>
                                        <tr class="noBorder">
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="border: 0px !important;" class='alnright'> TAX </td>
                                            <td class='alnright'> - </td>
                                        </tr>
                                        <tr class="noBorder">
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="border: 0px !important;" class='alnright'> SHIPPING </td>
                                            <td class='alnright'> - </td>
                                        </tr>
                                        <tr class="noBorder">
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="border: 0px !important;" class='alnright'> OTHER </td>
                                            <td class='alnright'> - </td>
                                        </tr>
                                        <tr class="noBorder">
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="visibility: hidden;"></td>
                                            <td style="border: 0px !important;" class='alnright'> <strong> TOTAL
                                                </strong> </td>
                                            <td class='alnright'> <strong>
                                                    <?php 
                                            // $tot_p = find_order_total_price($_GET["id"]);
                                            // echo number_format((float)$tot_p, 2)."<br>";
                                            echo $_GET["total_price"]."<br>";
                                            ?>
                                                </strong> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                </section>
            </div>
        </div>
    </div>
    <!-- </div>
    </div> -->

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

<!-- Theme Base, Components and Settings -->
<script src="js/theme.js"></script>

<!-- Theme Custom -->
<script src="js/custom.js"></script>

<script src="js/printThis.js"></script>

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
<script src="js/examples/examples.datatables.default.js"></script>
<script src="js/examples/examples.datatables.row.with.details.js"></script>
<script src="js/examples/examples.datatables.tabletools.js"></script>
<script language="javascript">
var gAutoPrint = true;

function getRemark() {
    remark = $("#remark").val();
    redirect_to =
        "updateOrderStatus.php?order_id=<?php echo $_GET['id'] ?>&new_status=1&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>" +
        "&remark=" + remark;

    $("#deliverButton").attr('href', redirect_to);
}

function getRemarkCancel(status) {
    remark = $("#remarkCancel").val();
    redirect_to =
        "updateOrderStatus.php?order_id=<?php echo $_GET['id'] ?>&old_status_id=" + status +
        "&new_status=<?php echo '-1' ?>&customer_id=<?php echo $customer_id ?>&total_price=<?php echo $_GET['total_price'] ?>" +
        "&remark=" + remark;

    $("#cancelButton").attr('href', redirect_to);
}


function processPrint() {

    if (document.getElementById != null) {
        var html = '<HTML>\n<HEAD>\n';
        if (document.getElementsByTagName != null) {
            var headTags = document.getElementsByTagName("head");
            if (headTags.length > 0) html += headTags[0].innerHTML;
        }

        html += '\n</HE' + 'AD>\n<BODY>\n';
        var printReadyElem = document.getElementById("printMe");

        if (printReadyElem != null) html += printReadyElem.innerHTML;
        else {
            alert("Error, no contents.");
            return;
        }

        html += '\n</BO' + 'DY>\n</HT' + 'ML>';
        var printWin = window.open("", "processPrint");
        printWin.document.open();
        printWin.document.write(html);
        printWin.document.close();

        if (gAutoPrint) printWin.print();
    } else alert("Browser not supported.");
}


function assignLocation(order_id, customer_id, total_price) {
    console.log('assign');
    var shops = document.getElementsByName('all_locations');
    var shop_id;
    for (var i = 0; i < shops.length; i++) {
        if (shops[i].checked) {
            shop_id = shops[i].id;
        }
    }
    // alert("shop id checked is: " + shop_id);
    assignUrl = "AssignLocation.php?order_id=" + order_id + "&new_status=" + 0 + "&customer_id=" + customer_id +
        "&total_price=" + total_price + "&shop_id=" + shop_id;



    url_phone_num = "getPhoneNumber.php";

    $.post(url_phone_num, {
        shop_id: shop_id
    }, function(data) {

        window.location = assignUrl;

    });



    // $.ajax({
    //     url: "AssignLocation.php",
    //     data: {order_id: order_id, new_status: 2, customer_id: customer_id, total_price: total_price, shop_id: shop_id},
    //     method: "GET",
    //     success: function (rt) {
    //         var resp = $.trim(rt);
    //         // $("#orderStatus").html(resp);
    //         location.reload();
    //     }
    // });

}
</script>
</body>

</html>