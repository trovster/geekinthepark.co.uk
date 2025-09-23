<?php require_once 'database.php';

class Tweets extends database {
	
	public function __construct($options = array()) {
		parent::__construct($options);
	}

	public function current() {
		$row = parent::current();
		$row['extra'] = unserialize($row['extra']);
		
		return new Tweets($row);
	}
	
	public function latest($count = 10) {
		$sql  = 'SELECT tweets.tweetid, tweets.time, tweets.text, tweets.extra' . "\r\n";
		$sql .= ', users.screenname, users.realname' . "\r\n";
		$sql .= 'FROM tweets_tweets AS tweets' . "\r\n";
		$sql .= 'LEFT JOIN tweets_tweetusers AS users USING(userid)' . "\r\n";
		$sql .= 'ORDER BY tweets.time DESC' . "\r\n";
		$sql .= 'LIMIT 0, %1$d';
		
		return $this->query($sql, $count);
	}
	
	public function output() {		
		$html  = '';
		$html .= $this->isRT() ? '<a href="http://twitter.com/' . $this->extra['rt']['screenname'] . '" class="rt"><strong>' . $this->extra['rt']['screenname'] . '</strong></a> ' : '';
		$html .= $this->linkifyTweet($this->isRT() ? self::_entityDecode($this->extra['rt']['text']) : $this->text);
		
		return '<p>' . $html . '</p>' . "\r\n";
	}
	
	public function isRT() {
		return (array_key_exists('rt', $this->extra) && !empty($this->extra['rt']));
	}
	
	public function permalink() {
		return 'http://twitter.com/' . $this->screenname . '/statuses/' . $this->tweetid;
	}
	
	public function linkifyTweet($str){
		$html = preg_replace("/\b(((https*:\/\/)|www\.).+?)(([!?,.\"\)]+)?(\s|$))/e", "Tweets::_linkifyTweet_link('$1', '$2', '$3', '$4')", $str);
		$html = preg_replace("/\B\@([a-zA-Z0-9_]{1,20}(\/\w+)?)/e", "Tweets::_linkifyTweet_at('$1', '$2')", $html);
		$html = preg_replace("/\B\#(\w+)/e", "Tweets::_linkifyTweet_hashtag('$1', '$2')", $html);
		return $html;
	}
	
	static function _linkifyTweet_link($a, $b, $c, $d){
		$url = stripslashes($a);
		$end = stripslashes($d);
		return '<a class="link" href="' . ($b[0] == 'w' ? 'http://' : '') . str_replace('"', '&quot;', $url) . '">' . (strlen($url) > 25 ? substr($url, 0, 24) . '…' : $url) . '</a>' . $end;
	}
	
	static function _linkifyTweet_at($a, $b){
		return '<span class="at">@</span><a class="user" href="http://twitter.com/' . $a . '">' . $a . '</a>';
	}
	
	static function _linkifyTweet_hashtag($a, $b){
		return '<a class="hashtag" href="http://twitter.com/search?q=%23' . $a . '">#' . $a . '</a>';
	}
		
	static function _entityDecode($str) {
		return str_replace(array('&amp;', '&lt;', '&gt;'), array('&', '<', '>'), $str);
	}
}