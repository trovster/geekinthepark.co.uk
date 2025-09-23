<?php
/*
Flickr API
Settings
* limit 	- default: 10 - Numeric or 'unlimited' - required
* event 	- machine-tag upcoming:event=ID - optional
* person	- ID from Flickr - optional
*/

function flickr_photos($s=array()) {
	
	global $global_cache_array;
	global $global_api_array;
	
	if(empty($s['limit'])) $s['limit'] = 10;
	elseif(!is_numeric($s['limit']) && strtolower($s['limit'])!='unlimited') $s['limit'] = 10;

	$flickr_photo_details = array(
		'api_key'			=> $global_api_array['flickr'],
		'method'			=> 'flickr.photos.search',
		'format'			=> 'php_serial',
		'sort'				=> 'date-taken-desc',
		'group_id'			=> '61754364@N00', // the multipack key
		'content_type'		=> '1', // photos only, don't want screenshots
		'safe_search'		=> '1', // safe mode
		'extras'			=> 'date_taken,owner_name,geo,tags,machine_tags',
	);
	if(is_numeric($s['limit'])) $flickr_photo_details['per_page'] = $s['limit'];
	
	if(!empty($s['event']) && preg_match('#([^:]+):([^=]+)=([_A-Za-z0-9]+)#',$s['event'],$machine_tag_matches) && count($machine_tag_matches)==4) {
		// the api_key is a machine tag, so search based on this machine tag
		$flickr_photo_details['machine_tags'] = $s['event'];
		$flickr_photo_details['machine_tag_mode'] = 'all';
		$s['type'] = 'event-'.url_encode($s['event']);
		unset($flickr_photo_details['group_id']); // don't need to be in the multipack pool, if machine tag is set.
	}
	elseif(!empty($s['person'])) {
		$s['type'] = 'person-'.url_encode($s['person']);
		$flickr_photo_details['user_id'] = $s['person'];
		unset($flickr_photo_details['group_id']); // don't need to be in the multipack pool, if person tag is set.
		//$flickr_photo_details['content_type'] = 7; // any type of content, including screenshots and 'other'
	}
	else $s['type'] = 'latest';
	
	$api_url = 'http://api.flickr.com/services/rest/?'.url_query_build($flickr_photo_details);
	
	$photos_cache_options = $global_cache_array;
	$photos_cache_options['cacheDir'] .= 'flickr/photos/';
	if(!is_dir($global_cache_array['cacheDir'].'flickr/')) mkdir($global_cache_array['cacheDir'].'flickr/', 0777);
	if(!is_dir($photos_cache_options['cacheDir'])) mkdir($photos_cache_options['cacheDir'], 0777);
	$photos_cache = new Cache_Lite_File($photos_cache_options);
	//$photos_cache->remove($api_key);
	if(!$data = $photos_cache->get($s['type'].'-'.$s['limit'])) {
		$data = file_get_contents($api_url);
		$photos_cache->save($data);
	}
	
	$data_object = unserialize($data);
	$return = array();
	if($data_object['stat']=='ok') {
		$data = $data_object['photos']['photo'];
		$s['total'] = count($data);
		if(strtolower($s['limit'])==='unlimited' || (is_numeric($s['limit']) && $s['total']<$s['limit'])) $s['limit'] = $s['total'];
		for($i=0; $i<$s['limit']; $i++) {			
			$file_name 	= $data[$i]['id'].'_'.$data[$i]['secret'].'_s.jpg';
			$file_name_o= $data[$i]['id'].'_'.$data[$i]['secret'].'.jpg';
			$file_path 	= 'http://farm'.$data[$i]['farm'].'.static.flickr.com/'.$data[$i]['server'].'/';
			$file_link 	= 'http://www.flickr.com/photos/'.$data[$i]['owner'].'/'.$data[$i]['id'].'/';
			$file_by 	= ''; $user_data = '';
			$file_src	= $file_path.$file_name;
			
			//
			// get the owner information
			// this can be safely removed / commented out
			$flickr_user_details = array(
				'api_key'	=> $global_api_array['flickr'],
				'method'	=> 'flickr.people.getInfo',
				'format'	=> 'php_serial',
				'user_id'	=> $data[$i]['owner']
			);
			$user_api_url = 'http://api.flickr.com/services/rest/?'.url_query_build($flickr_user_details);
			$users_cache_options = $global_cache_array;
			$users_cache_options['cacheDir'] .= 'flickr/users/';
			if(!is_dir($users_cache_options['cacheDir'])) mkdir($users_cache_options['cacheDir'], 0777);
			$users_cache = new Cache_Lite_File($users_cache_options);
			if(!$user_data = $users_cache->get($data[$i]['owner'])) {
				$user_data = file_get_contents($user_api_url);
				$users_cache->save($user_data);
			}
			if(!empty($user_data)) {
				$user_data_object = unserialize($user_data);
				if($user_data_object['stat']=='ok') {
					$file_link 	= $user_data_object['person']['photosurl']['_content'].$data[$i]['id'].'/';
					$file_by 	= ' by '.$user_data_object['person']['realname']['_content'];
				}
			}
			// end of owner information
			//
			
			
			//
			// save the thumbnail locally
			// this can be safely removed / commented out
			$users_cache_options = $global_cache_array;
			$photo_array = pathinfo($file_path.$file_name);
			$photo_save = $users_cache_options['cacheDir'].'flickr/thumbnail/';
			if(!is_dir($photo_save)) mkdir($photo_save, 0777);
			$photo_save .= $photo_array['basename'];
			if(!file_exists($photo_save)) {
				if(@copy($file_path.$file_name,$photo_save)) {
					chmod($photo_save, 0777);
					$file_src = $photo_save;
				}
			}
			else $file_src = $photo_save;
			if(!empty($file_src)) {
				$file_src = preg_replace('#[a-zA-Z\:\/_\.]+\/_cache\/#','/_cache/',$file_src);
			}
			// end of saving thumbnail
			//
			
			$image_array = array(
				'src'		=> preg_replace('#[a-zA-Z\:\/]+\/_#','/_',$file_src),
				'alt'		=> $data[$i]['title'],
				'height'	=> '65',
				'width'		=> '65',
				'title'		=> '"'.$data[$i]['title'].'"'.$file_by,
				'meta'		=> array(
					'normal' => $file_path.$file_name_o
				)
			);			
			
			$return[] = array(
				'text' 	=> img($image_array),
				'href'	=> $file_link,
				'attr'	=> array()
			);
		}
	}
	return $return;
}

?>