<?php

class Map {

	protected $_markers = array(),
			  $_height = 400, $_width = 400,
			  $_zoom = 11, $_sensor = 'false', $_maptype = 'roadmap',
			  $_center = '',
			  $_alt = '', $_title = '', $_src = '';

	/**
	* __construct()
	* @param string
	* @param array
	*/
	public function __construct($options = array()) {
		foreach($options as $key => $value) {
			$this->$key = $value;
		}
		return $this;
	}

	/**
	* __set()
	* @return mixed
	*/
	public function __set($key, $value) {
		if(method_exists($this, 'set' . ucfirst($key))) {
			return $this->{'set' . ucfirst($key)}($value);
		}
		elseif(isset($this->{$key})) {
			$this->{$key} = $value;
		}
		return $this;
	}

	/**
	* __get()
	* @return mixed
	*/
	public function __get($key) {
		if(method_exists($this, 'get' . ucfirst($key))) {
			return $this->{'get' . ucfirst($key)}();
		}
		elseif(isset($this->{$key})) {
			return $this->{$key};
		}
		return null;
	}

	public function setMarker($latitude, $longitude, $label, $title) {
		$label = substr(ucfirst($label), 0, 1);
		$this->_markers[] = compact('latitude', 'longitude', 'label', 'title');
		return $this;
	}

	public function getMarkers() {
		return $this->_markers;
	}

	public function setHeight($height) {
		$this->_height = (int) $height;
		return $this;
	}

	public function getHeight() {
		return (int) $this->_height;
	}

	public function setWidth($width) {
		$this->_width = (int) $width;
		return $this;
	}

	public function getWidth() {
		return (int) $this->_width;
	}

	public function setAlt($alt) {
		$this->_alt = (string) $alt;
		return $this;
	}

	public function getAlt() {
		return (string) $this->_alt;
	}

	public function setTitle($title) {
		$this->_title = (string) $title;
		return $this;
	}

	public function getTitle() {
		return (string) $this->_title;
	}

	public function setZoom($zoom) {
		$this->_zoom = (int) $zoom;
		return $this;
	}

	public function getZoom() {
		return (int) $this->_zoom;
	}

	public function setSensor($sensor) {
		$this->_sensor = (string) $sensor;
		return $this;
	}

	public function getSensor() {
		return (string) $this->_sensor;
	}

	public function setMaptype($maptype) {
		$this->_maptype = (string) $maptype;
		return $this;
	}

	public function getMaptype() {
		return (string) $this->_maptype;
	}

	public function getCenter() {
		// calculate the center based on the markers
		$total		= count($this->_markers);
		$latitudes	= array_map(array($this, '_getLatitude'), $this->_markers);
		$longitudes	= array_map(array($this, '_getLongitude'), $this->_markers);
		$center		= array(
			array_sum($latitudes) / $total,
			array_sum($longitudes) / $total
		);

		$this->_center = implode(',', $center);
		return (string) $this->_center;
	}

	public function getSrc() {
		$markerDelimiter = '&amp;markers=';
		$query	= array(
			'center'	=> $this->center,
			'zoom'		=> $this->zoom,
			'size'		=> $this->width . 'x' . $this->height,
			'maptype'	=> $this->_maptype,
			'sensor'	=> $this->sensor,
		);
		$queryString = self::_query($query);
		
		$markers = array();
		foreach($this->_markers as $marker) {
			$q = array(
				'size'	=> 'normal',
				'label'	=> $marker['label'],
				'title'	=> $marker['title'],
			);
			$markers[] = self::_query($q, '|', ':') . '|' . implode(',', array($marker['latitude'], $marker['longitude']));
		}
		$queryStringMarker = $markerDelimiter . implode($markerDelimiter, $markers);

		return 'http://maps.google.com/maps/api/staticmap?' . $queryString . $queryStringMarker;
	}

	public function attrs() {
		return array(
			'height'	=> $this->height,
			'width'		=> $this->width,
			'src'		=> $this->src,
			'alt'		=> $this->alt,
			'title'		=> $this->title,
			'class'		=> array('map')
		);
	}

	private static function _query($array, $delimiter = '&amp;', $seperator = '=', $e = false) {
		$return = array();

		if(!is_array($array)) {
			return '';
		}

		foreach($array as $k => $v) {
			$return[] = ($e === true ? urlencode($k) : $k) . $seperator . ($e === true ? urlencode($v) : $v);
		}

		return implode($delimiter, $return);
	}

	private static function _getLatitude($array) {
		return $array['latitude'];
	}

	private static function _getLongitude($array) {
		return $array['longitude'];
	}
}