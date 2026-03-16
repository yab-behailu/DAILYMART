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
$now_date = new DateTime();
$now = $now_date->getTimestamp();
?>
<?php

// $date = $_GET['date'];
// $card_item = find_all_pcard_transfer_by_date($date);
$card_item = find_all_pcard_purchase_group();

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
        <h2>Purchase pCards Transfer</h2>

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

                            <a id="rcv_btn_a" href="#" class="disabled">
                                <button class="rcv_btn btn btn-sm btn-success px-4 disabled" style="color:white">
                                    <i class="fa fa-print"></i>
                                    Print
                                </button>
                            </a>
                        </div>
                        <a href="pCardsPurchase.php">
                            <i class="fa fa-arrow-left ml-3"></i>
                        </a>
                        <h2 class="card-title ml-3">
                            Purchase pCards 
                        </h2>
                    </div>
                </header>
                <div class="card-body pt-0">
                    <?php echo art_message(); ?>
                    <table class="table table-bordered table-striped  table-sm table-sm mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th class="text-center">Print</th>
                                <!-- <th>Date Purchased</th> -->
                                <!-- <th>Recieve Doc No</th> -->
                                <th>Purchase Date</th>

                                <?php
                                $k = 1;
                                $all_groups = find_all_pcard_purchase_group_by_amt();
                                $card_amounts = [];
                                while ($row = sqlsrv_fetch_array($all_groups, SQLSRV_FETCH_ASSOC)) {
                                    $card_amounts[] = $row['amount'];
                                ?>
                                    <th class=""><?php echo $row['amount']; ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = 1;
                            while ($row = sqlsrv_fetch_array($card_item, SQLSRV_FETCH_ASSOC)) {
                                if ($row["document_date2"] != null) {
                                    // $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"];
                                    // $date_c = strtotime($row["created_at"]);
                                    $date_created = $row["created_at"]->format('Y-m-d');
                                    $date_rec = $row["document_date2"]->format('Y-m-d');
                                    $date_created_r = $row["year_r"] . "-" . $row["month_r"] . "-" . $row["day_r"];
                                    if ($user['shop_location'] == 'all' || ($user['shop_location'] == $row['location_code'])) {
                                    ?>
                                        <tr class="">

                                            <td>
                                                <div class="text-center">
                                                    <input class="cboxes" type="checkbox" value="" id="save_<?php echo "document_number" ?>" onChange="addToActivateList('<?php echo $row["location_code"]; ?>', '<?php echo $date_rec; ?>', '<?php echo $date_created; ?>')">
                                                </div>
                                            </td>
                                            <!-- <td class="align-baseline"><?php echo $date_created_r; ?></td> -->
                                            <!-- <td class="align-baseline"><?php echo $row["recieve_document_number"]; ?></td> -->
                                            <td class="align-baseline"><?php echo $date_created; ?></td>
                                            <?php
                                            $k = 1;
                                            $k_ = 1;
                                            $all_amt = find_all_pcard_purchase_by_doc_group_by_amt();
                                            $card_amount_values = [];
                                            while ($row2 = sqlsrv_fetch_array($all_amt, SQLSRV_FETCH_ASSOC)) {
                                                $card_amount_values[$row2['amount'] . '-' . $date_created] = $row2['value'];
                                            }
                                            for ($i = 0; $i < sizeof($card_amounts); $i++) {
                                                ?>
                                                    <td class="align-baseline">
                                                        <?php
                                                        // echo $card_amounts[$i]
                                                        if (isset($card_amount_values[$card_amounts[$i] . '-' . $date_created])) {
                                                            echo $card_amount_values[$card_amounts[$i] . '-' . $date_created];
                                                        } else {
                                                            echo '0';
                                                        }
                                                        ?>
                                                    </td>
                                                <?php
                                            }
                                            ?>

                                        </tr>
                                <?php
                                    }
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <?php print_r($card_amount_values); ?>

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
    listtoRecieve = {};

    // function listPrint() {
    //     if (recieveCards(false) == true) {
    //         // do sth
    //     };
    // }
    window.onload = () => {
        console.log('load');
        $('.cboxes').prop('checked', false);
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
                if (reload) {
                    window.location.reload();
                } else {
                    ret = true;
                }
                // }
            }

        });
        return ret;
    }

    function printDoc() {
        console.log("recieveCards()");
        var ret = false;
        $.ajax({
            type: "POST",
            url: "preparePrintPurchaseDoc.php",
            data: {
                itemsToPrint: listtoRecieve,
            },
            success: function(response) {
                console.log(response);
                if (response == 1) {
                    window.open("printPurchaseDoc.php", '_blank');
                }
                // if(exit_code == 0){
                // if (reload) {
                //     window.location.reload();
                // } else {
                //     ret = true;
                // }
                // }
            }

        });
        return ret;
    }

    function addToActivateList(doc, date_recieved, transfered_date) {
        console.log("adding to list " + doc);
        if (listtoRecieve['i' + doc + date_recieved] != null) {
            console.log('in list. index is: i' + doc + date_recieved);
            var index = 'i' + doc + date_recieved;
            console.log('deleting: ' + index);
            delete listtoRecieve[index];
        } else {
            console.log('index is: i' + doc + date_recieved);
            // listtoRecieve.push(
            listtoRecieve['i' + doc + date_recieved] = {
                'doc': doc,
                'date_recieved': date_recieved,
                'transfered_date': transfered_date
            }
            // );
        }
        console.log(listtoRecieve);
        if (Object.keys(listtoRecieve).length > 0) {
            // var mainLocation = buildPrintURL();
            // console.log(mainLocation);
            $(".rcv_btn").prop('class', 'rcv_btn btn btn-sm btn-success px-4');
            // $(".rcv_btn").prop('onclick', 'printDoc()');
            $(".rcv_btn").attr("onclick", 'printDoc()');
            // $("#rcv_btn_a").prop('href', mainLocation);
            // $("#rcv_btn_a").prop('onclick', mainLocation);
            $("#rcv_btn_a").prop('class', '');
        } else {
            $(".rcv_btn").prop('class', 'rcv_btn btn btn-sm btn-success px-4 disabled');
            $("#rcv_btn_a").prop('href', '#');
            $("#rcv_btn_a").prop('href', '#');
            $("#rcv_btn_a").prop('class', 'disabled');
        }
    }

    function buildPrintURL() {
        var url = 'printRecieveDoc.php';
        if (listtoRecieve.length > 0) {
            url += '?date=';
        }
        for (let index = 0; index < listtoRecieve.length; index++) {
            const element = listtoRecieve[index];
            if (index != 0) {
                url += ",";
            }
            url += element;
        }
        return url;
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