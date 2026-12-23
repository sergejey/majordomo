<?php
/*
	Language file for the terminals module: Russian
*/

$dictionary = array(
	'TERMINALS_PICK_FROM_LIST' => 'Выбрать из списка',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
