<?php 

//require("db.php");
require("db_connection.php");
require_once("session.php");


if(isset($_GET['add_current_location'])) {
    add_current_location();
	
}
if(isset($_GET['pinned_location'])) {
    add_pinned_location();
	
}
if(isset($_GET['pinned_location_v2'])) {
    add_pinned_location_v2();
	
}
if(isset($_GET['set_home_one'])) {
    set_home_one();
	
}
if(isset($_GET['set_home_two'])) {
    set_home_two();
	
}

if(isset($_GET['set_home_two'])) {
    set_office();
	
}
if(isset($_GET['save_address'])) {
    save_address();
	
}
if(isset($_GET['save_address_v2'])) {
    save_address_v2();
	
}
if(isset($_GET['load_addresses'])) {
    load_addresses();
	
}

if(isset($_GET['delete_location'])) {
    delete_location();
	
}
if(isset($_GET['calculate_distance'])) {
    calc_distance();
	
}
if(isset($_GET['get_user_id'])) {
    get_user_id();
	
}
if(isset($_GET['get_all_locations'])) {
    get_all_locations();
	
}
if(isset($_GET['get_current_location'])) {
    get_current_location();
	
}
if(isset($_GET['calc_dist_pinned_ajax'])){
	calc_dist_pinned_ajax();
}
if(isset($_GET['update_street_address'])){
	update_street_address();
}


function add_current_location(){
	global $connection;
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
    $lat = $_GET['lat'];
    $lng = $_GET['lng'];
	//$user_id='abdi';
	//$lat = 9.016610499999999;
	//$lng = 38.7577503;

	 $sqldata = "select user_id ,latitude,longitude,pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."'";
$result_set = sqlsrv_query($connection, $sqldata);
	//$num_rows=mysqli_num_rows($sqldata);
    $num_rows = 0;
	while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        $num_rows++;

    }
	  
	
	if($num_rows > 0){
		$query = "UPDATE [DailyMart].[dbo].[current_location] set latitude='".$lat."' , longitude='".$lng."' , pinned_latitude = '".$lat."', pinned_longitude='".$lng."' where user_id = '".$user_id."'";
 

           $result_set = sqlsrv_query($connection, $query);

    
	}else{
		 $query = "INSERT INTO [DailyMart].[dbo].[current_location] " .
       " (user_id, latitude, longitude, pinned_latitude,pinned_longitude) " .
        " VALUES ( '".$user_id."', '".$lat."', '".$lng."','".$lat."','".$lng."')";
		
			$user_set = sqlsrv_query($connection, $query);
    //confirm_query($user_set);

    //if ($user_set) {
        // Success

    //    return true;
    //} else {
        // Failure
    //    return false;
    //}
	}
	echo $user_id;
}
function save_address(){  //save_address=yes&loc_desc='+loc_desc
	global $connection;
	$loc_desc = $_GET['loc_desc'];
	 
	if(strlen($loc_desc) > 15){
		$loc_desc = substr($loc_desc, 0, 15)."...";
	}
	$address_type = $_GET['address_type'];
	$img_path = "admin/user_images/map_img/".$address_type.".png";
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat = 0;
	$lng = 0;
	$lat_current = 0;
	$lng_current = 0;
	//to find the pinned location
	$pinned_location = "select latitude, longitude, pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
      $result_set = sqlsrv_query($connection, $pinned_location);
	  while ($pinned = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	  $lat_current = $pinned["latitude"];
	  $lng_current = $pinned["longitude"];
	  $lat = $pinned["pinned_latitude"];
	  $lng = $pinned["pinned_longitude"];
  }
  
  
  
//to find whether there is a record
	$sqldata = "select user_id from [DailyMart].[dbo].[addresses] where user_id='".$user_id."' ";
	$result_set = sqlsrv_query($connection, $sqldata);
   $num_rows = 0;
	while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	
	$num_rows++;
	}  
	if($num_rows > 0){
		// to find the number of addresses
  $num_addresses = "select num_addr from [DailyMart].[dbo].[addresses] where user_id='".$user_id."' ";
  $result_set = sqlsrv_query($connection, $num_addresses);
  while($num_address = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)){
	  $num_addr = $num_address["num_addr"];
  }
  // to update
  if($num_addr == 0){	  
		$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_one_lat='".$lat."' , loc_one_lng='".$lng."' ,loc_one_desc= '".$loc_desc."', num_addr = '1',loc_one_img='".$img_path."' where user_id = '".$user_id."'";

  }else if($num_addr == 1){
	  	$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_two_lat='".$lat."' , loc_two_lng='".$lng."' , loc_two_desc='".$loc_desc."', num_addr = '2',loc_two_img='".$img_path."' where user_id = '".$user_id."'";
  
  }
else if($num_addr == 2){
	$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_three_lat='".$lat."' , loc_three_lng='".$lng."', loc_three_desc = '".$loc_desc."',  num_addr = '3',loc_three_img='".$img_path."' where user_id = '".$user_id."'";
}  
else if ($num_addr == 3){
	// do nothing
}

if($num_addr < 3){
	 //to update individual components
 $result_set = sqlsrv_query($connection, $query);
 
}
		
	}else{
		 $query = "INSERT INTO [DailyMart].[dbo].[addresses] " .
       " (user_id, loc_one_lat, loc_one_lng,loc_one_desc, loc_two_lat,loc_two_lng,loc_two_desc, loc_three_lat,loc_three_lng,loc_three_desc, num_addr) " .
        " VALUES ( '".$user_id."', '".$lat."', '".$lng."','".$loc_desc."','".$lat_current."','".$lng_current."','not set','".$lat_current."','".$lng_current."','not set', '1')";
        

    $user_set = sqlsrv_query($connection, $query);
 
	}
	
}
function save_address_v2(){
  global $connection;
	$loc_desc = $_GET['loc_desc'];
	 
	if(strlen($loc_desc) > 15){
		$loc_desc = substr($loc_desc, 0, 15)."...";
	}
	$address_type = $_GET['address_type'];
	$img_path = "admin/user_images/map_img/".$address_type.".png";
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat = 0;
	$lng = 0;
	$lat_current = 0;
	$lng_current = 0;
	//to find the pinned location
	$pinned_location = "select latitude, longitude, pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
      $result_set = sqlsrv_query($connection, $pinned_location);
	  while ($pinned = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	  $lat_current = $pinned["latitude"];
	  $lng_current = $pinned["longitude"];
	  
  }
      $lat = $_GET["lat"];
	  $lng = $_GET["lng"];
  
  
//to find whether there is a record
	$sqldata = "select user_id from [DailyMart].[dbo].[addresses] where user_id='".$user_id."' ";
	$result_set = sqlsrv_query($connection, $sqldata);
   $num_rows = 0;
	while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	
	$num_rows++;
	}  
	if($num_rows > 0){
		// to find the number of addresses
  $num_addresses = "select num_addr from [DailyMart].[dbo].[addresses] where user_id='".$user_id."' ";
  $result_set = sqlsrv_query($connection, $num_addresses);
  while($num_address = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)){
	  $num_addr = $num_address["num_addr"];
  }
  // to update
  if($num_addr == 0){	  
		$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_one_lat='".$lat."' , loc_one_lng='".$lng."' ,loc_one_desc= '".$loc_desc."', num_addr = '1',loc_one_img='".$img_path."' where user_id = '".$user_id."'";

  }else if($num_addr == 1){
	  	$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_two_lat='".$lat."' , loc_two_lng='".$lng."' , loc_two_desc='".$loc_desc."', num_addr = '2',loc_two_img='".$img_path."' where user_id = '".$user_id."'";
  
  }
else if($num_addr == 2){
	$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_three_lat='".$lat."' , loc_three_lng='".$lng."', loc_three_desc = '".$loc_desc."',  num_addr = '3',loc_three_img='".$img_path."' where user_id = '".$user_id."'";
}  
else if ($num_addr == 3){
	// do nothing
}

if($num_addr < 3){
	 //to update individual components
 $result_set = sqlsrv_query($connection, $query);
 
}else{
	//do nothing
}
		
	}else{
		 $query = "INSERT INTO [DailyMart].[dbo].[addresses] " .
       " (user_id, loc_one_lat, loc_one_lng,loc_one_desc, loc_two_lat,loc_two_lng,loc_two_desc, loc_three_lat,loc_three_lng,loc_three_desc, num_addr) " .
        " VALUES ( '".$user_id."', '".$lat."', '".$lng."','".$loc_desc."','".$lat_current."','".$lng_current."','not set','".$lat_current."','".$lng_current."','not set', '1')";
        

    $user_set = sqlsrv_query($connection, $query);
 
	}
}
function update_street_address(){
	global $connection;
	$street_address = $_GET['street_address'];
	 
	
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	
	$query = "UPDATE [DailyMart].[dbo].[current_location] set street_address = '".$street_address."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
	
}

function add_pinned_location(){
	global $connection;
	$user_id = 'abdi';
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	//$user_id = $_GET['user_id'];
    $lat = $_GET['lat'];
    $lng = $_GET['lng'];
	//$user_id='abdi';
	//$lat = 9.016610499999999;
	//$lng = 38.7577503;

	 $sqldata = "select user_id ,latitude,longitude,pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
      $result_set = sqlsrv_query($connection, $sqldata);
	  
	//$num_rows=mysqli_num_rows($sqldata);
    $num_rows = 0;
	while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        $num_rows++;

    }
	  
	
	if($num_rows > 0){
		$query = "UPDATE [DailyMart].[dbo].[current_location] set pinned_latitude = '".$lat."', pinned_longitude='".$lng."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
  
	}else{
		 $query = "INSERT INTO [DailyMart].[dbo].[current_location] " .
       " (user_id, latitude, longitude, pinned_latitude,pinned_longitude) " .
        " VALUES ( '".$user_id."', '".$lat."', '".$lng."','".$lat."','".$lng."')";
        

    
    $user_set = sqlsrv_query($connection, $query);
    
	}
}

function add_pinned_location_v2(){
	global $connection;
	$user_id = 'abdi';
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	//$user_id = $_GET['user_id'];
    $lat = $_GET['lat'];
    $lng = $_GET['lng'];
	$new_street_address = $_GET['new_street_address'];
	//$user_id='abdi';
	//$lat = 9.016610499999999;
	//$lng = 38.7577503;

	 $sqldata = "select user_id ,latitude,longitude,pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
      $result_set = sqlsrv_query($connection, $sqldata);
	  
	//$num_rows=mysqli_num_rows($sqldata);
    $num_rows = 0;
	while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        $num_rows++;

    }
	  
	
	if($num_rows > 0){
		$query = "UPDATE [DailyMart].[dbo].[current_location] set pinned_latitude = '".$lat."', pinned_longitude='".$lng."', street_address='".$new_street_address."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
  
	}else{
		 $query = "INSERT INTO [DailyMart].[dbo].[current_location] " .
       " (user_id, latitude, longitude, pinned_latitude,pinned_longitude,street_address) " .
        " VALUES ( '".$user_id."', '".$lat."', '".$lng."','".$lat."','".$lng."','".$new_street_address."')";
        

    
    $user_set = sqlsrv_query($connection, $query);
    
	}
}
function delete_location(){
	global $connection;
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	
    $index_num = $_GET['index_num'];
    $lat='';
	$lng='';
	$addr_num = 0;

	 $sqldata = "select user_id ,latitude,longitude,pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."'";
	 $result_set = sqlsrv_query($connection, $sqldata);
  //-----------to find the current locations-------------------------------------------------
  
  while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) { 
	$lat = $row["latitude"];
	$lng = $row["longitude"];
	
	}
	//---------to find the number of addresses---------------------------------------------------------
	$sqldata = "select num_addr from [DailyMart].[dbo].[addresses] where user_id='".$user_id."'  ";
	$result_set = sqlsrv_query($connection, $sqldata);
   while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) { 
	$addr_num = $row["num_addr"]-1;
	
	}
//-------------now delete the location-------------------------------------	
	if($index_num == 1){
	

//--------------------to shift them -------------------------------------------------------------
		$sqldata = "select * from [DailyMart].[dbo].[addresses] where user_id='".$user_id."'  ";
		$result_set = sqlsrv_query($connection, $sqldata);
   while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) { 
	//---------------------start of update and shift them------------------------------------------------------
	$query = "UPDATE [DailyMart].[dbo].[addresses] set loc_one_lat = '".$row["loc_two_lat"]."', loc_one_lng='".$row["loc_two_lng"]."' , loc_one_desc = '".$row["loc_two_desc"]."', loc_one_img ='".$row["loc_two_img"]."',
	loc_two_lat = '".$row["loc_three_lat"]."', loc_two_lng = '".$row["loc_three_lng"]."', loc_two_desc = '".$row["loc_three_desc"]."' , loc_two_img ='".$row["loc_three_img"]."',
	loc_three_lat = '".$lat."' , loc_three_lng ='".$lng."', loc_three_desc='',loc_three_img='', num_addr = '".$addr_num."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
	//--------------------end of update and shift them-----------------------------------------------------------
	
	}
	}
	else if ($index_num == 2){
		//--------------------to shift them -------------------------------------------------------------
		$sqldata = "select * from [DailyMart].[dbo].[addresses] where user_id='".$user_id."'  ";
		$result_set = sqlsrv_query($connection, $sqldata);
   while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) { 
	//---------------------start of update and shift them------------------------------------------------------
	$query = "UPDATE [DailyMart].[dbo].[addresses] set  
	loc_two_lat = '".$row["loc_three_lat"]."', loc_two_lng = '".$row["loc_three_lng"]."', loc_two_desc = '".$row["loc_three_desc"]."' ,loc_two_img='".$row["loc_three_img"]."',
	loc_three_lat = '".$lat."' , loc_three_lng ='".$lng."', loc_three_desc='', loc_three_img = '',  num_addr = '".$addr_num."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
	//--------------------end of update and shift them-----------------------------------------------------------
	
	}
		
	}
	else if ($index_num == 3){
			//--------------------to shift them -------------------------------------------------------------
		$sqldata = "select * from [DailyMart].[dbo].[addresses] where user_id='".$user_id."'  ";
		$result_set = sqlsrv_query($connection, $sqldata);
   while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	//---------------------start of update and shift them------------------------------------------------------
	$query = "UPDATE [DailyMart].[dbo].[addresses] set  
	
	loc_three_lat = '".$lat."' , loc_three_lng ='".$lng."', loc_three_desc='',loc_three_img = '',  num_addr = '".$addr_num."' where user_id = '".$user_id."'";
 
$result_set = sqlsrv_query($connection, $query);
	//--------------------end of update and shift them-----------------------------------------------------------
	
	}
	}
  
}
function get_all_locations(){
	global $connection;

    
	
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        $rows[] = $r;

    }
  $indexed = array_map('array_values', $rows);
  //  $array = array_filter($indexed);

    echo json_encode($indexed);
    if (!$rows) {
        return null;
    }
	
}
function get_user_id(){
	global $connection;
$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
$myArr = array($user_id, $user_id, $user_id, $user_id);

$myJSON = json_encode($myArr);

echo $myJSON;

	
}
function get_nearest_shop_code(){
	global $connection;
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat_pinned=0;
	$lng_pinned=0;
	$sqldata = "select pinned_latitude,pinned_longitude from [DailyMart].[dbo].[current_location] where user_id ='".$user_id."'";
    $result_set = sqlsrv_query($connection, $sqldata);
	while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		$lat_pinned= $r["pinned_latitude"];
		$lng_pinned = $r["pinned_longitude"];
	}
	
	$dist_array = array();
	$shop_array = array();
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
	$min_dist = 0;
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
       // $rows[] = $r;
	   if($r["latitude"] != "" && $r["longitude"] != ""){
		   $dist = distance($lat_pinned, $lng_pinned, $r["latitude"], $r["longitude"], "K");
          array_push($dist_array,round($dist,2));
		  array_push($shop_array,$r["location_code"]);
	   }else{
		   
	   }   
    }
	$size_dist = count($dist_array);
	if($size_dist > 0){
		$min_dist = $dist_array[0];
		
	$min_shop = $shop_array[0];
	for($i=0;$i<$size_dist; $i++){
		if($dist_array[$i] > $min_dist){
			
		}
		else{
			$min_dist = $dist_array[$i];
			$min_shop = $shop_array[$i];
		}
	}
	}else{
		
	}
	
	return $min_shop;
  
	
}
function get_nearest_shop_code_map(){
	global $connection;
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat_pinned=0;
	$lng_pinned=0;
	$sqldata = "select pinned_latitude,pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."'";
    $result_set = sqlsrv_query($connection, $sqldata);
	while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		$lat_pinned= $r["pinned_latitude"];
		$lng_pinned = $r["pinned_longitude"];
	}
	
	$dist_array = array();
	$shop_array = array();
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
	$min_dist = 0;
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
       // $rows[] = $r;
	   if($r["latitude"] != "" && $r["longitude"] != ""){
		   $dist = distance($lat_pinned, $lng_pinned, $r["latitude"], $r["longitude"], "K");
          array_push($dist_array,round($dist,2));
		  array_push($shop_array,$r["location_code"]);
	   }else{
		   
	   }   
    }
	$size_dist = count($dist_array);
	if($size_dist > 0){
		$min_dist = $dist_array[0];
		
	$min_shop = $shop_array[0];
	for($i=0;$i<$size_dist; $i++){
		if($dist_array[$i] > $min_dist){
			
		}
		else{
			$min_dist = $dist_array[$i];
			$min_shop = $shop_array[$i];
		}
	}
	}else{
		
	}
	$myArr = array($min_shop);

$myJSON = json_encode($myArr);

echo $myJSON;
		
}
function find_pinned_location(){
	global $connection;
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$sqldata = "select pinned_latitude,pinned_longitude,street_address from [DailyMart].[dbo].[current_location] where user_id ='".$user_id."'";
    $result_set = sqlsrv_query($connection, $sqldata);
	return $result_set;
	
	
}
function find_pinned_location_row(){
	global $connection;
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$sqldata = "select pinned_latitude,pinned_longitude,street_address from [DailyMart].[dbo].[current_location] where user_id ='".$user_id."'";
    $result_set = sqlsrv_query($connection, $sqldata);
	
	if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
	
}
function find_pinned_location_map(){
	global $connection;
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	
	$street_address = 0;
	$sqldata = "select pinned_latitude,pinned_longitude,street_address from [DailyMart].[dbo].[current_location] where user_id='".$user_id."'";
    $result_set = sqlsrv_query($connection, $sqldata);
	$myArr = array();
	while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		array_push($myArr, $r["pinned_latitude"]);
		array_push($myArr, $r["pinned_longitude"]);
		array_push($myArr, $r["street_address"]);
	}
	$myJSON = json_encode($myArr);

echo $myJSON;

}
function calc_dist_pinned(){
	global $connection;
	
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat_pinned = 0;
	$lng_pinned = 0;
	
	//to find the pinned location
	$pinned_location = "select latitude, longitude, pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
      $result_set = sqlsrv_query($connection, $pinned_location);
	  while ($pinned = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
	  $lat_pinned = $pinned["pinned_latitude"];
	  $lng_pinned = $pinned["pinned_longitude"];
  }
	
	$dist_array = array();
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
       // $rows[] = $r;
	   if($r["latitude"] != "" && $r["longitude"] != ""){
		   $dist = distance($lat_pinned, $lng_pinned, $r["latitude"], $r["longitude"], "K");
          array_push($dist_array,round($dist,2)."(km)");
	   }else{
		   array_push($dist_array,"Unknown");
	   }
	   
    }
  $myJSON = json_encode($dist_array);
	echo $myJSON;
	
}
function calc_dist_pinned_admin($lat_delivery,$lng_delivery){
	global $connection;
	
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat_pinned = 0;
	$lng_pinned = 0;
	
	//to find the pinned location
	
	$lat_pinned = $lat_delivery;
	$lng_pinned = $lng_delivery;
	
	$dist_array = array();
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
       // $rows[] = $r;
	   if($r["latitude"] != "" && $r["longitude"] != ""){
		   $dist = distance($lat_pinned, $lng_pinned, $r["latitude"], $r["longitude"], "K");
          array_push($dist_array,round($dist,2)."(km)");
	   }else{
		   array_push($dist_array,"Unknown");
	   }
	   
    }
  $myJSON = json_encode($dist_array);
	echo $myJSON;
}
function calc_dist_pinned_ajax(){
	global $connection;
	
	$user_id = "";
if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat_pinned = $_GET['lat'];
	$lng_pinned = $_GET['lng'];
	
	
	$dist_array = array();
    // update location with location_status if admin location_status.
    $sqldata = "select location_code,title_en ,latitude,longitude from [DailyMart].[dbo].[shop] ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
       // $rows[] = $r;
	   if($r["latitude"] != "" && $r["longitude"] != ""){
		   $dist = distance($lat_pinned, $lng_pinned, $r["latitude"], $r["longitude"], "K");
          array_push($dist_array,round($dist,2)."(km)");
	   }else{
		   array_push($dist_array,"Unknown");
	   }
	   
    }
  $myJSON = json_encode($dist_array);
	echo $myJSON;
}
function get_all_addresses(){
	
    global $connection;
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
    // update location with location_status if admin location_status.
    $sqldata = "select home_one_lat, home_one_lng ,home_two_lat,home_two_lng, office_lat, office_lng from [DailyMart].[dbo].[addresses] where user_id = '".$user_id."'  ";
  $result_set = sqlsrv_query($connection, $sqldata);
  return $result_set;
	
}
function get_addr_to_pin(){
	 global $connection;
	
	//$user_id = $_GET['user_id'];
    
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
    // update location with location_status if admin location_status.
    $sqldata = "select home_one_lat, home_one_lng ,home_two_lat,home_two_lng, office_lat, office_lng from [DailyMart].[dbo].[addresses] where user_id = '".$user_id."'   ";
  
  $result_set = sqlsrv_query($connection, $sqldata);
  return $result_set;

	
}
function load_addresses(){
	
   global $connection;
    if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	
    // update location with location_status if admin location_status.
    $sqldata = "select * from [DailyMart].[dbo].[addresses] where user_id='".$user_id."'";
	$result_set = sqlsrv_query($connection, $sqldata);

while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
		
		if($r["num_addr"] == 1){
				//echo '<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px;color:black; background:white; border-radius:7px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3); " id="loc_1" class="lnk_saved_addr" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)" > 
    
   // '.$r["loc_one_desc"].'</a>';
	echo '<button class="btn lnk_saved_addr" style="position:relative; font-size: 14px; margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)"><span id = "spn_loc_1" onclick="show_del_dialog()" class="spn_loc" style=" width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg);">+</span><img style="width:15px; height:12px; margin-right:0px; margin-bottom:2px;" src="'.$r["loc_one_img"].'"/>'.$r["loc_one_desc"].'</button> ';
		}
		else if($r["num_addr"] == 2){
			/**	echo '<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px; color:black; background:white; border-radius:10px 10px 10px 10px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" id="loc_1" class="lnk_saved_addr" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)" >
   
    '.$r["loc_one_desc"].'</a>'.
'<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px;color:black; background:white; border-radius:10px 10px 10px 10px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3);"  id="loc_2" class="lnk_saved_addr" onclick="show_pin_del_dialog(\''.$r["loc_two_lat"].'\',\''.$r["loc_two_lng"].'\',\''.$r["loc_two_desc"].'\',2)" >
    '.$r["loc_two_desc"].'</a>'; **/
	echo '<button class="btn lnk_saved_addr" style="position:relative;font-size: 14px; margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)"><span id = "spn_loc_1" onclick="show_del_dialog()" class="spn_loc" style=" width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg); ">+</span><img style="width:15px; height:12px; margin-right:3px;margin-bottom:2px;" src="'.$r["loc_one_img"].'"/>'.$r["loc_one_desc"].'</button>
	<button class="btn lnk_saved_addr" style="position:relative;font-size: 14px; margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_two_lat"].'\',\''.$r["loc_two_lng"].'\',\''.$r["loc_two_desc"].'\',2)"><span id = "spn_loc_2" onclick="show_del_dialog()" class="spn_loc" style="  width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg);">+</span><img style="width:15px; height:12px; margin-right:3px;margin-bottom:2px;" src="'.$r["loc_two_img"].'"/>'.$r["loc_two_desc"].'</button>';
		}
		else if($r["num_addr"] == 3){
			/** echo '<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px; color:black; background:white; border-radius:10px 10px 10px 10px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" id="loc_1" class="lnk_saved_addr" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)" >
    '.$r["loc_one_desc"].'</a>'.
'<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px;color:black; background:white; border-radius:10px 10px 10px 10px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" id="loc_2" class="lnk_saved_addr" onclick="show_pin_del_dialog(\''.$r["loc_two_lat"].'\',\''.$r["loc_two_lng"].'\',\''.$r["loc_two_desc"].'\',2)" >
    
    '.$r["loc_two_desc"].'</a>'.
'<a href="javascript:void(0);" style="text-decoration:none; margin-right:10px;color:black; background:white; border-radius:10px 10px 10px 10px; padding:3px 6px 3px 6px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" id="loc_3" class="lnk_saved_addr" 
onclick="show_pin_del_dialog(\''.$r["loc_three_lat"].'\',\''.$r["loc_three_lng"].'\',\''.$r["loc_three_desc"].'\',3)"   
>'.$r["loc_three_desc"].'</a>';  **/

echo '<button class="btn lnk_saved_addr" style="position:relative; font-size: 14px;margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_one_lat"].'\',\''.$r["loc_one_lng"].'\',\''.$r["loc_one_desc"].'\',1)"><span id = "spn_loc_1" onclick="show_del_dialog()" class="spn_loc" style="  width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg);">+</span><img style="width:15px; height:12px; margin-right:0px;margin-bottom:2px;" src="'.$r["loc_one_img"].'"/>'.$r["loc_one_desc"].'</button>
	<button class="btn lnk_saved_addr" style="position:relative;font-size: 14px;margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_two_lat"].'\',\''.$r["loc_two_lng"].'\',\''.$r["loc_two_desc"].'\',2)"><span id = "spn_loc_2" onclick="show_del_dialog()" class="spn_loc" style=" width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg);">+</span><img style="width:15px; height:12px; margin-right:0px;margin-bottom:2px;" src="'.$r["loc_two_img"].'"/>'.$r["loc_two_desc"].'</button>
	<button class="btn lnk_saved_addr" style="position:relative;font-size: 14px;margin-right:5px; padding: 2px 6px 2px 6px; color:black; border:0px solid white; background:white; border-radius: 7px; box-shadow: 0 2px 6px rgba(0,0,0,.3);" onclick="show_pin_del_dialog(\''.$r["loc_three_lat"].'\',\''.$r["loc_three_lng"].'\',\''.$r["loc_three_desc"].'\',3)"><span id = "spn_loc_3" onclick="show_del_dialog()" class="spn_loc" style=" width:20px; font-size:15px; height:20px; color:white; background:red; padding-left:2px;  top:-10px;right:-10px; position:absolute;   border-radius:50%; transform: rotate(45deg);">+</span><img style="width:15px; height:12px; margin-right:0px;margin-bottom:2px;" src="'.$r["loc_three_img"].'"/>'.$r["loc_three_desc"].'</button>';
			
		}
		
	
        

    }
	
	
}
function get_current_location(){
	
   global $connection;
    
	$user_id = 'abdi';
	$user_id="";
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	} 
    // update location with location_status if admin location_status.
    $sqldata = "select user_id ,latitude,longitude,pinned_latitude,pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."'  ";
    $result_set = sqlsrv_query($connection, $sqldata);
    $rows = array();
    while($r = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        $rows[] = $r;

    }
  $indexed = array_map('array_values', $rows);
  //  $array = array_filter($indexed);

    echo json_encode($indexed);
    if (!$rows) {
        return null;
    }
	
}
function calc_distance(){
	//echo distance(8.957129139654516,38.7638587252644,9.016610499999999,38.7577503,"K");
	//echo distance(41.947891,-88.149487,9.016610499999999,38.7577503,"K");
	global $connection;
	if(isset($_SESSION["customer_id"])){
		$user_id = $_SESSION["customer_id"];
	}else{
		$user_id = 'abdi';
	}
	$lat = 0;
	$lng = 0;
	$lat_dest = $_GET['lat_dest'];
    $lng_dest = $_GET['lng_dest'];
	$pinned_location = "select latitude, longitude, pinned_latitude, pinned_longitude from [DailyMart].[dbo].[current_location] where user_id='".$user_id."' ";
  $result_set = sqlsrv_query($connection, $pinned_location);
  while($pinned = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)){
	 
	  $lat = $pinned["pinned_latitude"];
	  $lng = $pinned["pinned_longitude"];
  }  
echo distance($lat, $lng, $lat_dest, $lng_dest,"K"); 
//echo 3;
}

function distance($lat1, $lon1, $lat2, $lon2, $unit) {

  $theta = $lon1 - $lon2;
  $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
  $dist = acos($dist);
  $dist = rad2deg($dist);
  $miles = $dist * 60 * 1.1515;
  $unit = strtoupper($unit);
  $result = 0;
  if ($unit == "K") {
      $result = $miles * 1.609344;
  } else if ($unit == "N") {
      $result = $miles * 0.8684;
  } else {
      $result =  $miles;
  }
  return $result;
}
function get_display(){
	echo "hello";
}
	
	
	?>