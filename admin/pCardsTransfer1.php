<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
$user = find_admin_by_admin_username($_SESSION["username"]);
$r1 = find_resource_by_name("pcard transfer");
if (!check_privilege($user['role_id'], $r1['id'], 1)) {
    redirect_to('../account/login.php');
}
?>
<?php


$card_item = find_all_pcard_transfer();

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
        <h2>pCards Transfer</h2>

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
    <div class="row justify-content-center">
        <div class="col">
            <section class="card" style="margin-top: 20px !important;">
                <header class="card-header">
                    <div class="row">
                        <div class="card-actions">

                            <a href="addpCardTransfer.php">
                                <button class="btn btn-sm btn-success">
                                    <i class="fa fa-plus"></i>
                                    Transfer pCard
                                </button>
                            </a>
                        </div>
                        <a href="pCards.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                            pCards Transfer List
                        </h2>
                    </div>
                </header>
                <div class="card-body pt-0">
                    <div class="container mt-2 ml-0" style="margin-bottom: -50px;">
                        <div class="row justify-content-between ml-1">
                            <div class="btn-group flex-wrap " style="z-index: 100;" role="group" aria-label="Basic example">
                                <a 
                                    class="rcv_btn btn btn-sm btn-success px-4 disabled"
                                    style="color:white" onclick="recieveCards(true)">
                                    <i class="fa fa-check"></i>
                                    Recieve
                                </a>
                                <a class="bg-warning disabled" style="width: 1px;">
                                    <!-- <i class="fa fa-check"></i> -->
                                    
                                </a>
                                <a 
                                    class="rcv_btn btn btn-sm btn-warning px-4 disabled text-dark"
                                    style="color:white">
                                    <i class="fa fa-list"></i>
                                    List Doc. To Print
                                </a>
                            </div>
                        </div>
                        <?php echo art_message(); ?>
                    </div>
                        <table class="table table-bordered table-striped table-sm mb-0" id="datatable-tabletools">
                            <thead>
                                <tr>
                                    <th>Document No</th>
                                    <!-- <th>Purchase Doc No</th> -->
                                    <th>Barcode</th>
                                    <!-- <th>Item Code</th> -->
                                    <!-- <th>Item Image</th> -->
                                    <th>Description and Details</th>
                                    <th>From Shop</th>
                                    <th>To Shop</th>
                                    <!-- <th>Amount</th> -->
                                    <!-- <th>Expires in(days)</th> -->
                                    <!-- <th>Transfer At</th> -->
                                    <!-- <th>Transfer By</th> -->
                                    <th>Transfer</th>
                                    <th>Sales</th>
                                    <!-- <th>Actions</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 1;
                                while ($row = sqlsrv_fetch_array($card_item, SQLSRV_FETCH_ASSOC)) {

                                    $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"];
                                    $created_by = find_admin_by_admin_id($row['transfer_by']);
                                    $item = find_pcard_by_item_code($row["item_code"]);
                                    $ids = "c" . $row["id"];
                                    if ($user['shop_location'] == 'all' || ($user['shop_location'] == $row['transfer_from_location_code']) || ($user['shop_location'] == $row['transfer_to_location_code'])) {
                                ?>
                                        <tr class="">

                                            <td class="align-baseline"><?php echo $row["document_number"]; ?></td>
                                            <!-- <td class="align-baseline"><?php echo $row["purchase_document_number"]; ?></td> -->
                                            <td class="align-baseline"><?php echo $row["pCard_qrcode"]; ?></td>
                                            <!-- <td class="align-baseline"><a href="<?php echo $item['image']; ?>" target="_blank"><img height="70" src="<?php echo $item['image']; ?>" alt="" style="mix-blend-mode: multiply !important;"></a></td> -->
                                            <!-- <td class="align-baseline"><?php echo $item['item_description'] ?></td> -->
                                            <td class="align-baseline">
                                                <a type="button" style="cursor: pointer; font-weight: bold;" data-toggle="modal" data-target="#exampleModal" onclick="setvalues('<?php echo $item["item_description"]; ?>', '<?php echo number_format($row["amount"], 2); ?>' , '<?php echo $row["expiry_date"]; ?>' , '<?php echo $item['image']; ?>' , '<?php echo $row["item_code"]; ?>', '<?php echo $created_by['user_name']; ?>',  '<?php echo $date_created; ?>')">
                                                    <u> <i class="fa fa-list mr-1" aria-hidden="true"></i> <?php echo $item['item_description'] . " (" . number_format($row["amount"], 2) . ")" ?></u>
                                                </a>
                                            </td>
                                            <td class="align-baseline"><?php echo $row['transfer_from_location_description'] ?></td>
                                            <td class="align-baseline"><?php echo $row['transfer_to_location_description'] ?></td>
                                            <td>
                                                <?php
                                                $r1 = find_resource_by_name("pcard transfer");
                                                $can_modify_recieve = ($user['shop_location'] == 'all') || ($user['shop_location'] == $row['transfer_to_location_code']);
                                                $has_privilege = check_privilege($user['role_id'], $r1['id'], 2);

                                                if ($row['activation_status'] == 1) {
                                                    echo '<div class="text-center">Received</div>';
                                                } else if ($has_privilege && $can_modify_recieve) {
                                                ?>
                                                    <div class="text-center">
                                                        <input type="checkbox" value="" id="save_<?php echo $row["document_number"]; ?>" onChange="addToActivateList('<?php echo $row["document_number"]; ?>')">
                                                    </div>
                                                <?php
                                                } else {
                                                    echo '<div class="text-center">Not Recieved</div>';
                                                }
                                                ?>
                                            </td>


                                            <td class="align-baseline" style="white-space: nowrap !important;">

                                                <a href="#">
                                                    <?php echo ($row['sales_status'] == '1') ? "<span class='text-success font-weight-bold'><i class='icon fa fa-check'></i> Sold Out</span>" : "<span class='text-danger font-weight-bold'><i class='icon fa fa-close'></i> Not Sold</span>"; ?>
                                                </a>
                                            </td>
                                            <!-- <td class="align-baseline">
                                    <a href="#"><i class="fa fa-pencil text-success"></i></a>
                                    <a onclick="return confirm('Are you sure?');"
                                        href="createpCards.php?deletePCardTransfer=1&id=<?php echo urldecode($row["id"]); ?>"><i
                                            class="fa fa-trash ml-1" style="color: red"></i></a>
                                </td> -->
                                        </tr>
                                <?php
                                    }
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

                            <h2 class="card-title">Update Transfer Status</h2>
                        </header>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-3 control-label text-lg-right pt-2">Status</label>

                                <div class="col-lg-9">
                                    <select name="con" id="status" data-plugin-selectTwo class="form-control populate" style="width: 100%">
                                        <option value='1'>Received</option>
                                        <option value='0'>Not Received</option>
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
    listtoRecieve = [];

    function listPrint(){
        if(recieveCards(false) == true){
            // do sth
        };
    }

    function recieveCards(reload) {
        console.log("recieveCards()");
        var ret = false;
        $.ajax({
            type: "GET",
            url: "addpcardtransfers.php",
            data: {
                itemsToRecieve: listtoRecieve,
                recieveItems: 1
            },
            success: function(response) {
                // window.location = "pCardsTransfer.php";
                console.log(response);
                // if(exit_code == 0){
                    if(reload){
                        window.location.reload();
                    } else {
                        ret = true;
                    }
                // }
            }
    
        });
        return ret;
    }
    function addToActivateList(doc) {
        console.log("addToActivateList("+doc+")");
        console.log("listtoRecieve.includes(doc)= "+listtoRecieve.includes(doc));
        if(listtoRecieve.includes(doc)){
            var index = listtoRecieve.indexOf(doc);
            if(index != -1){
                listtoRecieve.splice(index, 1);
            }
        } else {
            listtoRecieve.push(doc);
        }
        console.log(listtoRecieve);
        if(listtoRecieve.length > 0){
            $(".rcv_btn").prop('class', 'btn btn-sm btn-success px-4');
        } else {
            $(".rcv_btn").prop('class', 'btn btn-sm btn-success px-4 disabled');
        }
    }

    function pcards_id(id) {
        document.cookie = "pCardTransfer_Id=" + id;
    }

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

    function saveStatus() {

        var cards_id = "";

        var allcookies = document.cookie;

        // Get all the cookies pairs in an array
        cookiearray = allcookies.split(';');

        // Now take key value pair out of this array
        for (var i = 0; i < cookiearray.length; i++) {
            name = cookiearray[i].split('=')[0].toString().trim();
            value = cookiearray[i].split('=')[1];

            if (name == "pCardTransfer_Id") {
                cards_id = value.toString();
            }
        }

        var status = $('#status').val();


        $.ajax({
            type: "POST",
            url: "createpCards.php",
            data: "pCardTransfer_Id=" + cards_id + "&status=" + status,
            success: function(response) {
                window.location = "pCardsTransfer.php";
            }

        });
    }


    $(document).ready(function() {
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
        })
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