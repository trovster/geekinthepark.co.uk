<?php
/* database connections
============================================================================================================= */
function dbConnect() {

	/* DATABASE - online development
	-------------------------------------------------------------------------------------------------- */
	$database_hostname = 'localhost';
	$database_username = 'gitp_gitp';
	$database_password = 'threadless';
	$database_database = 'gitp_gitp';

	$connect_admin = mysql_connect ($database_hostname, $database_username, $database_password)
	or die ('I cannot connect to the database because: ' . mysql_error());
	
	mysql_select_db($database_database);
}
?>