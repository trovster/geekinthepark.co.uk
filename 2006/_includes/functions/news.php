<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/scripts/time_since.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/comments.php');

/* news-related functions
============================================================================================================= */
function formatExcerpt($var,$size) {
	$formatedText = formatText($var,'output');
	$lengthTags = strlen(truncateString(strip_tags($formatedText,'<a>'),$size))-strlen(truncateString(strip_tags($formatedText),$size));
	$size += $lengthTags;
	return wordwrap(preg_replace("/\s\s+/",' ',truncateString(strip_tags($formatedText,'<a>'),$size)),150);
}
function formatDescription($var) {
	// add the class 'first' to the first element
	return preg_replace('/^(<([a-z]+)>)/','<\\2 class="first intro">',wordwrap(formatText($var,'output'),150));
}
function newsPermalink($created,$tab,$section) {
	if(empty($tab) || empty($created) || empty($section)) return NULL;
	$section = '';
	return $section.'/archives/'.formatDate($created,'long-url').$tab;
}
function categoryPermalink($category,$section) {
	if(empty($category) || empty($section)) return NULL;
	$section = '';
	return $section.'/archives/'.formatText($category,'url').'/';
}
function newsFormat($array,$section,$type,$length=300) {
	if(empty($array) || !is_array($array)) return NULL;
	
	global $g_company_domain;
	global $g_image_path;
	
	$type = strtolower($type);
	$section = strtolower($section);
	
	$g_company_domain = validate($g_company_domain,'url');
	$output_array = array();
	$output_array['id'] = $array['detail_ID'];
	$output_array['title'] = formatText($array['Title'],'capitals');
	$output_array['description'] = formatDescription($array['Description'],'output');
	$output_array['section'] = $section;

	if(isset($array['Comments']) && $array['Comments']=='1') $output_array['comments_active'] = true;
	else $output_array['comments_active'] = false;
	
	$output_array['permalink'] = newsPermalink($array['detail_Created'],$array['Safe_URL'],$output_array['section']);
	$output_array['identifier'] = 'id-'.$array['detail_ID'].'-'.trim($array['Safe_URL'],'/');
	$output_array['atom-id'] = 'tag:'.preg_replace('#http://(www.)?#','',$g_company_domain).','.formatDate($array['detail_Created'],'iso8601').':'.$output_array['permalink'];
	
	$output_array['created']['comments']= formatDate($array['detail_Created'],'comments');
	$output_array['created']['long'] 	= formatDate($array['detail_Created'],'long-date');
	$output_array['created']['short'] 	= formatDate($array['detail_Created'],'short-date');
	$output_array['created']['iso'] 	= formatDate($array['detail_Created'],'iso');
	$output_array['created']['rfc'] 	= formatDate($array['detail_Created'],'rfc');
	$output_array['created']['iso8601'] = formatDate($array['detail_Created'],'iso8601');
	$output_array['created']['time'] 	= formatDate($array['detail_Created']);
	
	$output_array['updated']['comments']= formatDate($array['detail_Updated'],'comments');
	$output_array['updated']['long'] 	= formatDate($array['detail_Updated'],'long-date');
	$output_array['updated']['short'] 	= formatDate($array['detail_Updated'],'short-date');
	$output_array['updated']['iso'] 	= formatDate($array['detail_Updated'],'iso');
	$output_array['updated']['rfc'] 	= formatDate($array['detail_Updated'],'rfc');
	$output_array['updated']['iso8601'] = formatDate($array['detail_Updated'],'iso8601');
	$output_array['updated']['time'] 	= formatDate($array['detail_Updated']);
	
	//$output_array['since']['created'] 	= time_since(formatDate($array['detail_Created']));
	//$output_array['since']['updated'] 	= time_since(formatDate($array['detail_Updated']));
	$output_array['since']['today'] 	= time_since(formatDate($array['detail_Created']));
		
	$output_array['author'] = name($array['Forename'],$array['Surname']);

	if(!empty($array['Categories']) && is_array($array['Categories'])) {
		$output_array['category'] = array();
		for($i=0; $i<count($array['Categories']); $i++) {
			if(empty($array['Categories'][$i])) continue;
			$output_array['category'][$i]['text'] = $array['Categories'][$i];
			$output_array['category'][$i]['link'] = categoryPermalink($array['Categories'][$i],$section);
			$output_array['category'][$i]['rel'] = array('tag');
		}
	}
	
	
	if(!empty($array['Total_Comments']) && is_numeric($array['Total_Comments'])) {
		//Total_Comments
		$output_array['comments']['total'] = $array['Total_Comments'];
	}
	
	if($type=='permalink') {
		// comments
		$comments_array = comments_setup($output_array['id']);
		$output_array['comments'] = $comments_array;
		$output_array['comments']['text'] = 'There are ';
		
		$link_to_form_no_comments = '. Comments are <strong>now closed</strong>.';
		$link_to_form_comments = $link_to_form_no_comments;
		$grammar = '';
		if($output_array['comments_active']==true) {
			// comments are enabled
			$grammar = 'currently ';
			$output_array['comments']['text'] .= $grammar;
			$link_to_form_no_comments = ', so how about you <a href="#comment">start them off</a>?';
			$link_to_form_comments = ', how about <a href="#comments-form">adding your own</a>?';
		}
		
		if($output_array['comments']['total']==0) {
			$output_array['comments']['text'] .= '<strong>no comments</strong>'.$link_to_form_no_comments;
		}
		elseif($output_array['comments']['total']==1) {
			$output_array['comments']['text'] = 'There is'.$grammar.' <strong>only one comment</strong>';
		}
		else {
			$output_array['comments']['text'] .= '<strong>'.int_to_words($output_array['comments']['total']).' comments</strong>';
		}
		
		if($output_array['comments']['total']!=0) $output_array['comments']['text'] .= $link_to_form_comments;
		
	}
	else $output_array['comments']['text'] = '';
	
	if($output_array['section']=='articles') {
		// check for an image
		$output_array['image'] = imageDetails($array['detail_ID'],$output_array['section'],'normal',$g_image_path.$output_array['section'].'/');
	}
	
	$output_array['excerpt'] = formatExcerpt($array['Description'],$length);
	$output_array['excerpt-link'] = '<a href="'.$output_array['permalink'].'" class="permalink bookmark" rel="permalink">More<span> on <em>'.$output_array['title'].'</em></span></a>';
	
	if(empty($output_array['permalink'])) return NULL;
	else return cleanArray($output_array);
}
function newsShow($array,$i,$type,$active='') {
	if(empty($array['title']) || empty($array['description'])) return NULL;
	
	$type = strtolower($type); // list, excerpt or permalink
	
	$classArray = array();
	if($type=='permalink') $classArray[] = 'entry';
	else $classArray[] = 'hentry';
	
	$linkClassArray = array('permalink','bookmark');
	
	if(!isEven($i)) $classArray[] = 'even';
	else $classArray[] = 'odd';
	
	// defaults
	$date_created = $array['created']['long'];
	$date_updated = $array['updated']['long'];
	
	if(($array['section']=='articles' || $array['section']=='reaction')) {
		$date_created = $array['created']['short'];
		$date_updated = $array['updated']['short'];
		if($type=='excerpt' && $i==1) $classArray[] = 'latest';
	}
	
	$updated_text = '';
	if($array['created']['time']!=$array['updated']['time']) {
		$updated_text = '<p class="date date-updated"><span>Last updated on </span><abbr class="updated" title="'.$array['updated']['iso'].'">'.$date_updated.'</abbr></p>'."\n";
	}
	
	if($type=='excerpt') {
		$classArray[] = 'excerpt';
		if($array['section']=='supplementary') {
			$classArray[] = 'ex_c';
			$linkClassArray[] = 'ex_l';
		}
		$description = $array['excerpt'];
		if($active==true) $classArray[] = 'active';
		else $description .= "\n".$array['excerpt-link'];
	}

	$text = '<div'.addAttributes('',$array['identifier'],$classArray).'>'."\n";
	if($type=='permalink') {
		$text .= '<h3 class="entry-title">'.$array['title'].'</h3>'."\n";
	}
	else {
		$text .= '<h4 class="entry-title"><a href="'.$array['permalink'].'"'.addAttributes('Permalink to \''.$array['title'].'\'','',$linkClassArray,'','bookmark').'>'.$array['title'].'</a></h4>'."\n";
		$text .= '<p class="date date-published"><span>Posted on </span><abbr class="published" title="'.$array['created']['iso'].'">'.$date_created.'</abbr></p>'."\n";
		$text .= $updated_text;
	}

	if($type=='permalink') {
		$text .= '<div class="entry-content">'."\n".$array['description'].'</div>'."\n";
	}
	elseif($type=='excerpt') {
		$text .= '<p class="entry-summary">'."\n".$description.'</p>'."\n";
	}
	elseif(!empty($array['comments']) && !empty($array['comments']['total']) && $array['comments']['total']>0) {
		$text .= '<p class="comments"><a href="'.$array['permalink'].'#comments"'.addAttributes('','',$linkClassArray,'','bookmark').'>'.$array['comments']['total'].' Comments</a></p>'."\n";
	}
	
	$text .= '</div>'."\n\n";
	return $text;
}

function newsMeta($array,$classArray='') {
	global $g_image_path;
	
	if(!is_array($classArray)) $classArray = array($classArray);
	$classArray[] = 'content-main-supplementary';
	
	$text = '<div'.addAttributes('','',$classArray).'>'."\n";
	if(!empty($array['image'])) {
		$text .= displayImage($array['image']['name'],$array['section'],'normal',$g_image_path.$array['section'].'/','','','','article-image');
	}

	$text .= '<div class="meta information">'."\n";
	$section = '<em>'.$array['section'].'</em>';
	if($array['section']=='articles') $section = 'an <em>'.trim($array['section'],'s').'</em>';
	else $section = 'a '.$section;
	if($array['section']=='supplementary') $section .= ' article';
	
	$text_comment = ''; $originally = '';
	if($array['created']['time']!=$array['updated']['time']) {
		$text_comment = ' and was last updated on <abbr class="updated" title="'.$array['updated']['iso'].'">'.$array['updated']['comments'].'</abbr>';
		$originally = 'orginally ';
	}
	
	$text .= '<p>You are reading '.$section.' written by <strong class="vcard author"><a href="'.$array['author']['profile'].'" class="fn profile">'.$array['author']['full-name'].'</a></strong>. ';
	$text .= 'The entry is titled "'.$array['title'].'" which was '.$originally.'published on ';
	$text .= '<abbr class="published" title="'.$array['created']['iso'].'">'.$array['created']['comments'].'</abbr> ('.$array['since']['today'].' ago)';
	$text .= $text_comment.'.';
	
	// comments information
	if(!empty($array['comments']['text'])) $text .= ' '.$array['comments']['text'];
	$text .= '</p>'."\n";
	
	// tag information
	if(!empty($array['category']) && count($array['category'])>0) {
		$text .= '<p class="categories">Categories: ';
		for($i=0; $i<count($array['category']); $i++) {
			$ext = '.';
			if($i<(count($array['category'])-1)) $ext = ', ';
			$text .= '<a href="'.$array['category'][$i]['link'].'" rel="tag bookmark">'.$array['category'][$i]['text'].'</a>'.$ext;
		}
		$text .= '</p>';
	}
	
	$text .= '<!-- end of div class .meta.information -->'."\n".'</div>'."\n";
	
	//$text .= related_data($array);
	
	$text .= '<!-- end of div class .content-main-supplementary -->'."\n".'</div>'."\n\n";
	return $text;
}
function related_data($array) {
	if(!empty($array['category']) && count($array['category'])>=0) {
		$current_tags_sql = 'AND cat.Category IN (';
		for($i=0; $i<count($array['category']); $i++) {
		  $current_tags_sql .= "'".formatText($array['category'][$i]['text'],'db')."'";
		  if((count($array['category'])-1)>$i) $current_tags_sql .= ',';
		}
		$current_tags_sql .= ')';
		
		// select a list of articles, max of 5, related to this article via tags.
		$related_sql = "SELECT d.ID AS detail_ID, d.Created AS detail_Created, d.Updated AS detail_Updated, d.Title, d.Safe_URL, d.Description, d.Comments,
						s.Section,
						ad.Forename, ad.Surname, ad.Email,
						cat.ID AS category_ID, cat.Category, cat.Safe_URL AS category_URL
						FROM news_details AS d
						LEFT JOIN news_comments_join AS com_j ON com_j.News_Detail_ID = d.ID
						LEFT JOIN news_section AS s ON s.ID = d.News_Section_ID
						LEFT JOIN news_category_join AS cat_j ON cat_j.News_Detail_ID = d.ID
						LEFT JOIN general_category AS cat ON cat_j.Category_ID = cat.ID
						LEFT JOIN author_details AS ad ON ad.ID = d.Author_Detail_ID
						WHERE d.Active = '1'
						AND d.Safe_URL != '".mysql_real_escape_string($_GET['permalink'])."/'
						AND d.Created NOT LIKE '".mysql_real_escape_string($_GET['date'])."%'
						".$current_tags_sql."
						GROUP BY category_ID
						ORDER BY d.Created DESC, d.Title ASC, d.Updated DESC";
		
		$related_query = mysql_query($related_sql);
		if(mysql_num_rows($related_query)>0) {
			$related_array_output = array(); $i=0;
			while($related_array = mysql_fetch_array($related_query)) {
				$related_array_formated = newsFormat($related_array,$related_array['Section'],'list');
				$related_array_output[$i]['text'] = $related_array_formated['title'];
				$related_array_output[$i]['link'] = $related_array_formated['permalink'];
				$related_array_output[$i]['class'] = array('permalink','bookmark');
				$related_array_output[$i]['rel'] = array('bookmark');
				$related_array_output[$i]['section'] = $related_array_formated['section'];
				$i++;
			}
		}
	}

	if((empty($related_array_output) || count($related_array_output)==0)
	&& (empty($date_array_output) || count($date_array_output)==0)) return NULL;

	$text = '<div class="related">'."\n";
	
	if(!empty($related_array_output) && count($related_array_output)>0) {
		$text .= '<div class="related-category">';
		$text .= '<h4>Related Entries</h4>'."\n";
		$text .= createList($related_array_output);
		$text .= '<!-- end of div class .related-category -->'."\n".'</div>'."\n";
	}
	if(!empty($related_array_output) && count($related_array_output)>0) {
		$text .= '<div class="related-month">';
		$text .= '<h4>Entries This Month</h4>'."\n";
		$text .= createList($related_array_output);
		$text .= '<!-- end of div class .related-month -->'."\n".'</div>'."\n";
	}
	
	
	$text .= '<!-- end of div class .related -->'."\n".'</div>'."\n";
	return $text;
}
?>