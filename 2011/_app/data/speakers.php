<?php
function speakersUl($person) {
	$person['text']	= $person['forename'] . ' ' . $person['surname'];
	$person['photo']['title'] = $person['text'];
	$person['text']	= img($person['photo']);
	return $person;
}
function speakersInline($person) {
	return $person['forename'] . ' ' . $person['surname'];
}

return array(
	'andrew-disley' => array(
		'forename'	=> 'Andrew',
		'surname'	=> 'Disley',
		'twitter'	=> 'andrewdisley',
		'url'		=> 'http://simplified.co.uk',
		'href'		=> $template->link('speakers/andrew-disley'),
		'attr'		=> array(
			'class'	=> array('vcard', 'andrew-disley')
		),
		'link-attr'	=> array(
			'class'	=> array('url'),
			'title'	=> 'Andrew Disley',
		),
		'photo'		=> array(
			'src'		=> '/img/speakers/andrew-disley.thumbnail.jpg',
			'alt'		=> 'Andrew Disley',
			'title'		=> '',
			'height'	=> '150',
			'width'		=> '150',
			'class'		=> array('fn', 'photo'),
			'itemprop'	=> 'image',
		),
		'topic'	=> 'Don’t Forget the Doughnuts',
		'bio'	=> '**Andrew Disley** is a Freelance Front-end Developer from the North with decade of industry experience. He has worked on many high-profile projects and began freelancing in 2008. He recently founded [Need](http://needhq.com/) a service that connects companies and freelancers.',
		'time'	=> '18.00'
	),
	'relly-annett-baker' => array(
		'forename'	=> 'Relly',
		'surname'	=> 'Annett-Baker',
		'twitter'	=> 'RellyAB',
		'url'		=> 'http://rel.ly',
		'href'		=> $template->link('speakers/relly-annett-baker'),
		'attr'		=> array(
			'class'	=> array('vcard', 'relly-annett-baker')
		),
		'link-attr'	=> array(
			'class'	=> array('url'),
			'title'	=> 'Relly Annett- Baker',
		),
		'photo'		=> array(
			'src'		=> '/img/speakers/relly-annett-baker.thumbnail.jpg',
			'alt'		=> 'Relly Annett-Baker',
			'title'		=> '',
			'height'	=> '150',
			'width'		=> '150',
			'class'		=> array('fn', 'photo'),
			'itemprop'	=> 'image',
		),
		'topic'	=> 'Content is a Murderous Robot',
	//	'bio'	=> '**Relly Annett-Baker** lives in the Home Counties with her husband, Paul Annett, and their two small sons. As a result, she thrives on the country air and can be guaranteed to stand on Lego at least once a day. Her principle employment is as live-in domestic staff for two cats but when not being purred into submission she is a content strategist and writer, runs dedicated workshops in-house with companies big and small and continues to procrastinate over the draft of her Five Simple Steps book ‘Content Creation for the Web’ due out in 2011. She’ll get right back to it just after she’s had another cup of tea and checked her RSS feed.',
		'bio'	=> '**Relly Annett-Baker** lives in the Home Counties with her husband, Paul Annett, and their two small sons. Her principle employment is a content strategist and writer, runs dedicated workshops in-house with companies big and small. and continues to procrastinate over the draft of her Five Simple Steps book ‘Content Creation for the Web’ due out in 2011.',
		'time'	=> '20.45'
	),
	'james-willock' => array(
		'forename'	=> 'James',
		'surname'	=> 'Willock',
		'twitter'	=> 'niceguyjames',
		'url'		=> 'http://sleepykyoto.com',
		'href'		=> $template->link('speakers/james-willock'),
		'attr'		=> array(
			'class'	=> array('vcard', 'james-willock')
		),
		'link-attr'	=> array(
			'class'	=> array('url'),
			'title'	=> 'James Willock',
		),
		'photo'		=> array(
			'src'		=> '/img/speakers/james-willock.thumbnail.jpg',
			'alt'		=> 'James Willock',
			'title'		=> '',
			'height'	=> '150',
			'width'		=> '150',
			'class'		=> array('fn', 'photo'),
			'itemprop'	=> 'image',
		),
		'topic'	=> 'Brain Science not Rocket Surgery',
		'bio'	=> '**James Willock** is a designer and hat wearer at Erskine Design. One day plans to unite the Internet under one TLD.',
		'time'	=> '18.45'
	),
	'paul-lloyd' => array(
		'forename'	=> 'Paul',
		'surname'	=> 'Lloyd',
		'twitter'	=> 'paulrobertlloyd',
		'url'		=> 'http://paulrobertlloyd.com',
		'href'		=> $template->link('speakers/paul-lloyd'),
		'attr'		=> array(
			'class'	=> array('vcard', 'paul-lloyd')
		),
		'link-attr'	=> array(
			'class'	=> array('url'),
			'title'	=> 'Paul Lloyd',
		),
		'photo'		=> array(
			'src'		=> '/img/speakers/paul-lloyd.thumbnail.jpg',
			'alt'		=> 'Paul Lloyd',
			'title'		=> '',
			'height'	=> '150',
			'width'		=> '150',
			'class'		=> array('fn', 'photo'),
			'itemprop'	=> 'image',
		),
		'topic'	=> 'The Web Native Designer',
		'bio'	=> '**Paul Lloyd** is a Graphic Designer specialising in interaction design and front-end web development. Having worked for small design agencies in England and burgeoning start-ups in California, he quickly realised which he preferred, and now works for the user experience agency Clearleft in Brighton, England.',
		'time'	=> '20.00'
	),
);