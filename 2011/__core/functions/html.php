<?php

/**
* HTML ATTRIBUTES
* -----------------------------------
* attr_valid_token
* attr_class
* attr
* class_count_attr
*/

function attr_valid_token($token) {
	if(!empty($token) && preg_match('/^[a-zA-Z0-9][a-zA-Z0-9\-\_\:\.]*$/',$token)) {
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

function addclass($class) {
	return attr(compact('class'));
}

function attr($attributes) {
	$atts = ''; $class = '';
	if(is_array($attributes)) {
		ksort($attributes);
		foreach($attributes as $key => $val) {
			$key = strtolower($key);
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
			elseif($key=='action' && is_array($val)) {
				$val = url_create($val);
			}
			elseif($key=='href' && is_array($val)) {
				$val = url_create($val);
			}
			elseif($key=='id') {
				$val = attr_valid_token($val);
			}
			if(!isset($val) || trim($val)==='' || $val===false) continue;
			//$atts .= ' '.$key.'="'.strip_tags(smartypants(trim($val))). '"';
			$atts .= ' '.$key.'="'.strip_tags((trim($val))). '"';
		}
	}
	if(!empty($class) && trim($class)!=='') {
		$atts .= ' class="'.trim($class). '"';
	}
	return $atts;
}
function class_count_attr($i,$total,$class) {
	if(!is_array($class)) $class = array($class);
	$new_class = array();

	if($i==0) array_push($new_class,'f');
	if($i==$total-1) array_push($new_class,'l');
	if(is_even($i)) array_push($new_class,'odd'); // coz we start at zero!
	
	return array_merge($class,$new_class);
}

/**
* INCLUDE MAIN HTML ELEMENTS
* -----------------------------------
* lists
* table
* form
* aliases
*/
if(file_exists(dirname(__FILE__).'/html.lists.php')) require('html.lists.php');
if(file_exists(dirname(__FILE__).'/html.table.php')) require('html.table.php');
if(file_exists(dirname(__FILE__).'/html.form.php')) require('html.form.php');
if(file_exists(dirname(__FILE__).'/html.alias.php')) require('html.alias.php');