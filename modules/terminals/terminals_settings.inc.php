<?php
/*
 * Settings of terminal add-ons.
 *
 * A TTS add-on may declare its own fields with settingsFields(), an array of descriptions:
 *   NAME    - field name; values are stored per add-on in terminals.TTS_SETTINGS as JSON,
 *             e.g. {"pipup": {"PORT": "7979"}};
 *   TITLE   - label: text or a language constant name (LANG_...);
 *   TYPE    - text | password | number | select | combo | checkbox (default text);
 *   DEFAULT - value when nothing is saved;
 *   HINT    - placeholder of an empty field;
 *   OPTIONS - value => label (select; for combo these are suggestions).
 * An add-on reads its values with terminalsAddonSettings().
 */

function terminalsSettingsColumn($kind)
{
    $columns = array('tts' => 'TTS_SETTINGS', 'player' => 'PLAYER_SETTINGS');
    return isset($columns[$kind]) ? $columns[$kind] : '';
}

// Fields that other modules and add-ons still read from the terminal columns
function terminalsPlayerColumns()
{
    return array('PLAYER_PORT', 'PLAYER_USERNAME', 'PLAYER_PASSWORD', 'PLAYER_CONTROL_ADDRESS');
}

function terminalsPlayerFields($player_obj)
{
    $fields = terminalsAddonFields($player_obj);
    if (!$fields && !method_exists($player_obj, 'settingsFields')) {
        $fields = array(
            array('NAME' => 'PLAYER_PORT', 'TITLE' => 'LANG_PLAYER_PORT'),
            array('NAME' => 'PLAYER_USERNAME', 'TITLE' => 'LANG_PLAYER_USERNAME'),
            array('NAME' => 'PLAYER_PASSWORD', 'TITLE' => 'LANG_PLAYER_PASSWORD'),
        );
    }
    return $fields;
}

// Values for the form: the columns of the current player, then values saved for that add-on, then the columns as a hint
function terminalsPlayerValues($rec, $addon)
{
    $key = ($addon != '') ? $addon : '_default';
    $current = (isset($rec['PLAYER_TYPE']) && $rec['PLAYER_TYPE'] != '') ? $rec['PLAYER_TYPE'] : '_default';
    $values = array();
    foreach (terminalsPlayerColumns() as $column) {
        if (isset($rec[$column]) && $rec[$column] !== '') {
            $values[$column] = (string)$rec[$column];
        }
    }
    if ($key != $current) {
        $values = array_merge($values, terminalsAddonSettings($rec, 'player', $key));
    }
    return $values;
}

function terminalsSavePlayerSettings(&$rec, $posted)
{
    if (!is_array($posted)) {
        $legacy = array(
            'player_port' => 'PLAYER_PORT',
            'player_username' => 'PLAYER_USERNAME',
            'player_password' => 'PLAYER_PASSWORD',
            'player_control_address' => 'PLAYER_CONTROL_ADDRESS'
        );
        $values = array();
        foreach ($legacy as $param => $column) {
            if (isset($_REQUEST[$param])) {
                $values[$column] = gr($param);
            }
        }
        $posted = array(($rec['PLAYER_TYPE'] != '') ? $rec['PLAYER_TYPE'] : '_default' => $values);
    }
    terminalsSaveSettings($rec, 'player', $rec['PLAYER_TYPE'], $posted);
    $key = ($rec['PLAYER_TYPE'] != '') ? $rec['PLAYER_TYPE'] : '_default';
    if (is_array($posted) && isset($posted[$key]) && is_array($posted[$key])) {
        foreach (terminalsCleanValues($posted[$key]) as $name => $value) {
            if (in_array($name, terminalsPlayerColumns())) {
                $rec[$name] = $value;
            }
        }
    }
}

function terminalsAddonSettings($terminal_rec, $kind, $addon)
{
    $column = terminalsSettingsColumn($kind);
    $all = ($column != '' && isset($terminal_rec[$column])) ? json_decode((string)$terminal_rec[$column], true) : null;
    if (is_array($all) && isset($all[$addon]) && is_array($all[$addon])) {
        return $all[$addon];
    }
    return array();
}

function terminalsAddonFields($addon_obj)
{
    if (is_object($addon_obj) && method_exists($addon_obj, 'settingsFields')) {
        $fields = $addon_obj->settingsFields();
        return is_array($fields) ? $fields : array();
    }
    return array();
}

function terminalsFieldsForForm($fields)
{
    $types = array('text', 'password', 'number', 'select', 'combo', 'checkbox');
    $result = array();
    foreach ($fields as $field) {
        if (!is_array($field) || empty($field['NAME'])) {
            continue;
        }
        $name = strtoupper(preg_replace('/[^A-Za-z0-9_]/', '', $field['NAME']));
        $title = isset($field['TITLE']) ? (string)$field['TITLE'] : $name;
        if (preg_match('/^LANG_\w+$/', $title) && defined($title)) {
            $title = constant($title);
        }
        $type = (isset($field['TYPE']) && in_array($field['TYPE'], $types)) ? $field['TYPE'] : 'text';
        $options = array();
        if (isset($field['OPTIONS']) && is_array($field['OPTIONS'])) {
            foreach ($field['OPTIONS'] as $value => $label) {
                $options[] = array((string)$value, (string)$label);
            }
        }
        $result[] = array(
            'NAME' => $name,
            'TITLE' => $title,
            'TYPE' => $type,
            'DEFAULT' => isset($field['DEFAULT']) ? (string)$field['DEFAULT'] : '',
            'HINT' => isset($field['HINT']) ? (string)$field['HINT'] : '',
            'OPTIONS' => $options,
        );
    }
    return $result;
}

// Rows for the form template: values are escaped here
function terminalsFieldsForTemplate($addon, $fields, $saved)
{
    $h = function ($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES);
    };
    $rows = array();
    foreach ($fields as $field) {
        $value = isset($saved[$field['NAME']]) ? (string)$saved[$field['NAME']] : $field['DEFAULT'];
        $options = array();
        foreach ($field['OPTIONS'] as $option) {
            $options[] = array(
                'OPTION_VALUE' => $h($option[0]),
                'OPTION_LABEL' => $h($option[1]),
                'SELECTED' => ($option[0] === $value) ? 1 : '',
            );
        }
        $type = $field['TYPE'];
        $is_combo = ($type == 'combo' && $options);
        $rows[] = array(
            'ADDON' => $h($addon),
            'FIELD' => $h($field['NAME']),
            'LABEL' => $h($field['TITLE']),
            'VALUE' => $h($value),
            'HINT' => $h($field['HINT']),
            'INPUT_TYPE' => ($type == 'password' || $type == 'number') ? $type : 'text',
            'IS_SELECT' => ($type == 'select') ? 1 : '',
            'IS_CHECKBOX' => ($type == 'checkbox') ? 1 : '',
            'IS_COMBO' => $is_combo ? 1 : '',
            'IS_INPUT' => ($type == 'select' || $type == 'checkbox' || $is_combo) ? '' : 1,
            'CHECKED' => ($type == 'checkbox' && $value === '1') ? 1 : '',
            'OPTIONS' => $options,
        );
    }
    return $rows;
}

function terminalsCleanValues($posted)
{
    $values = array();
    foreach ($posted as $name => $value) {
        $name = strtoupper(preg_replace('/[^A-Za-z0-9_]/', '', $name));
        if ($name == '' || is_array($value)) {
            continue;
        }
        $values[$name] = trim((string)$value);
    }
    return $values;
}

// $posted: add-on => field => value; the selected add-on and add-ons with saved values are stored
function terminalsSaveSettings(&$rec, $kind, $addon, $posted)
{
    $column = terminalsSettingsColumn($kind);
    if ($column == '' || !is_array($posted)) {
        return;
    }
    $all = isset($rec[$column]) ? json_decode((string)$rec[$column], true) : null;
    if (!is_array($all)) {
        $all = array();
    }
    $key = ($addon != '') ? $addon : '_default';
    foreach ($posted as $name => $values) {
        $name = preg_replace('/[^A-Za-z0-9_]/', '', (string)$name);
        if ($name != '' && is_array($values) && ($name == $key || isset($all[$name]))) {
            $all[$name] = terminalsCleanValues($values);
        }
    }
    $rec[$column] = json_encode($all);
}
