<?php

class TightVNC extends PatchBase {
	function __construct() {
		parent::__construct('GlavSoft LLC', 'TightVNC', 'https://www.tightvnc.com/download.php');
	}
	function check() : bool {
		if ($this->fetch('https://www.tightvnc.com/download.php'))
			return $this->parse('/<h2>Download TightVNC ([\d\.]+)/');
		return false;
	}
}

?>
