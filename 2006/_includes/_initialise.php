<?php
// UTC_TIMESTAMP | for MySQL pre 4.1.1 use $UTC_TIMESTAMP instead of NOW() to get 'now' in GMT/UTC
$UTC_TIMESTAMP = "DATE_ADD( '1970-01-01', INTERVAL UNIX_TIMESTAMP() SECOND )";

// lightbox or external - for previewing thumbnail->large image
$g_preview_method = 'lightbox';

// is the site using sIFR
//$sifr = true;

// On ocassion the webhost must pass sessions through the URL. The default raw ampersand aggregator
// causes XHTML validation failure, so here we specify the aggregator as a 'soft' ampersand
ini_set('arg_separator.output', '&amp;'); // Sets the aggregator
ini_set('magic_quotes_runtime', 0); // make sure magic_quotes_gpc is OFF
ini_set('session.use_trans_sid', 0); // session links

if(get_magic_quotes_gpc()) $_POST = array_map('stripslashes', $_POST);
if(get_magic_quotes_gpc()) $_GET = array_map('stripslashes', $_GET);
if(get_magic_quotes_gpc()) $_COOKIE = array_map('stripslashes', $_COOKIE);

if(isset($_SERVER['HTTP_HOST'])) $domain = 'http://'.$_SERVER['HTTP_HOST'];

ob_start('ob_gzhandler'); // compressing the output
session_start();

/* RENDERING TIME
============================================================================================================= */
function microtime_float() {
   list($usec, $sec) = explode(" ", microtime());
   return ((float)$usec + (float)$sec);
}
$time_start = microtime_float();

$g_icons_array = array('dingy','sign','bottle','lily-pad','beach-ball','fish','black-duck','white-duck','yellow-duck','bread','bob');

/* INCLUDES
============================================================================================================= */
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/_common.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/_config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/header.php');

$now_timestamp = formatDate(time('NOW'),'sql');


/* MAIN NAVIGATION
============================================================================================================= */


/* SECTION SETUP
============================================================================================================= */
$currentSection = array();
if(isset($_GET['section'])) 	$currentSection[] = formatText($_GET['section'],'url');
if(isset($_GET['subsection'])) 	$currentSection[] = formatText($_GET['subsection'],'url');
if(count($currentSection)>0) 	$section = formatText($currentSection[0],'title');
?>