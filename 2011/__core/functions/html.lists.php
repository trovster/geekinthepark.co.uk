<?php

/**
* CREATING HTML LISTS
* -----------------------------------
* list_create
* item_create
*/

function list_create($array,$attr=array(),$type='ul') {
	if(!is_array($array)) return false;
	if($attr==false) $attr = array();

	$type = strtolower($type);
	$item_type = 'li';
	if($type!='ul' && $type!='ol' && $type!='dl') $type = 'ul'; // defaults to <ul>
	if($type=='dl') $item_type = 'dt';
	
	$list = '';
	$array = array_values($array); $total = count($array);
	for($i=0; $i<$total; $i++) {
		if(!is_array($array[$i])) $array[$i] = array('text' => $array[$i]);
		$list .= item_create($array[$i],$item_type,$i,$total); 

		if($type=='dl') {
			if(empty($array[$i]['definition'][0]['text'])) {
				$array[$i]['definition'] = array($array[$i]['definition']);
			}
			foreach($array[$i]['definition'] as $definition)
			$list .= item_create($definition,'dd',$i,$total); 
		}
	}	
	if(!empty($list)) return '<'.$type.attr($attr).'>'."\n".$list.'</'.$type.'>'."\n";
}

function item_create($item,$item_type,$i,$total) {
	$sub = ''; $list = '';
	
	if(empty($item['text'])) return;
	if(empty($item['output'])) $item['output'] = '';
	
	if(empty($item['attr'])) $item['attr'] = array();
	if(!is_array($item['attr'])) $item['attr'] = array($item['attr']);
	
	if(!empty($item['id']) && !empty($item['attr']['id'])) $item['attr']['id'] = $item['id'];
	if(empty($item['attr']['class'])) $item['attr']['class'] = array();
	if(!is_array($item['attr']['class'])) $item['attr']['class'] = array($item['attr']['class']);
	
	if(!empty($item['link-attr']['class'])) {
		if(!is_array($item['link-attr']['class'])) $item['link-attr']['class'] = array($item['link-attr']['class']);
	}
	
	$item['attr']['class'] = class_count_attr($i,$total,$item['attr']['class']);
	
	if(!empty($item['sub']) && is_array($item['sub'])) $sub = "\n".list_create($item['sub'],'','sub');
	if(!empty($item['href'])) {
		if(is_array($item['href'])) $item['href'] = url_create($item['href']);
		$item['link-attr']['href'] = $item['href'];
		$item['text'] = a(text_basic($item['text']),$item['link-attr']);
	}
	else $item['text'] = $item['text'];
	
	$list .= "\t".'<'.$item_type.attr(@$item['attr']).'>'.typography($item['text'],false,false).$item['output'].$sub.'</'.$item_type.'>'."\n";
		
	return $list;
}

?>