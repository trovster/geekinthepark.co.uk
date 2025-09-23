<?php
/**
 * Fix server imcompatibilities
 */
set_include_path(
	'__core' . PATH_SEPARATOR .
	'_app' . PATH_SEPARATOR .
	get_include_path()
);

if(!isset($_SERVER['DOCUMENT_ROOT'])){
	if(isset($_SERVER['SCRIPT_FILENAME'])){
		$_SERVER['DOCUMENT_ROOT'] = str_replace( '\\', '/', substr($_SERVER['SCRIPT_FILENAME'], 0, 0-strlen($_SERVER['PHP_SELF'])));
	};
};
if(!isset($_SERVER['DOCUMENT_ROOT'])){
	if(isset($_SERVER['PATH_TRANSLATED'])){
		$_SERVER['DOCUMENT_ROOT'] = str_replace( '\\', '/', substr(str_replace('\\\\', '\\', $_SERVER['PATH_TRANSLATED']), 0, 0-strlen($_SERVER['PHP_SELF'])));
	};
};
$_SERVER['DOCUMENT_ROOT'] = preg_replace('/_?index.php/', '', $_SERVER['DOCUMENT_ROOT']);

/**
* Get the Development Type
*/
if(strpos($_SERVER['HTTP_HOST'], '.local') !== false || strpos($_SERVER['HTTP_HOST'], '.test') !== false) {
	$environment = 'local';
}
elseif(strpos($_SERVER['HTTP_HOST'], 'thedesignfrontier') !== false) {
	$environment = 'development';
}
else {
	$environment = 'live';
}
require_once 'environment.php';

/**
* Include basic functions
* Set of custom developed functions for general tasks
* Grouped in main sets & self include other files
*/
require_once 'functions/array.php';
require_once 'functions/file.php';
require_once 'functions/text.php';
require_once 'functions/html.php';
require_once 'functions/sql.php';
require_once 'functions.php';

// load the config
$config		= require 'config.php';

// Setup the Template and Render
require_once 'template.php';
$template = new Template($_SERVER['REQUEST_URI'], $config);

// add any data files to the template
// data files must return an array
foreach(glob(APP_PATH .  '/data/*.php') as $filename) {
	$key = camel_case(str_replace('.php', '', basename($filename)));
	$template->{$key} = include $filename;
}

// load any specific information
if(file_exists(APP_PATH . '/specific.php')) {
	require_once APP_PATH . '/specific.php';
}
if(file_exists(APP_PATH . '/seo.php')) {
	require_once APP_PATH . '/seo.php';
}
