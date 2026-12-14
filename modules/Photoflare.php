<?php

class Photoflare extends PatchBase {
	function __construct() {
		parent::__construct('Dylan Coakley', 'Photoflare', 'https://photoflare.io/downloads/');
	}
	function check() : bool {
		if ($this->fetch_json('https://api.github.com/repos/PhotoFlare/photoflare/releases/latest'))
			return $this->parse_json('tag_name');
		return false;
	}
}

?>
