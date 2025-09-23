<?php

/**
* BASIC NUMBER FUNCTIONS
* -----------------------------------
* is_even
* ordinal_number
* roman_numerals
* let_to_num
* age_from_dob
* number_to_words
* latlong_distance
*/

function is_even($int) {
	if(is_numeric($int)) {
		if($int % 2 == 0) return true;
		else return false;
	}
	else return false;
}

function ordinal_number($number) {
    if($number % 100 > 10 && $number %100 < 14):
        $suffix = "th";
    else:
        switch($number % 10) {
            case 0:
                $suffix = "th";
                break;
            case 1:
                $suffix = "st";
                break;
            case 2:
                $suffix = "nd";
                break;
            case 3:
                $suffix = "rd";
                break;
            default:
                $suffix = "th";
                break;
        }
    endif;
    return $number.'<sup>'.$suffix.'</sup>';
}

function roman_numerals($num) {
	$roman_numerals = array(
		'M'  => 1000,
		'CM' => 900,
		'D'  => 500,
		'CD' => 400,
		'C'  => 100,
		'XC' => 90,
		'L'  => 50,
		'XL' => 40,
		'X'  => 10,
		'IX' => 9,
		'V'  => 5,
		'IV' => 4,
		'I'  => 1);
	
	$n = intval($num); $string = '';
	foreach($roman_numerals as $roman => $number) {
		$matches = intval($n / $number);
		$string .= str_repeat($roman, $matches);
		$n = $n % $number;
	}
	return $string;
}

// This function transforms the php.ini notation for numbers (like '2M') to an integer (2*1024*1024 in this case)
function let_to_num($v){
	$l = substr($v, -1);
	$ret = substr($v, 0, -1);
	switch(strtoupper($l)){
	case 'P':
		$ret *= 1024;
	case 'T':
		$ret *= 1024;
	case 'G':
		$ret *= 1024;
	case 'M':
		$ret *= 1024;
	case 'K':
		$ret *= 1024;
		break;
	}
	return $ret;
}	

function age_from_dob($dob) {
	$birth = explode('-', $dob);
	$age = date('Y')-$birth[0];
	if(($birth[1] > date('m')) || ($birth[1] == date('m') && date('d') < $birth[2])) $age -= 1;
	return $age;
}

/* just an alias so both work, because I keep forgetting which is correct! */
if(function_exists('int_to_words')) {
	function number_to_words($x) {
		return int_to_words($x);
	}
}

function latlong_distance($lat1,$lng1,$lat2,$lng2) {
	// If 2 coords are the same dist=0
	if(($lat1 == $lat2) && ($lng1 == $lng2)) {
		return 0;
	}
	
	// Convert degrees to radians.
	$lat1 = deg2rad($lat1);
	$lng1 = deg2rad($lng1);
	$lat2 = deg2rad($lat2);
	$lng2 = deg2rad($lng2);
	
	// Calculate delta longitude and latitude.
	$delta_lat = ($lat2 - $lat1);
	$delta_lng = ($lng2 - $lng1);
	
	//Calculate distance based on curvature of the earth.
	$temp = pow(sin($delta_lat/2.0),2) + cos($lat1) * cos($lat2) * pow(sin($delta_lng/2.0),2);
	
	$distance_mi = 3956 * 2 * atan2(sqrt($temp),sqrt(1-$temp));
	$distance_km = $distance_mi*1.609344;
	
	// round to the nearst km and mile
	$distance_mi = round($distance_mi);
	$distance_km = round($distance_km);
	
	return array('miles' => $distance_mi, 'km' => $distance_km);
} 

?>