'use strict';

/*global window, document, console, jQuery, Locale */

jQuery.noConflict();

/**
 * @desc Create the main application which sets up the fire events
 */
var App = (function (App, Locale, $) {

	App	= {
		util:	{
			page:		{},
			validate:	{},
			rpc:		{},
			debug:		{
				log: function () {
					window.log.history = window.log.history || [];
					window.log.history.push(arguments);
					if (this.console) {
						console.log(Array.prototype.slice.call(arguments));
					}
				}
			}
		},
		lang:		Locale,
		options:	{},
		page:		{},
		common:		{}
	};

	App.util.array = {
		pop: function (arr) {
			var b = arr[arr.length-1];
			arr.length--;
			return b;
		},
		push: function (arr) {
			for (var i = 0, b = arr.length, a = arguments, l = a.length; i<l; i++) {
				arr[b+i] = a[i];
			}
			return arr.length;
		},
		shift: function(arr) {
			for (var i = 0, b = arr[0], l = arr.length-1; i<l; i++) {
				arr[i] = arr[i+1];
			}
			arr.length--;
			return b;
		},
		shuffle: function (arr, b) {
			var i = arr.length, j, t;
			while (i) {
				j = Math.floor((i--) * Math.random());
				t = b && typeof arr[i].shuffle!=='undefined' ? arr[i].shuffle() : arr[i];
				arr[i] = arr[j];
				arr[j] = t;
			}
			return arr;
		},
		sum: function (arr) {
			var i, s, total;
			for (i = 0, s = 0, total = arr.length; i < total; i++) {
				s += (typeof arr[i] === 'number') ? arr[i] : 0;
			}
			return parseInt(s, 10);
		},
		random: function(arr, r) {
			var i = 0, l = arr.length;
			if (!r) {
				r = arr.length;
			} else if (r > 0) {
				r = r % l;
			} else {
				i = r; r = l + r % l;
			}
			return arr[Math.floor(r * Math.random() - i)];
		}
	};

	App.util.object = {
		clone: function (obj) {
			var newObj = (obj instanceof Array) ? [] : {};
			for (i in obj) {
				if (i == 'clone') {
					continue;
				}
				if (obj[i] && typeof obj[i] === 'object') {
					newObj[i] = App.util.object.clone(obj[i]);
				}
				else {
					newObj[i] = obj[i];
				}
			}
			return newObj;
		}
	};

	App.util.string = {
		trim: function (string) {
			return string.replace(/^\s+|\s+$/g, "");
		},
		toCamelCase: function (string) {
			var s = App.util.string.trim(string);
			return (/\S[A-Z]/.test(s)) ?
				s.replace(/(.)([A-Z])/g, function (t, a, b) {
					return a + ' ' + b.toLowerCase();
				}) :
				s.replace(/([\ \-])([a-z])/g, function (t, a, b) {
					return b.toUpperCase();
				});
		}
	};

	App.util.validate = {
		regex: function (string, regex) {
			return regex.test(string);
		},
		email: function (string) {
			return App.util.validate.regex(string, "/^(?!\.)[-+_a-z0-9.]++(?<!\.)@(?![-.])[-a-z0-9.]+(?<!\.)\.[a-z]{2,6}$/");
		},
		postcode: function (string) {
			return App.util.validate.regex(string, "/^([A-PR-UWYZ]([0-9]{1,2}|([A-HK-Y][0-9]|[A-HK-Y][0-9]([0-9]|[ABEHMNPRV-Y]))|[0-9][A-HJKS-UW])\ [0-9][ABD-HJLNP-UW-Z]{2}|(GIR\ 0AA)|(SAN\ TA1)|(BFPO\ (C\/O\ )?[0-9]{1,4})|((ASCN|BBND|[BFS]IQQ|PCRN|STHL|TDCU|TKCA)\ 1ZZ))$/");
		},
		notEmpty: function (string) {
			return App.util.string.trim(string).length > 0;
		},
		isNumber: function (number) {
			return !isNan(number);
		},
		isInt: function (number) {
			return false; // @ todo
		},
		isAlphaNumeric: function (string, whitespace) {
			whitespace = Boolean(whitespace);
			return false; // @ todo
		},
		range: function (value, max, min) {
			min = (typeof min === 'integer') ? min : 0;
			return value >= min && value <= max;
		}
	};

	App.util.page.fire = function (Pages, func, funcname, args) {
		funcname = (funcname === undefined) ? 'init' : App.util.string.toCamelCase(funcname);

		if (func !== '' && Pages[func] && typeof Pages[func][funcname] === 'function') {
			Pages[func][funcname](args);
		}
	};

	App.util.page.start = function (Pages) {
		App.util.page.fire(Pages, 'common');

		$.each(document.body.className.split(/\s+/), function (i, className) {
			var classParts;

			App.util.page.fire(Pages, className);

			classParts = className.match(/([a-z0-9]+)-(.*)/i);
			if (classParts !== null && classParts.length === 3) {
				App.util.page.fire(Pages, classParts[1], classParts[2]);
			}
		});

		App.util.page.fire(Pages, 'common', 'finalize');
	};

	return App;

}(typeof App === 'object' ? App : {}, typeof Locale === 'object' ? Locale : {}, jQuery));

// set log to shorthand
window.log = window.debug = App.util.debug.log;