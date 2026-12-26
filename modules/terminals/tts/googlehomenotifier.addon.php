<?php

class googlehomenotifier extends tts_addon {

    function __construct($terminal) {
        $this->title="GoogleHomeNotifier API";
        parent::__construct($terminal);
    }

    function settingsFields()
    {
        return array(
            array('NAME' => 'PORT', 'TITLE' => 'LANG_PORT', 'TYPE' => 'number', 'HINT' => '8091',
                'DEFAULT' => isset($this->terminal['PLAYER_PORT']) ? (string)$this->terminal['PLAYER_PORT'] : ''),
            array('NAME' => 'LANGUAGE', 'TITLE' => 'LANG_LANGUAGE', 'HINT' => SETTINGS_SITE_LANGUAGE),
        );
    }

    function say($phrase, $level = 0)
    {
        $settings = function_exists('terminalsAddonSettings') ? terminalsAddonSettings($this->terminal, 'tts', 'googlehomenotifier') : array();
        $port = !empty($settings['PORT']) ? $settings['PORT'] : $this->terminal['PLAYER_PORT'];
        $language = (isset($settings['LANGUAGE']) && preg_match('/^[\w-]+$/', $settings['LANGUAGE'])) ? $settings['LANGUAGE'] : SETTINGS_SITE_LANGUAGE;
        if (!$port) {
            $port = '8091';
        }
        $host = $this->terminal['HOST'];
        $url = 'http://' . $host . ':' . $port . '/google-home-notifier?language=' . $language . '&text=' . urlencode($phrase);
        getURL($url, 0);
    }

}