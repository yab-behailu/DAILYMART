<?php

/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */
?>
<?php
require('fpdf.php');

require_once("../includes/session.php");
require_once("../includes/db_connection.php");
require_once("../includes/functions.php");
require_once("../includes/validation_functions.php");


$k = 1;
$all_to_print = run_sp_query($_SESSION['long_query']);
$to_print_first = run_sp_single_query($_SESSION['long_query']);

// $counts = find_all_count_report_filter_submitted($_GET["start_date"], $_GET["end_date"], $_GET["location"]);
// $singleCount = find_single_count_report_filter_submitted($_GET["start_date"], $_GET["end_date"], $_GET["location"]);
// $total = $_GET["total_price"];

class PDF extends FPDF
{
    public $to_print_first;

    function __construct($t_p_f)
    {
        parent::__construct('P', 'mm', 'A4');
        $this->to_print_first = $t_p_f;
    }

    // Page header
    function Header()
    {
        // Logo
        $this->Image('../account/images/logo.png', 10, 6, 30);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(200, 5, 'Daily Mini Mart', 0, 0, 'C');
        $this->Ln();
        $this->Ln();
        $this->SetFont('Arial', '', 12);
        $this->Cell(200, 5, 'Gift Card Receiving Form', 0, 0, 'C');
        $this->Ln();
        // Title
        // $this->Cell(30,10,'Customer Order',1,0,'C');
        // Line break
        $this->Ln(10);
        $this->userDetail();
    }

    // Page footer
    function Footer()
    {

        // Position at 1.5 cm from bottom
        $this->SetY(-46);

        // $this->SignArea();

        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function userDetail()
    {
        $shop_name = find_shop_by_id($this->to_print_first['transfer_to_location_code'])['title_en'];
        $shop = ($this->to_print_first['transfer_to_location_code'] != 'head01') ? $shop_name : 'Head Office';
        $this->SetFont('Arial', 'B', 13);
        // Move to the right
        $this->Cell(140, 10, 'Recieved By', 0, 0, 'L');
        $this->Cell(250, 10, 'Delivered By', 0, 0, 'L');
        $this->Cell(250, 10, '', 0, 0, 'L');
        $this->Ln();

        $this->setFont('Times', '', 10);
        
        $this->Cell(22, 5, 'Date Recieved: ', 0, 0, 'L');
        $this->setFont('Times', 'B', 10);
        $this->Cell(117, 5, $this->to_print_first['date_r']->format('Y-m-d'), 0, 0, 'L');
        $this->setFont('Times', '', 10);
        $this->Cell(35, 5, 'Name: ', 0, 0, 'L');
        // $this->Cell(35,5,$string,0,0,'L');
        $this->Ln();
        
        $this->Cell(22, 5, 'Shop Name: ', 0, 0, 'L');
        $this->setFont('Times', 'B', 10);
        $this->Cell(117, 5,  $shop, 0, 0, 'L');
        $this->setFont('Times', '', 10);
        $this->Cell(35, 5, 'Signiture: ', 0, 0, 'L');
        $this->Cell(35, 5, "", 0, 0, 'L');
        $this->Ln();

        $this->Cell(120, 5, 'Shop Manager: ', 0, 0, 'L');
        $this->Ln();
        // }
        $this->Ln(5);
    }

    function headerTable()
    {
        $this->setFont('Times', 'B', 12);
        $this->SetFillColor(240, 240, 240);
        $this->Cell(12, 10, 'No', 1, 0, 'C');
        $this->Cell(80, 10, 'Card Type', 1, 0, 'C');
        $this->Cell(70, 10, 'Barcode No', 1, 0, 'C');
        // $this->Cell(17,10,'Qty', 1,0,'C');
        $this->Cell(27, 10, 'Amount', 1, 0, 'C');
        // $this->Cell(20,10,'Difference', 1,0,'C');
        // $this->Cell(20,10,'Value', 1,0,'C');
        $this->Ln();
    }

    function viewTable($all_to_print)
    {
        $this->headerTable();
        $this->setFont('Times', '', 10);
        $count = 1;
        $total = 0;
        while ($row = sqlsrv_fetch_array($all_to_print, SQLSRV_FETCH_ASSOC)) {
            $total_c = floatval($row['amount']);
            $total += $total_c;
            $this->Cell(12, 7, $count, 1, 0, 'C');
            $this->Cell(80, 7, $row["item_description"] . ' ' . $row["amount"] . ' Birr Card', 1, 0, 'C');
            $this->Cell(70, 7, $row["pCard_qrcode"], 1, 0, 'C');
            // $this->Cell(17,7,$row['qty'], 1,0,'C');
            $this->Cell(27, 7, number_format($row["amount"], 2), 1, 0, 'C');
            // $this->Cell(20,7,number_format($diff,2), 1,0,'C');
            // $this->Cell(20,7,number_format($val,2), 1,0,'R');
            $this->Ln();
            $count++;
        }
        $this->setFont('Times', 'B', 10);
        $this->Cell(162, 7, 'Total', 1, 0, 'C');
        // $this->Cell(80,7, $row["item_description"] . ' ' . $row["amount"] . ' Birr Card' , 1,0,'C');
        // $this->Cell(70,7,$row["pCard_qrcode"], 1,0,'C');
        // $this->Cell(17,7,$row['qty'], 1,0,'C');
        $this->Cell(27, 7, number_format($total, 2), 1, 0, 'C');
        // $this->Cell(20,7,number_format($diff,2), 1,0,'C');
        // $this->Cell(20,7,number_format($val,2), 1,0,'R');
        $this->Ln();
    }

    function SignArea()
    {
        $this->setFont('Times', '', 12);
        // Move to the right
        $this->Cell(60, 5, 'Counted by', 0, 0, 'C');
        $this->Cell(60, 5, 'Checked by', 0, 0, 'C');
        $this->Cell(60, 5, 'Approved by', 0, 0, 'C');
        $this->Ln();
        $this->Cell(60, 5, 'Name_____________________', 0, 0, 'L');
        $this->Cell(60, 5, 'Name_____________________', 0, 0, 'L');
        $this->Cell(60, 5, 'Name_____________________', 0, 0, 'L');
        $this->Ln();
        $this->Cell(60, 5, 'Sign______________________', 0, 0, 'L');
        $this->Cell(60, 5, 'Sign______________________', 0, 0, 'L');
        $this->Cell(60, 5, 'Sign______________________', 0, 0, 'L');
        $this->Ln();
        $this->Ln(10);
    }
}

$pdf = new PDF($to_print_first);
$pdf->AliasNbPages();
$pdf->AddPage('P', 'A4', 0);
$pdf->SetAutoPageBreak(true, 50);
$pdf->viewTable($all_to_print);
$pdf->SetFont('Times', '', 12);
$pdf->Output('I', 'rcvdoc.pdf');
?>