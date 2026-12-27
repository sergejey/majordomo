<?php
/*
	Language file for the terminals module: Ukrainian
*/

$dictionary = array(
	'TERMINALS_TTS_ENGINE' => 'Рушій мовлення',
	'TERMINALS_TTS_ENGINE_ANY' => 'будь-який',
	'TERMINALS_TTS_ENGINE_HINT' => 'Модуль синтезу мовлення, файли якого відтворює цей термінал, кілька через кому. Порожньо — будь-який. Приклад: sanotts, yandex_tts. Кнопки з назвами з’являються під полем після першого озвучення.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
