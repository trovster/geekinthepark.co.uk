<?php require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/_initialise.php');

//setup_feed($g_filesArray,'comments','all');

function setup_feed($file_array,$type,$file,$id='') {
	if($type=='comments') {
		// we've got comments
		$array = setup_feed_comments($type,@$id);
	}
	else {
		// create news
		$array = setup_feed_news($type);
	}
	if($file=='all') $file = $type.'-'.$file;
	create_feed($file_array,$array,$file);
}

function setup_feed_comments($type,$id) {
	
	$sql_extra = '';
	if(!empty($id) && is_numeric($id)) $sql_extra = " AND d.ID = '".mysql_real_escape_string($id)."'";

	$sql = "SELECT ID AS comment_ID, Created AS comment_Created, Updated AS comment_Updated, Name, Email, Website, Text, Icon
					FROM geek_comments
					WHERE Active = '1'
					ORDER BY comment_Created DESC
					LIMIT 0,10";

	$query = mysql_query($sql);
	$comment_array_unique = array(); $check_array = array(); $i=0;
	while($array = mysql_fetch_array($query)) {
		if(!in_array($array['comment_ID'],$check_array)) {
			$comment_array_unique[$i] = $array;
			$check_array[] = $array['comment_ID'];
			if(!empty($array['Relation'])) $comment_array_unique[$i]['rel'] = array($array['Relation']);
			$i++;
		}
		if(!empty($array['Relation'])) $comment_array_unique[$i-1]['rel'][] = $array['Relation'];
	}
	$return_array = array(); $i=0;
	foreach($comment_array_unique as $comment_array) {
		$return_array[$i] = format_comment_array($comment_array);
		$i++;
	}
	
	$output_array = array(); $i=0;
	foreach($return_array as $rss_array) {
		$output_array[$i]['title'] = 'Comment on '.$rss_array['title'];
		$output_array[$i]['content'] = $rss_array['comment'];
		$output_array[$i]['link'] = $rss_array['permalink'];
		$output_array[$i]['id'] = $rss_array['atom-id'];
		$output_array[$i]['author']['name'] = $rss_array['author']['plain'];
		if(!empty($rss_array['url'])) $output_array[$i]['author']['link'] = $rss_array['url'];
		$output_array[$i]['updated']['iso'] = $rss_array['updated']['iso'];
		$output_array[$i]['published']['iso'] = $rss_array['created']['iso'];
		$output_array[$i]['published']['rfc'] = $rss_array['created']['rfc'];
		$i++;
	}
	return $output_array;
}
function setup_feed_news($type) {
	global $g_company_domain;
	
	if($type=='articles') {
		$sql_extra = " AND Section = 'articles'";
	}
	elseif($type=='reaction') {
		$sql_extra = " AND Section = 'reaction'";
	}
	elseif($type=='supplementary') {
		$sql_extra = " AND Section = 'supplementary'";
	}
	else {
		$sql_extra = '';
	}

	$sql = "SELECT d.ID AS detail_ID, d.Created AS detail_Created, d.Updated AS detail_Updated, d.Title, d.Safe_URL, d.Description,
			s.Section,
			ad.Forename, ad.Surname, ad.Email,
			cat.ID AS category_ID, cat.Category, cat.Safe_URL AS category_URL
			FROM news_details AS d
			LEFT JOIN news_comments_join AS cj ON cj.News_Detail_ID = d.ID
			LEFT JOIN news_section AS s ON s.ID = d.News_Section_ID
			LEFT JOIN news_category_join AS cat_j ON cat_j.News_Detail_ID = d.ID
			LEFT JOIN general_category AS cat ON cat_j.Category_ID = cat.ID
			LEFT JOIN author_details AS ad ON ad.ID = d.Author_Detail_ID
			WHERE d.Active = '1'".$sql_extra."
			ORDER BY d.Created DESC, d.Title ASC, d.Updated DESC
			LIMIT 0,10";

	$query = mysql_query($sql);
	$return_array = array(); $i=0; $check_array = array();
	while($array = mysql_fetch_array($query)) {
		if(!in_array($array['Title'],$check_array)) {
			$check_array[] = $array['Title'];
			$return_array[$i] = newsFormat($array,$array['Section'],'excerpt');
			$i++;
		}
	}
	$output_array = array(); $i=0;
	foreach($return_array as $rss_array) {
		$output_array[$i]['title'] = $rss_array['title'];
		$output_array[$i]['content'] = $rss_array['excerpt'];
		$output_array[$i]['link'] = 'http://2006.geekinthepark.co.uk'.$rss_array['permalink'];
		$output_array[$i]['id'] = $rss_array['atom-id'];
		$output_array[$i]['author']['name'] = $rss_array['author']['full-name'];
		$output_array[$i]['author']['link'] = $g_company_domain.$rss_array['author']['profile'];
		$output_array[$i]['updated']['iso'] = $rss_array['updated']['iso'];
		$output_array[$i]['published']['iso'] = $rss_array['created']['iso'];
		$output_array[$i]['published']['rfc'] = $rss_array['created']['rfc'];
		$i++;
	}
	return $output_array;
}



/* actual news feeds */
function create_feed($file_array,$array,$type) {
	global $g_company_domain;
	global $charset;
	global $lang;
	global $mime;
	
	//echo '<pre>'; print_r($file_array); echo '</pre>';
	
	$xml_body_rss = ''; $xml_body_atom = '';
	foreach($array as $rss) {
		$xml_body_atom .= "\t".'<entry>'."\n";
		$xml_body_atom .= "\t\t".'<title type="text">'.$rss['title'].'</title>'."\n";
		$xml_body_atom .= "\t\t".'<content type="html"><![CDATA['.$rss['content'].']]></content>'."\n";
		$xml_body_atom .= "\t\t".'<link rel="alternate" href="http://2006.geekinthepark.co.uk'.$rss['link'].'" type="'.$mime.'" hreflang="'.$lang.'" />'."\n";
		$xml_body_atom .= "\t\t".'<id>'.$rss['id'].'</id>'."\n";
		$xml_body_atom .= "\t\t".'<updated>'.$rss['updated']['iso'].'</updated>'."\n";
		$xml_body_atom .= "\t\t".'<published>'.$rss['published']['iso'].'</published>'."\n";
		$xml_body_atom .= "\t\t".'<author>'."\n";
  		$xml_body_atom .= "\t\t\t".'<name>'.$rss['author']['name'].'</name>'."\n";
		if(!empty($rss['author']['link'])) $xml_body_atom .= "\t\t\t".'<uri>'.htmlentities($rss['author']['link']).'</uri>'."\n";
		$xml_body_atom .= "\t\t".'</author>'."\n";
		$xml_body_atom .= "\t".'</entry>'."\n";
		
		$xml_body_rss .= "\t".'<item>'."\n";
		$xml_body_rss .= "\t\t".'<title>'.$rss['title'].'</title>'."\n";
		$xml_body_rss .= "\t\t".'<link>'.$g_company_domain.$rss['link'].'</link>'."\n";
		$xml_body_rss .= "\t\t".'<description><![CDATA['.$rss['content'].']]></description>'."\n";
		$xml_body_rss .= "\t\t".'<pubDate>'.$rss['published']['rfc'].'</pubDate>'."\n";
		$xml_body_rss .= "\t\t".'<guid isPermaLink="true">'.$g_company_domain.$rss['link'].'</guid>'."\n";
		$xml_body_rss .= "\t\t".'<dc:creator>'.$rss['author']['name'].'</dc:creator>'."\n";
		$xml_body_rss .= "\t".'</item>'."\n";
	}
	
	if(empty($rss['updated']) || empty($rss['updated']['iso']) || empty($xml_body_atom) || empty($xml_body_rss)) return false;
	
/* atom
============================================================================================================= */
	$type_atom = $type.'-atom';
	if(empty($file_array[$type_atom]['path'])) return false;
	$file_atom = $file_array[$type_atom]['path'].$file_array[$type_atom]['file'];
	$xslt_atom = str_replace('.xml','.xsl',$file_array[$type_atom]['path'].$file_array[$type_atom]['file']);
	
	$xslt_output_atom = "\n".'<?xml-stylesheet type="text/xsl" href="'.$xslt_atom.'"?>';
	$xslt_output_atom = '';
	
	$xml_file_atom = '<?xml version="1.0" encoding="'.$charset.'"?>'.$xslt_output_atom.'	
<feed xmlns="http://www.w3.org/2005/Atom" xml:lang="'.$lang.'"'."\n\t".'xmlns:slash="http://purl.org/rss/1.0/modules/slash/"'."\n\t".'xmlns:dc="http://purl.org/dc/elements/1.1/">
	<title type="text">Geek in the Park 2006</title>
	<link rel="alternate" type="'.$mime.'" href="http://www.geekinthepark.co.uk" />
	<link rel="self" type="'.$file_array[$type_atom]['type'].'" href="http://www.geekinthepark.co.uk'.$file_array[$type_atom]['path'].$file_array[$type_atom]['file'].'" />
	<updated>'.$rss['updated']['iso'].'</updated>
	<author>
		<name>trovster</name>
		<uri>http://www.geekinthepark.co.uk/</uri>
	</author>
	<rights>© trovster and the Multipack</rights>
	<id>http://www.geekinthepark.co.uk</id>
	<icon>http://www.geekinthepark.co.uk/favicon.ico</icon>'."\n"
	.$xml_body_atom.'
</feed>';

/* rss
============================================================================================================= */
	$type_rss = $type.'-rss';
	if(empty($file_array[$type_rss]['path'])) return false;
	$file_rss = $file_array[$type_rss]['path'].$file_array[$type_rss]['file'];
	$xslt_rss = str_replace('.xml','.xsl',$file_array[$type_rss]['path'].$file_array[$type_rss]['file']);
	
	$xslt_output_rss = "\n".'<?xml-stylesheet type="text/xsl" href="'.$xslt_rss.'"?>';
	$xslt_output_rss = '';
	
	$xml_file_rss = '<?xml version="1.0" encoding="'.$charset.'"?>'.$xslt_output_rss.'	
<rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/">
<channel>
	<title>Geek in the Park 2006</title>
	<link>http://www.geekinthepark.co.uk</link>
	<description>'.$file_array[$type_rss]['title'].'</description>
	<link rel="alternate" type="'.$mime.'" href="http://www.geekinthepark.co.uk" />
	<link rel="self" type="'.$file_array[$type_rss]['type'].'" href="http://www.geekinthepark.co.uk'.$file_array[$type_rss]['path'].$file_array[$type_rss]['file'].'" />
	<language>'.$lang.'</language>
	<ttl>300</ttl>
'.$xml_body_rss.'
</channel>
</rss>';

/* output the files
============================================================================================================= */
	mkdirr($_SERVER['DOCUMENT_ROOT'].$file_array[$type_atom]['path']);
	mkdirr($_SERVER['DOCUMENT_ROOT'].$file_array[$type_rss]['path']);
	
	$filepointer = fopen($_SERVER['DOCUMENT_ROOT'].$file_atom, 'w');
	fputs($filepointer, $xml_file_atom);
	fclose($filepointer);
	
	$filepointer = fopen($_SERVER['DOCUMENT_ROOT'].$file_rss, 'w');
	fputs($filepointer, $xml_file_rss);
	fclose($filepointer);
}

?>