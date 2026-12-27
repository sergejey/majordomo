<?php
/*
	Language file for the terminals module: Russian
*/

$dictionary = array(
	'TERMINALS_TTS_ENGINE' => 'Движок речи',
	'TERMINALS_TTS_ENGINE_ANY' => 'любой',
	'TERMINALS_TTS_ENGINE_HINT' => 'Модуль синтеза речи, файлы которого играет этот терминал, несколько через запятую. Пусто — любой. Пример: sanotts, yandex_tts. Кнопки с названиями появляются под полем после первой озвучки.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
