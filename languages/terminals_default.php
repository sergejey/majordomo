<?php
/*
	Language file for the terminals module: Default (English)
*/

$dictionary = array(
	'TERMINALS_PICK_FROM_LIST' => 'Choose from the list',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
