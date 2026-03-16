<?php

/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php

require_once("../includes/session.php");
require_once("../includes/db_connection.php");
require_once("../includes/functions.php");
$result = null;
if (isset($_POST['itemsToPrint'])) {

    $docs = "";
    $tr_dates = "";
    $rec_dates = "";
    $count = 0;
    foreach ($_POST['itemsToPrint'] as $item) {
        $count++;
        // $lists .= "'{$item}',";
        $doc = $item['doc'];
        $tr_date = $item['transfered_date'];
        $rec_date = $item['date_recieved'];
        $docs .= "'{$doc}',";
        $tr_dates .= "'{$tr_date}',";
        $rec_dates .= "'{$rec_date}',";
        // echo json_encode($item);
        // if($count > 0) {
        //     break;
        // }
    }
    $docs = rtrim($docs, ", ");
    $rec_dates = rtrim($rec_dates, ", ");
    $tr_dates = rtrim($tr_dates, ", ");
    // $sql .= "where document_number in (";

    $sql = "select CAST(date_recieved AS DATE) as date_r, * from [DailyMart].[dbo].[pCard_Transfer] ";
    $sql .= "where recieve_document_number in (";
    $sql .= $docs;
    $sql .= ") and CAST(created_at AS DATE) in (";
    $sql .= $tr_dates;
    $sql .= ") and CAST(date_recieved AS DATE) in (";
    $sql .= $rec_dates;
    $sql .= ") ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $_SESSION['long_query'] = $sql;
    if($stmt){
        echo 1;
    } else {
        echo 2;
    }
    // echo $_SESSION['long_query'];
}


?>
