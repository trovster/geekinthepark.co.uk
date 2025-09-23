'use strict';

/*global window, document, console, jQuery, FORMALIZE, App:true, Locale, twttr */

/**
 * @desc Specific application options
 */
App = (function (App, $) {

	App.options = $.extend({}, App.options, {
		timeout: [],
		className: {
			active:		'active',
			hover:		'hover'
		}
	});

	return App;

}(typeof App === 'object' ? App : {}, jQuery));


/**
 * @desc Specific application page autoload methods
 */
App = (function (App, $) {

	App.page = $.extend({}, App.page, {
		common: {
			init: function () {},
			finalize: function () {
				if (typeof twttr !== 'undefined') {
					twttr.anywhere(function (twitter) {
						twitter('[data-twitter], a[href^="http://twitter.com/"]').hovercards({
							username: function (node) {
								var $node	= $(node),
									$link	= $node.closest('a[href^="http://twitter.com/"]'),
									$data	= $node.closest('[data-twitter]'),
									href	= $link.add($data).attr('href');
									
								return $link.length > 0 ? href.slice(href.lastIndexOf('/') + 1) : $data.data('twitter');
							}
						});
					});
				}
			}
		},

		index: {
			init: function () {}
		},
		
		location: {
			init: function () {
				var osmMapType,
					map;

				if ($.fn.googleMap) {
					if (typeof google !== 'undefined') {
						osmMapType = new google.maps.ImageMapType({
							getTileUrl: function(coord, zoom) {
								return "http://tile.openstreetmap.org/" + zoom + "/" + coord.x + "/" + coord.y + ".png";
							},
							tileSize:	new google.maps.Size(256, 256),
							isPng:		true,
							alt:		'OpenStreetMap layer',
							name:		'OpenStreetMap',
							maxZoom:	19
						});
					}
					
					$('img.map').googleMap({
						scrollwheel:		false,
						mapTypeId:			'OSM',
						panControl:			true,
						zoomControl:		true,
						overviewMapControl: true,
						mapTypeControl:		true,
						zoomControlOptions: {
							style: google.maps.ZoomControlStyle.LARGE
						},
						mapTypeControlOptions: {
							mapTypeIds:	['OSM', google.maps.MapTypeId.ROADMAP, google.maps.MapTypeId.SATELLITE],
							style:		google.maps.MapTypeControlStyle.DEFAULT
						}
					});
					map = $('div.map').data('map');
					map.mapTypes.set('OSM', osmMapType);

				}
			}
		}
	});

	return App;

}(typeof App === 'object' ? App : {}, jQuery));


/**
 * @desc Start the application
 */
if (typeof jQuery !== 'undefined') {
	(function (App, $) {
		$(document).ready(function () {
			App.util.page.start(App.page);
		});
	}(typeof App === 'object' ? App : {}, jQuery));
}