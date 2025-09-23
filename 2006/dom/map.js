var g_map_container_id = 'map';

function travel_map() {
	if(!document.createElement || !document.getElementsByTagName || !document.getElementById) return false;

	var map_container = document.getElementById(g_map_container_id);
	if(!map_container) return false;

	//<meta name="ICBM" content="52.287062,-1.534409">
	var meta_array = document.getElementsByTagName('meta');
	var meta_array_length = meta_array.length;
	for(var i=0; i<meta_array_length; i++) {
		if(meta_array[i].name && meta_array[i].name.toLowerCase()=='icbm') {
			var geo_string = meta_array[i].content;
		}
	}
	if(!geo_string) return false; // no coordinates
	var geo_array = geo_string.split(',');
	if(geo_array.length!=2) return false // not correct, should be two elements

	// remove the existing static <img> map
	var map_img_array = map_container.getElementsByTagName('img');
	if(map_img_array[0]) map_container.removeChild(map_img_array[0]);

	var image_path 			= '/css/images/';

	var park_heading		= getElementsByClassName(document.getElementById('picnic'),'h3','summary');
	var park_marker			= park_heading[0].innerHTML+'<br />Jephson Gardens';
	var park_image 			= image_path+'sunflower.png';
	var park_latitude 	= parseFloat(geo_array[0]);
	var park_longitude 	= parseFloat(geo_array[1]);

	var pub_heading			= getElementsByClassName(document.getElementById('discussion'),'h3','summary');
	var pub_marker			= pub_heading[0].innerHTML+'<br />The Jug and Jester,<br />Bath Street,<br />CV31 3AF';
	var pub_image 			= image_path+'evening.png';
	var pub_latitude 		= 52.285175;
	var pub_longitude 	= -1.5326;

	var rail_marker			= 'Royal Leamington Spa Train Station';
	var rail_image			= image_path+'station.png';
	var rail_latitude		= 52.284549;
	var rail_longitude	= -1.535661;

	points = [];
	points[points.length] = { name:'park', marker:park_marker, image:park_image, longitude:park_longitude , latitude:park_latitude };
	points[points.length] = { name:'pub', marker:pub_marker, image:pub_image, longitude:pub_longitude , latitude:pub_latitude };
	points[points.length] = { name:'rail', marker:rail_marker, image:rail_image, longitude:rail_longitude , latitude:rail_latitude };

	var marker_text		= '';
	
	// google maps API
	if(GBrowserIsCompatible()) {		
		var map = new GMap2(document.getElementById(g_map_container_id));
		map.addControl(new GSmallMapControl());
		map.setCenter(new GLatLng(park_latitude-0.0015,park_longitude-0.005),15); // just off from the main icon
				
		// Creates a marker
		function createMarker(point,marker_icon,marker_text) {
			var marker = new GMarker(point, marker_icon);
				GEvent.addListener(marker, 'click', function() {
					marker.openInfoWindowHtml(marker_text);
				}
			);
			return marker;
		}
		
		for(var i=0; i<points.length; i++) {
			var marker_icon = new GIcon();
			marker_icon.image = points[i].image;
			marker_icon.iconSize = new GSize(32, 31);
			marker_icon.iconAnchor = new GPoint(16, 16);
			marker_icon.infoWindowAnchor = new GPoint(16, 16);		
			var point = new GLatLng(points[i].latitude,points[i].longitude);
			map.addOverlay(createMarker(point,marker_icon,points[i].marker));
		}
	}
}
addEvent(window,'load',travel_map);