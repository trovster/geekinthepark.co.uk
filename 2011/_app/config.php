<?php
return array(
	'id'			=> '2011-geekinthepark-co-uk', // id on the body
	'siteName'		=> 'Geek in the Park 2011',
	'title'			=> 'Geek in the Park 2011 — join us for a relaxing picnic & an evening of illuminating talks by web industry leaders.', // appears in the <title>
	'baseURL'		=> ($environment === 'live') ? '/' : '/',

	'metaDescription'	=> 'Join us on Saturday 13th August 2011 for a relaxing picnic & an evening of illuminating talks by Andrew Disley, Relly Annett-Baker, James Willock and Paul Lloyd.',
	'metaKeywords'		=> 'geek in the park, picnic, Andrew Disley, Relly Annett-Baker, James Willock, Paul Lloyd, Content is a Murderous Robot, The Web Native Designer, Brain Science not Rocket Surgery, multipack, web development, internet, leamington spa, warwickshire',

	'analyticsCode'	=> 'UA-21224754-2',

	'path'			=> '/../_views/',
	'fragment'		=> array('index'), // the default page
	'class'			=> array(),
	'javascript'	=> array(
		//'/js/jquery/1.6.1.js', // loaded in template directly
		//'http://use.typekit.com/zmj8ynz.js',
		'http://platform.twitter.com/anywhere.js?id=kwpxO6SYdsshuenQIBAQ',
		'http://platform.twitter.com/widgets.js',
		'/js/app.js?v=1',
		'/js/site.js?v=1',
	),
	'css'			=> array(
		'/css/normalize.css',
		'/css/screen.css?v20110707',
	),
);