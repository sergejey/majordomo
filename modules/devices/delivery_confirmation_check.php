<?php
// Delivery confirmation for simple devices.
// Command: a property update that is sent to linked modules. Report: an update coming from a module.
// A command is confirmed only by a report with the requested value. Otherwise it is resent
// and finally registered as a system error and announced with say().
// Optional constants in config.php:
//   DEVICES_CONFIRM_TIMEOUT          seconds to wait for a report (default 5)
//   DEVICES_CONFIRM_ATTEMPTS         sends in total, the first one included (default 3)
//   DEVICES_CONFIRM_SAY              say() level on failure, 0 = silent (default 2)
//   DEVICES_CONFIRM_RESTORE          1 = put the last known value back on failure (default 0)
//   DEVICES_CONFIRM_COMMAND_MODULES  modules that relay user commands, e.g. "yadevices"

// State of a property: pending command (attempt > 0), failed command (attempt = 0) or last report
function devicesConfirmationGet($object, $property)
{
    $data = json_decode((string)checkFromCache('devconf:' . $object . '.' . $property), true);
    return is_array($data) ? $data : false;
}

function devicesConfirmationSet($object, $property, $data)
{
    if ($data) {
        saveToCache('devconf:' . $object . '.' . $property, json_encode($data, JSON_UNESCAPED_UNICODE));
    } else {
        deleteFromCache('devconf:' . $object . '.' . $property);
    }
}

function devicesConfirmationSchedule($object, $property)
{
    $timeout = defined('DEVICES_CONFIRM_TIMEOUT') ? max(2, (int)DEVICES_CONFIRM_TIMEOUT) : 5;
    // var_export: names go into the timer code as safe string literals
    setTimeOut($object . '_' . $property . '_confirmation',
        "require_once(DIR_MODULES . 'devices/delivery_confirmation_check.php'); devicesConfirmationCheck("
        . var_export((string)$object, true) . ', ' . var_export((string)$property, true) . ');', $timeout);
}

function devicesConfirmationEqual($property, $a, $b)
{
    if (is_numeric($a) && is_numeric($b)) {
        // devices round the values they report back
        $p = strtolower($property);
        $tolerance = ($p == 'currenttargetvalue') ? 0.5 : (($p == 'level' || $p == 'levelwork') ? 1 : 0.01);
        return abs((float)$a - (float)$b) <= $tolerance;
    }
    return (string)$a === (string)$b;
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
        // The report may arrive before this handler runs
        if ($state && isset($state['report']) && time() - $state['time'] <= 3 && devicesConfirmationEqual($property, $state['report'], $value)) {
            DebMes("Confirmed " . $property . "=" . $value . " (reported at once)", $log);
            return;
        }
        // Last state the device is known to be in
        $known = ($state && isset($state['saved'])) ? $state['saved'] : (isset($params['OLD_VALUE']) ? (string)$params['OLD_VALUE'] : '');
        if (!$pending && $value === $known) {
            // Already in this state: modules do not report unchanged values, nothing to wait for
            if ($state) devicesConfirmationSet($object, $property, false);
            return;
        }
        devicesConfirmationSet($object, $property, array('attempt' => 1, 'expected' => $value, 'saved' => $known, 'modules' => implode(',', $sent)));
        devicesConfirmationSchedule($object, $property);
        DebMes("Command " . $property . "=" . $value . " sent to " . implode(',', $sent), $log);
    } elseif (!$pending) {
        // Keeps the last report and drops the failed mark
        devicesConfirmationSet($object, $property, array('report' => $value, 'time' => time()));
    } elseif (!$from || array_intersect($from, explode(',', $state['modules']))) {
        // Only a report from a module the command was sent to can confirm it
        if (devicesConfirmationEqual($property, $value, $state['expected'])) {
            devicesConfirmationSet($object, $property, false);
            DebMes("Confirmed " . $property . "=" . $value . " (attempt " . $state['attempt'] . ")", $log);
        } else {
            DebMes("Report " . $property . "=" . $value . " while waiting for " . $state['expected'], $log);
        }
    }
}

// Called by the timer: resend the command or give up
function devicesConfirmationCheck($object, $property)
{
    $state = devicesConfirmationGet($object, $property);
    if (!$state || empty($state['attempt'])) return; // confirmed meanwhile

    $attempts = defined('DEVICES_CONFIRM_ATTEMPTS') ? max(1, (int)DEVICES_CONFIRM_ATTEMPTS) : 3;
    $log = 'confirmation/' . $object;
    $modules = array_filter(explode(',', $state['modules']));

    if ($state['attempt'] < $attempts) {
        // Resend straight to the modules, without running the ONCHANGE logic again
        $state['attempt']++;
        devicesConfirmationSet($object, $property, $state);
        foreach ($modules as $module) {
            if (file_exists(DIR_MODULES . $module . '/' . $module . '.class.php')) {
                callAPI('/api/modulePropertySet/' . urlencode($module), 'GET',
                    array('object' => $object, 'property' => $property, 'value' => $state['expected']));
            }
        }
        devicesConfirmationSchedule($object, $property);
        DebMes("No confirmation, resend " . $property . "=" . $state['expected'] . " (attempt " . $state['attempt'] . "/" . $attempts . ")", $log);
        return;
    }

    $device = SQLSelectOne("SELECT TITLE FROM devices WHERE LINKED_OBJECT='" . DBSafe($object) . "'");
    if (strtolower($property) == 'status' && ($state['expected'] === '1' || $state['expected'] === '0')) {
        $action = $state['expected'] === '1' ? LANG_DEVICES_TURN_ON : LANG_DEVICES_TURN_OFF;
    } else {
        $action = $property . ' = ' . $state['expected'];
    }
    $message = sprintf(LANG_DEVICES_DELIVERY_FAILED, isset($device['TITLE']) ? $device['TITLE'] : $object, $action);

    DebMes("FAILED " . $property . "=" . $state['expected'] . " after " . $attempts . " attempts", $log);
    registerError('device_confirmation', $message . ' (' . $object . '.' . $property . ')');
    $say_level = defined('DEVICES_CONFIRM_SAY') ? (int)DEVICES_CONFIRM_SAY : 2;
    if ($say_level > 0) say($message, $say_level);

    if (defined('DEVICES_CONFIRM_RESTORE') && DEVICES_CONFIRM_RESTORE && $state['saved'] !== '') {
        // Marked as coming from the modules, so nothing is sent to the device
        devicesConfirmationSet($object, $property, false);
        setGlobal($object . '.' . $property, $state['saved'], array_fill_keys($modules, 1), 'delivery_confirmation');
    } else {
        // The property keeps the unconfirmed value: remember the last known state
        devicesConfirmationSet($object, $property, array('attempt' => 0, 'expected' => $state['expected'], 'saved' => $state['saved']));
    }
}
