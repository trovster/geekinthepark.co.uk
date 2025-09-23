<?php
/* FORMAT LIST INFORMATION -- adding the information to <li> or <dt>
-------------------------------------------------------------------------------------------------- */
function formatListItem($array,$type,$i,$special='') {
	$itemArray = $array[$i];
	
	if(!empty($itemArray['class'])) {
		if(!is_array($itemArray['class'])) $itemArray['class'] = array($itemArray['class']);
	}
	else $itemArray['class'] = array();
	
	if($i==0) {
		$itemArray['class'][] = 'fli';
	}
	if($i==(count($array)-1)) {
		$itemArray['class'][] = 'lli';
	}
	
	$anchor_class = array();
	if($special=='hfeed') {
		// add class 'hentry' to the li
		// add class 'entry-title' to the anchor 
		// add rel permalink to the anchor
		$anchor_class[] = 'entry-title';
		$itemArray['class'][] = 'hentry';
		
		if(!isset($itemArray['rel'])) $itemArray['rel'] = array();
		if(isset($itemArray['rel']) && !is_array($itemArray['rel'])) $itemArray['rel'] = array($itemArray['rel']);
		if(!in_array('permalink',$itemArray['rel'])) $itemArray['rel'][] = 'permalink';
	}

	if(!empty($itemArray['class']) && is_array($itemArray['class']) && ($special=='vcard' || in_array('vcard',$itemArray['class']))) {
		global $g_microformat_array;
		foreach($itemArray['class'] as $el_key => $el_class) {
			if(in_array($el_class,$g_microformat_array)) {
				$orginal_class = $el_class;
				unset($itemArray['class'][$el_key]);
				if($type=='dt') {
					$itemArray['class'][$el_key] = $special.'_'.$el_class;
				}
				else {
					$anchor_class[] = $orginal_class;
				}
			}
		} 
	}
	
	$text = $itemArray['text'];
	if(!preg_match('/<[^<^>]+>/',$text)) $text = formatText($text); // if the text DOESN'T contain HTML, format it.
	
	$sub = '';
	if(isset($itemArray['sub']) && is_array($itemArray['sub'])) $sub = "\n".createList($itemArray['sub'],'','sub');
	
	if(isset($itemArray['link']) && !empty($itemArray['link'])) {
		$list = '<'.$type.addAttributes('',@$itemArray['id'],@$itemArray['class']).'><a href="'.$itemArray['link'].'"'.addAttributes(@$itemArray['title'],'',$anchor_class,@$itemArray['xfn'],@$itemArray['rel'],@$itemArray['accesskey']).'>'.$text.'</a>'.$sub.'</'.$type.'>';
	}
	else {
		$list = '<'.$type.addAttributes(@$itemArray['title'],@$itemArray['id'],@$itemArray['class']).'>'.$text.$sub.'</'.$type.'>';
	}
	
	return '  '.$list."\n";
}


/* FORMAT LIST INFORMATION -- adding the information to <li> or <dt>
-------------------------------------------------------------------------------------------------- */
function formatDefItem($array,$i) {
	$itemArray = $array[$i];
	
	if(!is_array($itemArray['definition'])) $itemArray['definition'] = array($itemArray['definition']);
	
	if($i==0) {
		$itemArray['class'][] = 'fli';
	}
	if($i==(count($array)-1)) {
		$itemArray['class'][] = 'lli';
	}
	
	$definition = '';
	for($d=0; $d<count($itemArray['definition']); $d++) {
		$text = $itemArray['definition'][$d];
		if(empty($text)) continue;
		if(!preg_match('/<[^<^>]+>/',$text)) $text = formatText($text); // if the text DOESN'T contain HTML, format it.
		$definition .= "  ".'<dd'.addAttributes('','',@$itemArray['class']).'>'.$text.'</dd>'."\n";
	}
	
	return $definition;
}


/* CREATE LIST -- does exactly what it says on the tin!
-------------------------------------------------------------------------------------------------- */
function createList($array,$id='',$class='',$type='ul') {
	if(!is_array($array)) return false;
	
	$type = strtolower($type);
	if($type!='ul' && $type!='ol') $type = 'ul'; // defaults to <ul>
	
	$special = '';
	if(!is_array($class)) $class = array($class);
	if(in_array('hfeed',$class)) {
		$special = 'hfeed';
		$special_key = array_search($special, $class);
		unset($class[$special_key]);
	}
	
	$list = '';
	$array = array_values($array);
	for($i=0; $i<count($array); $i++) {
		$list .= formatListItem($array,'li',$i,$special);
	}	
	
	return '<'.$type.addAttributes('',$id,$class).'>'."\n".$list.'</'.$type.'>'."\n";
}

/* CREATE DEFINITION LIST -- does exactly what it says on the tin!
-------------------------------------------------------------------------------------------------- */
function createDefinitionList($array,$id='',$class='') {
	if(!is_array($array)) return false;
	
	$special = '';
	if(!is_array($class)) $class = array($class);
	if(in_array('vcard',$class)) $special = 'vcard';
	
	$list = '';
	for($i=0; $i<count($array); $i++) {
		$list .= formatListItem($array,'dt',$i,$special);
		$list .= formatDefItem($array,$i);
	}
	
	return '<dl'.addAttributes('',$id,$class).'>'."\n".$list.'</dl>'."\n";
}



?>