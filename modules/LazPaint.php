<?php

class LazPaint extends PatchBase {
	function __construct() {
		parent::__construct('Johann Elsass', 'LazPaint', 'https://lazpaint.github.io/');
	}
	function check() : bool {
		if ($this->fetch_json('https://api.github.com/repos/bgrabitmap/lazpaint/releases/latest'))
			return $this->parse_json('tag_name');
		return false;
	}
}

?>
