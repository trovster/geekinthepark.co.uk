/* 
// @name      Fitted Boxes
// @namespace 
// @version   1.0
// @revision  2003.06.13
// @author    Trevor Morris, http://www.trovster.com
// @license 
// @inspired  http://www.digital-web.com/articles/the_pinball_effect/
*/
var g_expanded_clickable_area_className = 'ex_c'; // the container you want to have full-hover/click
var g_expanded_clickable_link_className = 'ex_l';
var g_expanded_clickable_area_className_hover = g_expanded_clickable_area_className+'_hover' // the class applied when hovered
var g_expanded_clickable_body_className = g_expanded_clickable_area_className+'_true' // the class applied to the body, if JavaScript enabled.
var g_expanded_clickable_area_first_link_enabled = false; // no link class name found, should the container fire on the first element?

function expanded_clickable_area() {
	if(!document.createElement || !document.getElementsByTagName || !document.getElementById) return false;
	var expand_array = getElementsByClassName(document,'*',g_expanded_clickable_area_className);
	addClass(document.body,g_expanded_clickable_body_className);
	var expand_array_length = expand_array.length;
	for(i=0; i<expand_array_length; i++) {
		var container = expand_array[i];
		expanded_clickable_related_link(container);
		addEvent(container,'mouseover',expanded_clickable_area_mouseover);
		addEvent(container,'mouseout',expanded_clickable_area_mouseout);
		addEvent(container,'click',expanded_clickable_area_click);
	}
}
function expanded_clickable_area_mouseover(e) {
	var expand_info_array = expanded_clickable_related_link(this);
	if(!expand_info_array) return false;
	addClass(this,g_expanded_clickable_area_className_hover);
	this.title = expand_info_array['element'].title;
	window.status = expand_info_array['element'].href;
}
function expanded_clickable_area_mouseout(e) {
	var expand_info_array = expanded_clickable_related_link(this);
	if(!expand_info_array) return false;
	removeClass(this,g_expanded_clickable_area_className_hover);
	window.status = '';
}
function expanded_clickable_area_click(e) {
	var expand_info_array = expanded_clickable_related_link(this);
	if(expand_info_array && expand_info_array['length']>=1) {
		document.location = expand_info_array['element'].href;
	}
}
function expanded_clickable_related_link(el) {
	var expand_link_array = getElementsByClassName(el,'a',g_expanded_clickable_link_className);
	var expand_link_array_length = expand_link_array.length;
	
	if(expand_link_array_length==0 && g_expanded_clickable_area_first_link_enabled==true) {
		var expand_link_array = el.getElementsByTagName('a');
		var expand_link_array_length = expand_link_array.length;
	}
	
	if(expand_link_array_length>=1) {
		var elementArray = new Array();
		// if we're using first link (not class name), then add the class name to the link
		if(!hasClass(expand_link_array[0],g_expanded_clickable_link_className)) {
			addClass(expand_link_array[0],g_expanded_clickable_link_className);
		}
		elementArray['element'] = expand_link_array[0];
		elementArray['length'] = expand_link_array_length;
		return elementArray;
	}
	else return null
}
addEvent(window,'load',expanded_clickable_area);