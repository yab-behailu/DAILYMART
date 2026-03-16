<!DOCTYPE html>
<?php 
include_once('includes/location_model.php');
$lat_delivery = $_GET['lat'];
$lng_delivery = $_GET['lng'];

?>
<html>
  <head>
    <title>Delivery Location</title>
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
        height: 100%;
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

    </style>
	<script src="js/jquery-1.11.3.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script>
	
	
	function initMap() {
        // The location of Uluru
		 var icon1 =  'admin/user_images/map_img/circle.png' ;
         var icon2 =  'admin/user_images/map_img/icon_pin.png' ;
	     var icon3 =  'admin/user_images/map_img/minimarket.png' ;
		 var locations = <?php get_all_locations() ?>;
    var dist_pinned = <?php calc_dist_pinned_admin($lat_delivery,$lng_delivery) ?>;
	     
		 latt = <?php  echo $lat_delivery; ?>;
	     lngg = <?php  echo $lng_delivery; ?>;
        const uluru = { lat: latt*1, lng: lngg*1 };
        // The map, centered at Uluru
        const map = new google.maps.Map(document.getElementById("map"), {
          zoom: 14,
          center: uluru,
        });
        // The marker, positioned at Uluru
        const center_marker = new google.maps.Marker({
          position: uluru,
          map: map,
		  icon: icon2,
		  mapTypeId: google.maps.MapTypeId.ROADMAP
        });
		
		
		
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
		
		

		
      }
	  

	
	</script> 
	
 <!--  <script>
	
      let map;
      
	  var latt;
	  var lngg;
	   var markers = [];
	   var markers_loc = [];
	  var infowindow4;
	  var locations = <?php get_all_locations() ?>;
      var current_location = <?php get_current_location() ?>;
	  var dist_pinned = <?php calc_dist_pinned() ?>;
	
	   latt = <?php echo $lat_delivery; ?>
	   lngg = <?php echo $lng_delivery; ?>
       const chicago = {lat: latt*1, lng: lngg*1};		
	  var icon1 =  'admin/user_images/map_img/circle.png' ;
    var icon2 =  'admin/user_images/map_img/icon_pin.png' ;
	 var icon3 =  'admin/user_images/map_img/minimarket.png' ;

	  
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
		
    });  
      // const centerControlDiv = document.createElement("div");
      //  CenterControl(centerControlDiv, map);
      //  map.controls[google.maps.ControlPosition.RIGHT_CENTER].push(
      //    centerControlDiv
      //  );  
		var infowindow = new google.maps.InfoWindow();
		infowindow4 = new google.maps.InfoWindow();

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
	
							//--------------------for search infowindows-----------------------------------------------------
          
			
		//	   google.maps.event.addListener(marker, 'click', (function(marker, i) {
    // return function() {
		var infowindow5 = new google.maps.InfoWindow(); 
		 infowindow5.close();
         infowindow5.setContent("Delivery Location");
         infowindow5.open(map, center_marker);
    // }
 //})(marker, i)); 
 google.maps.event.addListener(center_marker, 'click', (function(center_marker, i) {
     return function() {
		 infowindow5.close();
         infowindow5.setContent("Delivery Location");
         infowindow5.open(map, center_marker);
     }
 })(center_marker, i)); 
 //-------------------------end of for search infowindows----------------------------------------------------------------------
							
	  }
		
		
    </script>   -->
  </head>
  <body>
  
    <!--<div class="row">-->


    <div class= "col-lg-12 col-md-12 col-sm-12 col-xs-12" id="map" ></div>
	
	
	
	<!-- ------------------------------------end of for the search ------------------------------------------->
  </body>
</html>