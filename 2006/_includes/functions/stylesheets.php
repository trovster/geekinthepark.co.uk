<?php
function discard(&$checkArray, $key, $mediaArray) {
	if(!in_array($checkArray,$mediaArray)) $checkArray = false;
}
function checkStylesheetMedia($media) {
	global $g_cssmediaArray;
	
	$media = strtolower($media);
	if(empty($media)) $media = 'screen';
	$checkArray = explode(',',$media);

	array_walk($checkArray,'discard',$g_cssmediaArray);
	$checkArray = cleanArray($checkArray);
	
	if(!empty($checkArray)) $media = implode(',',$checkArray);
	else $media = 'all';
	
	if($media=='screen') $media .= ',projection';
	elseif($media=='projection') $media .= ',screen';
	
	return $media;
}
?>