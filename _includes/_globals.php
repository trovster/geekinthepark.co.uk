<?php

// global data
$global_cache_array = array(
	'caching'		=> true,
	'lifeTime'		=> 60,
	'cacheDir'		=> $_SERVER['DOCUMENT_ROOT'].'/_cache/',
	'masterFile'	=> $_SERVER['DOCUMENT_ROOT'].'/_cache/cache-lite.config'
);
$global_api_array = array(
	'flickr'		=> '8b8a9086dcd9afa9c239ab0a7447a206',
	'upcoming'		=> '702d4621a8',
	'campaign-monitor'	=> '9567267ce161c795ec850683fe97e9d7461a3ed4',
);
$global_month_array = array(
	1=>'January', 2=>'February', 3=>'March', 4=>'April',
	5=>'May', 6=>'June', 7=>'July', 8=>'August',
	9=>'September', 10=>'October', 11=>'November', 12=>'December'
);

?>