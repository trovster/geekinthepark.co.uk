<?php
function sponsorsUl($sponsor) {
	$sponsor['text']	= img($sponsor['logo']);
	return $sponsor;
}

return array(
	'campaignmonitor' => array(
		'text'		=> 'Campaign Monitor',
		'href'		=> 'http://www.campaignmonitor.com',
		'attr'		=> array(
			'id'	=> 'campaign-monitor',
		),
		'link-attr'	=> array(
			'data-twitter'	=> 'campaignmonitor',
		),
		'logo'		=> array(
			'src'		=> '/img/sponsors/campaign-monitor.gif',
			'alt'		=> 'Campaign Monitor',
			'title'		=> 'Email marketing software for web designers',
			'height'	=> '81',
			'width'		=> '315',
		),
	),
	'smashingmag' => array(
		'text'		=> 'Smashing Magazine',
		'href'		=> 'http://www.smashingmagazine.com',
		'attr'		=> array(
			'id'	=> 'smashing-mag',
		),
		'link-attr'	=> array(
			'data-twitter'	=> 'smashingmag',
		),
		'logo'		=> array(
			'src'		=> '/img/sponsors/smashing-mag.gif',
			'alt'		=> 'Smashing Magazine',
			'title'		=> '',
			'height'	=> '81',
			'width'		=> '189',
		),
	),
	'madebysurface' => array(
		'text'		=> 'Surface',
		'href'		=> 'http://www.madebysurface.co.uk',
		'attr'		=> array(
			'id'	=> 'madebysurface',
		),
		'link-attr'	=> array(
			'data-twitter'	=> 'madebysurface',
		),
		'logo'		=> array(
			'src'		=> '/img/sponsors/surface.gif',
			'alt'		=> 'Surface',
			'title'		=> '',
			'height'	=> '81',
			'width'		=> '170',
		),
	),
	'multipack' => array(
		'text'		=> 'Multipack',
		'href'		=> 'http://www.multipack.co.uk',
		'attr'		=> array(
			'id'	=> 'multipack',
		),
		'link-attr'	=> array(
			'data-twitter'	=> 'multipack',
		),
		'logo'		=> array(
			'src'		=> '/img/sponsors/multipack.gif',
			'alt'		=> 'Multipack',
			'title'		=> 'A Community of Web Developers &#38; Designers in Birmingham',
			'height'	=> '81',
			'width'		=> '203',
		),
	),
	'phurix' => array(
		'text'		=> 'Phurix',
		'href'		=> 'http://www.phurix.co.uk',
		'attr'		=> array(
			'id'	=> 'phurix',
		),
		'link-attr'	=> array(
			'data-twitter'	=> 'phurix',
		),
		'logo'		=> array(
			'src'		=> '/img/sponsors/phurix.gif',
			'alt'		=> 'Phurix',
			'title'		=> '',
			'height'	=> '81',
			'width'		=> '158',
		),
	),
);