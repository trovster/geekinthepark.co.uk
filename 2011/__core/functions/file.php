<?php

/*
* DIRECTORY & FILES
* -----------------------------------
* pathinfo_filename
* remove_dir
* file_name
* file_link
* file_setup
* file_details
* file_find
* file_upload
* mkdirr
*/

if(version_compare(phpversion(), "5.2.0", "<")) {
	function pathinfo_filename($path) {
		$temp = pathinfo($path);
		if($temp['extension']) {
			$temp['filename'] = substr($temp['basename'],0 ,strlen($temp['basename'])-strlen($temp['extension'])-1);
		}
		if(is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
			$temp['size'] = filesize($_SERVER['DOCUMENT_ROOT'].$path);
		}
		return $temp;
	}
}
else {
	function pathinfo_filename($path) {
		$temp = pathinfo($path);
		if(is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
			$temp['size'] = filesize($_SERVER['DOCUMENT_ROOT'].$path);
		}
		return $temp;
	}
}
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
function file_name($name,$id=false,$encode=false) {
	if($encode==true) {
		$extension_position = strrpos($name, '.');
		if(!empty($extension_position))	$name = url_encode(substr($name,0,$extension_position)).substr($name,$extension_position);
		else $name = url_encode($name);
	}
	if($id!==false) $name = '['.$id.']_'.$name;
	return $name;
}
function file_link($name,$path) {
	if(is_array($path)) $path = url_create($path);
	$path = preg_replace('#^/_files/#','/files/',$path);
	return $path . urlencode($name);
}
function file_setup($path,$file,$id=0,$href=null) {
	$image_info_array = array('gif','jpg','jpeg','png');
	$file_array = pathinfo_filename($path . $file);
	
	if(!empty($id)) {
		$file_array['identifier'] = $id;
	}
	else {
		preg_match('/^([0-9]+)/',$file_array['basename'], $id_matches);
		if(count($id_matches)==2) {
			$file_array['identifier'] = $id_matches[1];
		}
		else {
			$file_array['identifier'] = 0;
		}
	}
	
	$file_array['name'] = $file_array['text'] = $file_array['basename'];
	$file_array['path'] = $path;
	$file_array['link'] = file_link($file_array['basename'],$file_array['path']);
	$file_array['full'] = $_SERVER['DOCUMENT_ROOT'].$file_array['path'].$file_array['basename'];
	$file_array['href'] = $file_array['link'];
	$file_array['safe']	= str_replace($file_array['identifier'] . '_', '', $file_array['filename']);
	
	if(!is_null($href)) {
		$href	= (array) $href;
		$href[]	= $file_array['safe'];
		$file_array['href'] = url_create($href);
	}
		
	$file_array['link-attr']['title'] = ucwords(str_replace(array('-', '_'), array(' ', ' '), $file_array['safe']));
	$file_array['alt']	= $file_array['link-attr']['title'];
	$file_array['nice']	= $file_array['link-attr']['title'];

	// if the file is an image
	if(!empty($file_array['extension']) && in_array(strtolower($file_array['extension']),$image_info_array)) {
		$file_array['title'] = $file_array['link-attr']['title'];
		$file_array['image'] = image_details($file_array);
		unset($file_array['title']);
	}
	return $file_array;
}
function image_details($file_array) {
	if(is_array($file_array) && !empty($file_array['full']) && !empty($file_array['extension'])) {
		list($width,$height) = getimagesize($file_array['full']);
		$image_array = array(
			'height' 	=> $height,
			'width'		=> $width,
			'src'		=> $file_array['link'],
			'alt'		=> $file_array['alt'],
			//'type'		=> $image_info['mime'],
			//'class'		=> array('type_'.strtolower($file_array['extension']))
		);
		if(array_key_exists('title', $file_array) && !empty($file_array['title'])) {
			$image_array['title'] = $file_array['title'];
		}
		return array_filter($image_array);
	}
	else return array();
}
function file_find($id,$path='/_files/') {
	// find a file based on it's ID number, within a directory
	if(is_array($path)) $path = url_create($path,false,false);
	if($handle = @opendir($_SERVER['DOCUMENT_ROOT'].$path)) {
		while(false !== ($file = readdir($handle))) {
			if($file != '.' && $file != '..' && preg_match('/^\['.$id.'\]/',$file)) {
				$file_array = file_setup($path,$file,$id);
				return (object) $file_array;
			}
		}
	}	
}
function file_upload($original,$name,$path='/_files/') {
	if(is_array($path)) $path = url_create($path);
	$original_array = pathinfo_filename($original['name']);
	$file_array = array(
		'path' => $path,
		'name' => $name,
		'mime' => $original['type'],
		'size' => $original['size'],
		'extension' => strtolower($original_array['extension'])
	);
	$file_array['basename'] = $file_array['name'].'.'.$file_array['extension'];
	$file_array['link'] = file_link($file_array['basename'],$file_array['path']);
	$file_array['full'] = $_SERVER['DOCUMENT_ROOT'].$file_array['path'].$file_array['basename'];
	mkdirr($_SERVER['DOCUMENT_ROOT'].$file_array['path'],0777);
	move_uploaded_file($original['tmp_name'],$file_array['full']);
	if(is_file($file_array['full'])) chmod($file_array['full'],0777);
	return (object) $file_array;
}

/**
 * Create a directory structure recursively
 *
 * @author      Aidan Lister <aidan@php.net>
 * @version     1.0.1
 * @link        http://aidanlister.com/repos/v/function.mkdirr.php
 * @param       string   $pathname    The directory structure to create
 * @return      bool     Returns TRUE on success, FALSE on failure
 */

function mkdirr($pathname, $mode = null) {
	// Check if directory already exists
	if(is_dir($pathname) || empty($pathname)) return true;
	
	// Ensure a file does not already exist with the same name
	$pathname = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $pathname);
	if(is_file($pathname)) {
		trigger_error('mkdirr() File exists', E_USER_WARNING);
		return false;
	}
	
	// Crawl up the directory tree
	$next_pathname = substr($pathname, 0, strrpos($pathname, DIRECTORY_SEPARATOR));
	if(mkdirr($next_pathname, $mode)) {
		if(!file_exists($pathname)) return mkdir($pathname, $mode);
		else return chmod($pathname, $mode);
	}
	
	return false;
}

/**
* get_mime_content_type()
* @param string
* @return string
*/
if(!function_exists('mime_content_type')) {
	function mime_content_type($filename) {
		return get_mime_content_type($filename);
	}
}
function get_mime_content_type($filename) {
	$mime_types = array(
		'txt' => 'text/plain',
		'htm' => 'text/html',
		'html' => 'text/html',
		'php' => 'text/html',
		'css' => 'text/css',
		'js' => 'application/javascript',
		'json' => 'application/json',
		'xml' => 'application/xml',
		'swf' => 'application/x-shockwave-flash',
		'flv' => 'video/x-flv',
		
		// images
		'png' => 'image/png',
		'jpe' => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'jpg' => 'image/jpeg',
		'gif' => 'image/gif',
		'bmp' => 'image/bmp',
		'ico' => 'image/vnd.microsoft.icon',
		'tiff' => 'image/tiff',
		'tif' => 'image/tiff',
		'svg' => 'image/svg+xml',
		'svgz' => 'image/svg+xml',
		
		// archives
		'zip' => 'application/zip',
		'rar' => 'application/x-rar-compressed',
		'exe' => 'application/x-msdownload',
		'msi' => 'application/x-msdownload',
		'cab' => 'application/vnd.ms-cab-compressed',
		
		// audio/video
		'mp3' => 'audio/mpeg',
		'qt' => 'video/quicktime',
		'mov' => 'video/quicktime',
		
		// adobe
		'pdf' => 'application/pdf',
		'psd' => 'image/vnd.adobe.photoshop',
		'ai' => 'application/postscript',
		'eps' => 'application/postscript',
		'ps' => 'application/postscript',
		
		// ms office
		'doc' => 'application/msword',
		'rtf' => 'application/rtf',
		'xls' => 'application/vnd.ms-excel',
		'ppt' => 'application/vnd.ms-powerpoint',
		
		// open office
		'odt' => 'application/vnd.oasis.opendocument.text',
		'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
	);
		
	$ext = strtolower(array_pop(explode('.', $filename)));
	if(array_key_exists($ext, $mime_types)) {
		return $mime_types[$ext];
	}
	elseif(function_exists('finfo_open')) {
		$finfo = finfo_open(FILEINFO_MIME);
		$mimetype = finfo_file($finfo, $filename);
		finfo_close($finfo);
		return $mimetype;
	}
	else {
		return 'application/octet-stream';
	}
}
?>