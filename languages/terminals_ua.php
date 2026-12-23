<?php
/*
	Language file for the terminals module: Ukrainian
*/

$dictionary = array(
	'TERMINALS_PICK_FROM_LIST' => 'Вибрати зі списку',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
