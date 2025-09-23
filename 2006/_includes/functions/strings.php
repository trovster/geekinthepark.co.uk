<?php
/* FORMAT TEXT -- basic formatting of text
-------------------------------------------------------------------------------------------------- */
function formatText($var,$type='') {
	$var = trim(stripslashes($var));
	$type = strtolower($type);
		
	if($type=='output') {
		$var = wordwrap(trim(SmartyPants(markdown($var))),125)."\n";
		$var = abbreviate($var);
	}
	elseif($type=='title') {
		$var = ucfirst(strtolower(htmlentities($var)));
	}
	elseif($type=='capitals') {
		$var = ucwords(strtolower(htmlentities($var)));
	}
	elseif($type=='url') {
		//$var = preg_replace();
		$var = strtolower(str_replace(' ','-',$var));
	}
	elseif($type=='db') {
		$var = mysql_real_escape_string(strip_tags($var));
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

function url_encode($var) {
	$characters = preg_split('//', $var, -1, PREG_SPLIT_NO_EMPTY);
	$characters_array = str_replace(array('  ',' '),array(' ','-'),strtolower(implode(preg_grep('/[ +_A-Za-z0-9\-]/', $characters))));
	return $characters_array;
}

function name($f,$s) {
	$array = array();
	$array['forename'] 	= $f;
	$array['surname'] 	= $s;
	$array['full-name']	= $f.' '.$s;
	$array['profile'] 	= '/company/team/'.formatText($array['full-name'],'url').'/';
	return $array;
}

function abbreviate($var) {
	$var = preg_replace('#<abbr title="(.*?)">(.*?)</abbr>#', '\2', $var);
	$var = preg_replace('#<acronym title="(.*?)">(.*?)</acronym>#', '\2', $var);
	/*
	foreach($abbreviations as $abbr => $def) {
		$var = str_highlight($var, $abbr, STR_HIGHLIGHT_WHOLEWD, '<abbr title="'.formatText($def,'title').'">'.strtoupper($abbr).'</abbr>');
	}
	*/
	$var = str_highlight($var, 'Creation', STR_HIGHLIGHT_WHOLEWD, '<strong class="org">Creation</strong>');
	return $var;
}


/* FORMAT DATE -- general formating of dates - http://php.net/date
-------------------------------------------------------------------------------------------------- */
function formatDate($var,$type='') {
	if(!is_int($var)) $var = strtotime($var.' GMT');
	$type = strtolower($type);
	
	if($type=='short-date') {
		$var = date('F, j Y',$var); /// July, 25, 2006
	}
	elseif($type=='long-date') {
		$var = date('l, F jS, Y',$var); // Monday, February 6th, 2006
	}
	elseif($type=='comments') {
		$var = date('l, F jS, Y \a\t H:i',$var); // Monday, February 6th, 2006 at 19:47
	}
	elseif($type=='long-url') {
		$var = date('Y/m/d/',$var); // yyyy/mm/dd/
	}
	elseif($type=='short-url') {
		$var = date('Y/m/',$var); // admin area - yyyy/mm/
	}
	elseif($type=='admin-output') {
		$var = date('F Y',$var); // admin area - February 2006
	}
	elseif($type=='admin-sql-check') {
		$var = date('Y-m',$var).'%'; // admin area - yyyy-mm%
	}
	elseif($type=='admin-sql-check-year') {
		$var = date('Y',$var).'%'; // admin area - yyyy%
	}
	elseif($type=='rfc') {
		$var = date('r',$var); // rfc - Thu, 21 Dec 2000 16:01:07 +0200
	}
	elseif($type=='iso8601') {
		$var = date('Y-m-d',$var); // yyyy-mm-dd
	}
	elseif($type=='iso') { // atom feed date format. 'c' in PHP5
		$var_int = $var;
		$var = date('Y-m-d\TH:i:s', $var_int);
		$pre_timezone = date('O', $var_int);
		$time_zone = substr($pre_timezone, 0, 3).":".substr($pre_timezone, 3, 2);
		$var .= $time_zone;
	}
	elseif($type=='sql') {
		$var = date('Y-m-d H:i:s',$var); // format for database entry
	}
	return $var;
}


/* TRUNCATE STRING -- shorten a string at a certain length
-------------------------------------------------------------------------------------------------- */
function truncateString($str, $len, $el='...') {
	if (strlen($str) > $len) {
		$xl = strlen($el);
		if ($len < $xl) {
			return substr($str, 0, $len);
		}
		$str = substr($str, 0, $len-$xl);
		$spc = strrpos($str, ' ');
		
		if ($spc > 0) {
			$str = substr($str, 0, $spc);
		}
		return $str.$el;
	}
	return $str;
}


/* WORD COUNT -- ... ;)
-------------------------------------------------------------------------------------------------- */
function wordCount($var) { 
	return substr_count($var,' ') + 1; 
}
?>