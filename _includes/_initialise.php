<?php

// include functions
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/_globals.php');

require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/smartypants.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/markdown.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/cache-lite.file.class.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions.inc.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/api.flickr.inc.php');

// we've got a problem!!!
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// send the page headers
header('Content-Type: text/html; charset=utf-8');
