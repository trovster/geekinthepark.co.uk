<?php
$g_image_path = '/images/';
$g_image_path_thumbnails = 'thumbnails/';
$g_image_large_max_width = '380';
$g_image_small_max_width = '200';
$g_image_thumbnail_size = '100';

function nameImage($name,$type) {
	$type = strtolower($type);

	//$name = trim($name,'.jpg');
	//$name = trim($name,'.jpeg');
	
	if($type=='small') {
		//$name .= '_s';
		$name = preg_replace('/([^.]+)(.+)/','$1_s$2',$name);
	}
	elseif($type=='large') {
		//$name .= '_l';
		$name = preg_replace('/([^.]+)(.+)/','$1_l$2',$name);
	}
	
	if(strpos($name,'.jpg')===false && $type!='normal' && $type!='gravatar') $name .= '.jpg';
	return $name;
}
function createThumbnailImage($upload,$name,$image_path) {
	global $g_image_thumbnail_size;
	global $g_image_path_thumbnails;
	
	$thumbnail = new picture($_SERVER['DOCUMENT_ROOT'].$image_path.$g_image_path_thumbnails);
	$thumbnailPath = @$thumbnail->Upload($upload);
	$extension = $thumbnail->current_format;
	
	list($width,$height) = getimagesize($thumbnailPath);	

	if($width>$g_image_thumbnail_size) {
		$height = ceil(($g_image_thumbnail_size/$width)*$height);
		$width = $g_image_thumbnail_size;
	}
	if($height>$g_image_thumbnail_size) {
		$width = ceil(($g_image_thumbnail_size/$height)*$width);
		$height = $g_image_thumbnail_size;
	}
	
	$thumbnailTempFile = $thumbnail->SetSize($width, $height, true, 100, '#ffffff', false);
	$thumbnail->current_format = '';
	$thumbnail->copy($_SERVER['DOCUMENT_ROOT'].$image_path.$g_image_path_thumbnails,$name);
	
	@unlink($thumbnailTempFile);
	@unlink($thumbnailPath);
}

function createImage($name,$type,$image_path,$version='') {
	global $g_image_small_max_width;
	global $g_image_large_max_width;
	
	$type = strtolower($type);

	if($type=='small') {
		$max_width = $g_image_small_max_width;
	}
	elseif($type=='large') {
		$max_width = $g_image_large_max_width;
	}
	else return NULL;
	
	$picture = new picture($_SERVER['DOCUMENT_ROOT'].$image_path);
	$picturePath = @$picture->Upload($_FILES[$type.'-image']);
	$extension = $picture->current_format;
	
	if($extension=='jpg' || $extension=='jpeg') {
		list($width,$height) = getimagesize($picturePath);	
		
		if($version=='auto') {
			// divide height|width to get radio
			// decide on ratio for small image, floated to the right, photograph style
			// else it's a banner style image which is along the top
			$size_ratio = $width/$height;
			echo $size_ratio;
			if($size_ratio>1.20 && $size_ratio<1.5) {
				// 4/3 or 800x600 is 1.33333
				// a possible photograph, so use the 'small' max-width
				// this will be a 'small' image, floated within the content
				$max_width = $g_image_small_max_width;
				$name_type = 'small';
			}
			elseif($width>$g_image_large_max_width) {
				// the image is larger than the largest width available
				$max_width = $g_image_large_max_width;
				$name_type = 'large';
			}
			elseif($width<$g_image_large_max_width && $width>$g_image_small_max_width) {
				// smaller than the large width
				// larger than the small image
				$max_width = $g_image_small_max_width;
				$name_type = 'small';
			}
			else {
				// else don't scale the image
				$max_width = $width;
				$name_type = 'small';
			}
		}
		
		$scaled_text = '.';	
		if($width>$max_width) {
			$height = ceil(($max_width/$width)*$height);
			$width = $max_width;
			$scaled_text = ', but was too wide. It has been scaled down to a width of '.$max_width.'px.';
		}
		
		$tempFile = $picture->SetSize($width, $height, true, 100, '#ffffff', false);
		
		if($type=='news' && $version!='auto') $name_type = strtolower($version);
		elseif($type!='news') $name_type = $type;
		
		$file_image_name = nameImage($name,$name_type);

		$picture->current_format = '';
		$picture->copy($_SERVER['DOCUMENT_ROOT'].$image_path,$file_image_name);
		
		createThumbnailImage($_FILES[$type.'-image'],$file_image_name,$image_path); // thumbnail
		
		@unlink($tempFile);
		@unlink($picturePath);
		return ' The <em>'.$type.' image was successfully uploaded</em>'.$scaled_text;
	}
	else {
		@unlink($picturePath);
		// add an error message to the sentance saying the image wasn't uploaded...
		return ' The image you uploaded wasn\'t the correct file type and hasn\'t been uploaded. The image must be a JPG, you uploaded a '.strtoupper($extension).'.';
	}
	@unlink($picturePath);
	
	global $g_company_contact_email;
	if(!empty($g_company_contact_email) && validate($g_company_contact_email,'email')) $contact = '<a href="'.validate($g_company_contact_email,'email').'">'.validate($g_company_contact_email,'email').'</a>';
	else $contact = 'the administrator.';
	return ' There was an unknown error. Please try again, however if this fails, please contact '.$g_company_contact_email;
}
function deleteImage($name,$type,$image_path) {
	global $g_image_path_thumbnails;
	
	$file_image_name = nameImage($name,$type);
	$file_full_path = $_SERVER['DOCUMENT_ROOT'].$image_path.$file_image_name;
	$file_full_path_thumbnail = $_SERVER['DOCUMENT_ROOT'].$image_path.$g_image_path_thumbnails.$file_image_name;
	
	if(is_file($file_full_path) && is_file($file_full_path_thumbnail)) {
		unlink($file_full_path);
		unlink($file_full_path_thumbnail);	
		return ' The '.$type.' image has been successfully deleted.';
	}
	else return ' The image you selected for deletion was not found.';
}
function changeImage()  {
	return NULL;
}
function displayImage($name,$type,$size,$image_path,$alt='',$title='',$id='',$class='')  {
	$image_array = imageDetails($name,$type,$size,$image_path,$alt);
	if(is_array($image_array)) {
		return '<img src="'.$image_array['path'].$image_array['name'].'" alt="'.$image_array['alt'].'" height="'.$image_array['height'].'" width="'.$image_array['width'].'"'.addAttributes($title,$id,$class).' />'."\n";
	}
}
function imageDetails($name,$type,$size,$image_path,$alt='',$description='') {
	global $g_image_path_thumbnails;
	
	$size = strtolower($size);
	if($size=='large' || $size=='normal') {
		$path = $image_path;
	}
	elseif($size=='small' || $size=='thumb' || $size=='thumbnail') {
		$path = $image_path.$g_image_path_thumbnails;
	}
	else return NULL;
	
	if($type=='news' || $type=='profile') $type = $size;
	
	$file_image_name = nameImage($name,$type);
	$file_full_path = $_SERVER['DOCUMENT_ROOT'].$path.$file_image_name;
	if(is_file($file_full_path)) {
		list($width, $height, $type, $attr) = getimagesize($file_full_path);	
		$return_array = array('width' => $width, 'height' => $height, 'name' => $file_image_name, 'path' => $path, 'alt' => formatText($alt,'capitals'));
		if(!empty($description)) $return_array['description'] = $description;
		return $return_array;
	}
	else return NULL;
	
}
function imageThumbnailLink($id,$type,$image_path,$alt) {
	global $g_preview_method;
	global $g_image_path_thumbnails;
	
	$g_preview_method = strtolower($g_preview_method);
	if(($g_preview_method!='external' && $g_preview_method!='lightbox') || empty($g_preview_method)) $g_preview_method = ''; // default
	
	if($type=='news') {
		$image_details_array = imageDetails($id,$type,'small',$image_path);
		$imageName = $image_details_array['name'];
	}
	else $imageName = nameImage($id,$type);
	
	//if(!is_file($image_path.$imageName)) return NULL;
	return '<a href="'.$image_path.$imageName.'"'.addAttributes('View the full scale image','',$g_preview_method,'',$g_preview_method).'>'.displayImage($id,$type,'thumb',$image_path,$alt).'</a>';
}

function outputImage($image,$caption='') {
	if(!empty($image) && !empty($caption)) {
		$imageArray = array(
			array('text' => $image,	'definition' => formatText($caption,'output'))
		);
		$image = createDefinitionList($imageArray);
	}
	return $image;
}






$g_gravatar_folder = $g_image_path.'gravatars/';
$g_gravatar_cache = $g_gravatar_folder.'cache/';
$g_gravatar_default = 'default.gif';
function gravatar($email,$size=80) {
	global $g_gravatar_folder;
	global $g_gravatar_cache;
	global $g_gravatar_default;
	
	$gravatar_id = md5($email);
	$class = array('logo'); // default, vcard logo

	if(is_file($_SERVER['DOCUMENT_ROOT'].$g_gravatar_cache.$gravatar_id)) {
		// ace, it's cached, serve it from here then
		$gravatar_path = $g_gravatar_cache;
	}
	else {
		// grab it from the site
		$width=0; $height=0;
		$fetch_gravatar_url = 'http://www.gravatar.com/avatar.php?gravatar_id='.$gravatar_id.'&size='.$size;
		//list($width,$height) = getimagesize($fetch_gravatar_url);
		// if the height/width doesn't match the size, the image isn't there
		if($width==$size && height==$size) {
			// the file exists, so we cache it
			$fetch_gravatar_url_text = file_get_contents($fetch_gravatar_url);
			$file_open = fopen($_SERVER['DOCUMENT_ROOT'].$g_gravatar_cache.$gravatar_id, 'x');
			fwrite($file_open, $fetch_gravatar_url_text);
			fclose($file_open);
			$gravatar_path = $g_gravatar_cache;
		}
		else {
			// no file, show the default one.
			$gravatar_path = $g_gravatar_folder;
			$gravatar_id = $g_gravatar_default;
			$class = ''; // no point setting the vcard logo
		}
	}
	return displayImage($gravatar_id,'gravatar','normal',$gravatar_path,'','','',$class);
}
?>