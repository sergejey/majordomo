<?php

$this->device_types = array(
    'rooms' => array(
        'CLASS' => 'Rooms',
        'DESCRIPTION' => LANG_DEVICES_DESC_ROOMS_LOCATIONS,
        'PROPERTIES' => array(
            'temperature' => array('DESCRIPTION' => LANG_DEVICES_DESC_TEMPERATURE),
            'humidity' => array('DESCRIPTION' => LANG_DEVICES_DESC_HUMIDITY),
            'SomebodyHere' => array('DESCRIPTION' => LANG_DEVICES_DESC_SOMEBODY_IN_THE_ROOM),
            'IdleDelay' => array('DESCRIPTION' => LANG_DEVICES_MOTION_TIMEOUT, '_CONFIG_TYPE' => 'duration', '_CONFIG_HELP' => 'SdRoomIdleDelay'),
            'turnedOffAutomatically' => array('DESCRIPTION' => LANG_DEVICES_DESC_DEVICES_TURNED_OFF_AUTOMATICALLY),
            'turnOffLightsOnIdle' => array('DESCRIPTION' => LANG_DEVICES_TURNOFF_LIGHTS_ON_IDLE, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdRoomIdleTurnoffLights'),
        ),
        'METHODS' => array(
            'onActivity' => array('DESCRIPTION' => LANG_DEVICES_DESC_ROOMS_ACTIVITY),
            'onIdle' => array('DESCRIPTION' => LANG_DEVICES_DESC_ROOMS_IDLE),
            'updateActivityStatus' => array('DESCRIPTION' => LANG_DEVICES_DESC_UPDATE_ACTIVITY_STATUS)
        )
    ),
    'general' => array(
        'CLASS' => 'SDevices',
        'DESCRIPTION' => LANG_DEVICES_DESC_GENERAL_DEVICES_CLASS,
        'PROPERTIES' => array(
            'status' => array('DESCRIPTION' => LANG_DEVICES_STATUS, 'KEEP_HISTORY' => 365, 'ONCHANGE' => 'statusUpdated', 'DATA_KEY' => 1),
'alive' => array('DESCRIPTION' => LANG_DEVICES_DESC_ALIVE, '_CONFIG_DEFAULT' => 1),            'aliveTimeout' => array('DESCRIPTION' => LANG_DEVICES_ALIVE_TIMEOUT, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdAliveTimeout'),
            'linkedRoom' => array('DESCRIPTION' => LANG_DEVICES_DESC_LINKED_ROOM),
            'updated' => array('DESCRIPTION' => LANG_DEVICES_DESC_UPDATED_TIMESTAMP),
            'batteryOperated' => array('DESCRIPTION' => LANG_DEVICES_BATTERY_OPERATED, '_CONFIG_TYPE' => 'yesno', 'ONCHANGE' => 'batteryLevelUpdated'),
            'batteryLevel' => array('DESCRIPTION' => LANG_DEVICES_BATTERY_LEVEL, 'ONCHANGE' => 'batteryLevelUpdated'),
            'batteryWarning' => array('DESCRIPTION' => LANG_DEVICES_BATTERY_WARNING),
        ),
        'METHODS' => array(
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED_EVENT),
            'logicAction' => array('DESCRIPTION' => LANG_DEVICES_DESC_LOGIC_ACTION),
            'keepAlive' => array('DESCRIPTION' => LANG_DEVICES_DESC_ALIVE_UPDATE),
            'batteryLevelUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_BATTERY_LEVEL_UPDATED),
        ),
        'INJECTS' => array(
            'OperationalModes' => array(
                'EconomMode.activate' => 'econommode_activate',
                'EconomMode.deactivate' => 'econommode_deactivate',
                'NobodyHomeMode.activate' => 'nobodyhomemode_activate',
                'NobodyHomeMode.deactivate' => 'nobodyhomemode_deactivate',
                'NightMode.activate' => 'nightmode_activate',
                'DarknessMode.activate' => 'darknessmode_activate',
                'DarknessMode.deactivate' => 'darknessmode_deactivate',
                'System.checkstate' => 'system_checkstate',
            ),
        )
    ),
    'controller' => array(
        'CLASS' => 'SControllers',
        'PARENT_CLASS' => 'SDevices',
        'DESCRIPTION' => LANG_DEVICES_DESC_CONTROLLABLE_DEVICE,
        'PROPERTIES' => array(
            'groupEco' => array('DESCRIPTION' => LANG_DEVICES_GROUP_ECO, '_CONFIG_TYPE' => 'yesno', '_CONFIG_RESTRICTIONS' => 1, '_CONFIG_HELP' => 'SdGroupEco', '_CONFIG_DEVICE_SETTINGS' => 1),
            'groupEcoOn' => array('DESCRIPTION' => LANG_DEVICES_GROUP_ECO_ON, '_CONFIG_TYPE' => 'yesno', '_CONFIG_RESTRICTIONS' => 1, '_CONFIG_HELP' => 'SdGroupEcoOn'),
            'groupSunrise' => array('DESCRIPTION' => LANG_DEVICES_GROUP_SUNRISE, '_CONFIG_TYPE' => 'yesno', '_CONFIG_RESTRICTIONS' => 1, '_CONFIG_HELP' => 'SdGroupSunrise'),
            'groupSunset' => array('DESCRIPTION' => LANG_DEVICES_GROUP_SUNSET, '_CONFIG_TYPE' => 'yesno', '_CONFIG_RESTRICTIONS' => 1, '_CONFIG_HELP' => 'SdGroupSunset'),
            'groupNight' => array('DESCRIPTION' => LANG_DEVICES_GROUP_NIGHT, '_CONFIG_TYPE' => 'yesno', '_CONFIG_RESTRICTIONS' => 1, '_CONFIG_HELP' => 'SdGroupNight'),
            'isActivity' => array('DESCRIPTION' => LANG_DEVICES_IS_ACTIVITY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIsActivity'),
            'loadType' => array('DESCRIPTION' => LANG_DEVICES_LOADTYPE,
                '_CONFIG_TYPE' => 'select', '_CONFIG_HELP' => 'SdLoadType',
                '_CONFIG_OPTIONS' => 'light=' . LANG_DEVICES_LOADTYPE_LIGHT .
                    ',heating=' . LANG_DEVICES_LOADTYPE_HEATING .
                    ',vent=' . LANG_DEVICES_LOADTYPE_VENT .
                    ',ac=' . LANG_DEVICES_LOADTYPE_AC .
                    ',curtains=' . LANG_DEVICES_LOADTYPE_CURTAINS .
                    ',gates=' . LANG_DEVICES_LOADTYPE_GATES .
                    ',power=' . LANG_DEVICES_LOADTYPE_POWER),
            'icon' => array('DESCRIPTION' => LANG_IMAGE, '_CONFIG_TYPE' => 'style_image', '_CONFIG_HELP' => 'SdIcon'),
            'isConfirmationRequired' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_REQUIRED, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'isConfirmationRequired'),
            'confirmationTimeout' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_TIMEOUT, '_CONFIG_TYPE' => 'num', '_CONFIG_CONDITION' => 'isConfirmationRequired'),
            'confirmationSay' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_SAY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_CONDITION' => 'isConfirmationRequired'),
        ),
        'METHODS' => array(
            'turnOn' => array('DESCRIPTION' => LANG_DEVICES_TURN_ON, '_CONFIG_SHOW' => 1),
            'turnOff' => array('DESCRIPTION' => LANG_DEVICES_TURN_OFF, '_CONFIG_SHOW' => 1),
            'switch' => array('DESCRIPTION' => LANG_DEVICES_DESC_SWITCH),
        )
    ),
    'group' => array(
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SGroups',
        'PROPERTIES' => array(
            'groupName' => array('DESCRIPTION' => LANG_DEVICES_DESC_GROUP_SYSTEM_NAME),
            'delay' => array('DESCRIPTION' => LANG_DEVICES_GROUP_OPERATION_DELAY),
        ),
        'METHODS' => array(
            'turnOn' => array('DESCRIPTION' => LANG_DEVICES_TURN_ON),
            'turnOff' => array('DESCRIPTION' => LANG_DEVICES_TURN_OFF),
            'switch' => array('DESCRIPTION' => LANG_DEVICES_DESC_SWITCH),
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED),
        )
    ),
    'relay' => array(
        'TITLE' => LANG_DEVICES_RELAY,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SRelays'
    ),
    'vacuum' => array(
        'TITLE' => LANG_DEVICES_VACUUM,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SVacuums',
        'METHODS' => array(
            'pause' => array('DESCRIPTION' => LANG_DEVICES_DESC_PAUSE, '_CONFIG_SHOW' => 1),
        )
    ),
    'media' => array(
        'TITLE' => LANG_DEVICES_MEDIA,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SMedias',
        'PROPERTIES' => array(
            'volume' => array('DESCRIPTION' => LANG_DEVICES_DESC_VOLUME),
            'source_num' => array('DESCRIPTION' => LANG_DEVICES_DESC_SOURCE_NUMBER),
            'channel_num' => array('DESCRIPTION' => LANG_DEVICES_DESC_CHANNEL_NUMBER),
        ),
        'METHODS' => array(
            'pause' => array('DESCRIPTION' => LANG_DEVICES_DESC_PAUSE, '_CONFIG_SHOW' => 1),
            'setSource' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_SOURCE),
            'setChannel' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_CHANNEL),
            'setVolume' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_VOLUME),
        )
    ),
    'tv' => array(
        'TITLE' => LANG_DEVICES_TV,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'STVs',
        'PROPERTIES' => array(
            'volume' => array('DESCRIPTION' => LANG_DEVICES_DESC_VOLUME),
            'source_num' => array('DESCRIPTION' => LANG_DEVICES_DESC_SOURCE_NUMBER),
            'channel_num' => array('DESCRIPTION' => LANG_DEVICES_DESC_CHANNEL_NUMBER),
        ),
        'METHODS' => array(
            'pause' => array('DESCRIPTION' => LANG_DEVICES_DESC_PAUSE, '_CONFIG_SHOW' => 1),
            'setSource' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_SOURCE),
            'setChannel' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_CHANNEL),
            'setVolume' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_VOLUME),
        )
    ),
    'thermostat' => array(
        'TITLE' => LANG_DEVICES_THERMOSTAT,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SThermostats',
        'PROPERTIES' => array(
            'relay_status' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_RELAY_STATUS, 'ONCHANGE' => 'relay_statusUpdated', 'KEEP_HISTORY' => 365, 'DATA_KEY' => 1),
            'value' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_CURRENT_TEMP, 'ONCHANGE' => 'valueUpdated', 'KEEP_HISTORY' => 365, 'DATA_KEY' => 1),
            'currentTargetValue' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_CURRENT_TARGET_TEMP, 'ONCHANGE' => 'currentTargetValueUpdated', 'DATA_KEY' => 1, '_CONFIG_DEFAULT' => 22),
            'normalTargetValue' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_NORMAL_TEMP, '_CONFIG_TYPE' => 'text', 'ONCHANGE' => 'modeTargetValueUpdated', '_CONFIG_HELP' => 'SdThermostat', '_CONFIG_DEFAULT' => 22),
            'ecoTargetValue' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_ECO_TEMP, '_CONFIG_TYPE' => 'text', 'ONCHANGE' => 'modeTargetValueUpdated', '_CONFIG_HELP' => 'SdThermostat', '_CONFIG_DEFAULT' => 18),
            'threshold' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_THRESHOLD, '_CONFIG_TYPE' => 'text', 'ONCHANGE' => 'valueUpdated', '_CONFIG_HELP' => 'SdThermostat'),
            'increment' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_INCREMENT, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdThermostat'),
            'ncno' => array('DESCRIPTION' => LANG_DEVICES_NCNO, '_CONFIG_TYPE' => 'select', '_CONFIG_OPTIONS' => 'nc=Normal Close (Heating),no=Normal Open (Cooling)', '_CONFIG_HELP' => 'SdThermostat'),
            'relay_readonly' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_RELAY_READONLY, '_CONFIG_TYPE' => 'yesno'),
            'openableSensors' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_OPENABLE, '_CONFIG_TYPE' => 'devices:SOpenable, SOpenClose', '_CONFIG_HELP' => 'SdOpenableSensors'),
            'windowIsOpen' => array('DESCRIPTION' => LANG_DEVICES_DESC_WINDOW_IS_OPEN, 'KEEP_HISTORY' => 30),
            'disabled' => array('DESCRIPTION' => LANG_DEVICES_DESC_DISABLED),
        ),
        'METHODS' => array(
            'setTargetTemperature' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_SET_TARGET_TEMPERATURE, '_CONFIG_SHOW' => 1, '_CONFIG_REQ_VALUE' => 1),
            'modeTargetValueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_TARGET_MODE_UPDATED),
            'currentTargetValueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_TARGET_VALUE_UPDATED),
            'valueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_VALUE_UPDATED),
            'relay_statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_RELAY_STATUS_UPDATED),
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED),
            'tempUp' => array('DESCRIPTION' => LANG_DEVICES_DESC_INCREASE_TARGET_TEMPERATURE),
            'tempDown' => array('DESCRIPTION' => LANG_DEVICES_DESC_DECREASE_TARGET_TEMPERATURE),
            'switchEnable' => array('DESCRIPTION' => LANG_DEVICES_DESC_SWITCH_ENABLE),
            'enable' => array('DESCRIPTION' => LANG_DEVICES_DESC_ENABLE),
            'disable' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_MODE . ': ' . LANG_DEVICES_THERMOSTAT_MODE_OFF, '_CONFIG_SHOW' => 1),
            'turnOn' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_MODE . ': ' . LANG_DEVICES_THERMOSTAT_MODE_NORMAL, '_CONFIG_SHOW' => 1),
            'turnOff' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_MODE . ': ' . LANG_DEVICES_THERMOSTAT_MODE_ECO, '_CONFIG_SHOW' => 1),
            'checkWindows' => array('DESCRIPTION' => LANG_DEVICES_DESC_CHECK_WINDOWS_DOORS_OPEN),
        )
    ),
    'ac' => array(
        'TITLE' => LANG_DEVICES_AC,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SAirConditioners',
        'PROPERTIES' => array(
            'value' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_CURRENT_TEMP, 'ONCHANGE' => 'valueUpdated', 'KEEP_HISTORY' => 365, 'DATA_KEY' => 1),
            'currentTargetValue' => array('DESCRIPTION' => LANG_DEVICES_THERMOSTAT_CURRENT_TARGET_TEMP, 'ONCHANGE' => 'valueUpdated', 'DATA_KEY' => 1, 'KEEP_HISTORY' => 365, '_CONFIG_DEFAULT' => 22),
            'tempStep' => array('DESCRIPTION' => LANG_DEVICES_AC_TEMP_STEP, '_CONFIG_TYPE' => 'text'),
            'fanSpeed' => array('DESCRIPTION' => LANG_DEVICES_DESC_FAN_SPEED, '_CONFIG_DEFAULT' => 'auto', 'ONCHANGE' => 'fanSpeedUpdated'),
            'fanSpeedModes' => array('DESCRIPTION' => LANG_DEVICES_AC_FAN_SPEED,
                '_CONFIG_TYPE' => 'multi_select',
                '_CONFIG_OPTIONS' => 'high=' . LANG_DEVICES_AC_FAN_SPEED_HIGH . ',medium=' . LANG_DEVICES_AC_FAN_SPEED_MEDIUM . ',low=' . LANG_DEVICES_AC_FAN_SPEED_LOW . ',auto=' . LANG_DEVICES_AC_FAN_SPEED_AUTO,
                '_CONFIG_DEFAULT' => 'high,medium,low,auto', 'ONCHANGE' => 'configUpdated'),
            'fanSpeedModesHTML' => array('DESCRIPTION' => LANG_DEVICES_DESC_FAN_SPEED_MODES_HTML),
            'thermostat' => array('DESCRIPTION' => LANG_DEVICES_DESC_THERMOSTAT, '_CONFIG_DEFAULT' => 'auto', 'ONCHANGE' => 'thermostatUpdated'),
            'thermostatModes' => array('DESCRIPTION' => LANG_DEVICES_AC_THERMOSTAT,
                '_CONFIG_TYPE' => 'multi_select',
                '_CONFIG_OPTIONS' => 'fan_only=' . LANG_DEVICES_AC_THERMOSTAT_FAN_ONLY . ',heat=' . LANG_DEVICES_AC_THERMOSTAT_HEAT . ',cool=' . LANG_DEVICES_AC_THERMOSTAT_COOL . ',dry=' . LANG_DEVICES_AC_THERMOSTAT_DRY . ',auto=' . LANG_DEVICES_AC_THERMOSTAT_AUTO,
                '_CONFIG_DEFAULT' => 'fan_only,heat,cool,dry,auto', 'ONCHANGE' => 'configUpdated'),
            'thermostatModesHTML' => array('DESCRIPTION' => LANG_DEVICES_DESC_THERMOSTAT_MODES_HTML),
        ),
        'METHODS' => array(
            'valueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_VALUE_UPDATED),
            'setTargetTemperature' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_TARGET_TEMPERATURE),
            'setThermostatMode' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_THERMOSTAT_MODE),
            'setFanSpeedMode' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_FAN_SPEED_MODE),
            'configUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_CONFIG_UPDATED),
            'fanSpeedUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_FAN_SPEED_UPDATED),
            'thermostatUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_THERMOSTAT_UPDATED),
            'tempUp' => array('DESCRIPTION' => LANG_DEVICES_DESC_INCREASE_TARGET_TEMPERATURE),
            'tempDown' => array('DESCRIPTION' => LANG_DEVICES_DESC_DECREASE_TARGET_TEMPERATURE),
        )
    ),
    'dimmer' => array(
        'TITLE' => LANG_DEVICES_DIMMER,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SDimmers',
        'PROPERTIES' => array(
            'level' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_BRIGHTNESS_LEVEL, 'ONCHANGE' => 'levelUpdated', 'DATA_KEY' => 1),
            'levelSaved' => array('DESCRIPTION' => LANG_DEVICES_DESC_LATEST_LEVEL_SAVED),
            'levelWork' => array('DESCRIPTION' => LANG_DEVICES_DESC_BRIGHTNESS_LEVEL_WORK, 'ONCHANGE' => 'levelWorkUpdated'),
            'minWork' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_MIN_WORK, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdDimmerMinMax'),
            'maxWork' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_MAX_WORK, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdDimmerMinMax'),
            'switchLevel' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_SWITCH_LEVEL, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdDimmerSwitchLevel'),
            'setMaxTurnOn' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_SET_MAX, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdDimmerSetMax'),
        ),
        'METHODS' => array(
            'setLevel' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_SET_TARGET_LEVEL, '_CONFIG_SHOW' => 1, '_CONFIG_REQ_VALUE' => 1),
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED),
            'levelUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_UPDATED),
            'levelWorkUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_WORK_UPDATED),
            'startLevelUp' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_MOVE_UP),
            'startLevelDown' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_MOVE_DOWN),
            'stopLevelMove' => array('DESCRIPTION' => LANG_DEVICES_DESC_STOP_LEVEL_MOVE),
            'turnOn' => array('DESCRIPTION' => LANG_DEVICES_TURN_ON, '_CONFIG_SHOW' => 1),
            'turnOff' => array('DESCRIPTION' => LANG_DEVICES_TURN_OFF, '_CONFIG_SHOW' => 1),
        )
    ),
    'rgb' => array(
        'TITLE' => LANG_DEVICES_RGB,
        'PARENT_CLASS' => 'SControllers',
        'CLASS' => 'SRGB',
        'PROPERTIES' => array(
            'color' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_COLOR, 'ONCHANGE' => 'colorUpdated', 'DATA_KEY' => 1),
            'colorSaved' => array('DESCRIPTION' => LANG_DEVICES_DESC_SAVED_COLOR),
            'brightness' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_BRIGHTNESS, 'ONCHANGE' => 'colorUpdated'),
        ),
        'METHODS' => array(
            'colorUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_COLOR_UPDATED),
            'setColor' => array('DESCRIPTION' => LANG_DEVICES_DESC_COLOR_SET),
            'turnOn' => array('DESCRIPTION' => LANG_DEVICES_TURN_ON, '_CONFIG_SHOW' => 1),
            'turnOff' => array('DESCRIPTION' => LANG_DEVICES_TURN_OFF, '_CONFIG_SHOW' => 1),
        )
    ),
    'group_state' => array(
        'TITLE' => LANG_DEVICES_GROUP_STATE,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SGroupStates',
        'PROPERTIES' => array(
            'groupObject' => array('DESCRIPTION' => LANG_DEVICES, '_CONFIG_TYPE' => 'devices', '_CONFIG_HELP' => 'SdGroupStateDevices'),
            'groupState' => array('DESCRIPTION' => LANG_DEVICES_DESC_GROUP_STATE),
            'icon' => array('DESCRIPTION' => LANG_IMAGE, '_CONFIG_TYPE' => 'style_image', '_CONFIG_HELP' => 'SdIcon'),
        ),
        'METHODS' => array(
            'restore' => array('DESCRIPTION' => LANG_DEVICES_DESC_RESTORE_STATE, '_CONFIG_SHOW' => 1),
            'save' => array('DESCRIPTION' => LANG_DEVICES_DESC_SAVE_STATE, '_CONFIG_SHOW' => 1),
        )
    ),
    'motion' => array(
        'TITLE' => LANG_DEVICES_MOTION,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SMotions',
        'PROPERTIES' => array(
            'isPresenceSensor' => array('DESCRIPTION' => LANG_DEVICES_MOTION_PRESENCE, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdMotionPrecence'),
            'ignoreNobodysHome' => array('DESCRIPTION' => LANG_DEVICES_MOTION_IGNORE, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIgnoreNobodysHome'),
            'resetNobodysHome' => array('DESCRIPTION' => LANG_DEVICES_MOTION_RESET, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdResetNobodysHome'),
            'timeout' => array('DESCRIPTION' => LANG_DEVICES_MOTION_TIMEOUT, '_CONFIG_TYPE' => 'duration', '_CONFIG_HELP' => 'SdMotionTimeout'),
            'blocked' => array('DESCRIPTION' => LANG_DEVICES_DESC_IS_BLOCKED),
        ),
        'METHODS' => array(
            'motionDetected' => array('DESCRIPTION' => LANG_DEVICES_DESC_MOTION_DETECTED),
            'blockSensor' => array('DESCRIPTION' => LANG_BLOCK_SENSOR, '_CONFIG_SHOW' => 1),
            'unblockSensor' => array('DESCRIPTION' => LANG_UNBLOCK_SENSOR, '_CONFIG_SHOW' => 1),
        )
    ),
    'camera' => array(
        'TITLE' => LANG_DEVICES_CAMERA,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SCameras',
        'PROPERTIES' => array(
            'streamURL' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_STREAM_URL . ' (LQ)', 'ONCHANGE' => 'updatePreview', '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdCameraStreamUrl'),
            'streamURL_HQ' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_STREAM_URL . ' (HQ)', 'ONCHANGE' => 'updatePreview', '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdCameraStreamUrl'),
            'cameraUsername' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_USERNAME, '_CONFIG_TYPE' => 'text'),
            'cameraPassword' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_PASSWORD, 'ONCHANGE' => 'updatePreview', '_CONFIG_TYPE' => 'text'),
            'streamTransport' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_STREAM_TRANSPORT, 'ONCHANGE' => 'updatePreview', '_CONFIG_HELP' => 'SdCameraTransport', '_CONFIG_TYPE' => 'select', '_CONFIG_OPTIONS' => 'auto=Auto,udp=UDP,tcp=TCP'),
            'previewType' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_PREVIEW_TYPE, 'ONCHANGE' => 'updatePreview', '_CONFIG_HELP' => 'SdCameraPreviewType', '_CONFIG_TYPE' => 'select', '_CONFIG_OPTIONS' => 'static=' . LANG_DEVICES_CAMERA_PREVIEW_TYPE_STATIC . ',slideshow=' . LANG_DEVICES_CAMERA_PREVIEW_TYPE_SLIDESHOW),
            'clickAction' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_PREVIEW_ONCLICK, 'ONCHANGE' => 'updatePreview', '_CONFIG_HELP' => 'SdCameraClickType', '_CONFIG_TYPE' => 'select', '_CONFIG_OPTIONS' => 'enlarge=' . LANG_DEVICES_CAMERA_PREVIEW_ONCLICK_ENLARGE . ',stream=' . LANG_DEVICES_CAMERA_PREVIEW_ONCLICK_ORIGINAL),
            'snapshotURL' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_SNAPSHOT_URL, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdCameraSnapshotUrl'),
            'snapshot' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_SNAPSHOT, 'KEEP_HISTORY' => 365, 'DATA_TYPE' => 5),
            'series' => array('DESCRIPTION' => LANG_DEVICES_CAMERA_SNAPSHOT, 'KEEP_HISTORY' => 30, 'DATA_TYPE' => 5),
            'snapshotPreviewURL' => array('DESCRIPTION' => LANG_DEVICES_DESC_SNAPSHOT_PREVIEW_URL),
            'previewHTML' => array('DESCRIPTION' => LANG_DEVICES_DESC_PREVIEW_HTML,),
            'activeHTML' => array('DESCRIPTION' => LANG_DEVICES_DESC_ACTIVE_HTML,),
            'ignoreNobodysHome' => array('DESCRIPTION' => LANG_DEVICES_MOTION_IGNORE, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIgnoreNobodysHome'),
            'timeout' => array('DESCRIPTION' => LANG_DEVICES_MOTION_TIMEOUT, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdMotionTimeout')
        ),
        'METHODS' => array(
            'motionDetected' => array('DESCRIPTION' => LANG_DEVICES_DESC_MOTION_DETECTED),
            'updatePreview' => array('DESCRIPTION' => LANG_DEVICES_DESC_UPDATE_PREVIEW_CODE),
            'takeSnapshot' => array('DESCRIPTION' => LANG_DEVICES_DESC_TAKE_SNAPSHOT, '_CONFIG_SHOW' => 1),
            'takeSeries' => array('DESCRIPTION' => LANG_DEVICES_DESC_TAKES_IMAGE_SERIES),
        )
    ),
    'openclose' => array(
        'TITLE' => LANG_DEVICES_OPENCLOSE,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SOpenClose',
        'PROPERTIES' => array(
            'isActivity' => array('DESCRIPTION' => LANG_DEVICES_IS_ACTIVITY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIsActivity'),
            'ncno' => array('DESCRIPTION' => LANG_DEVICES_NCNO, '_CONFIG_TYPE' => 'select', '_CONFIG_OPTIONS' => 'nc=Normal Close,no=Normal Open'),
            'notify_status' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_STATUS, '_CONFIG_TYPE' => 'yesno'),
            'notify_nc' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_NOT_CLOSED, '_CONFIG_TYPE' => 'yesno'),
            'blocked' => array('DESCRIPTION' => LANG_DEVICES_DESC_IS_BLOCKED),
            'notify_msg_opening' => array('DESCRIPTION' => LANG_DEVICES_MSG_OPENING, '_CONFIG_TYPE' => 'text'),
            'notify_msg_closing' => array('DESCRIPTION' => LANG_DEVICES_MSG_CLOSING, '_CONFIG_TYPE' => 'text'),
            'notify_msg_reminder' => array('DESCRIPTION' => LANG_DEVICES_MSG_REMINDER, '_CONFIG_TYPE' => 'text'),
        ),
        'METHODS' => array(
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED_EVENT),
            'blockSensor' => array('DESCRIPTION' => LANG_BLOCK_SENSOR, '_CONFIG_SHOW' => 1),
            'unblockSensor' => array('DESCRIPTION' => LANG_UNBLOCK_SENSOR, '_CONFIG_SHOW' => 1),
        )
    ),
    'openable' => array(
        'TITLE' => LANG_DEVICES_OPENABLE,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SOpenable',
        'PROPERTIES' => array(
            'isActivity' => array('DESCRIPTION' => LANG_DEVICES_IS_ACTIVITY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIsActivity'),
            'notify_status' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_STATUS, '_CONFIG_TYPE' => 'yesno'),
            'notify_nc' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_NOT_CLOSED, '_CONFIG_TYPE' => 'yesno'),
            'support_level' => array('DESCRIPTION' => LANG_DEVICES_OPENABLE_SUPPORT_LEVEL, '_CONFIG_TYPE' => 'yesno'),
            'levelWork' => array('DESCRIPTION' => LANG_DEVICES_DESC_BRIGHTNESS_LEVEL_WORK, 'ONCHANGE' => 'levelWorkUpdated'),
            'minWork' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_MIN_WORK, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdDimmerMinMax', '_CONFIG_CONDITION' => 'support_level'),
            'maxWork' => array('DESCRIPTION' => LANG_DEVICES_DIMMER_MAX_WORK, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdDimmerMinMax', '_CONFIG_CONDITION' => 'support_level'),
            'openType' => array('DESCRIPTION' => LANG_DEVICES_OPENTYPE,
                '_CONFIG_TYPE' => 'select', '_CONFIG_HELP' => 'SdOpenType',
                '_CONFIG_OPTIONS' =>
                    'gates=' . LANG_DEVICES_OPENTYPE_GATES .
                    ',window=' . LANG_DEVICES_OPENTYPE_WINDOW .
                    ',door=' . LANG_DEVICES_OPENTYPE_DOOR .
                    ',curtains=' . LANG_DEVICES_OPENTYPE_CURTAINS .
                    ',shutters=' . LANG_DEVICES_OPENTYPE_SHUTTERS .
                    ',valve=' . LANG_DEVICES_OPENTYPE_VALVE),
            'notify_msg_opening' => array('DESCRIPTION' => LANG_DEVICES_MSG_OPENING, '_CONFIG_TYPE' => 'text'),
            'notify_msg_closing' => array('DESCRIPTION' => LANG_DEVICES_MSG_CLOSING, '_CONFIG_TYPE' => 'text'),
            'notify_msg_reminder' => array('DESCRIPTION' => LANG_DEVICES_MSG_REMINDER, '_CONFIG_TYPE' => 'text'),
            'level' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_LEVEL, 'ONCHANGE' => 'levelUpdated'),
            'levelSaved' => array('DESCRIPTION' => LANG_DEVICES_DESC_LATEST_LEVEL_SAVED),
            'isConfirmationRequired' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_REQUIRED, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'isConfirmationRequired'),
            'confirmationTimeout' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_TIMEOUT, '_CONFIG_TYPE' => 'num', '_CONFIG_CONDITION' => 'isConfirmationRequired'),
            'confirmationSay' => array('DESCRIPTION' => LANG_DEVICES_CONFIRMATION_SAY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_CONDITION' => 'isConfirmationRequired'),
        ),
        'METHODS' => array(
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED_EVENT),
            'setLevel' => array('DESCRIPTION' => LANG_DEVICES_DESC_SET_OPEN_LEVEL),
            'levelUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_UPDATED),
            'levelWorkUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_LEVEL_WORK_UPDATED),
            'switch' => array('DESCRIPTION' => LANG_DEVICES_DESC_SWITCH),
            'open' => array('DESCRIPTION' => LANG_DEVICES_DESC_OPEN, '_CONFIG_SHOW' => 1),
            'close' => array('DESCRIPTION' => LANG_DEVICES_DESC_CLOSE, '_CONFIG_SHOW' => 1),
        )
    ),
    'leak' => array(
        'TITLE' => LANG_DEVICES_LEAK_SENSOR,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SLeak',
        'PROPERTIES' => array(
            'notify_eliminated' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_ELIMINATED, '_CONFIG_TYPE' => 'yesno'),
            'notify_msg_reminder' => array('DESCRIPTION' => LANG_DEVICES_MSG_REMINDER, '_CONFIG_TYPE' => 'text'),
            'blocked' => array('DESCRIPTION' => LANG_DEVICES_DESC_IS_BLOCKED),
        ),
        'METHODS' => array(
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED_EVENT),
            'alert' => array('DESCRIPTION' => LANG_DEVICES_DESC_SENSOR_ALERT),
            'blockSensor' => array('DESCRIPTION' => LANG_BLOCK_SENSOR, '_CONFIG_SHOW' => 1),
            'unblockSensor' => array('DESCRIPTION' => LANG_UNBLOCK_SENSOR, '_CONFIG_SHOW' => 1),
        )
    ),
    'smoke' => array(
        'TITLE' => LANG_DEVICES_SMOKE_SENSOR,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SSmoke',
        'PROPERTIES' => array(
            'notify_eliminated' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_ELIMINATED, '_CONFIG_TYPE' => 'yesno'),
            'blocked' => array('DESCRIPTION' => LANG_DEVICES_DESC_IS_BLOCKED),
        ),
        'METHODS' => array(
            'statusUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_STATUS_UPDATED_EVENT),
            'alert' => array('DESCRIPTION' => LANG_DEVICES_DESC_SENSOR_ALERT),
            'blockSensor' => array('DESCRIPTION' => LANG_BLOCK_SENSOR, '_CONFIG_SHOW' => 1),
            'unblockSensor' => array('DESCRIPTION' => LANG_UNBLOCK_SENSOR, '_CONFIG_SHOW' => 1),
        )
    ),
    'counter' => array(
        'TITLE' => LANG_DEVICES_COUNTER,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SCounters',
        'METHODS' => array(
            'valueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_DATA_VALUE_UPDATED_EVENT),
            'valueWorkUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_WORK_VALUE_UPDATED_EVENT),
            'refreshStats' => array('DESCRIPTION' => LANG_DEVICES_DESC_REFRESHES_DAILY_MONTHLY_STATS, '_CONFIG_SHOW' => 1),
            'pulseDetected' => array('DESCRIPTION' => LANG_DEVICES_DESC_METER_PULSE_DETECTION),
        ),
        'PROPERTIES' => array(
            'unit' => array('DESCRIPTION' => LANG_DEVICES_UNIT, '_CONFIG_TYPE' => 'text'),
            'price' => array('DESCRIPTION' => LANG_DEVICES_DESC_PRICE, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdCounterPrice'),
            'pulseAmount' => array('DESCRIPTION' => LANG_DEVICES_DESC_PULSE_AMOUNT_OPTIONAL, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdPulseAmount'),
            'value' => array('DESCRIPTION' => LANG_DEVICES_DESC_DATA_VALUE, 'ONCHANGE' => 'valueUpdated', 'DATA_KEY' => 1),
            'valueWork' => array('DESCRIPTION' => LANG_DEVICES_DESC_WORK_VALUE, 'ONCHANGE' => 'valueWorkUpdated', 'KEEP_HISTORY' => 0),
            'valueHour' => array('DESCRIPTION' => LANG_DEVICES_DESC_HOUR_VALUE, 'KEEP_HISTORY' => 365),
            'valueDay' => array('DESCRIPTION' => LANG_DEVICES_DESC_DAY_VALUE, 'KEEP_HISTORY' => 5 * 365),
            'valueMonth' => array('DESCRIPTION' => LANG_DEVICES_DESC_MONTH_VALUE, 'KEEP_HISTORY' => 5 * 365),
            'conversion' => array('DESCRIPTION' => LANG_DEVICES_DESC_CONVERSION_COEFFICIENT_WORK_TO_DATA, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdConversion'),
        ),
    ),
    'button' => array(
        'TITLE' => LANG_DEVICES_BUTTON,
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SButtons',
        'PROPERTIES' => array(
            'icon' => array('DESCRIPTION' => LANG_IMAGE, '_CONFIG_TYPE' => 'style_image', '_CONFIG_HELP' => 'SdIcon'),
            'isActivity' => array('DESCRIPTION' => LANG_DEVICES_IS_ACTIVITY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdIsActivity'),
        ),
        'METHODS' => array(
            'pressed' => array('DESCRIPTION' => LANG_DEVICES_PRESS, '_CONFIG_SHOW' => 1),
        )
    ),
    'sensor' => array(
        'PARENT_CLASS' => 'SDevices',
        'CLASS' => 'SSensors',
        'PROPERTIES' => array(
            'value' => array('DESCRIPTION' => LANG_DEVICES_DESC_CURRENT_SENSOR_VALUE, 'ONCHANGE' => 'valueUpdated', 'KEEP_HISTORY' => 365, 'DATA_KEY' => 1),
            'minValue' => array('DESCRIPTION' => LANG_DEVICES_MIN_VALUE, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdSensorMinMax'),
            'maxValue' => array('DESCRIPTION' => LANG_DEVICES_MAX_VALUE, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdSensorMinMax'),
            'notify' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdSensorMinMax'),
            'notify_eliminated' => array('DESCRIPTION' => LANG_DEVICES_NOTIFY_ELIMINATED, '_CONFIG_TYPE' => 'yesno'),
            'mainSensor' => array('DESCRIPTION' => LANG_DEVICES_MAIN_SENSOR, '_CONFIG_TYPE' => 'yesno', '_CONFIG_HELP' => 'SdMainSensor'),
            'normalValue' => array('DESCRIPTION' => LANG_DEVICES_NORMAL_VALUE, 'KEEP_HISTORY' => 0),
            'direction' => array('DESCRIPTION' => LANG_DEVICES_DESC_DIRECTION_OF_CHANGES, 'KEEP_HISTORY' => 0),
            'directionTimeout' => array('DESCRIPTION' => LANG_DEVICES_DIRECTION_TIMEOUT, 'KEEP_HISTORY' => 0, '_CONFIG_TYPE' => 'num', '_CONFIG_HELP' => 'SdDirectionTimeout', 'ONCHANGE' => 'valueUpdated'),
            'blocked' => array('DESCRIPTION' => LANG_DEVICES_DESC_IS_BLOCKED),
        ),
        'METHODS' => array(
            'valueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_VALUE_UPDATED),
            'alert' => array('DESCRIPTION' => LANG_DEVICES_DESC_SENSOR_ALERT),
            'blockSensor' => array('DESCRIPTION' => LANG_BLOCK_SENSOR, '_CONFIG_SHOW' => 1),
            'unblockSensor' => array('DESCRIPTION' => LANG_UNBLOCK_SENSOR, '_CONFIG_SHOW' => 1),
        )
    ),
    'sensor_general' => array(
        'TITLE' => LANG_DEVICES_GENERAL_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SGeneralSensors',
        'PROPERTIES' => array(
            'unit' => array('DESCRIPTION' => LANG_DEVICES_UNIT, '_CONFIG_TYPE' => 'text'),
        ),
    ),
    'sensor_temp' => array(
        'TITLE' => LANG_DEVICES_TEMP_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'STempSensors'
    ),
    'sensor_humidity' => array(
        'TITLE' => LANG_DEVICES_HUM_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SHumSensors'
    ),
    'sensor_moisture' => array(
        'TITLE' => LANG_DEVICES_MOISTURE_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SMoistureSensors'
    ),
    'sensor_co2' => array(
        'TITLE' => LANG_DEVICES_CO2_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SCO2Sensors'
    ),
    'sensor_radiation' => array(
        'TITLE' => LANG_DEVICES_RADIATION_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SRadiationSensors'
    ),
    'sensor_state' => array(
        'TITLE' => LANG_DEVICES_STATE_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SStateSensors'
    ),
    'sensor_percentage' => array(
        'TITLE' => LANG_DEVICES_PERCENTAGE_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SPercentageSensors'
    ),
    'sensor_pressure' => array(
        'TITLE' => LANG_DEVICES_PRESSURE_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SPressureSensors'
    ),
    'sensor_power' => array(
        'TITLE' => LANG_DEVICES_POWER_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SPowerSensors',
        'PROPERTIES' => array(
            'loadStatusTimeout' => array('DESCRIPTION' => LANG_DEVICES_LOAD_TIMEOUT, '_CONFIG_TYPE' => 'text', '_CONFIG_HELP' => 'SdLoadTimeout'),
        ),
        'METHODS' => array(
            'valueUpdated' => array('DESCRIPTION' => LANG_DEVICES_DESC_VALUE_UPDATED),
            'loadStatusChanged' => array('DESCRIPTION' => LANG_DEVICES_DESC_LOAD_STATUS_CHANGED),
        )
    ),
    'sensor_voltage' => array(
        'TITLE' => LANG_DEVICES_VOLTAGE_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SVoltageSensors'
    ),
    'sensor_current' => array(
        'TITLE' => LANG_DEVICES_CURRENT_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SCurrentSensors'
    ),
    'sensor_light' => array(
        'TITLE' => LANG_DEVICES_LIGHT_SENSOR,
        'PARENT_CLASS' => 'SSensors',
        'CLASS' => 'SLightSensors',
        'PROPERTIES' => array(
            'unit' => array('DESCRIPTION' => LANG_DEVICES_UNIT, '_CONFIG_TYPE' => 'text'),
        ),
    ),
);

$addons_dir = dirname(__FILE__) . '/addons';
if (is_dir($addons_dir)) {
    $addon_files = scandir($addons_dir);
    foreach ($addon_files as $file) {
        if (preg_match('/\_structure\.php$/', $file)) {
            require($addons_dir . '/' . $file);
        }
    }
}
