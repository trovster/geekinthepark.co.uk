<?php

class database implements Iterator, Countable {
	private $position = 0,
			$_data = array();
	
	public $hostname, $username, $password, $database,
		   $connection = '', $result = '', $query = '';

	/**
	* __construct()
	* @param array
	*/
	public function __construct($options = array()) {
		$this->position = 0;
		foreach($options as $key => $value) {
			if(method_exists($this, 'set' . ucfirst($key))) {
				$this->{'set' . ucfirst($key)}($value);
			}
			else {
				$this->{$key} = $value;
			}
		}
	}
	
	public function rewind() {
		$this->position	= 0;
	}

	public function current() {
		mysql_data_seek($this->result, $this->position);
		return mysql_fetch_array($this->result);
	}

	public function key() {
		return $this->position;
	}

	public function next() {
		++$this->position;
	}

	public function valid() {
		return is_array(mysql_fetch_array($this->result));
	}

	public function count() {
		return mysql_num_rows($this->result);
	}

	public function fetch() {
		return mysql_fetch_assoc($this->result);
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
	* getHostname()
	* @return string
	*/
	public function getHostname() {
		return $this->hostname;
	}

	/**
	* setHostname()
	* @param string
	* @return object
	*/
	public function setHostname($string) {
		$this->hostname = (string) $string;
		return $this;
	}

	/**
	* getUsername()
	* @return string
	*/
	public function getUsername() {
		return $this->username;
	}

	/**
	* setUsername()
	* @param string
	* @return object
	*/
	public function setUsername($string) {
		$this->username = (string) $string;
		return $this;
	}

	/**
	* getPassword()
	* @return string
	*/
	public function getPassword() {
		return $this->password;
	}

	/**
	* setPassword()
	* @param string
	* @return object
	*/
	public function setPassword($string) {
		$this->password = (string) $string;
		return $this;
	}

	/**
	* getDatabase()
	* @return string
	*/
	public function getDatabase() {
		return $this->database;
	}

	/**
	* setDatabase()
	* @param string
	* @return object
	*/
	public function setDatabase($string) {
		$this->database = (string) $string;
		return $this;
	}

	public function connect() {
		$this->connection = @mysql_connect($this->hostname, $this->username, $this->password)
			or die ('I cannot connect to the database because: ' . mysql_error());

		mysql_select_db($this->database, $this->connection);
		//$this->query("SET NAMES 'utf8'");
		
		return $this;
	}

	public function query($query) {
		$numParams	= func_num_args();
		$params		= func_get_args();
		
		if($numParams > 1) {
			for ($i = 1; $i < $numParams; $i++) {
				$params[$i] = mysql_real_escape_string($params[$i]);
			}

			$this->query = call_user_func_array('sprintf', $params);
		} else {
			$this->query = $query;
		}

		$this->result = mysql_query($this->query, $this->connection);

		if (!$this->result) {
			die(mysql_error());
		}

		return $this->result;
	}
}