<?php
class Header {
	// initialise variables and provide default values
	var $author;			var $robots;
	var $title;				var $metaDescription;
	var $metaKeywords;		var $revisit;	
	var $stylesheet;		var $className;
	var $dom;				var $email;
	var $heading;			
	var $geoPlaceName;		var $geoRegion;	
	var $geoCountry;		var $geoPosition;
	var $lastUpdated;
		
	// constructor
	function Header() {
		global $g_company_domain;
		global $g_company_name;
		global $g_company_contact_email;
		global $g_company_language;
		global $g_company_title;
		
		global $g_meta_description;
		global $g_meta_keywords;
				
		global $g_geo_placename;
		global $g_geo_county;
		global $g_geo_country;
		global $g_geo_longitude;
		global $g_geo_latitude;
		global $g_geo_nation;
	
		// only need to change once.
		$this->author				= 'Trevor Morris (trovster)';
		$this->robots				= 'index,follow';
		$this->revisit				= '7';
		$this->className			= array('home'); // default is 'home'
	
		$this->stylesheet			= array(
			array('file' => 'branding.css', 'media' => 'screen'),
			array('file' => 'geekinthepark.css', 'media' => 'screen', 'title' => 'Stylesheet for Geek in the Park'),
			array('file' => 'print.css', 'media' => 'print', 'title' => 'Print Stylesheet for Geek in the Park'),
			array('file' => 'handheld.css', 'media' => 'handheld', 'title' => 'Handheld Stylesheet for Geek in the Park')
		);
		
		$this->dom = array('scripts/addEvent.js','scripts/getElementsByClassName.js','scripts/cookies.js','scripts/externalLinks.js','general/general.js','general/forms.js','general/forms_validation.js');
		
		global $sifr;
		if(!empty($sifr) && $sifr==true) {
			// include sifr
			require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/functions/sifr.php');
			$this->dom = array_merge($this->dom,$sifr_dom_array);
			$this->stylesheet = array_merge($this->stylesheet,$sifr_css_array);
		}
		
		$this->siteURL = 'http://2006.geekinthepark.co.uk';
		$this->email = '2006@geekinthepark.co.uk';
		$this->sitename	= 'Geek in the Park 2006';
				
		$this->geoPlaceName	= $g_geo_placename;
		$this->geoRegion = $g_geo_county;
		$this->geoCountryCode	= $g_geo_country;
		$this->geoNation = $g_geo_nation;
		if(!empty($g_geo_latitude) && !empty($g_geo_longitude)) $this->geoPosition = $g_geo_latitude.','.$g_geo_longitude;
				
		$this->title = 'Geek in the Park 2006 - When the geeks come out to play.';
		
		$this->metaDescription = $g_meta_description;
		$this->metaKeywords = $g_meta_keywords;
		$this->lang	= $g_company_language;
	}
	function Display() {
		global $lang; 
		global $lang_attribute;
		if(empty($lang)) $lang = 'en';
		if(empty($lang_attribute)) $lang_attribute = 'lang';
		if(!isset($charset)) $charset = 'utf-8';
		if(!isset($mime)) $mime = 'text/html';

  ?><head profile="http://gmpg.org/xfn/11">
	<!-- site created by... -->
	<meta name="author" <?php echo $lang_attribute.'="'.$lang.'"'; ?> content="<?php echo formatText($this->author); ?>" />
	
	<!-- details about the site... -->
	<meta name="copyright" content="<?php echo formatText($this->sitename); ?>" />
	<?php
	if(isset($this->metaDescription) && !empty($this->metaDescription)) {
		echo '<meta name="description" content="'.formatText($this->metaDescription,'title').'" />'."\n\t";
	}
	if(isset($this->metaKeywords) && is_array($this->metaKeywords)) {
		$metaLengthMax = '128'; $metaLength = 0; $metaWords = '';
		for($i=0; $i<count($this->metaKeywords); $i++) {
			if(strtolower($this->metaKeywords[$i])=='back to the homepage') continue;
			$del = ''; $metaLength += strlen($this->metaKeywords[$i]);
			if($i<(count($this->metaKeywords)-1)) $del = ', ';
			$metaWords .= formatText($this->metaKeywords[$i],'title').$del;
		}
		echo '<meta name="keywords" content="'.strtolower(trim(trim($metaWords),',')).'" />'."\n";
	}
	?>
	<meta name="robots" content="<?php echo formatText($this->robots); ?>" />
	<meta name="revisit-after" content="<?php echo formatText($this->revisit); ?> days" />
	<meta name="language" content="<?php echo formatText($lang); ?>" />	
	<meta http-equiv="content-type" content="<?php echo $mime; ?>; charset=<?php echo $charset; ?>" />
<?php
	if(!empty($this->geoCountryCode)) echo "\t".'<meta name="country" content="'.formatText($this->geoCountryCode).'" />'."\n";

	$dcMeta = "\t".'<!-- http://dublincore.org/documents/1998/09/dces/ -->'."\n";
	$dcMeta .= "\t".'<link rel="schema.DC" href="http://purl.org/DC/elements/1.0/" />'."\n";
	$dcMeta .= "\t".'<meta name="DC.Creator" content="'.formatText($this->sitename).'" />'."\n";
	$dcMeta .= "\t".'<meta name="DC.Publisher" content="'.formatText($this->sitename).'" />'."\n";
	$dcMeta .= "\t".'<meta name="DC.Rights" content="'.formatText($this->sitename).'" />'."\n";
	$dcMeta .= "\t".'<meta name="DC.Date" scheme="ISO8601" content="2006-07-16" />'."\n";
	
	$geoMeta = ''; $tgnMeta = ''; $icbm = '';
	if(validate($this->siteURL,'url')) $dcMeta .= "\t".'<meta name="DC.Identifier" content="'.validate($this->siteURL,'url').'" />'."\n";
	if((!empty($this->geoPlaceName)) || (!empty($this->geoRegion))
	|| (!empty($this->geoCountryCode)) || (!empty($this->geoPosition)))
		$geoMeta .= "\t".'<!-- geo-based meta data - get Greasemap (a greasemonkey script for Firefox) -->'."\n";
	if(isset($this->geoPlaceName) && !empty($this->geoPlaceName)) {
		$geoMeta .= "\t".'<meta name="geo.placename" content="'.formatText($this->geoPlaceName).'" />'."\n";
		$tgnMeta .= "\t".'<meta name="tgn.name" content="'.formatText($this->geoPlaceName).'" />'."\n";
	}
	if(isset($this->geoRegion) && !empty($this->geoRegion)) {
		$geoMeta .= "\t".'<meta name="geo.region" content="'.formatText($this->geoRegion).'" />'."\n";
	}
	if(isset($this->geoCountryCode) && !empty($this->geoCountryCode)) {
		$geoMeta .= "\t".'<meta name="geo.country" content="'.formatText($this->geoCountryCode).'" />'."\n";
		$dcMeta .= "\t".'<meta name="DC.Language" scheme="RFC1766" content="'.$lang.'-'.formatText($this->geoCountryCode).'" />'."\n";
	}
	if(isset($this->geoPosition) && !empty($this->geoPosition)) {
		$geoMeta .= "\t".'<meta name="geo.position" content="'.$this->geoPosition.'" />'."\n";
		
		$icbm .= "\t".'<!-- http://geourl.org/ -->'."\n";
		$icbm .= "\t".'<meta name="ICBM" content="'.$this->geoPosition.'" />'."\n";
	}
	if(!empty($this->geoNation)) {
		$tgnMeta .= "\t".'<meta name="tgn.nation" content="'.formatText($this->geoNation).'" />'."\n";
	}
	
	echo "\n".$geoMeta;
	echo "\n".$icbm;
	echo "\n".$dcMeta;
	echo "\n".$tgnMeta;
	
?>
	
	<!-- title... -->
	<title><?php echo formatText($this->title); ?></title>
	
<?php
	if(isset($this->stylesheet) && !empty($this->stylesheet)) {
		echo "\t".'<!-- stylesheets -->'."\n";
		if(!is_array($this->stylesheet)) $this->stylesheet = array($this->stylesheet);
		
		$script_css_array = array();
		$print_css_array = array();
		$other_css_array = array();
		foreach($this->stylesheet as $stylesheet_array) {
			if(empty($stylesheet_array['file'])) continue;
			elseif(!empty($array['media']) && strtolower($stylesheet_array['media'])=='print') $print_css_array[] = $stylesheet_array;
			elseif(preg_match('#^scripts/#',$stylesheet_array['file'])) $script_css_array[] = $stylesheet_array;
			else $other_css_array[] = $stylesheet_array;
		}
		$this->stylesheet = array_merge($script_css_array,$other_css_array);
		$this->stylesheet = array_merge($this->stylesheet,$print_css_array);
		
		$check_array = array();
		foreach($this->stylesheet as $array) {
			$path = '/css/'; $checkPath = $_SERVER['DOCUMENT_ROOT'];

			$title = '';
			$media = '';
			$stylesheet = '';
			$rel = 'stylesheet';
			
			if(in_array($array['file'],$check_array)) continue;
			else $check_array[] = $array['file'];
			
			if(!empty($array['title'])) 	$title = ' title="'.formatText($array['title']).'"';
			if(!empty($array['file']))		$stylesheet = $array['file'];
			if(!empty($array['media']))		$media = $array['media'];
			if(!empty($array['rel']) && $array['rel']=='alternate') $rel = $array['rel'].' '.$rel;

			if(substr($stylesheet,0,7)=='http://') {
				$path = ''; $checkPath = '';
			}
			else {
				$stylesheet = formatText($stylesheet,'url');
			}
			if(substr($stylesheet,-4,4)!='.css') {
				$stylesheet .= '.css';
			}
			$media = checkStylesheetMedia($media);

			if(is_file($checkPath.$path.htmlentities($stylesheet))) {
				echo "\t".'<link rel="'.$rel.'" href="'.$path.htmlentities($stylesheet).'" type="text/css" media="'.$media.'"'.$title.' />'."\n";
			}
		}
	}
	$ieStyle = array(array('file' => 'ie.css', 'version' => '6'), array('file' => 'ie5.css', 'version' => '5.5'));
	
	if(isset($ieStyle) && is_array($ieStyle)) {
		foreach($ieStyle as $styles) {
			if(substr($styles['file'],-4,4)!='.css') $styles['file'] .= '.css';
			if(is_file($_SERVER['DOCUMENT_ROOT'].'/css/'.$styles['file'])) {
				echo "\t".'<!--[if lte IE '.$styles['version'].']><link rel="stylesheet" type="text/css" href="/css/'.$styles['file'].'" media="screen,projection" /><![endif]-->'."\n";
			}
		}
	}
	
	global $g_filesArray; $i=0; $check_files = array();
	if(isset($g_filesArray) && is_array($g_filesArray)) {
		foreach($g_filesArray as $key => $files) {
			if(substr($files['file'],0,7)=='http://' || is_file($_SERVER['DOCUMENT_ROOT'].$files['path'].$files['file'])) {
				if($i==0) echo "\n\t".'<!-- alternative content in different shapes and forms! -->'."\n";
				$check_files[] = $key;
				if(in_array('latest-news-atom',$check_files) && $key=='latest-news-rss') continue;
				echo "\t".'<link rel="'.$files['rel'].'" type="'.$files['type'].'" title="'.$files['title'].'" href="'.$files['path'].$files['file'].'" />'."\n";
				$i++;
			}
		}
	}
?>
	
	<!-- alternate navigation, for use with assistive technologies... -->
	<link rel="home" href="/" title="<?php echo formatText($this->sitename,'captails').' Homepage'; ?>" />
<?php
	global $domain;
	$favicon = '/favicon.ico';
	if(is_file($_SERVER['DOCUMENT_ROOT'].'/'.$favicon)) {
		echo "\n\t".'<!-- favourite icon... -->'."\n";
		echo "\t".'<link rel="icon" href="'.$favicon.'" type="image/x-icon" />'."\n";
		echo "\t".'<link rel="shortcut icon" href="'.$favicon.'" type="image/x-icon" />'."\n";
	}
	if(isset($this->dom) && !empty($this->dom)) {
		echo "\n\t".'<!-- progessive javascript enhancements... -->'."\n";
		if(isset($this->dom)) {
			$check_dom_array = array();
			if(!is_array($this->dom)) $this->dom = array($this->dom);
			
			$script_dom_array = array();
			$http_dom_array = array();
			$other_dom_array = array();
			foreach($this->dom as $dom) {
				// if starts with scripts
				if(preg_match('#^http://#',$dom)) $http_dom_array[] = $dom;
				elseif(preg_match('#^scripts/#',$dom)) $script_dom_array[] = $dom;
				else $other_dom_array[] = $dom;
			}
			$this->dom = array_merge($http_dom_array,$script_dom_array);
			$this->dom = array_merge($this->dom,$other_dom_array);
			$this->dom = array_unique($this->dom);
			
			foreach($this->dom as $dom) {
				$path = '/dom/'; $checkPath = $_SERVER['DOCUMENT_ROOT'];
				
				if(substr($dom,0,5)=='/dom/') {
					$path = '';
				}
				if(substr($dom,0,7)=='http://') {
					$path = ''; $checkPath = '';
				}
				elseif(substr($dom,-3,3)!='.js') {
					$dom .= '.js';
				}
				if(is_file($checkPath.$path.htmlentities($dom)) || substr($dom,0,7)=='http://') {
					if(!in_array($dom,$check_dom_array)) {
						$check_dom_array[] = $dom; // makes the script output unique.
						echo "\t".'<script src="'.$path.htmlentities($dom).'" type="text/javascript"></script>'."\n";
					}
				}
			}
		}
	}
?>
</head>
<?php
	if(isset($this->className) && !is_array($this->className)) {
		$this->className = array($this->className);
	}
	$bodyClassArray = array(); $moduleClassArray = array(); $layoutClassArray = array();
	for($i=0; $i<count($this->className); $i++) {
		if(strpos($this->className[$i],'module-')!==false) {
			$moduleClassArray[] = $this->className[$i];
		}
		elseif(strpos($this->className[$i],'layout-')!==false) {
			$layoutClassArray[] = $this->className[$i];
		}
		else {
			$bodyClassArray[] = $this->className[$i];
		}
	}
?>

<body<?php echo addAttributes('',trim(str_replace('.','-',$this->siteURL),'http://'),$bodyClassArray); ?>>

<div<?php echo addAttributes('','container',$moduleClassArray); ?>>

<?php 
	global $g_skiplinksArray;
	if(isset($g_skiplinksArray) && is_array($g_skiplinksArray)) {
		echo createList($g_skiplinksArray,'skiplinks');
	}
?>

<div id="branding" class="author vcard">
	<?php
	$branding_attributes = addAttributes('Back to the homepage of '.formatText($this->sitename,'capitals'),'',array('org','fn','url'),array('me'),array('home'),'1');
	echo '<h1><a href="/"'.$branding_attributes.'>'.formatText($this->sitename,'capitals').'</a></h1>'."\n";
	global $g_company_tagline;
	if(!empty($g_company_tagline)) {
		echo "\t".'<p id="branding-strapline"><em class="strapline">'.formatText($g_company_tagline).'</em></p>'."\n";
	}
	?>
<!-- end of div id #brandng -->
</div>

<div<?php echo addAttributes('','content',$layoutClassArray); ?>>
<?php
	if(isset($this->heading) && !empty($this->heading))
		echo "\n\t".'<h2>'.formatText($this->heading,'capitals').'</h2>'."\n";
	}
}
?>