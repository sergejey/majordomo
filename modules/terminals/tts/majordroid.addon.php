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
            $socket = @fsockopen($address, $service_port, $errno, $errstr, 2);
            if (!$socket) {
                DebMes("Cannot connect to $address:$service_port: $errstr", 'majordroid');
                return 0;
            }
            stream_set_timeout($socket, 2);
            $result = fwrite($socket, $in);
            fclose($socket);
            return $result;
        }
    }
}