<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/mf_best_guess.php');

function comments_setup() {
	global $g_company_domain;
	
	$comment_sql = "SELECT ID AS comment_ID, Created AS comment_Created, Updated AS comment_Updated, Name, Email, Website, Text, Icon
									FROM 2006_comments
									WHERE Active = '1'
									ORDER BY comment_Created ASC";
	
	$comment_query = mysql_query($comment_sql);

	$comment_array_unique = array(); $check_array = array(); $i=0;
	while($array = mysql_fetch_array($comment_query)) {
		if(!in_array($array['comment_ID'],$check_array)) {
			$comment_array_unique[$i] = $array;
			$check_array[] = $array['comment_ID'];
			$i++;
		}
	}

	$return_array = array(); $i=0;
	$return_array['total'] = count($comment_array_unique);
	
	foreach($comment_array_unique as $comment_array) {
		// microformat best guess n-optimisation by drew mclellan
		$return_array['comments'][$i] = format_comment_array($comment_array);
		$i++;
	}
	return $return_array;
}
function format_comment_array($comment_array) {
	global $g_company_domain;
	global $g_icons_array;
	global $now_timestamp;
	$microformat_name_optimised = '';
	
	/*
	$microformat_name = new Guess($comment_array['Name']);
	$microformat_name_array = $microformat_name->guess;
	unset($microformat_name_array['meta']);
	$microformat_name_optimised = $microformat_name->output();
	*/
	
	if(!is_array($microformat_name_array)) $microformat_name_array = array('implied' => $microformat_name_array);
	if(empty($microformat_name_optimised)) $microformat_name_optimised = $comment_array['Name'];
	
	$array['id'] 					= $comment_array['comment_ID'];
	$array['identifier'] 	= 'c_'.$comment_array['comment_ID'];
	$array['permalink']		= '/#'.$array['identifier'];
	$array['atom-id'] 		= 'tag:'.preg_replace('#http://(www.)?#','',$g_company_domain).','.formatDate($comment_array['comment_Created'],'iso8601').':'.$array['permalink'];

	$array['author'] 								= $microformat_name_array;
	$array['author']['n-optimised']	= $microformat_name_optimised;
	$array['author']['plain']				= $comment_array['Name'];
	$array['icon']									= $g_icons_array[$comment_array['Icon']-1];
	$array['title'] 			= 'Geek in the Park by '.$array['author']['plain'];
	
	$array['comment'] 		= $comment_array['Text'];
	$array['email'] 			= $comment_array['Email'];
	
	$array['created']['comments'] = formatDate($comment_array['comment_Created'],'comments');
	$array['created']['long'] 		= formatDate($comment_array['comment_Created'],'long-date');
	$array['created']['short'] 		= formatDate($comment_array['comment_Created'],'short-date');
	$array['created']['iso'] 			= formatDate($comment_array['comment_Created'],'iso');
	$array['created']['rfc'] 			= formatDate($comment_array['comment_Created'],'rfc');
	$array['created']['iso8601'] 	= formatDate($comment_array['comment_Created'],'iso8601');
	$array['created']['time'] 		= formatDate($comment_array['comment_Created']);
	
	$array['updated']['comments'] = formatDate($comment_array['comment_Updated'],'comments');
	$array['updated']['long'] 		= formatDate($comment_array['comment_Updated'],'long-date');
	$array['updated']['short'] 		= formatDate($comment_array['comment_Updated'],'short-date');
	$array['updated']['iso'] 			= formatDate($comment_array['comment_Updated'],'iso');
	$array['updated']['rfc'] 			= formatDate($comment_array['comment_Updated'],'rfc');
	$array['updated']['iso8601'] 	= formatDate($comment_array['comment_Updated'],'iso8601');
	$array['updated']['time'] 		= formatDate($comment_array['comment_Updated']);

	$array['since']['today'] 			= time_since(formatDate($comment_array['comment_Created']),formatDate($now_timestamp));
	
	if(validate($comment_array['Website'],'url')) {
		$array['url'] = validate($comment_array['Website'],'url');
	}
	if(!empty($comment_array['rel'])) {
		$array['xfn'] = $comment_array['rel'];
	}
	return $array;
}
function create_comment($array,$i,$total) {

	global $g_company_domain;
	
	$classArray = array('hentry');
	$vcardClassArray = array('fn');
	$permalinkClassArray = array('org','url');
	$permalinkRelArray = array('bookmark');
	$authorClassArray = array('person');
	
	if(!isEven($i)) $classArray[] = 'even';
	else $classArray[] = 'odd';

	if($total-1==$i) $classArray[] = 'lli';
	elseif($i==0) $classArray[] = 'fli';
		
	$comment_no = $i+1;
	
	if($array['email']=='trovster@geekinthepark.co.uk'
	&& $array['url'] && $array['url']=='http://www.geekinthepark.co.uk') {
		// this is OUR comment...
		$vcardClassArray[] = 'org';
		$permalinkRelArray[] = 'me';
		$classArray[] = 'me';
	}
	if(!empty($array['xfn']) && is_array($array['xfn'])) $permalinkRelArray = array_merge($permalinkRelArray,$array['xfn']);

	//$gravatar_image = gravatar($array['email']);
	$gravatar_url = 'http://www.gravatar.com/avatar.php?gravatar_id='.md5($array['email']).'&amp;size=35&amp;default=http://www.geekinthepark.co.uk/images/gravatars/default.gif';
	$gravatar = '<img src="'.$gravatar_url.'" alt="" width="35" height="35" class="logo gravatar" />';
	
	// build vcard/author
	if(!empty($array['url'])) {
		$vcard_text = '<strong class="'.addClass($vcardClassArray).'"><a href="'.htmlentities($array['url']).'"'.addAttributes('','',$permalinkClassArray,$permalinkRelArray).'>'.$gravatar.$array['author']['n-optimised'].'</a></strong>';
	}
	else {
		$vcard_text = '<strong class="'.addClass($vcardClassArray).'">'.$gravatar.$array['author']['n-optimised'].'</strong>';
	}
	$permalink_text = '<a href="'.$array['permalink'].'" class="permalink bookmark '.$array['icon'].'">#'.$comment_no.'</a> ';

	// meta data, commenter, timestamp
	$comment = '<li'.addAttributes('',$array['identifier'],$classArray).'>'."\n";
	$comment .= '<div class="meta information">'."\n".$permalink_text;
	
	//$text .= '<p>'.$permalink_text.$vcard_text.'</p>'."\n";
	$comment .= '<p class="date date-published">Posted by <em class="vcard author">'.$vcard_text.'</em> on <abbr class="published" title="'.$array['created']['iso'].'">';
	$comment .= $array['created']['comments'].'</abbr> <span class="ago">('.$array['since']['today'].' ago)</span></p>'."\n";
	$comment .= '<!-- end of div class .meta.information -->'."\n";
	$comment .= '</div>'."\n";
	
	// actual comment
	$comment_text = formatText($array['comment'],'output');
	autolink($comment_text,'');
	
	$comment .= '<div class="entry-content">'.$comment_text.'</div>'."\n";
	$comment .= '<!-- end of div class .hentry -->'."\n";
	$comment .= '</li>'."\n\n";
	
	return $comment;
}

function addComment($comment_array) {
	global $now_timestamp;
	global $g_filesArray;
	global $g_icons_array;

	$url = validate($comment_array['website'],'url');
	// insert in news_comments
	// Created, Updated, Name, Email, Website, Text, Active
	$comment_insert_sql = "INSERT INTO 2006_comments (Created,Updated,Name,Email,Website,Text,Active,Icon)
						   VALUES('".$now_timestamp."','".$now_timestamp."','".$comment_array['name-required']."',
						   '".$comment_array['email-required']."','".$url."','".$comment_array['comment-required']."','1','".rand(1,count($g_icons_array))."')";

	//mysql_query($comment_insert_sql);
	// now need to create the comment RSS feed for this entry
	setup_feed($g_filesArray,'comments','all');
	
	unset($_POST); unset($array);
	header('Location: /');
	exit;
}

function comments_show($array,$enabled=false) {

	if(count($array['comments'])!=0) {
	
	$text = '<div id="comments" class="hfeed">'."\n";
	$text .= '<h3>Comments</h3>'."\n";
	$text .= '<ol>'."\n";		
	for($i=0; $i<count($array['comments']); $i++) {
		$comment_array = $array['comments'][$i];
		$total = count($array['comments']);
	 	$text .= create_comment($comment_array,$i,$total);
	}
	$text .= '</ol>'."\n";
	$text .= '<!-- end of div id #comments -->'."\n";
	$text .= '</div>'."\n\n";
	
	$text .= '<div id="grass-bottom"></div>'."\n";
	}
	
	/*
	global $comment_form_array;
	if(isset($_POST['type']) && $_POST['type']=='comment') {
		$checkedArray = checkRequired($_POST);
		if(!empty($checkedArray)) $checkedArray = cleanArray($checkedArray);
		$db_array = stripTags($_POST,'db');
			
		if(empty($checkedArray)) {
			// add the comment and header refresh the page, so duplicate submission isn't created.
			//addComment($db_array);
		}
		else {
			$comment_form_array = createFormErrors($comment_form_array,$checkedArray);
		}
	}
	$text .= '<div id="add-comment">'."\n";
	$text .= '<h4>Add your own comment</h4>'."\n";
	$text .= createForm($comment_form_array,'post','/#comments-form','comments-form');
	$text .= '</div>'."\n\n";
*/
	return $text;
}
?>