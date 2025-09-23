<?php

/*
* BASIC TEXT/NUMBER
* -----------------------------------
* is_even
* text_basic
* datetime
*/
function is_even($int) {
	if(is_numeric($int)) {
		if($int % 2 == 0) return true;
		else return false;
	}
	else return false;
}
function text_basic($var,$type='') {
	$var = trim(stripslashes($var));
	$type = strtolower($type);
		
	if($type=='title') {
		$var = ucfirst(strtolower(htmlentities($var, ENT_QUOTES, 'UTF-8')));
	}
	elseif($type=='capitals') {
		$var = ucwords(strtolower(htmlentities($var, ENT_QUOTES, 'UTF-8')));
	}
	elseif($type=='url') {
		$var = url_encode($var);
	}
	else {
		if(!preg_match('/<[^<^>]+>/',$var)) {
			if(preg_match('/ & /',$var,$array)!==false) $var = str_replace(' & ',' &#38; ',$var);
			if(preg_match('/\'/',$var,$array)!==false) $var = str_replace('\'','&#39;',$var);
			if(preg_match('/"/',$var,$array)!==false) $var = str_replace('"','&#34;',$var);
		}
	}
	
	return $var;
}
function date_setup($var='') {
	if(empty($var)) $var = strtotime('NOW GMT');
	elseif(!is_int($var)) $var = strtotime($var.' GMT');
	
	$return = array(
		'unix'		=> $var,
		'datetime'	=> date('Y-m-d H:i:s',$var),
		'rfc'		=> date('r',$var),
		'iso8601'	=> date('Y-m-d',$var),
		'long'		=> date('l jS F Y',$var), // Saturday 9th February 2008
		'url'		=> strtolower(date('/Y/F/',$var)),
	);
	
	// atom feed date format. 'c' in PHP5
	$var_int = $var;
	$return['rfc'] = date('Y-m-d\TH:i:s', $var_int);
	$pre_timezone = date('O', $var_int);
	$time_zone = substr($pre_timezone, 0, 3).":".substr($pre_timezone, 3, 2);
	$return['rfc'] .= $time_zone;
	
	return $return;
}



/*
* HTML ATTRIBUTES
* -----------------------------------
* attr_valid_token
* attr_class
* attr
*/
function attr_valid_token($token) {
	if(!empty($token) && preg_match('/^[a-zA-Z][a-zA-Z0-9\-\_\:\.]*$/',$token)) {
		return url_encode($token);
	}
	else return false;
}
function attr_class($var) {
	if(!empty($var) && is_array($var)) {
		$class = ''; $class_name_array = array();
		foreach($var as $class_name) {
			if(!attr_valid_token($class_name)) continue;
			if(!in_array($class_name,$class_name_array)) $class_name_array[] = $class_name;
			else continue;
			$class .= ' '.attr_valid_token($class_name);
		}
		return trim($class);
	}
	else return attr_valid_token($var);
}

function attr($attributes) {
	$atts = ''; $class = '';
	if(is_array($attributes)) {
		foreach($attributes as $key => $val) {
			if($key=='class') {
				$class .= ' '.attr_class($val);
				continue;
			}
			elseif($key=='meta') {
				$class .= ' {';
				foreach($val as $meta_key => $meta_value) {
					$class .= "'".$meta_key."':'".$meta_value."',";
				}
				$class = rtrim($class,',');
				$class .= '}';
				continue;
			}
			elseif($key=='rel') {
				$val = attr_class($val);
			}
			elseif($key=='id') {
				$val = attr_valid_token($val);
			}
			if(empty($val) || trim($val)==='' || $val==false) continue;
			$atts .= ' '.$key.'="'.smartypants(trim($val)). '"';
		}
	}
	if(!empty($class) && trim($class)!=='') {
		$atts .= ' class="'.trim($class). '"';
	}
	return $atts;
}



/*
* URL-BASED
* -----------------------------------
* url_encode
* url_create
* url_query_build
*/
function url_encode($var) {
	$var = str_replace(array('',''),array('u','e'),$var);
	$characters = preg_split('//', $var, -1, PREG_SPLIT_NO_EMPTY);
	$characters_array = str_replace(array('  ',' '),array(' ','-'),strtolower(implode(preg_grep('/[ _\-A-Za-z0-9]/', $characters))));
	return $characters_array;
}
function url_create($array) {
	$text = '/';
	if(!is_array($array)) $text = '/'.trim($array,'/').'/';
	else {
		foreach($array as $value) {
			if(empty($value)) continue;
			$text .= trim($value,'/').'/';
		}
	}
	$text = str_replace('//','/',$text);
	return $text;
}
function url_query_build($array) {
	if(!is_array($array)) return;
	$return = array();
	foreach($array as $k => $v) $return[] = urlencode($k).'='.urlencode($v);
	return implode('&', $return);
}



/*
* CREATING HTML LISTS
* -----------------------------------
* list_create
* item_create
*/
function list_create($array,$attr=array(),$type='ul') {
	if(!is_array($array)) return false;

	$type = strtolower($type);
	$item_type = 'li';
	if($type!='ul' && $type!='ol') $type = 'ul'; // defaults to <ul>
	
	$list = '';
	$array = array_values($array);
	for($i=0; $i<count($array); $i++) {
		$list .= item_create($array,$item_type,$i);
	}	
	return '<'.$type.attr($attr).'>'."\n".$list.'</'.$type.'>'."\n";
}


function item_create($array,$item_type,$i) {
	$item = $array[$i];
	$sub = '';
	if(empty($item['text'])) return;
	if(!empty($item['attr']['class'])) {
		if(!is_array($item['attr']['class'])) $item['attr']['class'] = array($item['attr']['class']);
	}
	if(!empty($item['link-attr']['class'])) {
		if(!is_array($item['link-attr']['class'])) $item['link-attr']['class'] = array($item['link-attr']['class']);
	}
	
	if($i==0) $item['attr']['class'][] = 'f';
	if($i==(count($array)-1)) $item['attr']['class'][] = 'l';
	if(is_even($i)) $item['attr']['class'][] = 'odd'; // coz we start at zero!
		
	if(!empty($item['sub']) && is_array($item['sub'])) $sub = "\n".list_create($item['sub'],'','sub');
	if(!empty($item['href'])) {
		$item['link-attr']['href'] = $item['href'];
		$item['text'] = a($item['text'],$item['link-attr']);
	}
	else $item['text'] = text_basic($item['text']);
	
	$list = "\t".'<'.$item_type.attr(@$item['attr']).'>'.$item['text'].$sub.'</'.$item_type.'>'."\n";
	
	return $list;
}



/*
* DIRECTORY & FILES
* -----------------------------------
* remove_dir
*/
function remove_dir($dir, $del_dir) {
	if(!$dh = @opendir($dir)) return;
	while(false !== ($obj = readdir($dh))) {
		if($obj=='.' || $obj=='..') continue;
		if(!@unlink($dir.'/'.$obj)) remove_dir($dir.'/'.$obj, true);
	}
	closedir($dh);
	if($del_dir){
		@rmdir($dir);
	}
}



/*
* VALIDATION
* -----------------------------------
* validate_postcode
*/
function validate_postcode($var) {
	if(!empty($var) && preg_match('/^[A-Z]{1,2}[0-9]{1,2}[[:space:]]?[0-9][A-Z]{2}$/i', $var)) {
		return true;
	}
	else return false;
}
function validate_email($var) {
	if(!empty($var) && preg_match('/^(?:^|\s)[-a-z0-9_.]+@([-a-z0-9]+\.)+[a-z]{2,6}(?:\s|$)$/i', $var)) {
		return true;
	}
	else return false;
}



/*
* CREATING HTML (shortcuts)
* -----------------------------------
* ul
* ol
* html
* h
* a
*/
function ul($array,$attr=array()) { // alias
	return list_create($array,$attr,'ul');
}
function ol($array,$attr=array()) { // alias
	return list_create($array,$attr,'ol');
}
function html($var,$auto=false) {
	$var = trim(smartypants(markdown($var)));
	if($auto==true) autolink($var,false,false); // automatically link urls
	return $var;
}
function h($var='',$h='4',$attr=array()) {
	if(!empty($var)) return '<h'.$h.''.attr($attr).'>'.$var.'</h'.$h.'>'."\n";
}
function a($var='',$attr=array()) {
	if(!empty($var)) return '<a'.attr($attr).'>'.$var.'</a>';
}
function img($array) {
	if(!empty($array)) return '<img'.attr($array).'>';
}
function div($var='',$attr=array()) {
	if(!empty($var)) return '<div'.attr($attr).'>'.$var.'</div>'."\n\n";
}
function p($var='',$attr=array()) {
	if(!empty($var)) return '<p'.attr($attr).'>'.$var.'</p>'."\n\n";
}
?>