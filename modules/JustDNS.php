<?php

class JustDNS extends PatchBase {
	function __construct() {
		parent::__construct('Justin Tröbinger', 'JustDNS', 'https://www.justdns.justfuture.at/');
	}
	function check() : bool {
		if ($this->fetch_json('https://api.github.com/repos/bonderaustriaAT/JustDNS/releases/latest'))
			return $this->parse_json('tag_name');
		return false;
	}
}

?>
