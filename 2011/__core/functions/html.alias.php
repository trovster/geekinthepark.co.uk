<?php

/**
* CREATING HTML (shortcuts)
* -----------------------------------
*/

function ul($array,$attr=array()) {
	return list_create($array,$attr,'ul');
}
function ol($array,$attr=array()) {
	return list_create($array,$attr,'ol');
}
function table($array,$attr=array()) {
	return table_create($array,$attr=array());
}
function h($var='',$h='3',$attr=array()) {
	if(!empty($var)) return '<h'.$h.''.attr($attr).'>'.typography($var,false).'</h'.$h.'>'."\r\n";
}
function div($var='',$attr=array()) {
	//if(empty($var)) $var .= '&nbsp;';
	if(!empty($var)) return '<div'.attr($attr).'>'."\n".$var."\n".'</div>'."\r\n\r\n";
}
function p($var='',$attr=array()) {
	if(!empty($var)) return '<p'.attr($attr).'>'.typography($var,false).'</p>'."\r\n";
}
function blockquote($var='',$attr=array()) {
	if(!empty($var)) return '<blockquote'.attr($attr).'>'."\r\n".typography($var).'</blockquote>'."\r\n\r\n";
}
function address($var='',$attr=array()) {
	if(!empty($var)) return '<address'.attr($attr).'>'.text_basic($var).'</address>'."\r\n\r\n";
}
function pre($var='',$attr=array()) {
	if(!empty($var)) return '<pre'.attr($attr).'>'."\n".$var.'</pre>'."\n";
}


function a($var='',$attr=array()) {
	if(!empty($var)) return '<a'.attr($attr).'>'.$var.'</a>';
}
function img($attr=array()) {
	if(!empty($attr)) return '<img'.attr($attr).'>';
}
function span($var='',$attr=array()) {
	if(!empty($var)) return '<span'.attr($attr).'>'.text_basic($var).'</span>';
}
function strong($var='',$attr=array()) {
	if(!empty($var)) return '<strong'.attr($attr).'>'.text_basic($var).'</strong>';
}
function em($var='',$attr=array()) {
	if(!empty($var)) return '<em'.attr($attr).'>'.text_basic($var).'</em>';
}
function abbr($var='',$attr=array()) {
	if(!empty($var)) return '<abbr'.attr($attr).'>'.$var.'</abbr>';
}
function cite($var='',$attr=array()) {
	if(!empty($var)) return p('<cite'.attr($attr).'>'.text_basic($var).'</cite>',array('class' => array('citation')));
}

function stylesheet($file, $attr = array()) {
	if(!empty($file)) {
		$defaults = array(
			'media'	=> 'screen,projection',
			'rel'	=> 'stylesheet',
			'type'	=> 'text/css',
		);
		$attr = array_merge($defaults, (array) $attr);
		$attr['href'] = $file;
		return '<link' . attr($attr) . ' />' . "\r\n";
	}
}
function script($file, $attr = array()) {
	if(!empty($file)) {
		$attr['src']	= $file;
		$attr['type']	= 'text/javascript';
		return '<script' . attr($attr) . '></script>' . "\r\n";
	}
}