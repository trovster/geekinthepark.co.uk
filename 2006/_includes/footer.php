<?php
if(in_array('admin',$currentSection) && authorise()) require_once($_SERVER['DOCUMENT_ROOT'].'/_admin/_includes/admin_menu.php');

if(isset($navigationArray)) {
	for($i=0; $i<count($navigationArray); $i++) {
		if(!isset($navigationArray[$i])) continue;
		if(in_array(formatText($navigationArray[$i]['text'],'url'),$currentSection)) {
			if(!is_array($navigationArray[$i]['class'])) $navigationArray[$i]['class'] = array($navigationArray[$i]['class']);
			$navigationArray[$i]['class'][] = 'active';
		}
	}
}

if((isset($navigationArray) && is_array($navigationArray)) || (isset($subNavArray) && is_array($subNavArray))) {
	echo '<div id="navigation">'."\n";
	if(isset($navigationArray) && is_array($navigationArray)) {
		echo '<div id="navigation-main">'."\n";
			echo '<h2>Navigation</h2>'."\n";
			echo createList($navigationArray);
			echo '<!-- end of div id #navigation-main -->'."\n";
		echo '</div>'."\n";
	}
	if(isset($subNavArray) && is_array($subNavArray)) {
		echo '<div id="navigation-secondary">'."\n";
			echo '<h2>Section Navigation</h2>'."\n";
			echo createList($subNavArray);
			echo '<!-- end of div id #navigation-section -->'."\n";
		echo '</div>'."\n";
	}
	echo '<!-- end of div id #navigation -->'."\n";
	echo '</div>'."\n";
	if(isset($logoout)) echo $logoout;
}
?>

<div id="footer">
	<h2>Footer</h2>
<!-- end of div id #footer -->
</div>

<!-- end of div id #container -->
</div>
</body>
</html>

<?php
/* // Rendering time 
$time_end = microtime_float();
$time = $time_end - $time_start;
echo "Parsed in $time seconds\n";
*/
?>