<?php include('__core/bootstrap.php');

try {
	echo $template->output();
}
catch(Exception $e) {
	echo $template->setError('404')->output();
}