<?php

class Images {

	protected $_imagePath = '',
			  $_imagePathAbsolute = '',
			  $_images,
			  $_extensions = array('gif','jpg','jpeg','png'),
			  $_total = 0,
			  $_link = false;

	public static $special = array(
		'Is'				=> 'is',
		'A'					=> 'a',
		'The'				=> 'the',
		'Harley Davidson'	=> 'Harley-Davidson'
	);

	/**
	* __construct()
	* @param string
	* @param array
	*/
	public function __construct($options = array()) {
		$this->_set($options);

	}

	/**
	* _set()
	* @return object
	*/
	private function _set($array) {
		foreach($array as $key => $value) {
			if(method_exists($this, 'set' . ucfirst($key))) {
				$this->{'set' . ucfirst($key)}($value);
			}
			else {
				$this->$key = $value;
			}
		}
		return $this;
	}

	/**
	* getImages()
	* @return string
	*/
	public function getImages() {
		if(count($this->_images) === 0) {
			$this->_images	= glob($this->_imagePathAbsolute . '*.jpg');
			$this->_images	= array_map(array('Images', '_imageStripAbsolute'), $this->_images);
			$this->_total	= count($this->_images);
		}
		return $this->_images;
	}

	/**
	* getImagePath()
	* @return string
	*/
	public function getImagePath() {
		return (string) $this->_imagePath;
	}

	/**
	* getTotal()
	* @return int
	*/
	public function getTotal() {
		return (int) $this->_total;
	}

	/**
	* setLink()
	* @return boolean
	*/
	public function setLink($link) {
		$this->_link = (boolean) $link;
		return $this;
	}

	/**
	* output()
	* @return string
	*/
	public function output() {
		$images = '';
		foreach($this->_images as $img) {
			$images .= '<img src="' . $this->_imagePath . $img . '" />';
		}
		return count($this->_images) > 0 ? '<div class="image">' . $images . '</div>' : '';
	}

	public function getArray() {
		return array_map(array($this, '_map'), $this->_images);
	}

	/**
	* setImagePath()
	* @param string
	* @return object
	*/
	public function setImagePath($path) {
		$this->_imagePath = rtrim($path , '/') . '/';
		$this->_imagePathAbsolute = realpath($_SERVER['DOCUMENT_ROOT'] . $this->_imagePath) . '/';
		return $this;
	}

	protected static function _imageStripAbsolute($image) {
		return basename($image);
	}
	
	protected function _map($img) {
		// get the project name and URL
		$info = self::info($this->_imagePath, $img);

		return array(
			'text'	=> img($info['img']),
			'href'	=> $this->_link ? $info['href'] : ''
		);
	}

	protected function _pathinfo($path) {
		if(version_compare(phpversion(), '5.2.0', '<')) {
			$temp = pathinfo($path);
			if($temp['extension']) {
				$temp['filename'] = substr($temp['basename'],0 ,strlen($temp['basename'])-strlen($temp['extension'])-1);
			}
			if(is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
				$temp['size'] = filesize($_SERVER['DOCUMENT_ROOT'].$path);
			}
		}
		else {
			$temp = pathinfo($path);
			if(is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
				$temp['size'] = filesize($_SERVER['DOCUMENT_ROOT'].$path);
			}
		}

		return $temp;
	}

	public function info($path, $file, $section = 'portfolio') {
		$details = self::_pathinfo($path . $file);

		preg_match('/^([0-9]+)_?-?/', $details['basename'], $ids);
		$details['identifier']	= (count($ids) === 2) ? $ids[1] : 0;

		$alt	= self::fileToName($details['filename'], $details['identifier']);
		$url	= array_merge((array) $section, array($alt));
		$href	= (is_numeric($alt) || empty($alt)) ? '#' : url_create($url, true);
		$href	= ($details['identifier'] >= 11 && $details['identifier'] <= 15) ? '' : $href;

		$img = array(
			'src'		=> $details['dirname'] . '/' . $details['basename'],
			'alt'		=> $alt,
			'title'		=> ''
		);

		return compact('img', 'href');
	}

	public static function fileToName($file, $id = 0) {
		$name = preg_replace('#^(' . $id . '_?-?)#', '', $file);
		$name = str_replace(array('-', '_'), array(' ', ' '), $name);
		$name = str_replace('@', ' / ', $name);
		$name = ucwords($name);

		// map any text fixes
		//$name = str_replace(array_keys(self::$special), array_values(self::$special), $name);

		return $name;
	}
}