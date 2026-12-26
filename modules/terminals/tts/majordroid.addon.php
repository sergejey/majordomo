<?php

class majordroid_tts extends tts_addon {

    function __construct($terminal) {
        $this->title="MajorDroid API";
        parent::__construct($terminal);
    }

    function settingsFields()
    {
        return array(
            array('NAME' => 'PORT', 'TITLE' => 'LANG_PORT', 'TYPE' => 'number', 'HINT' => '7999'),
        );
    }

    function say($phrase, $level = 0)
    {
        return $this->sendMajorDroidCommand('tts:'.$phrase);
    }

    function ask($phrase, $level = 0) {
        return $this->sendMajorDroidCommand('ask:'.$phrase);
    }

    function sendMajorDroidCommand($cmd) {
        if ($this->terminal['HOST']) {
            DebMes("Sending $cmd to ".$this->terminal['HOST'],'majordroid');
            $settings = function_exists('terminalsAddonSettings') ? terminalsAddonSettings($this->terminal, 'tts', 'majordroid') : array();
            $service_port = (isset($settings['PORT']) && (int)$settings['PORT'] > 0 && (int)$settings['PORT'] < 65536) ? (int)$settings['PORT'] : 7999;
            $in = $cmd;
            $address = $this->terminal['HOST'];
            if (!preg_match('/^\d/', $address)) return 0;
            $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if ($socket === false) {
                return 0;
            }
            $result = socket_connect($socket, $address, $service_port);
            if ($result === false) {
                return 0;
            }
            $result = socket_write($socket, $in, strlen($in));
            socket_close($socket);
            return $result;
        }
    }
}