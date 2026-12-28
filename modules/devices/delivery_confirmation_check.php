<?php
// Delivery confirmation for simple devices.
// Command: a property update that is sent to linked modules. Report: an update coming from a module.
// A command is confirmed only by a report with the requested value. Otherwise it is resent
// and finally registered as a system error (and announced with say() if enabled).
// Device settings: confirmationTimeout (seconds to wait in total), confirmationSay (announce a failure).
// Optional constants in config.php:
//   DEVICES_CONFIRM_TIMEOUT          seconds between sends (default 5)
//   DEVICES_CONFIRM_ATTEMPTS         sends in total when the device has no confirmationTimeout (default 6)
//   DEVICES_CONFIRM_SAY              say() level; a value above 0 also announces failures of all devices (default 2, off)
//   DEVICES_CONFIRM_RESTORE          1 = put the last known value back on failure (default 0)
//   DEVICES_CONFIRM_COMMAND_MODULES  modules that relay user commands, e.g. "yadevices"

// State of a property: pending command (attempt > 0), failed command (attempt = 0) or last report
function devicesConfirmationGet($object, $property)
{
    $data = json_decode((string)checkFromCache('devconf:' . $object . '.' . $property), true);
    return is_array($data) ? $data : false;
}

// Returns false if the state does not fit into the cache
function devicesConfirmationSet($object, $property, $data)
{
    $key = 'devconf:' . $object . '.' . $property;
    if (!$data) {
        deleteFromCache($key);
        return true;
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    if (!defined('USE_REDIS')) {
        // cached_values limits: KEYWORD is 100 characters, longer values are dropped by saveToCache()
        $max = defined('CACHE_VALUE_MAX_SIZE') ? (int)CACHE_VALUE_MAX_SIZE : 255;
        if (strlen($json) > $max || (function_exists('mb_strlen') ? mb_strlen($key, 'UTF-8') : strlen($key)) > 100) {
            deleteFromCache($key);
            DebMes("State of " . $property . " does not fit into the cache, the command is not checked", 'confirmation/' . $object);
            return false;
        }
    }
    saveToCache($key, $json);
    return true;
}

function devicesConfirmationTimer($object, $property)
{
    return $object . '_' . $property . '_confirmation';
}

// The timer carries a copy of the pending state: the cache is cleared on system start
function devicesConfirmationSchedule($object, $property, $state)
{
    $timeout = defined('DEVICES_CONFIRM_TIMEOUT') ? max(2, (int)DEVICES_CONFIRM_TIMEOUT) : 5;
    // var_export: names and values go into the timer code as safe string literals
    setTimeOut(devicesConfirmationTimer($object, $property),
        "require_once(DIR_MODULES . 'devices/delivery_confirmation_check.php'); devicesConfirmationCheck("
        . var_export((string)$object, true) . ', ' . var_export((string)$property, true) . ', '
        . var_export(json_encode($state, JSON_UNESCAPED_UNICODE), true) . ');', $timeout);
}

function devicesConfirmationEqual($property, $a, $b, $exact = false)
{
    if (is_numeric($a) && is_numeric($b)) {
        // dimmers round the level they report back; half a step, so the previous level never matches
        $p = strtolower($property);
        $tolerance = (!$exact && ($p == 'level' || $p == 'levelwork')) ? 0.5 : 0.01;
        return abs((float)$a - (float)$b) <= $tolerance;
    }
    return (string)$a === (string)$b;
}

// A report confirms the command if it carries the requested value and is not just the value from before the command
function devicesConfirmationMatches($property, $report, $expected, $before)
{
    if (!devicesConfirmationEqual($property, $report, $expected)) return false;
    if ((string)$before !== '' && !devicesConfirmationEqual($property, $before, $expected, true)
        && devicesConfirmationEqual($property, $report, $before, true)) return false;
    return true;
}

// Called from the ONCHANGE methods on every update of the property
function devicesConfirmationUpdate($object, $params)
{
    $property = $params['PROPERTY'];
    $value = isset($params['NEW_VALUE']) ? (string)$params['NEW_VALUE'] : '';
    $no_linked = isset($params['NO_LINKED']) ? $params['NO_LINKED'] : 0;
    $log = 'confirmation/' . $object;

    // Updates from a module are reports, unless the module relays user commands
    $from = is_array($no_linked) ? array_keys($no_linked) : array();
    $relays = defined('DEVICES_CONFIRM_COMMAND_MODULES') ? array_map('trim', explode(',', DEVICES_CONFIRM_COMMAND_MODULES)) : array();
    $is_command = is_array($no_linked) ? (!$from || array_intersect($from, $relays)) : !$no_linked;

    // Modules the command was sent to
    $sent = array();
    if ($is_command) {
        $rec = SQLSelectOne("SELECT LINKED_MODULES FROM pvalues WHERE PROPERTY_NAME='" . DBSafe($object . '.' . $property) . "' ORDER BY UPDATED DESC LIMIT 1");
        $sent = array_diff(array_filter(array_map('trim', explode(',', isset($rec['LINKED_MODULES']) ? $rec['LINKED_MODULES'] : ''))), $from);
        if (!$sent && !$from) return; // nothing is linked
        $is_command = (bool)$sent;    // a relayed update with no other module to send to is a report
    }

    $state = devicesConfirmationGet($object, $property);
    $pending = $state && !empty($state['attempt']);

    if ($is_command) {
        // Last state the device is known to be in. The last report is preferred to the property value:
        // the property may have been changed without sending (a dimmer sets its level this way on a status change)
        $known = isset($params['OLD_VALUE']) ? (string)$params['OLD_VALUE'] : '';
        if ($state && isset($state['saved'])) {
            $known = (string)$state['saved'];
        } elseif ($state && isset($state['report'])) {
            $known = (string)$state['report'];
        }
        // The report may arrive before this handler runs
        if ($state && isset($state['report']) && time() - $state['time'] <= 3 && devicesConfirmationMatches($property, $state['report'], $value, $known)) {
            DebMes("Confirmed " . $property . "=" . $value . " (reported at once)", $log);
            return;
        }
        if (!$pending && devicesConfirmationEqual($property, $value, $known, true)) {
            // Already in this state: modules do not report unchanged values, nothing to wait for
            if ($state) devicesConfirmationSet($object, $property, false);
            return;
        }
        $state = array('attempt' => 1, 'expected' => $value, 'saved' => $known, 'modules' => implode(',', $sent));
        if (!devicesConfirmationSet($object, $property, $state)) {
            clearTimeOut(devicesConfirmationTimer($object, $property));
            return;
        }
        devicesConfirmationSchedule($object, $property, $state);
        DebMes("Command " . $property . "=" . $value . " sent to " . implode(',', $sent), $log);
    } elseif (!$pending) {
        // Keeps the last report and drops the failed mark
        devicesConfirmationSet($object, $property, array('report' => $value, 'time' => time()));
    } elseif (!$from || array_intersect($from, explode(',', $state['modules']))) {
        // Only a report from a module the command was sent to can confirm it
        if (devicesConfirmationMatches($property, $value, $state['expected'], $state['saved'])) {
            // The report is kept, so a timer that is already running sees the confirmation
            devicesConfirmationSet($object, $property, array('report' => $value, 'time' => time()));
            clearTimeOut(devicesConfirmationTimer($object, $property));
            DebMes("Confirmed " . $property . "=" . $value . " (attempt " . $state['attempt'] . ")", $log);
        } else {
            DebMes("Report " . $property . "=" . $value . " while waiting for " . $state['expected'], $log);
        }
    }
}

// For modules that get an acknowledgement from the device itself and do not report the value back
// (e.g. the echo of a Modbus write): confirms the command without another property update
function devicesConfirmationDelivered($object, $property, $value, $module)
{
    devicesConfirmationUpdate($object, array('PROPERTY' => $property, 'NEW_VALUE' => (string)$value, 'NO_LINKED' => array($module => '0')));
}

// Called by the timer: resend the command or give up
function devicesConfirmationCheck($object, $property, $backup = '')
{
    $log = 'confirmation/' . $object;
    $state = devicesConfirmationGet($object, $property);
    if (!$state || empty($state['attempt'])) {
        // The timer is removed on confirmation, so the pending state was lost with the cache
        $lost = json_decode((string)$backup, true);
        if (!is_array($lost) || empty($lost['attempt']) || !isset($lost['expected'], $lost['saved'], $lost['modules'])) return;
        if ($state && isset($state['report']) && devicesConfirmationMatches($property, $state['report'], $lost['expected'], $lost['saved'])) return; // confirmed meanwhile
        $state = $lost;
        DebMes("Pending " . $property . "=" . $state['expected'] . " restored from the timer", $log);
    }

    $interval = defined('DEVICES_CONFIRM_TIMEOUT') ? max(2, (int)DEVICES_CONFIRM_TIMEOUT) : 5;
    $wait = (int)getGlobal($object . '.confirmationTimeout');
    if ($wait > 0) {
        $attempts = max(1, (int)ceil($wait / $interval));
    } else {
        $attempts = defined('DEVICES_CONFIRM_ATTEMPTS') ? max(1, (int)DEVICES_CONFIRM_ATTEMPTS) : 6;
    }
    $modules = array_filter(explode(',', $state['modules']));

    if ($state['attempt'] < $attempts) {
        // Resend straight to the modules, without running the ONCHANGE logic again
        $state['attempt']++;
        if (!devicesConfirmationSet($object, $property, $state)) return;
        foreach ($modules as $module) {
            if (file_exists(DIR_MODULES . $module . '/' . $module . '.class.php')) {
                callAPI('/api/modulePropertySet/' . urlencode($module), 'GET',
                    array('object' => $object, 'property' => $property, 'value' => $state['expected']));
            }
        }
        devicesConfirmationSchedule($object, $property, $state);
        DebMes("No confirmation, resend " . $property . "=" . $state['expected'] . " (attempt " . $state['attempt'] . "/" . $attempts . ")", $log);
        return;
    }

    $device = SQLSelectOne("SELECT TITLE, TYPE FROM devices WHERE LINKED_OBJECT='" . DBSafe($object) . "'");
    if (strtolower($property) == 'status' && ($state['expected'] === '1' || $state['expected'] === '0')) {
        if (isset($device['TYPE']) && $device['TYPE'] == 'openable') {
            // status 1 of an openable device means "closed"
            $action = $state['expected'] === '1' ? LANG_DEVICES_DESC_CLOSE : LANG_DEVICES_DESC_OPEN;
        } else {
            $action = $state['expected'] === '1' ? LANG_DEVICES_TURN_ON : LANG_DEVICES_TURN_OFF;
        }
    } else {
        $action = $property . ' = ' . $state['expected'];
    }
    $message = sprintf(LANG_DEVICES_DELIVERY_FAILED, isset($device['TITLE']) ? $device['TITLE'] : $object, $action);

    DebMes("FAILED " . $property . "=" . $state['expected'] . " after " . $attempts . " attempts", $log);
    registerError('device_confirmation', $message . ' (' . $object . '.' . $property . ')');
    // Silent unless enabled for the device or for all devices
    $say_level = defined('DEVICES_CONFIRM_SAY') ? (int)DEVICES_CONFIRM_SAY : 0;
    if ($say_level > 0 || getGlobal($object . '.confirmationSay')) say($message, $say_level > 0 ? $say_level : 2);

    if (defined('DEVICES_CONFIRM_RESTORE') && DEVICES_CONFIRM_RESTORE && $state['saved'] !== '') {
        // Marked as coming from the modules, so nothing is sent to the device
        devicesConfirmationSet($object, $property, false);
        setGlobal($object . '.' . $property, $state['saved'], array_fill_keys($modules, 1), 'delivery_confirmation');
    } else {
        // The property keeps the unconfirmed value: remember the last known state
        devicesConfirmationSet($object, $property, array('attempt' => 0, 'expected' => $state['expected'], 'saved' => $state['saved']));
    }
}
