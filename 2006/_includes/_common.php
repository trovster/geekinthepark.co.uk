<?php
/* GENERAL ARRAYS
============================================================================================================= */
$g_cssmediaArray = array('all','screen','projection','print','handheld','aural','braille','embossed','tty','tv');
$g_forminputArray = array('text','password','checkbox','radio','submit','reset','file','hidden','image','button');

/* NAVIGATION ARRAYS
============================================================================================================= */
$g_skiplinksArray = array(
	array('text' => 'Skip to content', 'title' => 'Skip to the main content area of the current page', 'link' => '#content-main', 'accesskey' => '2'),
	array('text' => 'Skip to comments', 'title' => 'Skip to the comments about Geek in the Park', 'link' => '#comments'),
	array('text' => 'Skip to footer', 'title' => 'Skip to the footer of the current page', 'link' => '#footer')
);
$g_filesArray = array(
	'sitemap-xml' => array('title' => 'Google sitemap', 'rel' => 'alternate', 'type' => 'application/xml', 'path' => '/', 'file' => 'sitemap.xml'),
	'comments-all-atom' => array('title' => 'Geek in the Park Comments', 'rel' => 'alternate', 'type' => 'application/atom+xml', 'path' => '/xml/', 'file' => 'comments-all-atom.xml'),
	'comments-all-rss' => array('title' => 'Geek in the Park Comments', 'rel' => 'alternate', 'type' => 'application/rss+xml', 'path' => '/xml/', 'file' => 'comments-all-rss.xml')
);

/* VALIDATION ARRAYS
============================================================================================================= */
$g_validationArray = array(
	'email' => '/(?:^|\s)[-a-z0-9_.]+@([-a-z0-9]+\.)+[a-z]{2,6}(?:\s|$)/i',
	'website' => '#^http\\:\\/\\/[a-z0-9\-]+\.([a-z0-9\-]+\.)?[a-z]+#i',
	'postcode' => '/^[A-Z]{1,2}[0-9]{1,2}[[:space:]]?[0-9][A-Z]{2}$/i',
	'telephone' => '/^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,3})|(\(?\d{2,3}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$/'
);

$g_abbreviations = array(
	'css' => 'Cascading Style Sheets',
	'html' => 'HyperText Terminal Language',
	'xml' => 'Extensible Markup Language',
	'uk' => 'United Kingdom'
);
$g_microformat_array = array('address','adr','summary','dstart','dtend','url','fn','org','location','tel','email','logo','image','role','title','description','note');
$g_icons_array = array('dingy','sign','bottle','lily-pad','beach-ball','fish','black-duck','white-duck','yellow-duck','bread','bob');


/* APIS
============================================================================================================= */
// http://geekinthepark/
//$api_google_maps = 'ABQIAAAATS4JKIWDlUx4m8A-fNNXABTrRR07qchlXvc0xu0ZYO_55_gizxSf5yPAcp29SgdABmwvHG9e-ndSsg';
// http://2006.geekinthepark.co.uk
$api_google_maps = 'ABQIAAAATS4JKIWDlUx4m8A-fNNXABRuXwOjtRs9XqqrEXCwcvEJfFSTNRS5cWIxp6v2pFRcCMOmT64-a0iiDg';


$comment_form_array = array(
		'text' => array(
			'fieldset' => 'Contact Form',
			'elements' => array(
				'name-required' => array('label' => 'Name', 'type' => 'text', 'name' => 'name-required', 'id' => 'name-required'),
				'email-required' => array('label' => 'Email Address', 'type' => 'text', 'name' => 'email-required', 'id' => 'email-required'),
				'website' => array('label' => 'Website', 'type' => 'text', 'name' => 'website', 'id' => 'website'),
				'comment-required' => array('label' => 'Comment', 'type' => 'textarea', 'name' => 'comment-required', 'id' => 'comment-required', 'class' => 'expand'),
			)
		),
		'submit' => array(
			'fieldset' => 'Complete the form',
			'elements' => array(
				array('type' => 'hidden', 'name' => 'type', 'value' => 'comment'),
				array('type' => 'submit', 'name' => 'submit', 'value' => 'Submit')
			)
		)
	);


/* INCLUDES
============================================================================================================= */
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/mimetype.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/markdown.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/smartypants.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/highlighting.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/images.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/number_to_words.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/mkdirr.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/auto_link.php');

require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/database.php'); dbConnect(); mysql_query("SET NAMES 'utf8'");

require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/arrays.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/strings.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/numbers.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/attributes.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/lists.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/images.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/validation.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/stylesheets.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/forms.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/news.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/comments.php');

require_once($_SERVER['DOCUMENT_ROOT'].'/_compile/x_feeds.php');
?>