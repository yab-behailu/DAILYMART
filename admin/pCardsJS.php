<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php");

if (isset($_POST["increament_id1"]) && isset($_POST["barcode"])) {
    $i = $_POST["increament_id1"];
    $item = find_pcard_transfer_by_id($_POST["barcode"]);
    ?>
    <tr>
        <td><?php echo $i; ?></td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="transfer_id[]" id="transfer_id[]" class="form-control"
                       value="<?php echo $item["id"]; ?>" readonly
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="item_code[]" id="item_code[]" class="form-control"
                       value="<?php echo $item["item_code"]; ?>" readonly
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="pCard_qrcode[]" id="pCard_qrcode[]" class="form-control"
                       value="<?php echo $item["pCard_qrcode"]; ?>" readonly/>

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="amount[]" id="amount[]" class="form-control"
                       value="<?php echo $item["amount"]; ?>" readonly/>

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="expiry_date[]" id="expiry_date[]" class="form-control"
                       value="<?php echo $item["expiry_date"]; ?>" readonly/>

            </div>
        </td>

    </tr>
    <?php

}
elseif (isset($_POST["increament_id1"])) {
    $i = $_POST["increament_id1"];
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td>
            <div class="col-lg-12 p-0">
                <select name="item[]" id="raw_item" data-plugin-selectTwo
                        class="form-control populate"
                >

                    <option value="">Select Item</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($product)) {
                        ?>
                        <option
                                value="<?php echo $row["id"] ?>"><?php echo $row["code"] . ' / ' . $row["title"]; ?></option>
                    <?php } ?>
                </select>

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="qty[]" id="qty" class="form-control" value="0"
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="cfree[]" id="cfree[]" class="form-control" value="0"
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="gfree[]" id="gfree[]" class="form-control" value="0"
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="remark[]" id="remark[]" class="form-control"
                />

            </div>
        </td>

    </tr>
    <?php

}
elseif (isset($_POST["receive_item"])) {
    $i = $_POST["receive_item"];
    $product = find_all_product();
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td>
            <div class="col-lg-12 p-0">
                <select name="item[]" id="raw_item" data-plugin-selectTwo
                        class="form-control populate"
                >

                    <option value="">Select Received Item</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($product)) {
                        ?>
                        <option
                                value="<?php echo $row["id"] ?>"><?php echo $row["code"] . ' / ' . $row["title"]; ?></option>
                    <?php } ?>
                </select>

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="qty[]" id="qty" class="form-control" value="0"
                />

            </div>
        </td>

        <td>
            <div class="col-lg-12 p-0">
                <input type="text" name="remark[]" id="remark[]" class="form-control"
                />

            </div>
        </td>

    </tr>
    <?php

} elseif (isset($_POST["raw_item"]) && isset($_POST["raw_qty"]) && isset($_POST["pro_item"]) && isset($_POST["pro_qty"])) {
    $pro_item = $_POST["pro_item"];
    $pro_qty = $_POST["pro_qty"];
    $raw_item = json_encode($_POST["raw_item"]);
    $raw_qty = json_encode($_POST["raw_qty"]);

    create_productionBom($_POST["title"], $_POST["pro_item"], $_POST["pro_qty"], $raw_item, $raw_qty, $_SESSION["admin_id"]);

} elseif (isset($_POST["bomId"])) {

    $bom = find_ProductionBom_by_id($_POST["bomId"]);

    $output = '<header class="card-header">';
    $output .= '<h2 class="card-title">' . find_product_by_id($bom["item_id"])["code"] . ' /  ' . find_product_by_id($bom["item_id"])["title"] . ' Production components.</h2>';
    $output .= '</header>';
    $output .= '<div class="card-body" style="padding: 1.0rem 0 1.0rem 1.0rem;">';
    $output .= '<div class="row" style="background: linen;font-size: 17px;">';
    $output .= '<label class="col-lg-2 control-label  pt-2">No</label>';
    $output .= '<label class="col-lg-5 control-label  pt-2">Item</label>';
    $output .= '<label class="col-lg-4 control-label  pt-2">Quantity</label>';
    $output .= '</div> ';
    for ($k = 0; $k < sizeof(json_decode($bom["raw_item_id"])); $k++) {
        if (!empty(json_decode($bom["raw_item_id"])[$k]) && !empty(json_decode($bom["raw_quantity"])[$k])) {
            $output .= '<div class="row" style="border-bottom: 1px solid #eff2f7;">';
            $output .= '<label class="col-lg-2 control-label  pt-2">' . ($k + 1) . '</label>';
            $output .= '<label class="col-lg-5 control-label  pt-2">' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["code"] . ' / ' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["title"] . '</label>';
            $output .= '<label class="col-lg-4 control-label  pt-2">' . json_decode($bom["raw_quantity"])[$k] . ' ' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["measurment"] . '</label>';
            $output .= '</div> ';
        }
    }
    $output .= '</div>';

    echo $output;
} elseif (isset($_POST["bomIds"]) && isset($_POST["qty"])) {

    $bom = find_ProductionBom_by_id($_POST["bomIds"]);

    $output = '<header class="card-header">';
    $output .= '<h2 class="card-title">' . find_product_by_id($bom["item_id"])["code"] . ' /  ' . find_product_by_id($bom["item_id"])["title"] . ' Production components.</h2>';
    $output .= '</header>';
    $output .= '<div class="card-body" style="padding: 1.0rem 0 1.0rem 1.0rem;">';
    $output .= '<div class="row" style="background: linen;font-size: 17px;">';
    $output .= '<label class="col-lg-2 control-label  pt-2">No</label>';
    $output .= '<label class="col-lg-5 control-label  pt-2">Item</label>';
    $output .= '<label class="col-lg-4 control-label  pt-2">Quantity</label>';
    $output .= '</div> ';
    for ($k = 0; $k < sizeof(json_decode($bom["raw_item_id"])); $k++) {
        if (!empty(json_decode($bom["raw_item_id"])[$k]) && !empty(json_decode($bom["raw_quantity"])[$k])) {
            $output .= '<div class="row" style="border-bottom: 1px solid #eff2f7;">';
            $output .= '<label class="col-lg-2 control-label  pt-2">' . ($k + 1) . '</label>';
            $output .= '<label class="col-lg-5 control-label  pt-2">' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["code"] . ' / ' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["title"] . '</label>';
            $output .= '<label class="col-lg-4 control-label  pt-2">' . number_format((json_decode($bom["raw_quantity"])[$k] * $_POST["qty"]), 2, '.', ',') . ' ' . find_product_by_id(json_decode($bom["raw_item_id"])[$k])["measurment"] . '</label>';
            $output .= '</div> ';
        }
    }
    $output .= '</div>';

    echo $output;
}
?>