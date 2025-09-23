$(document).ready(function() {
	$('body').addClass('js');
	
	$('input[@type=submit]').wrap('<div class="fix"></div>').hover(
		function(){$(this).parent().addClass('hover');},
		function(){$(this).parent().removeClass('hover');}
	).focus(function(){$(this).parent().addClass('hover');}).blur(function(){$(this).parent().removeClass('hover');});
	
	function newsletter_error($email,$email_label,error_text,error_type) {
		$email.parents('div').addClass('error');
		if(!$email_label.next().is('strong')) {
			// add the error message after the label.
			var $email_error = $('<strong></strong>').addClass('error-message').addClass(error_type.toLowerCase()).html(error_text);
			$email_error.insertAfter($email_label).before(' ');
		}
		else $email_label.next('strong').removeClass().addClass('error-message').addClass(error_type.toLowerCase()).html(error_text);
	}
	var $newsletter = $('#newsletter');
	$('form', $newsletter).submit(function() {
		var $newsletter_form = $(this);
		var $email = $('#gitp-2008-email-address', $newsletter_form);
		var $email_label = $email.prev('p').find('label');
		
		if($.trim($email.val()).match(/^\s*[-\w\d.]+@(?:[-a-z\d]+\.)+[a-z]{2,6}\s*$/i)) {
			// we've got a valid email address
			// send the request to the server
			$.ajax({
				type: 'POST',
				url: '/xml/requests/newsletter_insert.php',
				data: $newsletter_form.serialize(),
				dataType: 'xml',
				success: function(data) {
					var return_type = $('type',data).text();
					var return_text = $('response',data).text();
					
					if(return_type=='success') {
						$newsletter_form.slideUp(function(){
							$newsletter.append(return_text).hide().slideDown(function(){
								// now animate the text
								$('> p:last-child',$newsletter).animate({color:'#448800'},500).wait(3).then.animate({color:'#000000'},500);
							});
						}).next('p.note').hide();
					}
					else {
						newsletter_error($email,$email_label,return_text,return_type);
					}
				},
				error: function(XMLHttpRequest, text_status, error_thrown) {
					// typically only one of text_status or error_thrown will have info
					this; // the options for this ajax request
				},
				complete: function(XMLHttpRequest, text_status) {
					this; // the options for this ajax request
				}
			});
		}
		else if($.trim($email.val())==='') {
			// email address is missing...
			var error_text = 'Remember – fill in your email address&nbsp;first!';
			var error_type = 'missing';
			newsletter_error($email,$email_label,error_text,error_type);
		}
		else {
			// invalid email address
			var error_text = 'Sorry, the email address you have provided seems to be incorrect. Please try&nbsp;again.';
			var error_type = 'invalid';
			newsletter_error($email,$email_label,error_text,error_type);
		}
		return false; // stop the form from submitting
	});
	
	
	// http://24ways.org/2007/unobtrusively-mapping-microformats-with-jquery
	var $map = $('<div></div>').attr('id','get-there-map').insertAfter('#get-there h2');

	var mapstraction = new Mapstraction('get-there-map','google');
	mapstraction.setCenterAndZoom(new LatLonPoint(52.290068, -1.53343),15);
	mapstraction.addControls({zoom: 'small', map_type: true});

	$('.adr.map').each(function(){
		var longitude = $(this).find('.geo span.longitude').text();
		var latitude = $(this).find('.geo span.latitude').text();
		var venue = $(this).find('strong.venue').text();
		
		// create a new marker and add it to the map
		var position = new LatLonPoint(latitude,longitude);
		var marker = new Marker(position);
		marker.setInfoBubble(venue);
		mapstraction.addMarker(marker);
	})
});