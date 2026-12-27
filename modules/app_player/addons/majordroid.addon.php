<?php

/*
	Addon MajorDroid for app_player
*/

class majordroid extends app_player_addon {

	function settingsFields()
	{
		return array(
			array('NAME' => 'PLAYER_PORT', 'TITLE' => 'LANG_PLAYER_PORT'),
		);
	}

	// Constructor
	function __construct($terminal) {
		$this->title = 'MajorDroid';
		$this->description = 'Официальное приложение для Android.';
		
		$this->terminal = $terminal;
		$this->reset_properties();
		
		// Network
		$this->terminal['PLAYER_PORT'] = (empty($this->terminal['PLAYER_PORT'])?7999:$this->terminal['PLAYER_PORT']);
	}

	// Play
	function play($input) {
		$this->reset_properties();
		if(strlen($input)) {
			$this->send_packet('play:'.$input);
		} else {
			$this->success = FALSE;
			$this->message = 'Input is missing!';
		}
		return $this->success;
	}

	// Volume
	function set_volume($volume) {
		$this->reset_properties();
		if(strlen($volume)) {
			$this->send_packet('volume:'.$volume);
		} else {
			$this->success = FALSE;
			$this->message = 'Input is missing!';
		}
		return $this->success;
	}
	
	// Pause
	function pause() {
		$this->reset_properties();
		return $this->send_packet('pause');
	}

	// Stop
	function stop() {
		return $this->pause();
	}

	// Default command
	function command($command, $parameter) {
		$this->reset_properties();
		return $this->send_packet($command.(strlen($parameter)?':'.$parameter:''));
	}

	private function send_packet($packet) {
		$socket = @fsockopen($this->terminal['HOST'], (int)$this->terminal['PLAYER_PORT'], $errno, $errstr, 2);
		if(!$socket) {
			$this->success = FALSE;
			$this->message = iconv('CP1251', 'UTF-8', $errstr);
		} else {
			stream_set_timeout($socket, 2);
			fwrite($socket, $packet);
			fclose($socket);
			$this->success = TRUE;
			$this->message = 'OK';
		}
		return $this->success;
	}
	
}

?>
