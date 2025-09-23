<?php

/**
* BASIC FUNCTIONS
* -----------------------------------
* text_basic
* not_empty
* typography
* abbreviate
* truncate_string
* seems_utf8
* word_count
* remove_spaces
* shorten_multiple_spaces
* get_mime_type
*/

function text_basic($var,$type='') {
	$var = trim(stripslashes($var));
	$type = strtolower($type);
		
	if($type=='title') {
		$var = ucfirst(strtolower(htmlentities_mb($var)));
	}
	elseif($type=='capitals') {
		$var = ucwords(strtolower(htmlentities_mb($var)));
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

function escape($text) {
	return text_basic($text);
}
function _e($text) {
	echo text_basic($text);
}

function htmlentities_mb($var) {
	return htmlentities($var, ENT_QUOTES, 'UTF-8');
}
	
// http://uk.php.net/manual/en/function.empty.php#77617
function not_empty($var,$whitespace=true) {
    if($whitespace) $var = trim($var);
    return (isset($var) && strlen($var)); // var is set and not an empty string ''
}

function typography($var,$markdown=true,$typogrify=true) {
	if($markdown==true && function_exists('markdown')) $var = markdown($var);
	if($typogrify==true && function_exists('typogrify')) $var = typogrify($var);
	return trim($var);
}

function abbreviate($text,$abbreviations) {
	if(not_empty($text) && not_empty($abbreviations) && function_exists('str_highlight')) {
		if(!is_array($abbreviations)) $abbreviations = array($abbreviations);
		
		// remove abbreviations & acronyms from the input text
		$text = preg_replace('#<abbr title="(.*?)">(.*?)</abbr>#', '\2', $text);
		$text = preg_replace('#<acronym title="(.*?)">(.*?)</acronym>#', '\2', $text);
		
		foreach($abbreviations as $abbr => $definition) {
			$text = str_highlight($text, $abbr, STR_HIGHLIGHT_WHOLEWD, '<abbr title="'.text_basic($definition).'">'.text_basic($abbr).'</abbr>');
		}
	}
	return $text;
}

function truncate_string($str,$len,$el='...') {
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

/*
function seems_utf8($string) { # by bmorel at ssi dot fr
	for($i=0; $i<strlen($string); $i++) {
		if(ord($string[$i]) < 0x80) continue; # 0bbbbbbb
		elseif((ord($string[$i]) & 0xE0) == 0xC0) $n=1; # 110bbbbb
		elseif((ord($string[$i]) & 0xF0) == 0xE0) $n=2; # 1110bbbb
		elseif((ord($string[$i]) & 0xF8) == 0xF0) $n=3; # 11110bbb
		elseif((ord($string[$i]) & 0xFC) == 0xF8) $n=4; # 111110bb
		elseif((ord($string[$i]) & 0xFE) == 0xFC) $n=5; # 1111110b
		else return false; # Does not match any model
		
		for($j=0; $j<$n; $j++) { # n bytes matching 10bbbbbb follow ?
			if((++$i == strlen($string)) || ((ord($string[$i]) & 0xC0) != 0x80)) return false;
		}
	}
	return true;
}
*/

function word_count($var) { 
	return substr_count($var,' ') + 1; 
}

function remove_spaces($var='') {
	return str_replace(' ','',$var);
}

function shorten_multiple_spaces($var='') {
	return ereg_replace('[[:space:]]', ' ', trim($str));
}

function get_mime_type($filename) {
	preg_match("|\.([a-z0-9]{2,4})$|i", $filename, $fileSuffix);

	switch(strtolower($fileSuffix[1])) {
		case "js" :
			return "application/x-javascript";

		case "json" :
			return "application/json";

		case "jpg" :
		case "jpeg" :
		case "jpe" :
			return "image/jpg";

		case "png" :
		case "gif" :
		case "bmp" :
		case "tiff" :
			return "image/".strtolower($fileSuffix[1]);

		case "css" :
			return "text/css";

		case "xml" :
			return "application/xml";

		case "doc" :
		case "docx" :
			return "application/msword";

		case "xls" :
		case "xlt" :
		case "xlm" :
		case "xld" :
		case "xla" :
		case "xlc" :
		case "xlw" :
		case "xll" :
			return "application/vnd.ms-excel";

		case "ppt" :
		case "pps" :
			return "application/vnd.ms-powerpoint";

		case "rtf" :
			return "application/rtf";

		case "pdf" :
			return "application/pdf";

		case "html" :
		case "htm" :
		case "php" :
			return "text/html";

		case "txt" :
			return "text/plain";

		case "mpeg" :
		case "mpg" :
		case "mpe" :
			return "video/mpeg";

		case "mp3" :
			return "audio/mpeg3";

		case "wav" :
			return "audio/wav";

		case "aiff" :
		case "aif" :
			return "audio/aiff";

		case "avi" :
			return "video/msvideo";

		case "wmv" :
			return "video/x-ms-wmv";

		case "mov" :
			return "video/quicktime";

		case "zip" :
			return "application/zip";

		case "tar" :
			return "application/x-tar";

		case "swf" :
			return "application/x-shockwave-flash";

		default :
		if(function_exists("mime_content_type")) {
			$fileSuffix = mime_content_type($filename);
		}

		return "unknown/" . trim($fileSuffix[0], ".");
	}
}

function camel_case($str, $capitalizeFirst = false, $allowed = 'A-Za-z0-9') {
	return preg_replace(
		array(
			'/([A-Z][a-z])/e', // all occurances of caps followed by lowers
			'/([a-zA-Z])([a-zA-Z]*)/e', // all occurances of words w/ first char captured separately
			'/[^'.$allowed.']+/e', // all non allowed chars (non alpha numerics, by default)
			'/^([a-zA-Z])/e' // first alpha char
		),
		array(
			'" ".$1', // add spaces
			'strtoupper("$1").strtolower("$2")', // capitalize first, lower the rest
			'', // delete undesired chars
			'strto'.($capitalizeFirst ? 'upper' : 'lower').'("$1")' // force first char to upper or lower
		),
		$str
	);
}


/**
* INCLUDE OTHER TEXT BASED FUNCTIONS
* -----------------------------------
* numbers
* url manipulation
*/
if(file_exists(dirname(__FILE__).'/text.number.php')) require('text.number.php');
if(file_exists(dirname(__FILE__).'/text.url.php')) require('text.url.php');
if(file_exists(dirname(__FILE__).'/text.datetime.php')) require('text.datetime.php');
if(file_exists(dirname(__FILE__).'/markdown.php')) require('markdown.php');
if(file_exists(dirname(__FILE__).'/smartypants.php')) require('smartypants.php');
if(file_exists(dirname(__FILE__).'/typogrify.php')) require('typogrify.php');