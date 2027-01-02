<?php
/*
	Language file for the terminals module: English
*/

$dictionary = array(
	'TERMINALS_TTS_ENGINE' => 'Speech engine',
	'TERMINALS_TTS_ENGINE_ANY' => 'any',
	'TERMINALS_TTS_ENGINE_HINT' => 'Speech engine whose audio files this terminal plays, several separated by commas. Empty - any engine. Example: sanotts, yandex_tts. Buttons with the names appear under the field after the first spoken message.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
