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

function terminalsLoadLanguage()
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;
    if (defined('SETTINGS_SITE_LANGUAGE') && SETTINGS_SITE_LANGUAGE != '' && file_exists(ROOT . 'languages/terminals_' . SETTINGS_SITE_LANGUAGE . '.php')) {
        include_once(ROOT . 'languages/terminals_' . SETTINGS_SITE_LANGUAGE . '.php');
    }
    if (file_exists(ROOT . 'languages/terminals_default.php')) {
        include_once(ROOT . 'languages/terminals_default.php');
    }
}

function terminalsLang($key)
{
    terminalsLoadLanguage();
    return defined('LANG_' . $key) ? constant('LANG_' . $key) : $key;
}

function terminalsSettingsColumn($kind)
{
    return ($kind == 'tts') ? 'TTS_SETTINGS' : '';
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

// $others_json - values of the other add-ons typed into the form before the type was changed
function terminalsSaveSettings(&$rec, $kind, $addon, $posted, $others_json = '')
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
    $others = is_string($others_json) ? json_decode($others_json, true) : null;
    if (is_array($others)) {
        foreach ($others as $other => $other_values) {
            $other = preg_replace('/[^A-Za-z0-9_]/', '', (string)$other);
            if ($other != '' && $other != $key && is_array($other_values)) {
                $all[$other] = terminalsCleanValues($other_values);
            }
        }
    }
    $all[$key] = terminalsCleanValues($posted);
    $rec[$column] = json_encode($all);
}
