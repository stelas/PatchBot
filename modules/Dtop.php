<?php

class Dtop extends PatchBase {
	function __construct() {
		parent::__construct('Amir Raminfar', 'dtop', 'https://dtop.dev/');
	}
	function check() : bool {
		if ($this->fetch_json('https://api.github.com/repos/amir20/dtop/releases/latest'))
			return $this->parse_json('tag_name');
		return false;
	}
}

?>
