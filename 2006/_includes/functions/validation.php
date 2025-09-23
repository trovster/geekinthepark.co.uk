<?php
function validate($var,$type) {
	$var = trim(str_replace(' ','',$var));
	$type = strtolower($type);
	global $g_validationArray;
	
	if(strstr($type,'email')!==FALSE ) {
		if(!preg_match($g_validationArray['email'],$var)) {
			return NULL;
		}
	}
	elseif(strstr($type,'url')!==FALSE || strstr($type,'website')!==FALSE) {
		if(substr($var,0,7)!='http://') $var = 'http://'.$var;
		if(!preg_match($g_validationArray['website'], $var)) {
			return NULL;
		}
	}
	elseif(strstr($type,'postcode')!==FALSE) {
		if(!preg_match($g_validationArray['postcode'], $var)) {
			return NULL;
		}
	}
	elseif(strstr($type,'telephone')!==FALSE) {
		$var = preg_replace('/ /','',$var);
		if(!preg_match($g_validationArray['telephone'], $var)) {
			return NULL;
		}
	}
	
	if(strstr($type,'postcode')!==FALSE) $var = strtoupper($var);
	
	return $var;
}

function validateError($var,$type) {
	$var = strip_tags(trim($var));
	$type = strtolower($type);
	
	if(strstr($type,'postcode')!==FALSE) {
		return 'Invalid postcode';
	}
	elseif(strstr($type,'email')!==FALSE) {
		return 'Invalid email address';
	}
	elseif(strstr($type,'telephone')!==FALSE) {
		return 'Invalid telephone number';
	}
	elseif(strstr($type,'url')!==FALSE || strstr($type,'website')!==FALSE) {
		return 'Invalid URL';
	}
	return FALSE;
}

function checkRequired($array) {
	if(!is_array($array)) return FALSE;
	$array = stripTags($array);
	foreach($array as $key => $value) {
		if(strstr($key,'required') && empty($value)) {
			$requiredArray[$key] = 'Missing input';
		}
		if(!empty($value) && $value!='http://' && !validate($value,$key)) {
			$requiredArray[$key] = validateError($value,$key);
		}
	}
	if(!empty($requiredArray)) return $requiredArray;
	else return FALSE;
}

function stripTags($array,$type='') {
	if(!is_array($array)) return FALSE;
	$trimmedArray = array();
	foreach($array as $key => $value) {
		//if(is_array($value)) continue;
		//$value_output = $value;
		if(!is_array($value)) $value_array = array($value);
		else $value_array = $value;
		foreach($value_array as $value_output) {
			$value_output = trim($value_output);
			if($type=='db') $value_output = mysql_real_escape_string($value_output);
			if(is_array($value)) $key_output = $key.'-'.$value_output;
			else $key_output = $key;
			$trimmedArray[$key_output] = strip_tags(trim($value_output));
		}
	}
	return $trimmedArray;
}

function authorise() {
	if(isset($_SESSION['login']) && $_SESSION['login']['session']==session_id() && is_numeric($_SESSION['login']['id'])) {
		return TRUE;
	}
	else {
		if(isset($_POST['username-required']) && isset($_POST['password-required'])) {
			$username = formatText($_POST['username-required'],'db');
			$password = md5($_POST['password-required']);
			$admin_sql = "SELECT ID, Username
						  FROM author_details
						  WHERE Password = '".$password."'
						  AND (Username = '".$username ."' OR Email = '".$username."')
						  AND Active = '1'";

			$admin_query = mysql_query($admin_sql);
			if(mysql_num_rows($admin_query)===1) {
				$admin_array = mysql_fetch_array($admin_query);
				$_SESSION['login']['session'] = session_id();
				$_SESSION['login']['id'] = $admin_array['ID'];
				return TRUE;
			}
		}
	}
	return FALSE;
}
?>