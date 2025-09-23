<?php

/* DATABASE - online
--------------------------------------------------------------------------------------------------*/
$database_hostname = 'localhost';
$database_username = 'gitp_gitp';
$database_password = 'threadless';
$database_database = 'gitp_gitp';



function database_connect($database_hostname,$database_username,$database_password,$database_database) {
	
	$connect = mysql_connect($database_hostname, $database_username, $database_password)
	or die('I cannot connect to the database because: ' . mysql_error());
	
	mysql_select_db($database_database);
}

// connect to the database and make sure we're in UTF8!
database_connect($database_hostname,$database_username,$database_password,$database_database);
mysql_query("SET NAMES 'utf8'");
?>