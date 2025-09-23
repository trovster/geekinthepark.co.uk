<?php

class Template {
	protected $_request,
			  $_data = array(),
			  $_class = array(),
			  $_path = './views/',
			  $_error = false,
			  $_fragment = 'index/index',
			  $_header = '_template/header',
			  $_footer = '_template/footer',
			  $_extension = 'phtml',
			  $_baseURL = '/',
			  $_javascript, $_css;

	/**
	* __construct()
	* @param string
	* @param array
	* @param string
	*/
	public function __construct($request, $options = array(), $pathOffset = NULL) {
		foreach($options as $key => $value) {
			if(method_exists($this, 'set' . ucfirst($key))) {
				$this->{'set' . ucfirst($key)}($value);
			}
			else {
				$this->{$key} = $value;
			}
		}
		$this->request($request, $pathOffset);
		$this->_template = $this;
	}

	/**
	* isAjax()
	* @return boolean
	*/
	public function isAjax() {
		return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';
	}

	/**
	* request()
	* @param string
	* @param string
	* @return object
	*/
	public function request($request, $pathOffset = NULL) {
		$this->_request		= str_replace('?' . $_SERVER['QUERY_STRING'], '', $request);
		$this->_request 	= (string) str_replace('/index.php', '', $this->_request);
		$this->_request 	= (string) str_replace('/_index.php', '', $this->_request);
		$this->_request 	= (string) trim($this->_request, '/');
		$this->_request 	= (string) ltrim($this->_request, $pathOffset);
		$this->_params		= array_filter(explode('/', $this->_request));
		$this->_class		= array_merge($this->_params, $this->_class);
		$this->_class[]		= implode('-', $this->_params);

		if(count($this->_params) === 1) {
			$params = $this->_params;
			$this->_class[] = array_pop($params) . '-index';
		}

		if(empty($this->_request) && empty($this->_params)) {
			$this->_class[] = 'homepage';
			return $this;
		}

		return $this->setFragment($this->_params);
	}

	/**
	* __get()
	* @param string
	* @param string
	* @return void
	*/
	public function __set($key, $value) {
	   $this->_data[$key] = $value;
	}

	/**
	* __get()
	* @param string
	* @return string
	*/
	public function __get($key) {
	   return $this->_data[$key];
	}

	/**
	* __isset()
	* @param string
	* @return string
	*/
	public function __isset($key) {
	   return isset($this->_data[$key]);
	}

	/**
	* getRequest()
	* @return string
	*/
	public function getRequest() {
		return $this->_request;
	}

	/**
	* getJavaScript()
	* @return string
	*/
	public function getJavaScript() {
		return $this->_javascript;
	}

	/**
	* setJavaScript()
	* @param array
	* @return object
	*/
	public function setJavaScript($array) {
		$this->_javascript = (array) $array;
		return $this;
	}

	/**
	* addJavaScriptPlugin()
	* @param string|array
	* @return object
	*/
	public function addJavaScriptPlugin($file) {
		$js = $this->_javascript;

		$file	= !is_array($file) ? array($file) : $file;
		$siteJs	= array_pop($js);
		$appJs	= array_pop($js);
		$js		= array_merge($js, $file, array($appJs, $siteJs));

		return $this->setJavaScript($js);
	}

	/**
	* getCss()
	* @return string
	*/
	public function getCss() {
		return $this->_css;
	}

	/**
	* setCss()
	* @param array
	* @return object
	*/
	public function setCss($array) {
		$this->_css = (array) $array;
		return $this;
	}

	/**
	* getParams()
	* @return array
	*/
	public function getParams() {
		return $this->_params;
	}

	/**
	* getPath()
	* @return string
	*/
	public function getPath() {
		return (string) realpath(dirname(__FILE__) . $this->_path) . '/';
	}

	/**
	* setBaseURL()
	* @param string
	* @return object
	*/
	public function setBaseURL($baseURL) {
		$this->_baseURL			= $baseURL;
		$this->_data['baseURL']	= $baseURL;
		return $this;
	}

	/**
	* getBaseURL()
	* @return string
	*/
	public function getBaseURL() {
		return (string) $this->_baseURL;
	}

	/**
	* setPath()
	* @param string
	* @return object
	*/
	public function setPath($path) {
		$this->_path = $path;
		return $this;
	}


	/**
	* getFragment()
	* @return string
	*/
	public function getFragment() {
		return $this->_fragment;
	}

	/**
	* setFragment()
	* @param string|array
	* @return object
	*/
	public function setFragment($fragment) {
		if(is_array($fragment)) {
			if(count($fragment) === 1) {
				$fragment[] = 'index'; // default folder/index
			}
			$fragment = implode('/', $fragment);
		}

		$this->_fragment = (string) $fragment;
		return $this;
	}

	/**
	* setHeader()
	* @param string
	* @return object
	*/
	public function setHeader($fragment) {
		$this->_header = (string) $fragment;
		return $this;
	}

	/**
	* setFooter()
	* @param string
	* @return object
	*/
	public function setFooter($fragment) {
		$this->_footer = (string) $fragment;
		return $this;
	}

	/**
	* getError()
	* @return string
	*/
	public function getError() {
		return $this->_error;
	}

	/**
	* isError()
	* @return boolean
	*/
	public function isError() {
		return (boolean) $this->_error;
	}

	/**
	* setError()
	* @param boolean
	* @return object
	*/
	public function setError($error) {
		$this->_error = $error;
		return $this;
	}

	/**
	* render()
	* @param string
	* @param array
	* @param boolean
	* @return text
	*/
	public function render($fragment, array $data = array(), $suffix = true, $template = true) {
		$view		= $this->getPath() . $fragment;
		$suffix		= $this->isError() ? false : $suffix;

		if($this->isAjax()) {
			$view .= $suffix ? '.json' : '';
			$template = false;
			if(strpos($fragment, '_template') !== false) {
				return '';
			}
		}
		
		switch(substr($this->_request, strrpos($this->_request, '.'))) {
			case '.xml':
				$view .= $suffix ? '.xml' : '';
				$template = false;
				break;
		}

		if($template === false && strpos($fragment, '_template') !== false) {
			return '';
		}

		$view .= '.' . $this->_extension;

		if(file_exists($view)) {
			extract(array_merge($this->_data, $data));
			$javascript	= $this->getJavaScript();
			$stylesheet	= $this->getCss();
			$class		= array_merge($this->_class, $class);
			$section	= substr($this->getFragment(), 0, strpos($this->getFragment(), '/'));

			// active state on the navigation
			if(isset($navigation) && isset($navigation[$section])) {
				// add active class
				if(!isset($navigation[$section]['attr'])) {
					$navigation[$section]['attr'] = array('class' => array());
				}
				elseif(!isset($navigation[$section]['attr']['class'])) {
					$navigation[$section]['attr']['class'] = array();
				}
				elseif(!is_array($navigation[$section]['attr']['class'])) {
					$navigation[$section]['attr']['class'] = array($navigation[$section]['attr']['class']);
				}
				$navigation[$section]['attr']['class'][] = 'active';
			}

			ob_start();
			include $view;
			return ob_get_clean();
		}
		else {
			throw new Exception('Fragment ' . $view. ' not found.');
		}
	}

	/**
	* output()
	* @return text
	*/
	public function output() {		
		if($this->_error !== false) {
			switch($this->_error) {
				case '500':
				case '404':
				default:
					header('HTTP/1.0 404 Not Found');
					$this->setFragment('_error/404')->class = array('error', 'error-404');
					break;
			}
		}

		// custom headers
		switch(substr($this->_request, strrpos($this->_request, '.'))) {
			case '.xml':
				header('content-type: text/xml');
				break;
		}

		return $this->render($this->_header) .
			   $this->render($this->_fragment) .
			   $this->render($this->_footer);
	}

	/**
	* link()
	* @param text
	* @return text
	*/
	public function link($link) {
		return $this->_baseURL . $link;
	}
}