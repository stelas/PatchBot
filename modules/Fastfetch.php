<?php

class Fastfetch extends PatchBase {
	function __construct() {
		parent::__construct('Carter Li', 'fastfetch', 'https://github.com/fastfetch-cli/fastfetch');
	}
	function check() : bool {
		if ($this->fetch_json('https://api.github.com/repos/fastfetch-cli/fastfetch/releases/latest'))
			return $this->parse_json('tag_name');
		return false;
	}
}

?>
