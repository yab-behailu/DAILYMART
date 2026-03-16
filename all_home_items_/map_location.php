<!DOCTYPE html>
<?php include_once('includes/location_model.php');
require_once("includes/session.php");

require_once("includes/functions.php");
require_once("includes/validation_functions.php");
$orders = 0;
$cart = null;
$c_cart = null;
$summery = null;
$location = null;
$total_carts = null;
if (isset($_SESSION["customer_id"])) {
    $c_cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $summery = find_total_carts_by_customer($_SESSION["customer_id"]);
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $location = find_all_location();
    $total_carts = find_total_carts_by_customer($_SESSION["customer_id"]);
}

$total = 0;
?>
<html>
  <head>
    <title>Custom Controls</title>
	<link type="text/css" href="css/map_css/bootstrap.min.css"  rel="stylesheet"/> 
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/default/lineicons.min.css">
	<meta name="viewport" content = "width=device-width, initial-scale=1">
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs&callback&callback=initMap&libraries=places&v=weekly"
      defer
    ></script>
    <style type="text/css">
      /* Always set the map height explicitly to define the size of the div
       * element that contains the map. */
	   @viewport{
		   zoom: 1.0;
		   width: extend-to-zoom;
	   }
	   @-ms-viewport{
		   width: extend-to-zoom;
		   zoom: 1.0;
	   }
      #map {
        height: 70%;
      }

      /* Optional: Makes the sample page fill the window. */
      html,
      body {
        height: 100%;
        margin: 0;
        padding: 0;
		
      }
	  .btn:focus {
  outline: none !important;
  box-shadow: none;
  background-color: white;
}

.btn:active {
	outline: none !important;
	}
	   .bg-modal{
   width:100%;
   height:30px;
   /*background-color:rgba(0,0,0,0.7);*/
   /*opacity:0.7;*/
   position:absolute;
   top:0;
   z-index:5;
   display:flex;
   justify-content:center;
   align-items:center;
   display:block;
   border-radius: 0px;
 }
 .modal-content{
    border-radius: 0px;
     /*width:500px;*/
     height:30px;
	/* padding:5px 5px 5px 5px;*/
     background-color:green;
     text-align:center;
     position:relative;
	 color:white;
	 font-family:arial;
 }  
 input[type="radio"]{
	  margin-top:2px;
	  font-size: 10px;
	  
 }
 label{
	 margin-right:5px;
	 font-size:15px;
	 font-weight:30;
	 
 }
 html{
	  --scrollbarBG: transparent;
  --thumbBG: transparent;
 }
 #dv_saved_addresses::-webkit-scrollbar {
  width: 11px;
}
#dv_saved_addresses {
  scrollbar-width: thin;
  
}
#dv_saved_addresses::-webkit-scrollbar-track {
  background: var(--scrollbarBG);
}
#dv_saved_addresses::-webkit-scrollbar-thumb {
  background-color: var(--thumbBG) ;
  border-radius: 6px;
  border: 3px solid var(--scrollbarBG);
}
.spn_loc{
	display:none;
	z-index:3;
}

/**              for the search box                    **/
#description {
        font-family: Roboto;
        font-size: 15px;
        font-weight: 300;
      }

      #infowindow-content .title {
        font-weight: bold;
      }

      #infowindow-content {
        display: none;
      }

      #map #infowindow-content {
        display: inline;
      }

      .pac-card {
        margin: 5px 10px 0 0;
       /** border-radius: 2px 0 0 2px;  **/
	   border-radius: 5px;
        box-sizing: border-box;
        -moz-box-sizing: border-box;
        outline: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        background-color: #fff;
        font-family: Roboto;
		height:25px;
      }

      #pac-container {
        /** padding-bottom: 12px;
        margin-right: 12px; **/
		height:25px;
		 border-radius: 5px;
      }

      .pac-controls {
        display: inline-block;
        padding: 5px 11px;
      }

      .pac-controls label {
        font-family: Roboto;
        font-size: 13px;
        font-weight: 300;
      }

      #pac-input {
        background-color: #fff;
        font-family: Roboto;
        font-size: 15px;
        font-weight: 300;
        /**margin-left: 12px;**/
        padding: 0 11px 0 13px;
        /** text-overflow: ellipsis; **/
        width: 100%;
		height: 100%;
		border-radius: 5px;
		border: 1px solid transparent;
      }
  #pac-input:focus {
  outline: none !important;
  box-shadow: none;
  background-color: white;
}

#pac-input:active {
	outline: none !important;
	}
      #pac-input:focus {
        border-color: transparent;
      }

      #title {
        color: #fff;
        background-color: #4d90fe;
        font-size: 25px;
        font-weight: 500;
        padding: 6px 12px;
      }
	  .gm-style-iw {
   width: 150px !important;
   min-height; 20px!important;
   top: 0 !important;
   left: 0 !important;
  
   background-color: #fff!important; /* Green background with 30% opacity */
   box-shadow: 0 1px 6px rgba(178, 178, 178, 0.6);
  /** border: 1px solid rgba(72, 181, 233, 0.6);  **/
   border-radius: 2px 2px 0 0;
    overflow: hidden!important;
	
	color:#000;
}
.gm-style-iw-d{
	overflow:hidden!important;
	padding-bottom:10px!important;
/** background:#17a2b8;	 **/
}
.gm-style .gm-style-iw-t::after {
	
	
	background:#fff;
	
	
}
#map .centerMarker {
  position: absolute;
  /*url of the marker*/
  /* background: url(http://maps.gstatic.com/mapfiles/markers2/marker.png) no-repeat;   */
  background: url(admin/user_images/map_img/fixedmarkermid.png) no-repeat; 
  /*center the marker*/
  top: 50%;
  left: 50%;
  z-index: 1;
  /*fix offset when needed*/
  margin-left: -13px;
  
  margin-top: -52px;
  /*size of the image*/
  height: 48px;
  width: 26px;
  cursor: pointer;
 
}

@keyframes blink {
    0% {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
    100% {
        opacity: 1;
    }
}
#img_search{
    animation: blink 2s;
    animation-iteration-count: infinite;
}
    </style>
	    <style>
        .blink {
            color: #008000;
            font-weight: bold;
            margin-top: -10px;
            white-space: nowrap;
            overflow: hidden;
            width: 30em;
            animation: type 4s steps(60, end) infinite;
        }

        @keyframes type {
            from {
                width: 0;
            }
        }
		
		.btn-circle {
			border-radius: 50% !important;
			padding: 0.25em 0.5em !important;
		}

		input {
			text-align: center !important;
		}

		.value-button {
			background-color: #006e35 !important;
			color: white !important;
			/* border-radius: 50%; */
			padding-left: 5px !important;
			padding-right: 5px !important;
		}
    </style>


    <!-- Stylesheet-->
    <link rel="stylesheet" href="style.css">
    <!-- Web App Manifest-->
    <link rel="manifest" href="manifest.json">
	<script src="js/jquery-1.11.3.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	
	<script>
	//var user_id= <?php calc_dist_pinned() ?>;
	//alert(user_id[0]);
//geoLocate();

  //saveCurrentLocation(9.038053501801096, 38.7542206236776);
 // 9.035959, 38.754155
 //var url_default = 'includes/location_model.php?add_current_location=yes&lat=9.03656398935584&lng=38.75231622169598';
 //$.post(url_default,{},function(){

	 //alert("default");
 //});
 
 
function geoLocate(){
navigator.geolocation.getCurrentPosition(function( position ){
	
	

	saveCurrentLocation(position.coords.latitude, position.coords.longitude);
	
});
}


 
function saveCurrentLocation(latitude, longitude) { 

		  		  
		 
		  var url = 'includes/location_model.php?add_current_location=yes&lat=' + latitude + '&lng='+ longitude;
		  
        downloadUrl(url, function(data, responseCode) {
            if (responseCode === 200  && data.length > 1) {
				
				//alert("geo");
				
            }else{
              
            }
        });
		

		
 }
 
 function downloadUrl(url, callback) {
        var request = window.ActiveXObject ?
            new ActiveXObject('Microsoft.XMLHTTP') :
            new XMLHttpRequest;

        request.onreadystatechange = function() {
            if (request.readyState == 4) {
                callback(request.responseText, request.status);
            }
        };

        request.open('GET', url, true);
        request.send(null);
    }
  
</script>
    <script>
      let map;
      //const chicago = { lat: 41.85, lng: -87.65 };
	  //const chicago = { lat: 9.016610499999999, lng: 38.7577503 };
	  var latt;
	  var lngg;
	   var markers = [];
	   var markers_loc = [];
	  var infowindow4;
	  var locations = <?php get_all_locations() ?>;
      var current_location = <?php get_current_location() ?>;
	  var dist_pinned = <?php calc_dist_pinned() ?>;
	if(current_location.length > 0 ){
		  for (i = 0; i < current_location.length; i++) {
		latt = current_location[i][1]*1;
		  lngg = current_location[i][2]*1;
		  
		  
             
        }
	  }else{
		  location.reload();
	  }
  const chicago = {lat: latt*1, lng: lngg*1};		
	  var icon1 =  'admin/user_images/map_img/circle.png' ;
    var icon2 =  'admin/user_images/map_img/icon_pin.png' ;
	 var icon3 =  'admin/user_images/map_img/minimarket.png' ;
	 
	 function CenterControl(controlDiv, map) {
        // Set CSS for the control border.
        const controlUI = document.createElement("div");
       
        controlUI.style.cursor = "pointer";
        
        controlUI.title = "Click to recenter the map";
        controlDiv.appendChild(controlUI);
        // Set CSS for the control interior.
        const controlText = document.createElement("div");
        
        controlText.innerHTML = "<input type='text' id='txt_input' value='hello world' /><img width=30 height=30 src='admin/user_images/map_img/current-location.png'/>";
        controlUI.appendChild(controlText);
		 
        // Setup the click event listeners: simply set the map to Chicago.
        controlUI.addEventListener("click", () => {
          map.setCenter(chicago);
        });
      }

	  function ConfirmDelivery(controlDiv, map) {
        // Set CSS for the control border.
        const controlUI = document.createElement("div");
        controlUI.style.backgroundColor = "#fff";
        controlUI.style.border = "1px solid #006e35";
        controlUI.style.borderRadius = "5px";
        controlUI.style.boxShadow = "0 2px 6px rgba(0,0,0,.3)";
        controlUI.style.cursor = "pointer";
        controlUI.style.marginBottom = "22px";
		controlUI.style.marginRight = "5px";
		
        controlUI.style.textAlign = "center";
        controlUI.title = "Click to confirm delivery address";
        controlDiv.appendChild(controlUI);
        // Set CSS for the control interior.
        const controlText = document.createElement("div");
        controlText.style.color = "#006e35";
		controlText.style.fontWeight = "bold";
        controlText.style.fontFamily = "Roboto,Arial,sans-serif";
        controlText.style.fontSize = "14px";
        controlText.style.lineHeight = "33px";
        controlText.style.paddingLeft = "10px";
        controlText.style.paddingRight = "10px";
		
        controlText.innerHTML = "<span style=''>Confirm Delivery Address</span>";
        controlUI.appendChild(controlText);
        // Setup the click event listeners: simply set the map to Chicago.
        controlUI.addEventListener("click", () => {
          //map.setCenter(chicago);
		  checkoutBtnPayment();
        });
      }
	  	   function BackButton(controlDiv, map) {
       // Set CSS for the control border.
        const controlUI = document.createElement("div");
        controlUI.style.backgroundColor = "transparent";
		
        controlUI.style.cursor = "pointer";
        //controlUI.style.marginBottom = "22px";
		//controlUI.style.marginLeft = "10px";
		controlUI.style.zIndex = "4";
        //controlUI.style.textAlign = "center";
		controlUI.style.height="27px";
		controlUI.style.width = "100%";
		controlUI.style.marginLeft = "6px";
		controlUI.style.padding = "3px 3px 3px 3px";
		controlUI.style.paddingTop = "6px";
		//controlUI.style.transform = "rotate(-45deg)";
        controlUI.title = "+";
        controlDiv.appendChild(controlUI);
        // Set CSS for the control interior.
        const controlText = document.createElement("div");
		//controlText.style.backgroundColor = "blue";
		controlText.style.height = "21px";
		controlText.style.width = "21px";
		controlText.style.padding = "3px 3px 3px 3px";
		controlText.style.background = "white";
		controlText.style.boxShadow = "0 2px 6px rgba(0,0,0,.3)";
		
        controlText.innerHTML = "<img width=15 height=15 src='admin/user_images/map_img/close_btn.png'/>";
        controlUI.appendChild(controlText);
		 
        // Setup the click event listeners: simply set the map to Chicago.
        controlUI.addEventListener("click", () => {
          //map.setCenter(chicago);
		  checkoutBtnPayment();
        });
      }
	  function MyLocation(controlDiv, map) {
           // Set CSS for the control border.
        const controlUI = document.createElement("div");
        
        controlUI.style.cursor = "pointer";
        
		controlUI.style.background = "#fff";
		controlUI.style.marginRight = "11px";
		controlUI.style.width = "40px";
		controlUI.style.paddingTop = "5px";
		controlUI.style.height = "40px";
		controlUI.style.textAlign = "center";
		//controlUI.style.borderRadius = "5px";
        controlUI.style.boxShadow = "0 2px 6px rgba(0,0,0,.3)";
		controlUI.style.marginBottom = "5px";
        controlUI.title = "Click to recenter the map";
        controlDiv.appendChild(controlUI);
        // Set CSS for the control interior.
        const controlText = document.createElement("div");
        
        controlText.innerHTML = "<img width=30 height=30 src='admin/user_images/map_img/my_location.png'/>";
        controlUI.appendChild(controlText);
		 
        // Setup the click event listeners: simply set the map to Chicago.
        controlUI.addEventListener("click", () => {
         // map.setCenter(chicago);
		  var latLng = new google.maps.LatLng(latt, lngg);
          map.panTo(latLng);
		  //-------------------repin it using the latt and lngg-----------------------------------------------------
		  repinOriginal(latt,lngg, map);
		  
		  //----------------end of repin it using the latt and lngg--------------------------------------------------
        });
        
        
      }
	 
      function initMap() {
        map = new google.maps.Map(document.getElementById("map"), {
          zoom: 13,
          center: chicago,
		  disableDefaultUI: true,
		  zoomControl: true,
    zoomControlOptions: {
      position: google.maps.ControlPosition.RIGHT_BOTTOM,
    },
    scaleControl: true,
        });
		map.setMapTypeId(google.maps.MapTypeId.ROADMAP);
		
		map.addListener('tilesloaded', function() {
        //alert("fully loaded");
		$('#pac-card').show();
    });  
      // const centerControlDiv = document.createElement("div");
      //  CenterControl(centerControlDiv, map);
      //  map.controls[google.maps.ControlPosition.RIGHT_CENTER].push(
      //    centerControlDiv
      //  );  
		var infowindow = new google.maps.InfoWindow();
		infowindow4 = new google.maps.InfoWindow();
		const confirmDeliveryDiv = document.createElement("div");
        ConfirmDelivery(confirmDeliveryDiv, map);
        map.controls[google.maps.ControlPosition.BOTTOM_CENTER].push(
          confirmDeliveryDiv
        );
		const backButtonDiv = document.createElement("div");
        BackButton(backButtonDiv, map);
        map.controls[google.maps.ControlPosition.LEFT_TOP].push(
          backButtonDiv
        );
		const myLocationDiv = document.createElement("div");
        MyLocation(myLocationDiv, map);
        map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(
          myLocationDiv
        );
		//const centerControlDiv = document.createElement("div");
       // CenterControl(centerControlDiv, map);
       // map.controls[google.maps.ControlPosition.LEFT_CENTER].push(
       //   centerControlDiv
       // );
		
		
		center_marker = new google.maps.Marker({
		            	        position: new google.maps.LatLng(latt,  lngg),
		            	        map: map,
		            	        //title: 'Your Current Location',
							   icon: icon1,
							   mapTypeId: google.maps.MapTypeId.ROADMAP
		            	    });
	$('<div/>').addClass('centerMarker').appendTo(map.getDiv())
    //do something onclick
    .click(function() {
      var that = $(this);
      if (!that.data('win')) {
       // that.data('win', new google.maps.InfoWindow({
       //   content: 'this is the center'
       // }));
        that.data('win').bindTo('position', map, 'center');
      }
      that.data('win').open(map);
    });
							//--------------------for search infowindows-----------------------------------------------------
          
			
		//	   google.maps.event.addListener(marker, 'click', (function(marker, i) {
    // return function() {
		var infowindow5 = new google.maps.InfoWindow(); 
		 infowindow5.close();
         infowindow5.setContent("Current Location");
         infowindow5.open(map, center_marker);
    // }
 //})(marker, i)); 
 google.maps.event.addListener(center_marker, 'click', (function(center_marker, i) {
     return function() {
		 infowindow5.close();
         infowindow5.setContent("Current Location");
         infowindow5.open(map, center_marker);
     }
 })(center_marker, i)); 
 //-------------------------end of for search infowindows----------------------------------------------------------------------
							

		
		var addPinnedAddress = function (lat, lng){
			var url_pinned  = 'includes/location_model.php?pinned_location=yes&lat=' + lat + '&lng='+ lng;
			
		$.post(url_pinned,{},function(data){
		
		
		});
		};
		var addPinnedAddressShop = function (lat,lng){

		
		};
		var getMarkerUniqueId= function(lat, lng) {
            return lat + '_' + lng;
        };

        
        var getLatLng = function(lat, lng) {
            return new google.maps.LatLng(lat, lng);
        };
	
		  for (i = 0; i < locations.length; i++) {
             var dist = 0;
			// var url_dist =  'location_model.php?calculate_distance=yes&lat_dest=' + locations[i][2] + '&lng_dest='+ locations[i][3];41.947891,-88.149487
			
	
            marker = new google.maps.Marker({
                position: new google.maps.LatLng(locations[i][2], locations[i][3]),
                map: map,
                //icon :   icon3,
				icon: {
        //labelOrigin: new google.maps.Point(16,64),
        url: icon3,
		
      },
               // title: locations[i][1]+"["+dist_pinned[i]+"]" ,
				
            });
			
          markers_loc.push(marker);
		  //--------------------for search infowindows-----------------------------------------------------
          const infowindow3 = new google.maps.InfoWindow();
			
			   google.maps.event.addListener(marker, 'click', (function(marker, i) {
     return function() {
		 infowindow3.close();
         infowindow3.setContent(locations[i][1]+"<br>"+ dist_pinned[i]+"");
         infowindow3.open(map, marker);
     }
 })(marker, i)); 
 //-------------------------end of for search infowindows----------------------------------------------------------------------
 
        }
		
		//----------------------------------------------end of first load shops---------------------------------------------------------------------
				//-------------------------------------for the search---------------------------------------------------------------------------------------------------
   const card = document.getElementById("pac-card");
        const input = document.getElementById("pac-input");
        map.controls[google.maps.ControlPosition.TOP_CENTER].push(card);
        const autocomplete = new google.maps.places.Autocomplete(input);
        // Bind the map's bounds (viewport) property to the autocomplete object,
        // so that the autocomplete requests use the current map bounds for the
        // bounds option in the request.
        autocomplete.bindTo("bounds", map);
        // Set the data fields to return when the user selects a place.
        autocomplete.setFields([
          "address_components",
          "geometry",
          "icon",
          "name",
        ]);
			
		autocomplete.addListener("place_changed", () => {
		
		 
		//---------------end of the search icon-------------------
          //marker2.setVisible(false);
          const place = autocomplete.getPlace();

          if (!place.geometry) {
            // User entered the name of a Place that was not suggested and
            // pressed the Enter key, or the Place Details request failed.
			$('#lbl_search_input').html(" "+place.name);
           // window.alert(
           //   "No details available for input: '" + place.name + "'"
           // );
		     $('#dv_wrong_search').slideDown( "slow", function() {
               // Animation complete.
             });
		   
            return;
          }

          // If the place has a geometry, then present it on a map.
          if (place.geometry.viewport) {
            //map.fitBounds(place.geometry.viewport);
			//alert("viewport");
          } else {
           // map.setCenter(place.geometry.location);
			
            map.setZoom(17); // Why 17? Because it looks good.
			//alert("setcenter");
          }
        
          
           
		 
		 $('#pac-input').val("");
		 //----------------------------------due to search save to database---------------------------------------------------------
		 
		
			  lat = place.geometry.location.lat();
              lng = place.geometry.location.lng(); 
			  latLng = new google.maps.LatLng(lat, lng);
    map.panTo(latLng);
			 
		 //---------------------------end of due to search save to database-----------------------------------------------------------
        });
		

//--------------------------------end of for the search ----------------------------------------------------------------------------------------------------- 
		
      }

	  	  function PinAddressForSaved(){
		  //alert(lat);
		   lat = $('#txt_lat').val();
		   lng = $('#txt_lng').val();
		   desc = $('#txt_desc').val();
		   lat = lat*1;
		   lng = lng*1;
		  
	 var latLng = new google.maps.LatLng(lat, lng);
    map.panTo(latLng);
	
	  }
	  
	  var SaveAddress = function (){
		  loc_desc = $('#txt_loc_desc').val();
		  addr_type = $('#txt_address_type').val();
		
		  //alert(addr_type);
		  if(loc_desc == ""){  //empty error
			  $('#dv_msg_success').css('display','none');
			//  $('#dv_msg_error').fadeIn(1000).delay(3000).queue(function() {

   // $('#dv_msg_error').fadeOut(1000);
   //  $(this).dequeue();
      //  $('#myModalError').show();
	  
  //});
  $('#dv_empty_input').slideDown( "slow", function() {
               // Animation complete.
             });
		  }else{
			  var lat = map.getCenter().lat();
		      var lng = map.getCenter().lng();
			  
			  var url = 'includes/location_model.php?save_address_v2=yes&address_type='+addr_type+'&loc_desc='+encodeURIComponent(loc_desc)+'&lat='+lat+'&lng='+lng;
		$.post(url, {}, function(data){
			//--------------reload------------------the  div------------------
					 url_addresses = 'includes/location_model.php?load_addresses=yes';
		   $.post(url_addresses, {} ,function(data){
               $('#dv_saved_addresses').html(data);
                //pin_saved_addr();
    }); 
					//--------------end of it reload------the div-----------
//			$('#dv_msg_success').fadeIn(1000).delay(3000).queue(function() {

//    $('#dv_msg_success').fadeOut(1000);
//     $(this).dequeue();

 // });
 $('#dv_success_input').slideDown( "slow", function() {
               // Animation complete.
			   $('#dv_empty_input').hide();
             });
		});
    
		  }
		  
		        
	  }
	  $(document).ready(function(){
		  
		  url_addresses = 'includes/location_model.php?load_addresses=yes';
		   $.post(url_addresses, {} ,function(data){
               $('#dv_saved_addresses').html(data);
                //pin_saved_addr();
				
    }); 
	$('#pac-input').focus(function(){
		
	$('.spn_loc').hide();	
	});
		  
	  });
	  function show_pin_del_dialog(lat,lng,desc,index_num){
		  
		//  $('#dv_pin_del').slideDown( "slow", function() {
    // Animation complete.
 // });
  $('#txt_lat').val(lat);
  $('#txt_lng').val(lng);
  $('#txt_desc').val(desc);
  $('#lbl_desc').html(desc+" ?");
  $('#txt_index_num').val(index_num);
		  
		  PinAddressForSaved();
		  $('.spn_loc').hide();
		  $('#spn_loc_'+index_num).show();
		 
	  }  
	  function show_del_dialog(){
		  $('#dv_pin_del').slideDown( "slow", function() {
    // Animation complete.
  });
  
	  }
	  function DelAddress(){
		 var index_num = $('#txt_index_num').val();
		 var url_delete = 'includes/location_model.php?delete_location=yes&index_num='+index_num;
		    $.post(url_delete, {} ,function(data){
			 //--------------reload------------------the  div------------------
					 var url_addresses = 'includes/location_model.php?load_addresses=yes';
		   $.post(url_addresses, {} ,function(data){
               $('#dv_saved_addresses').html(data);
               
    }); 
					//--------------end of it reload------the div-----------
                 
    });
	   
		 $('#dv_pin_del').slideUp( "slow", function() {
    // Animation complete.
  });
		$('.spn_loc').hide();  
	  }
	  function SlideUp(){
		 $('#dv_pin_del').slideUp( "slow", function() {
    // Animation complete.
  }); 
  
      $('.spn_loc').hide();
	  }
	  function SlideUpWrongSearch(){
		   $('#dv_wrong_search').slideUp( "slow", function() {
    // Animation complete.
  }); 
   $('.bg-modal2').slidUp("slow",function(){
	  
  });
      $('.spn_loc').hide();
	  }
	  function SlideUpEmptyInput(){
		   $('#dv_empty_input').slideUp( "slow", function() {
    // Animation complete.
  }); 
  $('.bg-modal2').slidUp("slow",function(){
	  
  });
  
      $('.spn_loc').hide();
	  }
	   function SlideUpSuccessInput(){
		   $('#dv_success_input').slideUp( "slow", function() {
    // Animation complete.
  }); 
  $('.bg-modal2').slidUp("slow",function(){
	  
  });
  
      $('.spn_loc').hide();
	  }
	  function set_address_type(addr_type){
		  $('#txt_address_type').val(addr_type);
		 // alert($('#txt_address_type').val());
		 if(addr_type == 'home'){
			 $('#txt_loc_desc').attr('placeholder','eg. my home address');
		 }
		 else if (addr_type == 'work'){
			 $('#txt_loc_desc').attr('placeholder','eg. my work place');
		 }
		 else if (addr_type == 'other'){
			 $('#txt_loc_desc').attr('placeholder','eg. my favourite location');
		 }
		 
	  }
	  find_street_address(latt,lngg);
	 
	function find_street_address(lat,lng){
		  const KEY= "AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs";
var LAT = lat;
var LNG = lng; 

let url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+LAT+','+LNG+'&key='+KEY+'';

fetch(url)
.then(response => response.json())
.then(data => {
	
	console.log(data)
	let parts = data.results[2].address_components[0];
	var str_addr = "unknown";
	if(parts.long_name == "" && parts.long_name.includes("??")){
		str_addr  = "unknown";
	}else{
		str_addr = parts.long_name;
	}
	var url = 'includes/location_model.php?update_street_address=yes&street_address=' + str_addr;
			$.post(url,{},function(data){
				//alert("hello2");
			});
	
})
.catch(err => console.warn(err.message));
	  }
	  function find_street_address2(lat,lng){
		  const KEY= "AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs";
var LAT = lat;
var LNG = lng; 

let url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+LAT+','+LNG+'&key='+KEY+'';

fetch(url)
.then(response => response.json())
.then(data => {
	
	console.log(data)
	let parts = data.results[2].address_components[0];
	//var url = 'includes/location_model.php?update_street_address=yes&street_address=' + parts.long_name;
		//	$.post(url,{},function(data){
				//alert("hello2");
		//	});
		
	return parts.long_name;
})
.catch(err => console.warn(err.message));
	  }
	  //--------------------------------------------------------repin the location to the original---------------------------------------------------------
	  function repinOriginal(lat,lng){
		  // removeMarker2(marker); // remove it
			   //----------------remove shops--------------------------
				for (let i = 0; i < markers.length; i++) {
            //delete markers[i];
			markers[i].setMap(null);
			
             }
				//------------end of remove shops----------------------
				//----------------remove shops--------------------------
				for (let i = 0; i < markers_loc.length; i++) {
            //delete markers[i];
			markers_loc[i].setMap(null);
			
             }
				//------------end of remove shops----------------------
		var url_pinned  = 'includes/location_model.php?pinned_location=yes&lat=' + lat + '&lng='+ lng;
		
		$.post(url_pinned, {}, function(data){
						
		});
		//------------------------------then load the shops again------------------------------------------------
			 locations = <?php get_all_locations() ?>;
			var url_calc_dist  = 'includes/location_model.php?calc_dist_pinned_ajax=yes&lat=' + lat + '&lng='+ lng;
			$.post(url_calc_dist,{},function(json){
		
     
	    //dist_pinned = <?php calc_dist_pinned() ?>;
	   
	 
			 for (i = 0; i < locations.length; i++) {
				// alert("put");
             var dist = 0;
			
	
            marker = new google.maps.Marker({
                position: new google.maps.LatLng(locations[i][2], locations[i][3]),
                map: map,
                //icon :   icon3,
				icon: {
       // labelOrigin: new google.maps.Point(16,64),
        url: icon3,
		
      },
              //  title: locations[i][1]+"["+json[i]+"]" ,
				
            });
          
          markers_loc.push(marker);
		  //--------------------for search infowindows-----------------------------------------------------
          const infowindow3 = new google.maps.InfoWindow();
			
			   google.maps.event.addListener(marker, 'click', (function(marker, i) {
     return function() {
		 infowindow3.close();
         infowindow3.setContent(locations[i][1]+"<br>"+ json[i]+"");
         infowindow3.open(map, marker);
     }
 })(marker, i)); 
 //-------------------------end of for search infowindows----------------------------------------------------------------------
		  
        }
			 
			 
			},'json');
		
		//---------------------------------end of load the shops again-----------------------------------------------
		//-----------------------------update the street name immediately----------------------------------------------------------------
		 find_street_address(lat,lng);
	  

		//--------------------------------------end of update street name immediately----------------------------------------------------
		
		//-----------------------put it in the map-----------------------------------------------------------------------------
		
		//----------------------------end of put it in the map------------------------------------------------------------------------------
		//  alert(lat);
		$('.spn_loc').hide();
	  }
	  function repinOriginal2(lat,lng){
		    // removeMarker2(marker); // remove it
			   //----------------remove shops--------------------------
				for (let i = 0; i < markers.length; i++) {
            //delete markers[i];
			markers[i].setMap(null);
			
             }
				//------------end of remove shops----------------------
				//----------------remove shops--------------------------
				for (let i = 0; i < markers_loc.length; i++) {
            //delete markers[i];
			markers_loc[i].setMap(null);
			
             }
				//------------end of remove shops----------------------
		var url_pinned  = 'includes/location_model.php?pinned_location=yes&lat=' + lat + '&lng='+ lng;
		
		$.post(url_pinned, {}, function(data){
						
		});
		
		//------------------------------then load the shops again------------------------------------------------
			 locations = <?php get_all_locations() ?>;
			var url_calc_dist  = 'includes/location_model.php?calc_dist_pinned_ajax=yes&lat=' + lat + '&lng='+ lng;
			$.post(url_calc_dist,{},function(json){
		
     
	    //dist_pinned = <?php calc_dist_pinned() ?>;
	   
	 
			 for (i = 0; i < locations.length; i++) {
				// alert("put");
             var dist = 0;
			
	
            marker = new google.maps.Marker({
                position: new google.maps.LatLng(locations[i][2], locations[i][3]),
                map: map,
                //icon :   icon3,
				icon: {
       // labelOrigin: new google.maps.Point(16,64),
        url: icon3,
		
      },
             //   title: locations[i][1]+"["+json[i]+"]" ,
				
            });
          
          markers_loc.push(marker);
		  //--------------------for search infowindows-----------------------------------------------------
          const infowindow3 = new google.maps.InfoWindow();
			
			   google.maps.event.addListener(marker, 'click', (function(marker, i) {
     return function() {
		 infowindow3.close();
         infowindow3.setContent(locations[i][1]+"<br>"+ json[i]+"");
         infowindow3.open(map, marker);
     }
 })(marker, i)); 
 //-------------------------end of for search infowindows----------------------------------------------------------------------
        }
			 
			 
			},'json');
		
		//---------------------------------end of load the shops again-----------------------------------------------
		//-----------------------------update the street name immediately----------------------------------------------------------------
		 find_street_address(latt,lngg);
	  

		//--------------------------------------end of update street name immediately----------------------------------------------------
		  
	}
	
	  //-------------------------------------------------------end of repin the location to the original-----------------------------------------------------
//-----------------------------for the integration----------------------------------------------------------------

function checkoutBtnPayment2() {
        $loc = "<?php echo $_GET["location"];?>";
        $balance = "<?php echo $_GET["amount"];?>";
        $totals = "<?php echo $_GET["total"];?>";
        $type = "<?php echo $_GET["type"];?>";
        $shop = "<?php echo $_GET["shope"];?>";
	    $lat = "<?php echo $_GET["lat"];?>";
		$lng = "<?php echo $_GET["lng"];?>";
        $street_address = "<?php echo $_GET["street_address"];?>";
		
        
           window.open("timeCheckout.php?type=" + $type + "&total=" + $totals + "&location=" + $loc + "&amount=" + $balance + "&shop=" + $shop 
		    +  "&lat="+$lat+ "&lng="+$lng+"&street_address="+$street_address +"&from_map=1", "_self");
       
    }
	
function checkoutBtnPayment() {
        $loc = "<?php echo $_GET["location"];?>";
        $balance = "<?php echo $_GET["amount"];?>";
        $totals = "<?php echo $_GET["total"];?>";
        $type = "<?php echo $_GET["type"];?>";
        $shop = "<?php echo $_GET["shope"];?>";
	    $lat = "<?php echo $_GET["lat"];?>";
		$lng = "<?php echo $_GET["lng"];?>";
        $street_address = "<?php echo $_GET["street_address"];?>";
		 
		 //------------------------first save it to database----------------------------------------------------------------
		 var lat = map.getCenter().lat();
		 var lng = map.getCenter().lng();
		 //var new_street_address = find_street_address2(lat,lng);
		 var url_pinned  = 'includes/location_model.php?pinned_location=yes&lat=' + lat + '&lng='+ lng ;
		
		$.post(url_pinned, {}, function(data){
			//------------------------------find street address------------------------------------------------------
			 const KEY= "AIzaSyAW4I4ClhXlLPp_mp49-wiVQ4onDC9GPHs";
				var LAT = lat;
				var LNG = lng; 

				let url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng='+LAT+','+LNG+'&key='+KEY+'';

				fetch(url)
				.then(response => response.json())
				.then(data => {
	
				console.log(data)
				let parts = data.results[2].address_components[0];
	var url_street = 'includes/location_model.php?update_street_address=yes&street_address=' + parts.long_name;
			$.post(url_street,{},function(data){
				//alert("hello2");
				   window.open("timeCheckout.php?type=" + $type + "&total=" + $totals + "&location=" + $loc + "&amount=" + $balance + "&shop=" + $shop 
		    +  "&lat="+$lat+ "&lng="+$lng+"&street_address="+$street_address +"&from_map=1", "_self");
			});
		
	return parts.long_name;
})
.catch(err => console.warn(err.message));
			
			//--------------------------end of find street address-------------------------------------------------------
					
		});
		 //-----------------------end of save it to database-------------------------------------------------------------------
     
    }
  
//-----------------------------end for the integration----------------------------------------------------------------	 
    </script> 
  </head>
  <body>
  
    <!--<div class="row">-->
  <div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
    <div class= "col-lg-4 col-md-4 col-sm-12 col-xs-12"  style="padding-left:0px;">
	<div class="bg-modal2" id="dv_msg_success" style="position:fixed; top:0px; width:100%; height:30px; background:#006e35; 
	color:white; text-align:center; padding:5px 5px 5px 5px; display:none; z-index:5; font-size:14px;" >
                           <div class="modal-content2">
                              Successfully Added!
                               
                              
                           </div>       
                    </div> 
		<div class="bg-modal2" id="dv_msg_error" style="position:fixed; top:0px; width:100%; height:30px; color: #D8000C;
    background-color: #006e35;  text-align:center; padding:5px 5px 5px 5px; font-size:14px; display:none; z-index:5;" >
                           <div class="modal-content2">
                              Empty Field Not Allowed !
                               
                              
                           </div>       
        </div>
					<div class="pac-card" id="pac-card" style="display:none;">
     
      <div id="pac-container"  >
        <input id="pac-input" type="text" placeholder="Enter a location" />
		<img id="img_search"  src="admin/user_images/map_img/searchicon.png"  style="position:absolute; top:0px;right:0px;z-index:4;height:100%; " />
      </div>
    </div>
					<div class="bg-modal2" id="dv_saved_addresses"  style="position:fixed; top:27px; width:100%;  color: #D8000C;
    background-color: transparent;  text-align:center; padding:10px 5px 5px 5px;  z-index:3; overflow-x: auto; 
                overflow-y: hidden;
                		scrollbar-color: red yellow;		
                white-space: nowrap; " >
                              
                    </div>
					<div class="bg-modal2" id="dv_pin_del" style="position:fixed; top:0px; width:100%;  color: black;
    background-color: #006e35;  text-align:center; padding:5px 5px 5px 5px;  z-index:5; display:none; border-radius:0px 0px 15px 15px" >
                    
<input type="text"  value="" style="display:none;" id="txt_lat"/> 
							<input type="text"  value="" style="display:none" id="txt_lng"/> 
							<input type="text"  value="" style="display:none;" id="txt_desc"/> 
							<input type="text"  value="" style="display:none;" id="txt_index_num"/> 
							<input type="text"  value="" style="display:none;" id="txt_dist"/>						   
          <div style="color:white;">
		  <label>Delete</label>
		  <label id="lbl_desc"></label><br>
		  <!--<label>Ok</label> -->
		  <div class="col-lg-6 col-sm-6 col-sm-6 col-xs-6">
		  <a href="javascript:void(0);" class="btn btn-success"  style="font-weight:bold; font-size:12px; text-align:center; width:90%; text-decoration:none; color:black; 
	background:white;border:0px solid black;  border-radius:7px; " 
		onclick="DelAddress()">Ok</a>
		</div><div class="col-lg-6 col-sm-6 col-sm-6 col-xs-6">
		<a href="javascript:void(0);"  class="btn btn-success" style="font-weight:bold; font-size:12px; text-align:center;width:90%;  text-decoration:none; color:black; 
	background:white;border:0px solid black;  border-radius:7px; " 
		onclick="SlideUp()">Cancel</a></div>
		 <!-- <label>Cancel</label> -->
		  
		  </div>						   
                    </div>
					<div class="bg-modal2" id="dv_wrong_search" style="position:fixed; top:0px; width:100%;  color: black;
    background-color: #006e35;  text-align:center; padding:5px 5px 5px 5px;  z-index:5; display:none; border-radius:0px 0px 15px 15px" >
                    					   
          <div style="color:white;">
		  <label>No details available for input:</label>
		  <label id="lbl_search_input"></label><br>
		  <!--<label>Ok</label> -->
		  <div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		  <div class="col-lg-6 col-sm-6 col-sm-10 col-xs-10">
		  <a href="javascript:void(0);" class="btn btn-success"  style="font-weight:bold; font-size:12px;font-weight:300; padding:5px 10px; text-align:center;  text-decoration:none; color:black; 
	background:white;border:0px solid black;  border-radius:3px; " 
		onclick="SlideUpWrongSearch()">Go Back To Map</a>
		</div>
		<div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		 <!-- <label>Cancel</label> -->
		  
		  </div>						   
                    </div>
								<div class="bg-modal2" id="dv_empty_input" style="position:fixed; top:0px; width:100%;  color: black;
    background-color: #006e35;  text-align:center; padding:5px 5px 5px 5px;  z-index:5; display:none; border-radius:0px 0px 15px 15px" >
                    					   
          <div style="color:white;">
		  <label>Empty input not allowed !</label>
		  <br>
		  <!--<label>Ok</label> -->
		  <div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		  <div class="col-lg-6 col-sm-6 col-sm-10 col-xs-10">
		  <a href="javascript:void(0);" class="btn btn-success"  style="font-weight:bold; font-size:12px;font-weight:300; padding:5px 10px; text-align:center;  text-decoration:none; color:black; 
	background:white;border:0px solid black;  border-radius:3px; " 
		onclick="SlideUpEmptyInput()">Go Back To Map</a>
		</div>
		<div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		 <!-- <label>Cancel</label> -->
		  
		  </div>						   
                    </div>
					<div class="bg-modal2" id="dv_success_input" style="position:fixed; top:0px; width:100%;  color: black;
    background-color: #006e35;  text-align:center; padding:5px 5px 5px 5px;  z-index:5; display:none; border-radius:0px 0px 15px 15px" >
                    					   
          <div style="color:white;">
		  <label>Successfully Created !</label>
		  <br>
		  <!--<label>Ok</label> -->
		  <div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		  <div class="col-lg-6 col-sm-6 col-sm-10 col-xs-10">
		  <a href="javascript:void(0);" class="btn btn-success"  style="font-weight:bold; font-size:12px;font-weight:300; padding:5px 10px; text-align:center;  text-decoration:none; color:black; 
	background:white;border:0px solid black;  border-radius:3px; " 
		onclick="SlideUpSuccessInput()">Go Back To Map</a>
		</div>
		<div class="col-lg-3 col-sm-3 col-sm-1 col-xs-1"></div>
		 <!-- <label>Cancel</label> -->
		  
		  </div>						   
                    </div>
	</div>
	<div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
  <div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
    <div class= "col-lg-4 col-md-4 col-sm-12 col-xs-12" id="map" ></div>
	<div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
	<div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
    <div class= "col-lg-4 col-md-4 col-sm-12 col-xs-12" style="padding-right:0px !important; padding-left:0px !important; text-align:center !important;">
<!--	<div class="form-group" style="text-align:center;"> -->
	<p style="font-weight:bold;margin-top:10px;" hidden>You Can Create up to Three Delivery Location </p>  
<!--	<div style="width:100%; height:1px; background:#d3d3d3;margin-bottom:5px;margin-top:5px;"></div> -->
	<input type="text"  value = "home" style="display:none;" id="txt_address_type"/>
		<input type="radio" id="home" name="address_type" value="home" onclick = "set_address_type('home')"  checked="checked" hidden>
		<label for="home" hidden>Home</label>
       
<input type="radio" id="work" name="address_type" value="work" onclick = "set_address_type('work')" hidden>
<label for="work" hidden>Work</label>

<input type="radio" id="other" name="address_type" value="other" onclick = "set_address_type('other')" hidden>
<label for="other" hidden>Other</label>
	<!--<div style="width:100%; height:1px; background:#d3d3d3;margin-bottom:5px;margin-top:0px;"></div>-->
	
	<input type="text"  class="form-control" style="height: 40px;width: 80%;margin-left:10%;margin-top:10px;max-width: none" autofocus   id="txt_loc_desc" placeholder="Save Address eg. Home" />
	<!--<a href="javascript:void(0);"  style=" text-align:center;  text-decoration:none; color:white; 
	background:#006e35;border:0px solid black; padding:5px 5px 5px 5px; border-radius:7px; width:50%;" 
		onclick="SaveAddress()">Save Location</a> -->
		

		<!--<button class="btn  " style=" text-align:center;  text-decoration:none; color:white; 
	background:#006e35;border:0px solid black;  border-radius:5px; margin-top:5px;" onclick="SaveAddress()" >Save Location</button>
	</div> -->
	
<!--	<div style="width:100%; height:1px; background:#d3d3d3;margin-bottom:5px;margin-top:5px;"></div> -->
	<div class="col-lg-3 col-sm-3 col-sm-2 col-xs-2"></div>
	<div class="col-lg-6 col-sm-6 col-sm-8 col-xs-8">
	
	<a href="javascript:void(0);" class="btn btn-success " style="padding: 5px 25px; font-size:14px; font-weight:400; margin-top:10px;" 
		onclick="SaveAddress()">Save Location</a>
		
		</div>
	<div class="col-lg-3 col-sm-3 col-sm-2 col-xs-2"></div>	
	<!--<div id="dv_saved_addresses" style=" position:fixed; top:0px; z-index:4; text-align:center; margin-left:0px; padding:0 0 0 0; background:white;width:100%;">

</div> -->

	<!--</div> -->
	<div class= "col-lg-4 col-md-4 col-sm-0 col-xs-0"></div>
	<!--</div> -->
	
	<!-- ------------------------------------for the search ------------------------------------------->
	
    
    <div id="infowindow-content">
      <img src="" width="16" height="16" id="place-icon" />
      <span id="place-name" class="title"></span><br />
      <span id="place-address"></span>
    </div>
	<!-- Internet Connection Status-->
<div class="internet-connection-status" id="internetStatus"></div>
<!-- Footer Nav-->
	<!-- ------------------------------------end of for the search ------------------------------------------->
	<div class="footer-nav-area" id="footerNav">
    <div class="container h-100 px-0">
        <div class="suha-footer-nav h-100">
            <ul class="h-100 d-flex align-items-center justify-content-between pl-0">
                <li class="active"><a href="home.php"><i class="fa fa-home"></i><?php echo $lang['home']; ?></a></li>
                <li><a href="#" data-toggle="modal" data-target="#myModal1"><i
                                class="fa fa-search"></i><?php echo $lang['search']; ?></a></li>
                <li><a href="cart.php">
                        <span>
                            <i class="fa fa-shopping-cart">
                            <?php
                                    $total_amt = 0.00;
                                    if ($c_cart != null) {
                                        if ((sqlsrv_num_rows($c_cart) > 0) > 0) {
                                            $total_amt = floatval($total_carts['total']);
                                            $total_amt = number_format($total_amt, 2);
                                            ?>
                                        <span class="ml-3 badge badge-warning"
                                              style="background: #ffaf00 !important;margin-left: 45px !important;margin-top: -25px;display: list-item;padding: 1px;z-index: 100;border-radius: 50px;width: 20px;margin-bottom: 15px;">
                                          <?php echo sqlsrv_num_rows($c_cart); ?>
                                    </span>
                                        <?php
                                    }
                                } ?>
                            </i>
                        </span>
                        <span id="cartText"><?php if ($total_amt != 0) { echo $total_amt; } else { echo $lang['cart']; } ?></span>
                    </a>
                </li>
                <li><a href="favorites.php"><i class="fa fa-heart-o"></i><?php echo $lang['Favorites']; ?></a></li>
            </ul>
        </div>
    </div>
</div>
	
	<!-------------------------------------------------------for the footer region------------------------------------------------------------->
	
<!-- Modal Construction-->
<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body" style="padding: 0">
                <section class="card" style="border-radius: 0">
                    <div class="card-body" style="padding: 10px">
                        <div class="top-search-form">
                            <form>
                                <input class="form-control" id="search" type="text" placeholder="<?php echo $lang['enterYourKeyword']; ?>"
                                       style="height: 40px;width: 100%;max-width: none" autofocus>
                            </form>
                        </div>

                    </div>
                </section>
            </div>
            <div class="modal-footer" style="text-align: center;display: block; background:white;  border-radius: 0px 0px 20px 20px;">
                <button type="submit" name="submit_status" id="status_btn" onclick="searchBtn()"
                        class="btn btn-success" style="padding: 3px 25px; font-size:13px;"><?php echo $lang['search']; ?>
                </button>
                <button class="btn btn-info" data-dismiss="modal" style="padding: 3px 25px; font-size:13px;"><?php echo $lang['close']; ?></button>

            </div>
        </div>
    </div>
</div>
	<!-----------------------------------------------------end of for the footer region--------------------------------------------------------->
	<script src="js/bootstrap.bundle.min.js"></script> 

	<script>
    function searchBtn() {

        $search = document.getElementById("search").value;

        if ($search != "")
            window.open("search.php?search=" + $search, "_self");

    }
</script>
<script>
	$('input[type="text"]').blur();
	</script>
  </body>
</html>