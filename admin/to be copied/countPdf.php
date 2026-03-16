<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
require('fpdf.php');

$k = 1;
$counts = find_all_count_report_filter_submitted($_GET["start_date"], $_GET["end_date"], $_GET["location"]);
$singleCount = find_single_count_report_filter_submitted($_GET["start_date"], $_GET["end_date"], $_GET["location"]);
// $total = $_GET["total_price"];

class PDF extends FPDF
{
    public $singleCount1;

    function __construct($sc){
        parent::__construct('P', 'mm', 'A4');
        $this->singleCount1 = $sc;
    }

    // Page header
function Header()
{
    // Logo
    $this->Image('../account/images/logo.png',10,6,30);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Move to the right
    $this->Cell(200,5,'Inventory Count Sheet',0,0,'C');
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

    $this->SignArea();

    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}

function userDetail(){
    $singleCount = $this->singleCount1;
    $location = find_shop_by_id($singleCount["location"]);
    $string= $singleCount["date_of_count"]->format('Y-m-d');

    $this->SetFont('Arial','B',13);
    // Move to the right
    $this->Cell(120,10,'Daily Mini Mart PLC',0,0,'L');
    $this->Cell(210,10,'Inventory Count',0,0,'L');
    $this->Ln();
    
    $this->setFont('Times', '', 10);
    
    $this->Cell(120,5,'Address: Addis Ababa, Yeka Sub City, Woreda 13',0,0,'L');
    $this->Cell(35,5,'DATE ',0,0,'L');
    $this->Cell(35,5,$string,0,0,'L');
    $this->Ln();

    // $this->Cell(120,5,'Delivery Method: '.$row["delivery_method"],0,0,'L');
    // $this->Cell(35,5,'#Order No ',0,0,'L');
    // $this->Cell(35,5,$orderId,0,0,'L');
    // $this->Ln();
    
    $this->Cell(120,5,'Phone: +251978155119',0,0,'L');
    $this->Cell(35,5,'Counted By ',0,0,'L');
    $this->Cell(35,5,"",0,0,'L');
    // $this->Cell(35,5,ucfirst($_GET["by"]),0,0,'L');
    $this->Ln();
    
    $this->Cell(120,5,'Shop Location: '.$location['title_en'],0,0,'L');
    // if($row['status'] == 0){
    //     $this->Cell(35,5,'Status',0,0,'L');
    //     $this->Cell(35,5,'Open',0,0,'L');
    // }
    // else{
    //     $this->Cell(35,5,'Status',0,0,'L');
    //     $this->Cell(35,5,'Delivered',0,0,'L');
    // }
    $this->Ln();
    $this->Ln(5);


    // $this->SetFont('Arial','B',13);
    // // Move to the right
    // $this->Cell(120,10,'Customer',0,0,'L');
    // $this->Ln();

    // $this->setFont('Times','',10);

    // $this->Cell(120,5,$row['name'],0,0,'L');
    // $this->Ln();
    // if(isset($landMark)){
    //     $this->Cell(120,5,$landMark['title_en'],0,0,'L');
    //     $this->Ln();
    // }
    // $this->Cell(120,5,'Phone No: '.$row['mobile_no'],0,0,'L');
    // $this->Ln();
    // $this->Cell(120,5,'Delivery Date: '.$row['delivery_date'],0,0,'L');
    // $this->Ln();

    // $this->Ln(5);
}

function headerTable(){
    $this->setFont('Times','B',12);
    $this->SetFillColor(240, 240, 240);
    $this->Cell(12,10,'Code', 1,0,'C');
    $this->Cell(26,10,'Barcode', 1,0,'C');
    $this->Cell(80,10,'Description', 1,0,'C');
    $this->Cell(17,10,'Qty', 1,0,'C');
    $this->Cell(17,10,'Nav Qty', 1,0,'C');
    $this->Cell(20,10,'Difference', 1,0,'C');
    $this->Cell(20,10,'Value', 1,0,'C');
    $this->Ln();
}

function viewTable($counts, $total, $singleCount){
    $this->headerTable();
    $this->setFont('Times','',10);
    while ($row = sqlsrv_fetch_array($counts, SQLSRV_FETCH_ASSOC)) {
        $item = find_item_by_item_id($row['item_id']);
        $item_no = $row["item_id"];
        $location = $_GET["location"]; 
        $location_sub = substr($location, -2);
        $date = date_format($row['date_of_count'], 'Y-m-d');
        $nav_result = find_nav_quantity_where_item($item_no, $location_sub, $date);
        $diff = floatval($row["qty"]) - floatval($nav_result["quantity"]);
        $val = floatval(find_item_last_direct_cost($item_no)['last_direct_cost']) * floatval($diff);
        $ends = (strlen(trim($item['title_en'])) > 35) ? "..." : "";
        $string_to_view = trim(substr($item['title_en'], 0, 35)) . $ends;

        $this->Cell(12,7,$row['item_id'], 1,0,'C');
        $this->Cell(26,7,strval($item["item_code1"]), 1,0,'C');
        $this->Cell(80,7, $string_to_view, 1,0,'L');
        // $this->MultiCell(90,6, $item['title_en'], 'LRT', 'L', 0);
        // $current_y = $this->GetY();
        // $current_x = $this->GetX();
        // $this->MultiCell(80,7, $item['title_en'], 'LRT', 'L', 0);
        // $this->SetXY($current_x + 80, $current_y);
        $this->Cell(17,7,$row['qty'], 1,0,'C');
        // vcell($c_width,$c_height,$x_axis,$text)
        $this->Cell(17,7,number_format($nav_result["quantity"], 2), 1,0,'C');
        $this->Cell(20,7,number_format($diff,2), 1,0,'C');
        $this->Cell(20,7,number_format($val,2), 1,0,'R');
        $this->Ln();
    }
    // $this->Cell(158,10,'SUBTOTAL ',0,0,'R');
    // $this->Cell(158,10,'TOTAL ',0,0,'R');
    // $this->Cell(17,7, $total,1,0,'R');
    // $this->Ln();
    // $this->Cell(40,7,'Remark',0,0,'L');
    // $this->Cell(118,7,'TAX ',0,0,'R');
    // $this->Cell(17,7, ' - ',1,0,'R');
    // $this->Ln();
    // $this->Cell(60,7,'',0,0,'L', true);
    // $this->Cell(98,7,'SHIPPING ',0,0,'R');
    // $this->Cell(17,7, ' - ',1,0,'R');
    // $this->Ln();
    // $this->Cell(60,7,'',0,0,'L', true);
    // $this->Cell(85,7,'',0,0,'R');
    // $this->Cell(13,7,'OTHER ','B',0,'R');
    // $this->Cell(17,7, ' - ',1,0,'R');
    // $this->Ln();
    // $this->setFont('Times','B',10);
    // $this->Cell(158,7,'TOTAL ',0,0,'R');
    // $this->Cell(17,7, $total,1,0,'R');
    // $this->Ln(15);
}

function SignArea()
{
    $this->setFont('Times','',12);
    // Move to the right
    $this->Cell(60,5,'Counted by',0,0,'C');
    $this->Cell(60,5,'Checked by',0,0,'C');
    $this->Cell(60,5,'Approved by',0,0,'C');
    $this->Ln();
    $this->Cell(60,5,'Name_____________________',0,0,'L');
    $this->Cell(60,5,'Name_____________________',0,0,'L');
    $this->Cell(60,5,'Name_____________________',0,0,'L');
    $this->Ln();
    $this->Cell(60,5,'Sign______________________',0,0,'L');
    $this->Cell(60,5,'Sign______________________',0,0,'L');
    $this->Cell(60,5,'Sign______________________',0,0,'L');
    $this->Ln();
    // Title
    // $this->Cell(30,10,'Customer Order',1,0,'C');
    // Line break
    $this->Ln(10);
}

}

// Instanciation of inherited class
$pdf = new PDF($singleCount);
$pdf->AliasNbPages();
$pdf->AddPage('P','A4',0);
$pdf->SetAutoPageBreak(true,50);
// $pdf->userDetail($singleCount);
// $pdf->headerTable();
$pdf->viewTable($counts, 0, $singleCount);
// $pdf->SignArea();
$pdf->SetFont('Times','',12);
$pdf->Output('I', date_create_from_format('Y-m-d', $_GET["start_date"])->format('Ymd') . $_GET["location"].'.pdf');
?>