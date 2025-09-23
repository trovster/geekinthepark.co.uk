<?php

switch(strtolower($environment)) {
	case 'local':
		/**
		* Error Reporting
		* Turn ON error reporting
		*/
		error_reporting(E_ALL);
		ini_set('display_startup_errors', 1);
		ini_set('display_errors', 1);

		define('MINIFY', false);
		define('APP_PATH', dirname(__FILE__) . '/../_app/');
		break;
		
	case 'development':
		/**
		* Error Reporting
		* Turn OFF error reporting
		*/
		error_reporting(0);
		ini_set('display_startup_errors', 0);
		ini_set('display_errors', 0);

		define('MINIFY', false);
		define('APP_PATH', dirname(__FILE__) . '/../_app/');
		break;
	
	case 'live':
	default:
		/**
		* Error Reporting
		* Turn OFF error reporting
		*/
		error_reporting(0);
		ini_set('display_startup_errors', 0);
		ini_set('display_errors', 0);
		
		define('MINIFY', false);
		define('APP_PATH', dirname(__FILE__) . '/../_app/');
		break;
}