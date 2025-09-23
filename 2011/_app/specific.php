<?php
// setup the database connection
require_once 'database.php';
require_once 'classes/Tweets.php';
switch(strtolower($environment)) {
	case 'local':
		$template->database = new database(array(
			'hostname'	=> 'localhost',
			'username'	=> 'root',
			'password'	=> '',
			'database'	=> 'my_gitp',
		));
		break;
	
	case 'live':
	default:
		$template->database = new database(array(
			'hostname'	=> 'localhost',
			'username'	=> 'gitp_gitp',
			'password'	=> 'threadless',
			'database'	=> 'gitp_gitp',
		));
		break;
}

if(strpos($template->getFragment(), 'speakers/') !== false) {
	$params = $template->getParams();
	
	if(count($params) === 2) {
		// this is a speaker
		if(in_array($params[1], array_keys($template->speakers))) {
			$template->speaker	= (object) $template->speakers[$params[1]];
			$template->safe		= $params[1];
			$template->speaker->attr['id'] = $template->safe;
			$template->setFragment('speakers/detail');
		}
		else {
			// not a speaker we know of, application with throw a 404
		}
	}
}
elseif(strpos($template->getFragment(), 'location/') !== false) {
	require 'classes/Map.php';
	$template->map = new Map(array(
		'height'	=> 414,
		'width'		=> 414,
		'zoom'		=> 16,
	));
	
	$template->map->setMarker(52.28738, -1.5350, 'A', 'The Royal Pump Room Gardens')
				  ->setMarker(52.2906884, -1.53265, 'B', 'The Sozzled Sausage');
	
	
	$js = $template->getJavaScript();
	array_unshift($js, 'http://maps.google.com/maps/api/js?sensor=false');
	array_unshift($js, '/js/jquery/plugin/google-map-1.0.js');
	$template->setJavaScript($js);
}
elseif(strpos($template->getFragment(), 'index/index') !== false) {
	// homepage
	$template->tweets = new Tweets(array(
		'hostname'	=> $template->database->getHostname(),
		'username'	=> $template->database->getUsername(),
		'password'	=> $template->database->getPassword(),
		'database'	=> $template->database->getDatabase(),
	));
}

function shortUrl($url) {
	return preg_replace('#https?://(www.)?#', '', $url);
}