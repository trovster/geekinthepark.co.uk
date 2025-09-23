<?php
/* REPAIR POST VARIABLES - to handle arrays for checkboxes/radio buttons
-------------------------------------------------------------------------------------------------- */
function repairPost($data) {
   // combine rawpost and $_POST ($data) to rebuild broken arrays in $_POST
	$rawpost = "&".file_get_contents("php://input");
	while(list($key,$value)= each($data)) {
		$pos = preg_match_all("/&".$key."=([^&]*)/i",$rawpost, $regs, PREG_PATTERN_ORDER);       
		if((!is_array($value)) && ($pos > 1)) {
			$qform[$key] = array();
			for($i = 0; $i < $pos; $i++) {
				$qform[$key][$i] = urldecode($regs[1][$i]);
			}
		}
		else {
			$qform[$key] = $value;
		}
	}
	return $qform;
}
//if(isset($_POST) && !empty($_POST)) $_POST = repairPost($_POST);

/* CHECK MEDIA TYPES
-------------------------------------------------------------------------------------------------- */
function checkInputType($type) {
	global $g_forminputArray;
	if(!in_array($type,$g_forminputArray)) $type = 'input';	
	return formatText($type,'url');
}

/* CREATE OPTIONS - takes array, default
-------------------------------------------------------------------------------------------------- */
function createOptions($array,$defaultText,$id,$class='',$disabled='') {
	if($disabled=='true') $disabled = ' disabled="disabled"';
	$return = '<select'.addAttributes('',$id,@$class,'','','','','',$id).$disabled.'>'."\n";
	$return .= '<option value="0">'.$defaultText.'</option>'."\n";
	foreach($array as $key => $optionArray) {
		$selected = '';
		if(isset($optionArray['selected'])) $selected = ' selected="selected"';
		$return .= '<option value="'.formatText($optionArray['value']).'"'.$selected.'>'.$optionArray['text'].'</option>'."\n";
	}
	return $return.'</select>';
}

/* CREATE FORM - form array, method (defaults post), action (default ./), ID, Class & upload type
-------------------------------------------------------------------------------------------------- */
function createForm($array,$method='post',$action='./',$formID='',$formClass='',$upload='') {
	if(!is_array($array)) return false;	
	
	if(empty($method) || ($method!='post' && $method!='get')) $method = 'post';
	if(empty($action)) $action = './';
	if(!empty($upload) && $upload=='upload') $upload = ' enctype="multipart/form-data"';
	
	$formStart = '<form method="'.formatText($method,'url').'" action="'.formatText($action).'"'.addAttributes('',$formID,$formClass).$upload.'>'."\n";
	$formEnd = '</form>'."\n\n";
	
	$form = '';
	$formArray = array();
	foreach($array as $fieldset_type => $fieldset_array) {
		if(empty($fieldset_type)) continue;
		$fieldset_type = strtolower($fieldset_type);	
		
		// setup the classes
		if(isset($fieldset_array['class']) && is_array($fieldset_array['class'])) $fieldset_array['class'] = array($fieldset_array['class']);
		elseif(!isset($fieldset_array['class'])) $fieldset_array['class'] = array();
		
		if($fieldset_type=='submit') $fieldset_array['class'][] = 'submit-fieldset';
		if($fieldset_type=='checkbox') $fieldset_array['class'][] = 'checkbox';
		if($fieldset_type=='radio') $fieldset_array['class'][] = 'radio';
		
		if(empty($fieldset_array['elements'])) continue;
		if(!empty($fieldset_array['id']) && substr($fieldset_array['id'],-9)!='-fieldset') $fieldset_array['id'] .= '-fieldset';
		
		$form .= "\t".'<fieldset'.addAttributes('',@$fieldset_array['id'],@$fieldset_array['class']).'>'."\n";
		$form .= "\t\t".'<legend>'.formatText(@$fieldset_array['fieldset'],'title').'</legend>'."\n";
		
		$i=0;
		//$form_array = array(); 
		foreach($fieldset_array['elements'] as $input_type => $input_array) {
			if($fieldset_array!='submit' && (!empty($input_array['type']) && $input_array['type']=='checkbox' || $input_array['type']=='radio')) {
				// not inside submit array AND the input type is a checkbox or radio
				
				if(!empty($input_array['radio']) && $input_array['type']=='radio') {
					$array = $input_array['radio'];
					$listClass = 'radio';
				}
				elseif(!empty($input_array['checkbox']) && $input_array['type']=='checkbox') {
					$array = $input_array['checkbox'];
					$listClass = 'checkbox';
				}
				else continue;

				$radioList = array(); $i=0;
				foreach($array as $key => $radio_array) {
					
					if(empty($input_array['name']) || empty($input_array['type']) || !validToken($input_array['name']) || !validToken($radio_array['id'])) continue;

					$type = formatText($input_array['type'],'url');
					$name = formatText($input_array['name'],'url');
					$id = $name.'-'.formatText($radio_array['id'],'url');
					
					$input_value = ''; $selected = '';
					if(isset($radio_array['selected']) || isset($radio_array['checked'])) $selected = ' checked="checked"';
					if(!empty($radio_array['value'])) $radio_value = $radio_array['value'];
					
					$inputAttributes = addAttributes(@$radio_array['title'],$id,'','','','','',@$input_array['type'],@$input_array['name']);
					$input = '<input'.$inputAttributes.$selected.' value="'.$radio_value.'" />';
					
					// create the label
					$label = '';
					if(isset($radio_array['label'])) {
						$label = '<label for="'.$id.'"'.addAttributes(@$radio_array['title']).'>';
						$label .= formatText($radio_array['label'],'title');
						$label .= '</label>';
					}
					$radioList[$i]['text'] = $input.$label;
					$i++;
				}
				
				if(isset($input_array['label'])) {
					if(!empty($formArray) && is_array($formArray)) $formArray_count = count($formArray);
					else $formArray_count = 0;
					
					$formArray[$formArray_count]['text'] = $input_array['label'];
					$formArray[$formArray_count]['definition'] = "\n".createList($radioList,'');
					$formArray[$formArray_count]['class'] = array($listClass);
				}
				
			}
			else {
				// main type of inputs...
				if(!isset($input_array['name']) || !isset($input_array['type']) || !validToken($input_array['name'])) continue;
				$type = formatText($input_array['type'],'url');
				$name = formatText($input_array['name'],'url');
								
				$id = $name; // set the ID to the name, if the ID exists, then use that for the 'for' instead
				if(isset($input_array['id']) && validToken($input_array['id'])) $id = formatText($input_array['id'],'url');
				
				// classes go on the container element, checking whether it's an array
				if(isset($input_array['class'])) {
					if(!is_array($input_array['class'])) $input_array['class'] = array($input_array['class']);
				}
				else $input_array['class'] = array();
				
				$disabled = ''; // if disabled is true
				if(isset($input_array['disabled']) && $input_array['disabled']=='true') {
					$disabled = ' disabled="disabled"';
					$input_array['class'][] = 'disabled';
				}
				
				// if the name has 'required' then append a * to the label.
				$required_start = ''; $required_end = '';
				if(strpos($name,'required')>0) {
					$required_start = '<strong>';
					$required_end = '*</strong>';
					$input_array['class'][] = 'required';
				}
								
				// create the label
				$label = '';
				if(isset($input_array['label'])) {
					$label = '<label for="'.$id.'"'.addAttributes(@$input_array['title'],'','','','',@$input_array['accesskey']).'>';
					$label .= $required_start.formatText($input_array['label'],'title').':'.$required_end;
					$label .= '</label>';
					if(!empty($input_array['error'])) {
						$label .= ' <em class="error">'.formatText($input_array['error']).'</em>'; // append the error message after the </label>
						$input_array['class'][] = 'error';
					}
				}
				
				$inputClass = '';
				$input_value = '';
				$inputID = $id;
				if(!empty($input_array['value'])) $input_value = $input_array['value'];
				
				if($fieldset_type=='submit') {
					if($input_array['type']=='submit') {
						if(empty($input_array['class'])) $input_array['class'][] = formatText($input_value,'url');
						$input_array['class'][] = 'submit';
					}
					$inputID = $id.'-'.formatText($input_value,'url');
					$inputClass = $input_array['class'];
				}

				// input attributes for the different types of inputs
				if($input_array['type']==='text' || $input_array['type']==='password' || $input_array['type']==='submit' || $input_array['type']==='hidden' || $input_array['type']==='file') {
					
					if($input_array['type']==='submit' && $input_array['name']==='submit') {
						$input_array['name'] .= '_form';
					}
					
					$inputAttributes = addAttributes(@$input_array['title'],$id,$inputClass,'','',@$input_array['accesskey'],@$input_array['tabindex'],@$input_array['type'],@$input_array['name']);
					$element = '<input'.$inputAttributes.$disabled.' value="'.$input_value.'" />';
					$input_array['class'][] = checkInputType($input_array['type']);
					
					if(strstr($type,'email')!==FALSE ) $input_array['class'][] = 'email';
					elseif(strstr($type,'url')!==FALSE || strstr($type,'website')!==FALSE) $input_array['class'][] = 'url';
					elseif(strstr($type,'postcode')!==FALSE) $input_array['class'][] = 'postcode';
					elseif(strstr($type,'telephone')!==FALSE) $input_array['class'][] = 'telephone';
				}
				elseif($input_array['type']==='textarea') {
					$inputAttributes = addAttributes(@$input_array['title'],$inputID,$inputClass,'','',@$input_array['accesskey'],@$input_array['tabindex'],'',@$input_array['name']);
					$element = '<textarea'.$inputAttributes.$disabled.' cols="50" rows="10">'.$input_value.'</textarea>';
					$input_array['class'][] = 'textarea';
				}
				elseif($input_array['type']==='select') {
					$element = $input_value;
					$input_array['class'][] = 'select';
				}
				
				
				//echo $fieldset_type;
				if($fieldset_type=='submit') {
					// we don't need a definition list, just a list of submit buttons and hidden inputs
					$submitArray[$i]['text'] = $element;
					$submitArray[$i]['type'] = $input_array['type'];
					$submitArray[$i]['class'] = $input_array['class'];
				}
				else {
					// definition list required, we're in the fieldset, we now need to loop through the inputs
					$formArray[$i]['text'] = $label;
					$formArray[$i]['definition'][] = $element;
					$formArray[$i]['class'] = $input_array['class'];
					//echo $label;
					
					// notes appear after the input, can be just one or an array
					if(isset($input_array['note'])) {
						if(!is_array($input_array['note'])) $input_array['note'] = array($input_array['note']);
						foreach($input_array['note'] as $note) {
							$formArray[$i]['definition'][] = formatText($note);
						}
					}
				}
				$i++;
			}
		}
		
		if($fieldset_type=='submit') {
			if(empty($submitArray)) continue;
			foreach($submitArray as $i => $els) {
				if(isset($els['type']) && $els['type']!='submit') {
					$form .= $els['text']."\n";
					unset($submitArray[$i]); // remove non-submit buttons from the form array
				}
			}
			$submitArray = array_values($submitArray);
			$form .= createList($submitArray); // create a list of the SUBMIT buttons only
			unset($submitArray);
		}
		elseif(isset($formArray)) {
			$form .= createDefinitionList($formArray); // the main inputs are in a definition list
			unset($formArray);
		}

		$form .= "\t".'</fieldset>'."\n";
	}
	if(!empty($form)) return $formStart.$form.$formEnd;
}


/* CUSTOM FORM ERRORS - takes two arrays 1) the form 2) the errors
-------------------------------------------------------------------------------------------------- */
function createFormErrors($formArray,$errorArray) {
	foreach($errorArray as $field => $error) {
		$searchArray = array_search_recursive($field,$formArray);
		$formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['error'] = $error;
		//$formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['class'] = 'error';
		if(strpos(strtolower($error),'invalid')!==false) {
			$formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['class'][] = 'invalid';
		}
	}

	foreach($_POST as $field => $value) {
		$searchArray = array_search_recursive($field,$formArray);
		if(!empty($searchArray)) {
			if($formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['type']!='password'
			&& $formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['type']!='select'
			&& $formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['type']!='checkbox'
			&& $formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['type']!='radio') {
				$formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['value'] = $value;
			}
			if(!isset($formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['error']) &&
			   !empty($formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['value']) &&
			   $formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['value']!=='http://') {
				//$formArray[$searchArray[0]][$searchArray[1]][$searchArray[2]]['class'][] = 'correct';
			}
		}
	}
	return $formArray;
}
?>