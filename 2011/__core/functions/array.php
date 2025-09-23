<?php

/**
* ARRAY FUNCTIONS
* -----------------------------------
* array_search_recursive
* multi_array_search
* in_arrayi
* clean_array
* array_fix_holes
* array_object_merge
* array_compare_same
* serialize_database
*/

function array_search_recursive($needle, $haystack, $key_lookin="") {
	$path = NULL;
	if (!empty($key_lookin) && array_key_exists($key_lookin, $haystack) && $needle === $haystack[$key_lookin]) {
		$path[] = $key_lookin;
	}
	else {
		foreach($haystack as $key => $val) {
			if(is_scalar($val) && $val === $needle && empty($key_lookin)) {
				$path[] = $key;
				break;
			}       
			elseif(is_array($val) && $path = array_search_recursive($needle, $val, $key_lookin)) {
				array_unshift($path, $key);
				break;
			}
		}
	}
	return $path;
}

function multi_array_search($search_value, $the_array) {
	if(is_array($the_array)) {
		foreach ($the_array as $key => $value) {
			$result = multi_array_search($search_value, $value);
			if (is_array($result)) {
				$return = $result;
				array_unshift($return, $key);
				return $return;
			}
			elseif ($result == true) {
				$return[] = $key;
				return $return;
			}
		}
		return false;
	}
	else {
		if($search_value == $the_array) {
			return true;
		}
		else {
			return false;
		}
	}
}
function in_arrayi($search, &$array) {
	$search = strtolower($search);
	foreach($array as $item) {
		if(strtolower($item) == $search) return true;
		return false;
	}
}

function clean_array($array=array()) {
	if(empty($array)) return;
	foreach($array as $index => $value) {
		if(empty($value)) unset($array[$index]);
	}
	return $array;
}

function array_fix_holes($array=array()) {
	if(empty($array)) return;
	sort($array);
	$array_new = array(); $i = 0;
	foreach($array as $a) {
		$array_new[$i] = $a;
		$i++;
	}
	return $array_new;
}

function array_object_merge(&$object, $array) {
    foreach ($array as $key => $value)
        $object->{$key} = $value;
}

function array_compare_same($a1=array(), $a2=array()) {
	if(serialize($a1)===serialize($a2)) return true;
	else return false;
}

function serialize_database($array) {
	$new_array = array();
	foreach($array as $key => $value) {
		$new_key = ucwords(preg_replace(array('#_required#','#_safe#'),array('',''),$key));
		$new_value = $value;
		
		if(not_empty($value) && strpos($key,'password')!==false) {
			$new_value = md5($value);
			$new_key = ucwords(str_replace('New_','',$new_key));
		}
		if(not_empty($value) && strpos($key,'status')!==false) {
			if(is_numeric($value)) {
				// post data is TRUE = 2 and FALSE = 1
				// database uses TRUE = 1 and FALSE = 0
				$new_value = $value-1;
			}
			elseif($value=='true' || $value=='false') {
				if($value=='true') $value = 1;
				elseif($value=='false') $value = 0;
			}
		}
		if(not_empty($value) && strpos($key,'email')!==false) {
			$validate = new Validate();
			$validate->key = $key;
			$validate->value = $value;
			$validate->email();
			$new_value = $validate->standardised;
		}
		if(not_empty($value) && strpos($key,'telephone')!==false) {
			$validate = new Validate();
			$validate->key = $key;
			$validate->value = $value;
			$validate->telephone();
			$new_value = $validate->standardised;
		}
		if(not_empty($value) && strpos($key,'postcode')!==false) {
			$validate = new Validate();
			$validate->key = $key;
			$validate->value = $value;
			$validate->postcode();
			$new_value = $validate->standardised;
		}
		if(not_empty($value) && strpos($key,'website')!==false) {
			$validate = new Validate();
			$validate->key = $key;
			$validate->value = $value;
			$validate->website();
			$new_value = $validate->standardised;
		}
		
		$new_array[$new_key] = mysql_real_escape_string($new_value);
		if(preg_match('#_safe#',$key)==true) $new_array['Safe'] = url_encode($new_value);
		elseif($new_key=='Title') $new_array['Safe'] = url_encode($new_value);
	}
	return (object) $new_array;
}
?>