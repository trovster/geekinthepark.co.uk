$(document).ready(function() {
	var $body, $clouds, $about, $kite, $buoy,
		total, ii, move;

	$body 	= $('body').addClass('js');
	$clouds	= $('#clouds');
	$kite	= $('#kite');
	$buoy	= $('#buoy');
	$about	= $('#about');
	
	
	$clouds.jparallax({
		mouseport: $body,
		yparallax: false
	}).find('li').each(function(i, e){
		duration = Math.random() * 3000;
		$(this).animate({opacity: 'toggle'}, duration);
	});
	
	setInterval(function(){
		var distance = Math.random() * 10;
		$buoy.animate({left: "+=" + distance + "px"}, {easing: 'swing', duration: 1000, complete: function(){
			$(this).animate({left: "-=" + distance + "px"}, {easing: 'swing', duration: 1000});
		}});
	}, 3000);
	
	setInterval(function(){
		var distance = Math.random() * 10;
		$kite.animate({right: "+=" + distance + "px"}, {easing: 'swing', duration: 500, complete: function(){
			$(this).animate({right: "-=" + distance + "px"}, {easing: 'swing', duration: 300});
		}});
	}, 1000);
	
});