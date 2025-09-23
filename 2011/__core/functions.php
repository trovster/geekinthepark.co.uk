<?php

function _d($var, $label = null, $echo = true) {
   // Format the label
   $label = ($label === null) ? '' : rtrim($label) . ' ';

   // var_dump the variable into a buffer and keep the output
   ob_start();
   var_dump($var);
   $output = ob_get_clean();

   // neaten the newlines and indents
   $output = preg_replace("/\]\=\>\n(\s+)/m", "] => ", $output);
   
   if(!extension_loaded('xdebug')) {
	   $output = htmlspecialchars($output, ENT_QUOTES);
   }

   $output = '<pre>' . $label . $output . '</pre>';

   if($echo) {
	   echo($output);
   }

   return $output;
}

if(!function_exists('debug')) {
	function debug($var, $label = null, $echo = true) {
		return _d($var, $label, $echo);
	}
}

function getMonths(){
	$months = array();
	for($i = 1; $i <= 12; $i++) {
		$time = mktime(0, 0, 0, $i, 1, 2000);
		$months[date('m', $time)] = date('F', $time);
	}
	return $months;
}

function dayDropdown() {
	$output = array();
	for($i=1; $i<=31; $i++) {
		$output[sprintf('%02d',$i)] = $i;
	}
	return $output;
}

function monthDropdown() {
	$months	= getMonths();
	$output	= array();
	$count	= 1;
	foreach($months as $i => $month) {
		$output[sprintf("%02d",$count++)] = $month;
	}
	return $output;
}

function yearDropdown($increase=5) {
	$output = array();
	$year	= date('Y', strtotime('- 1 years'));
	for($i=$year; $i<=($year + $increase); $i++) {
		$output[sprintf('%02d',$i)] = $i;
	}
	return $output;
}