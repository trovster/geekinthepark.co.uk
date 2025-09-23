<?php

/*
* BASIC DATE & TIME FUNCTIONS
* -----------------------------------
* now_mysql
* convert_time_to_am_pm
* date_setup
* datetime
*/

function now_mysql() {
	return date('Y-m-d H:i:s', time());
}
function convert_time_to_am_pm($time) {
	return date('g:ia',strtotime($time));
}
function date_setup($var='') {
	if(empty($var)) $var = strtotime('NOW GMT');
	elseif(!is_numeric($var)) $var = strtotime($var.' GMT');
	
	$return = array(
		'unix'		=> $var,
		'datetime'	=> date('Y-m-d H:i:s',$var),
		'rfc'		=> date('r',$var),
		'iso8601'	=> date('Y-m-d',$var),
		'long'		=> date('l jS F Y',$var), // Saturday 9th February 2008
		'short'		=> date('M d, Y',$var), // 9th February
		'url'		=> url_create(array(date('Y',$var),date('m',$var))), // /en/2008/03/
		'month'		=> date('F Y',$var), // February 2008
	);
	
	// atom feed date format. 'c' in PHP5
	$var_int = $var;
	$return['rfc'] = date('Y-m-d\TH:i:s', $var_int);
	$pre_timezone = date('O', $var_int);
	$time_zone = substr($pre_timezone, 0, 3).":".substr($pre_timezone, 3, 2);
	$return['rfc'] .= $time_zone;
	
	//return $return;
	
	$obj = (object) $return;
	return $obj;
}
function datetime($date=array(),$attr=array(),$type='updated',$format='long',$p=true) {
	$type_array = array('updated','published','dtstart','dtend','duration','dtreviewed');
	$var = '';
	if(in_array($type,$type_array)) {
		if(!empty($attr) && !empty($attr['class']) && !is_array($attr['class'])) $attr['class'] = array($attr['class']);
		elseif(empty($attr['class'])) $attr['class'] = array();
		
		array_push($attr['class'],'entry-date');
		$abbr_attr = array(
			'class' => array('date',$type)
		);
		
		if(!empty($date)) {
			if(!is_object($date)) $date = date_setup($date);		
			$abbr_attr['title'] = $date->iso8601;
			
			if(!empty($date->$format)) $var = $date->$format;
			else $var = $date->iso8601;
			
			if($p===true) return p(abbr($var,$abbr_attr),$attr);
			else return abbr($var,$abbr_attr);
		}
		return false;
	}
	return false;
}
?>