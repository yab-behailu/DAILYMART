<?php 
require_once('../includes/db_connection.php');
require_once("../includes/session.php");
require_once('../includes/functions.php');

// print_r(find_customer_by_qrcode($_GET['qr'], $_GET['pin']));
// echo '<br><br><br><br>';
// print_r(attempt_login_customer_qrcode($_GET['qr'], $_GET['pin']))
print_r(find_single_used_pcard_report_filter('2021-09-09','2021-09-09','102'));
$var = find_admin_by_admin_username($_SESSION['username']);
var_dump($var);
//?start_date=2021-08-06&end_date=2021-08-06&by=mekbeb&location=102
// print_r(find_single_count_report_filter_submitted('2021-08-06', '2021-08-06', 'mekbeb', '102'));
// print_r($string['created_at']);
?>