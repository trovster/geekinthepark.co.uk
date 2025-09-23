<?php

/*
* SQL / DATABASE FUNCTIONS
* -----------------------------------
* sql_limit
* sql_where
* 
*/

function sql_limit($limit) {
	$sql_limit = '';
	if(!empty($limit)) {
		if(is_array($limit) && !empty($limit['end']) && is_numeric($limit['end'])) {
			if(empty($limit['start'])) $limit['start'] = 0;
		}
		else {
			$limit = array(
				'start' => 0,
				'end' => $limit
			);
		}
		$sql_limit = 'LIMIT '.$limit['start'].', '.$limit['end'];
	}
	return "\r\n".$sql_limit;
}
function sql_where($column,$value,$like=false,$type='AND') {
	if($like==NULL) $like = false;
	if($type==NULL) $type = 'AND';
	if(!empty($column) && not_empty($value)) {
		$compare = '=';
		if($like!==false) {
			$compare = 'LIKE';
			if($like=='start') $value = '%'.$value;
			elseif($like=='end') $value = $value.'%';
			elseif($like=='>') $compare = '>';
			elseif($like=='<') $compare = '<';
			elseif($like=='>=') $compare = '>=';
			elseif($like=='<=') $compare = '<=';
			else '%'.$value.'%';
		}
		if($value!=='NOW()' && $value!=='DATE(NOW())') $value = "'".mysql_real_escape_string($value)."'";
		return "\r\n".' '.strtoupper($type).' '.$column." ".$compare." ".$value;
	}
	return;
}
function sql_order($array) {
	$sql_order = 'ORDER BY 1 = 1';
	if(!empty($array)) {
		if(!is_array($array)) $order = array($array);
		$array = clean_array($array);
		foreach($array as $column => $order) {
			$sql_order .= ', '."\r\n".' '.$column.' '.$order;
		}
	}
	return "\r\n".$sql_order;
}

function sql_language($prefix='') { 
	global $lang;
	if(!empty($lang) && !empty($lang->id)) {
		if(not_empty($prefix)) $prefix .= '.';
		return sql_where($prefix.'language_id',$lang->id);
	}
}
function sql_identifier($id,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'id',$id);
}
function sql_status($status,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'status',$status);
}
function sql_safe($safe,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'safe',$safe);
}
function sql_created($value,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'date_created',$value,'end');
}
function sql_updated($value,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'date_updated',$value,'end');
}
function sql_published($value,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	return sql_where($prefix.'date_published',$value,'end');
}
function sql_password($value,$prefix='') {
	if(not_empty($prefix)) $prefix .= '.';
	$value = md5(constant('SALT-PRE').$value.constant('SALT-SUF'));
	return sql_where($prefix.'date_password',$value);
}
?>