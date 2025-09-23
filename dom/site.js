if(typeof jQuery != 'undefined') {
	jQuery(function($) {
		
		if($.fn.scrollTo) {
			$('#navigation a').click(function(){
				var $clicked = $(this);
				var scroll_id = $clicked.attr('href').replace('/','');
				var $scrollto = $(scroll_id);
				$clicked.blur();
				$.scrollTo($scrollto, 'normal', {
					'onAfter' : function(){
						window.location.hash = scroll_id;
					}
					//'offset' : -20
				});
				return false;
			});
		}
		
		AudioPlayer.setup('/dom/audio-player/player.swf', {  
			'width' : 300,
			'leftbg' : 'dddddd'
		});
		
		$('p.audio a').each(function(i){
			$a = $(this);
			$p = $a.parents('div.vcard:first');
			AudioPlayer.embed($a.parent().attr('id'), {  
				soundFile: $a.attr('href'),
				titles: $p.find('h3').text(),
				artists: $p.find('h4').text(),
				autostart: 'no',
				loop: 'no'
			});
		});
		
	});
}