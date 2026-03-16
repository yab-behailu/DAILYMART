<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");
confirm_admin_logged_in();
?>
<?php


$card_item = find_all_card_item();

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
        <h2>Gift Cards</h2>

        <div class="right-wrapper text-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li style="margin-right: 25px"><span>Gift Cards</span></li>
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
                            <a href="activatecards.php">
                                <button class="btn btn-sm btn-warning text-dark font-weight-bold">
                                    <i class="fa fa-check-circle"></i>
                                    Activate Cards
                                </button>
                            </a>
                            <a href="giftCategories.php">
                                <button class="btn btn-sm border-dark">
                                    View Categories
                                </button>
                            </a>
                            <a href="giftTypes.php">
                                <button class="btn btn-sm border-dark">
                                    View Types
                                </button>
                            </a>
                            <a href="addGiftCard.php">
                                <button class="btn btn-sm btn-success">
                                    <i class="fa fa-plus"></i>
                                    Create new Card
                                </button>
                            </a>
                        </div>

                        <h2 class="card-title ml-3">
                            Gift Cards List
                        </h2>
                    </div>
                </header>
                <div class="card-body pt-0">
                    <?php echo art_message(); ?>
                    <table class="table table-bordered table-striped table-sm table-responsive mb-0" id="datatable-tabletools">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Code</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Description 2</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Max quantity</th>
                                <th>Created At</th>
                                <th>Created By</th>
                                <th>Expires in(days)</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = 1;
                            while ($row = sqlsrv_fetch_array($card_item, SQLSRV_FETCH_ASSOC)) { 
                                    $cat = find_card_category_by_id($row["category"]);
                                    $sub = find_card_subcategory_by_id($row["type"]);
                                    $date_created = $row["year"] . "-" . $row["month"] . "-" . $row["day"]; 
                                    $created_by = find_admin_by_admin_id($row['created_by']);
                                    $status = ($row['active'] == 1) ? "<span class='text-success font-weight-bold'><i class='icon fa fa-check'> Active</span>" : "<span class='text-danger font-weight-bold'><i class='icon fa fa-close'> Disabled</span>";
                                ?>
                            <tr class="">
                                <!-- <td><a href="combo.php?id=<?php echo urldecode($row["id"]);?>"><i class="fa fa-eye"
                                            style="color:black"></i></a></td> -->
                                <td class="align-baseline"><?php echo $row["id"]; ?></td>
                                <td class="align-baseline"><?php echo $row["item_code"]; ?></td>
                                <td class="align-baseline"><a href="<?php echo $row['image']; ?>" target="_blank"><img height="70" src="<?php echo $row['image']; ?>" alt="" style="mix-blend-mode: multiply !important;"></a></td>
                                <td class="align-baseline"><?php echo $row['item_description'] ?></td>
                                <td class="align-baseline"><?php echo $row['item_description_2'] ?></td>
                                <td class="align-baseline"><?php echo $cat['description']; ?></td>
                                <td class="align-baseline"><?php echo $sub['description']; ?></td>
                                <td class="align-baseline"><?php echo number_format($row["amount"], 2); ?></td>
                                <td class="align-baseline"><?php echo $row["currency"]; ?></td>
                                <td class="align-baseline"><?php echo $row["max_quantity"]; ?></td>
                                <td class="align-baseline"><?php echo $date_created; ?></td>
                                <td class="align-baseline"><?php echo $created_by['user_name']; ?></td>
                                <td class="align-baseline"><?php echo $row["expiry_date"]; ?></td>
                                <td class="align-baseline" style="white-space: nowrap !important;"><?php echo $status; ?></td>
                                <!-- <td>
                                    <input class="<?php echo $row['id'] ?>" type="checkbox"
                                        onclick="check(this, <?php echo $row['id']; ?>)" <?php if($checked) { ?> checked
                                        <?php } ?>>
                                </td> -->
                                <td class="align-baseline">
                                    <a href="editgiftCard.php?id=<?php echo urldecode($row["id"]);?>"><i
                                            class="fa fa-pencil text-success"></i></a>
                                    <a onclick="return confirm('Are you sure?');"
                                        href="addcards.php?deleteCard=1&id=<?php echo urldecode($row["id"]);?>"><i
                                            class="fa fa-trash ml-1" style="color: red"></i></a>
                                </td>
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
$(document).ready(function() {
        $('#datatable-tabletools').dataTable({
            "buttons": [
                {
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