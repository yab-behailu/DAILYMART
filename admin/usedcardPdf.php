<?php require_once("../includes/db_connection.php"); ?>
<?php require_once("../includes/session.php"); ?>
<?php require_once("../includes/functions.php"); ?>
<?php require_once("../includes/validation_functions.php"); ?>
<?php
require('fpdf.php');

$k = 1;
$counts = find_used_pcard_report_filter($_GET["start_date"], $_GET["end_date"], $_GET["location"]);
$singleCount = find_single_used_pcard_report_filter($_GET["start_date"], $_GET["end_date"], $_GET["location"]);

if(empty($singleCount)){
    $_SESSION['flash_message'] = "There is No data on the selected date";
    header("Location: https://dailymart.ab-ig.com/dailyMart/admin/pCardsUse.php"); 
    exit();
}
// print_r($singleCount["created_at"]);
// echo 'something';
// exit();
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
    $this->Cell(200,5,'Gift Card Sales',0,0,'C');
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
    if($_GET['location'] == 'all'){
        $location['title_en'] = 'All Locaions';
    }else{
        $location = find_shop_by_id($singleCount["location_code"]);
    }
    
    $string= $singleCount["created_at"]->format('Y-m-d');
    // $string= date('Y-m-d', strtotime($singleCount["created_at"]));
    // print_r($singleCount["created_at"]);
    // exit();

    $this->SetFont('Arial','B',13);
    // Move to the right
    $this->Cell(120,10,'Daily Mini Mart PLC',0,0,'L');
    $this->Cell(210,10,'',0,0,'L');
    $this->Ln();
    
    $this->setFont('Times', '', 10);
    
    $this->Cell(120,5,'Address: Addis Ababa, Yeka Sub City, Woreda 13',0,0,'L');
    $this->Cell(10,5,'From: ' . date('Y/m/d', strtotime($_GET["start_date"])),0,0,'L');
    $this->Ln();

    // $this->Cell(120,5,'Delivery Method: '.$row["delivery_method"],0,0,'L');
    // $this->Cell(35,5,'#Order No ',0,0,'L');
    // $this->Cell(35,5,$orderId,0,0,'L');
    // $this->Ln();
    
    $this->Cell(120,5,'Phone: +25146262626',0,0,'L');
    $this->Cell(10,5,'To: ' . date('Y/m/d', strtotime($_GET["end_date"])),0,0,'L');
    $this->Cell(35,5,' ',0,0,'L');
    $this->Cell(35,5,'',0,0,'L');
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
    $this->Cell(27,10,'Sales Doc No', 1,0,'C');
    $this->Cell(27,10,'FS Number', 1,0,'C');
    $this->Cell(45,10,'Customer Name', 1,0,'C');
    $this->Cell(27,10,'Card Amount', 1,0,'C');
    $this->Cell(36,10,'Bal. at '. date('Y/m/d', strtotime($_GET["end_date"])),1,0,'C');
    $this->Cell(27,10,'Used Amount', 1,0,'C');
    $this->Ln();
}

function viewTable($counts, $total, $singleCount){
	
    $this->headerTable();
    $this->setFont('Times','',10);
    $temp_total = 0;
    while ($row = sqlsrv_fetch_array($counts, SQLSRV_FETCH_ASSOC)) {
        $balance = find_sales_card_and_balance_by_user($row['sales_document_number']);
        $item = find_item_by_item_id($row['item_code']);
		$customer_name = $row['Used_by_cust_name'];
		$balance_at_specified_date = balance_at_date($_GET["start_date"], $row['Used_by_cust_name']);
		$remaining_amount_at_date = $balance['amount'] - $balance_at_specified_date;

        $this->Cell(27,7,$row['sales_document_number'], 1,0,'C');
        $this->Cell(27,7,$row['FS_number'], 1,0,'C');
        // $this->Cell(26,7,$item["item_code1"], 1,0,'C');
        $this->Cell(45,7, $row['Used_by_cust_name'], 1,0,'L');
        $this->Cell(27,7, number_format($balance['amount'], 2), 1,0,'L');
		$this->Cell(36,7, number_format($remaining_amount_at_date, 2), 1,0,'L');
        //$this->Cell(36,7, number_format($balance['balance'], 2), 1,0,'L');
        // $this->MultiCell(90,6, $item['title_en'], 'LRT', 'L', 0);
        $this->Cell(27,7,number_format($row['used_amount'], 2), 1,0,'R');
        $this->Ln();
        $temp_total += $row['used_amount'];
    }
    $this->setFont('Times','B',12);
    $this->Cell(126,7, '', 0,0,'R');
    $this->Cell(36,7, 'Total', 1,0,'R');
    // $this->MultiCell(90,6, $item['title_en'], 'LRT', 'L', 0);
    $this->Cell(27,7,number_format($temp_total, 2), 1,0,'R');
    $this->Ln();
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
    $this->Cell(60,5,'Casher',0,0,'C');
    $this->Cell(60,5,'Shop Manager',0,0,'C');
    $this->Cell(60,5,'Finance',0,0,'C');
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
// $pdf->Output('I', date_create_from_format('Ymd', strtotime($_GET["start_date"])) . $_GET["location"].'.pdf');
$pdf->Output('I', date_create_from_format('Y-m-d', $_GET["start_date"])->format('Ymd') . $_GET["location"].'.pdf');
?>