<?php $output_type = 'xml';
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/newsletter.php');

header('Content-type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<content>'."\n";
	echo '<feedback>'."\n";
	echo '<type>'.$type.'</type>'."\n";
	echo '<response><![CDATA['.$message_output.']]></response>'."\n";
	echo '</feedback>'."\n";
echo '</content>';
?>